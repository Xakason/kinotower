<?php

use App\Models\Admin;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('guests are redirected to the admin login', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
    $this->get('/admin/login')->assertOk()->assertSee('Вход в админку');
});

test('admin can login and view the dashboard', function () {
    $admin = Admin::factory()->create(['password' => 'secret-password']);
    $this->post('/admin/login', ['email' => $admin->email, 'password' => 'secret-password', 'remember' => 1])
        ->assertRedirect('/admin');
    $this->assertAuthenticatedAs($admin, 'admin');
    $this->get('/admin')->assertOk()->assertSee('Обзор кинотеатра')->assertSee('Здесь появятся ваши фильмы');
    expect(Hash::check('secret-password', $admin->password))->toBeTrue();
});

test('invalid password is rejected without flashing the password', function () {
    $admin = Admin::factory()->create();
    $this->from('/admin/login')->post('/admin/login', ['email' => $admin->email, 'password' => 'wrong'])
        ->assertRedirect('/admin/login')->assertSessionHasErrors('email')->assertSessionMissing('_old_input.password');
    $this->assertGuest('admin');
});

test('login validates required fields', function () {
    $this->post('/admin/login', [])->assertSessionHasErrors(['email', 'password']);
});

test('regular users cannot authenticate as administrators', function () {
    $user = User::factory()->create(['password' => 'secret-password']);
    $this->post('/admin/login', ['email' => $user->email, 'password' => 'secret-password'])->assertSessionHasErrors('email');
    $this->actingAs($user, 'web')->get('/admin')->assertRedirect('/admin/login');
    $this->assertGuest('admin');
});

test('authenticated admin is redirected away from login and can logout', function () {
    $admin = Admin::factory()->create();
    $this->actingAs($admin, 'admin')->get('/admin/login')->assertRedirect('/admin');
    $this->post('/admin/logout')->assertRedirect('/admin/login');
    $this->assertGuest('admin');
    $this->get('/admin')->assertRedirect('/admin/login');
    $this->get('/admin/logout')->assertStatus(405);
});

test('login attempts are throttled', function () {
    for ($i = 0; $i < 5; $i++) {
        $this->post('/admin/login', ['email' => 'nobody@example.test', 'password' => 'wrong']);
    }
    $this->post('/admin/login', ['email' => 'nobody@example.test', 'password' => 'wrong'])->assertStatus(429);
});
