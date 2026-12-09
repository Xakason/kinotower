<?php

use App\Models\Admin;
use App\Models\Gender;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

function apiRegistration(array $overrides = []): array
{
    return [...['fio' => 'Ivanov Ivan', 'email' => 'ivanov@ivan.kz', 'password' => 'asdf1234',
        'birthday' => '2006-04-15', 'gender_id' => Gender::firstOrCreate(['name' => 'Мужской'])->id], ...$overrides];
}

test('signup persists the specified profile and issues a real bearer token', function () {
    $data = apiRegistration();
    $response = $this->postJson('/api/v1/auth/signup', $data)->assertCreated()->assertJsonStructure(['status', 'token', 'id', 'fio']);
    $user = User::firstOrFail();
    expect($response->json('status'))->toBe('success')->and($response->json('fio'))->toBe($data['fio'])
        ->and(Hash::check($data['password'], $user->password))->toBeTrue();
    $this->assertDatabaseHas('users', ['fio' => $data['fio'], 'email' => $data['email'], 'gender_id' => $data['gender_id']]);
    $this->withToken($response->json('token'))->getJson('/api/v1/users/'.$user->id)->assertExactJson([
        'id' => $user->id, 'fio' => $data['fio'], 'email' => $data['email'], 'birthday' => $data['birthday'],
        'gender' => ['id' => $data['gender_id'], 'name' => 'Мужской'], 'reviewCount' => 0, 'ratingCount' => 0,
    ]);
    expect($user->name)->toBe($data['fio']);
});

test('signup validates profile constraints', function ($overrides, $field) {
    $this->post('/api/v1/auth/signup', apiRegistration($overrides))->assertUnprocessable()
        ->assertHeader('Content-Type', 'application/json')->assertJsonValidationErrors($field);
})->with([
    [['fio' => 'x'], 'fio'], [['fio' => str_repeat('x', 151)], 'fio'], [['email' => 'bad'], 'email'],
    [['email' => str_repeat('x', 45).'@x.test'], 'email'], [['password' => '12345'], 'password'],
    [['password' => str_repeat('x', 65537)], 'password'], [['birthday' => null], 'birthday'],
    [['birthday' => '2024-02-30'], 'birthday'], [['gender_id' => 999999], 'gender_id'],
]);

test('signup never accepts duplicate email including a deleted user', function () {
    $user = User::factory()->create(['email' => 'ivanov@ivan.kz']);
    $this->postJson('/api/v1/auth/signup', apiRegistration())->assertJsonValidationErrors('email');
    $user->delete();
    $this->postJson('/api/v1/auth/signup', apiRegistration())->assertJsonValidationErrors('email');
});

test('passwords up to the specified maximum are not truncated and allow signin', function () {
    $password = str_repeat('x', 65536);
    $this->postJson('/api/v1/auth/signup', apiRegistration(['password' => $password]))->assertCreated();
    $user = User::firstOrFail();
    expect(password_verify($password, $user->password))->toBeTrue()
        ->and(password_verify(str_repeat('x', 72), $user->password))->toBeFalse();
    $this->postJson('/api/v1/auth/signin', ['email' => $user->email, 'password' => $password])->assertOk()->assertJsonPath('status', 'success');
    $this->postJson('/api/v1/auth/signin', ['email' => $user->email, 'password' => substr($password, 0, -1).'y'])
        ->assertUnauthorized()->assertExactJson(['status' => 'invalid', 'message' => 'Wrong email or password']);
});

test('signin uses existing email and exact invalid credential responses', function () {
    $user = User::factory()->create(['password' => 'asdf1234']);
    $this->postJson('/api/v1/auth/signin', ['email' => $user->email, 'password' => 'asdf1234'])->assertOk()
        ->assertJsonPath('id', $user->id)->assertJsonPath('fio', $user->fio);
    foreach ([['email' => $user->email, 'password' => 'incorrect'], ['email' => 'missing@example.test', 'password' => 'asdf1234']] as $data) {
        $this->postJson('/api/v1/auth/signin', $data)->assertUnauthorized()->assertExactJson(['status' => 'invalid', 'message' => 'Wrong email or password']);
    }
    $user->delete();
    $this->postJson('/api/v1/auth/signin', ['email' => $user->email, 'password' => 'asdf1234'])->assertUnauthorized();
});

test('signout revokes only the current token', function () {
    $user = User::factory()->create();
    $first = $user->createToken('first')->plainTextToken;
    $second = $user->createToken('second')->plainTextToken;
    $this->withToken($first)->postJson('/api/v1/auth/signout')->assertOk()->assertExactJson(['status' => 'success']);
    expect($user->tokens()->count())->toBe(1);
    $this->app['auth']->forgetGuards();
    $this->withToken($first)->getJson('/api/v1/users/'.$user->id)->assertUnauthorized();
    $this->app['auth']->forgetGuards();
    $this->withToken($second)->getJson('/api/v1/users/'.$user->id)->assertOk();
});

test('profile updates belong to the bearer user and keep their email valid', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $this->withToken($user->createToken('test')->plainTextToken);
    $data = apiRegistration(['email' => $user->email, 'fio' => 'Updated Person', 'id' => $other->id]);
    $this->putJson('/api/v1/users', $data)->assertOk()->assertExactJson(['status' => 'success']);
    expect($user->fresh()->fio)->toBe('Updated Person')->and($other->fresh()->fio)->toBe($other->fio);
    $this->putJson('/api/v1/users', [...$data, 'email' => $other->email])->assertJsonValidationErrors('email');
    $this->getJson('/api/v1/users/'.$other->id)->assertForbidden();
    $this->getJson('/api/v1/users/999999')->assertNotFound()->assertExactJson(['message' => 'User not found']);
});

test('profile counters include pending reviews but exclude deleted reviews', function () {
    $user = User::factory()->create();
    Review::factory()->create(['user_id' => $user->id, 'is_approved' => false]);
    Review::factory()->create(['user_id' => $user->id])->delete();
    Rating::factory()->create(['user_id' => $user->id, 'ball' => 5]);
    $this->withToken($user->createToken('test')->plainTextToken)->getJson('/api/v1/users/'.$user->id)->assertOk()
        ->assertJsonPath('reviewCount', 1)->assertJsonPath('ratingCount', 1)->assertJsonMissingPath('password');
});

test('deleting an account soft deletes it and revokes every token even after restore', function () {
    $user = User::factory()->create();
    $token = $user->createToken('first')->plainTextToken;
    $user->createToken('second');
    $this->withToken($token)->deleteJson('/api/v1/users')->assertNoContent()->assertContent('');
    $this->assertSoftDeleted($user);
    expect($user->tokens()->count())->toBe(0);
    $user->restore();
    $this->app['auth']->forgetGuards();
    $this->withToken($token)->getJson('/api/v1/users/'.$user->id)->assertUnauthorized();
});

test('admin deletion also revokes user tokens', function () {
    $user = User::factory()->create();
    $user->createToken('test');
    $this->actingAs(Admin::factory()->create(), 'admin')->delete('/admin/users/'.$user->id)->assertRedirect();
    expect($user->tokens()->count())->toBe(0);
});

test('API authentication has a JSON rate limit', function () {
    for ($i = 0; $i < 10; $i++) {
        $this->postJson('/api/v1/auth/signin', ['email' => 'nobody@test.kz', 'password' => 'abcdef'])->assertUnauthorized();
    }
    $this->post('/api/v1/auth/signin', ['email' => 'nobody@test.kz', 'password' => 'abcdef'])
        ->assertStatus(429)->assertHeader('Retry-After')->assertHeader('Content-Type', 'application/json');
});
