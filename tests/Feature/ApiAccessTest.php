<?php

use App\Models\User;

test('all closed endpoints require bearer authentication without HTML redirects', function ($method, $path) {
    $this->{strtolower($method)}('/api/v1/'.$path)->assertUnauthorized()->assertHeader('Content-Type', 'application/json')
        ->assertExactJson(['message' => 'Unauthenticated.']);
})->with([
    ['POST', 'auth/signout'], ['GET', 'users/1'], ['PUT', 'users'], ['DELETE', 'users'],
    ['POST', 'users/1/reviews'], ['GET', 'users/1/reviews'], ['DELETE', 'users/1/reviews/1'],
    ['POST', 'users/1/ratings'], ['GET', 'users/1/ratings'], ['DELETE', 'users/1/ratings/1'],
]);

test('web session and invalid or expired bearer tokens cannot authenticate the API', function () {
    $user = User::factory()->create();
    $this->actingAs($user, 'web')->getJson('/api/v1/users/'.$user->id)->assertUnauthorized();
    $this->app['auth']->forgetGuards();
    $this->withToken('invalid-token')->getJson('/api/v1/users/'.$user->id)->assertUnauthorized();
    $token = $user->createToken('expired', ['*'], now()->subMinute())->plainTextToken;
    $this->app['auth']->forgetGuards();
    $this->withToken($token)->getJson('/api/v1/users/'.$user->id)->assertUnauthorized();
});

test('unknown API routes and unsupported methods are JSON even in debug mode', function () {
    config(['app.debug' => true]);
    $this->get('/api/v1/not-found', ['Accept' => 'text/html'])->assertNotFound()->assertExactJson(['message' => 'Not Found']);
    $this->post('/api/v1/films')->assertStatus(405)->assertExactJson(['message' => 'Method Not Allowed']);
});
