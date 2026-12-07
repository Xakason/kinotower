<?php

use App\Models\User;

test('guests cannot access catalogue or moderation operations', function ($method, $url) {
    $this->{strtolower($method)}($url)->assertRedirect('/admin/login');
})->with([
    ['GET', '/admin/countries'], ['POST', '/admin/countries'], ['PUT', '/admin/countries/1'], ['DELETE', '/admin/countries/1'],
    ['GET', '/admin/categories'], ['POST', '/admin/categories'], ['PUT', '/admin/categories/1'], ['DELETE', '/admin/categories/1'],
    ['GET', '/admin/films'], ['GET', '/admin/films/create'], ['POST', '/admin/films'], ['GET', '/admin/films/1'],
    ['PUT', '/admin/films/1'], ['DELETE', '/admin/films/1'], ['GET', '/admin/films/1/categories'],
    ['POST', '/admin/films/1/categories'], ['DELETE', '/admin/films/1/categories/1'],
    ['GET', '/admin/users'], ['DELETE', '/admin/users/1'], ['PATCH', '/admin/users/1/restore'],
    ['GET', '/admin/reviews'], ['PATCH', '/admin/reviews/1/approved'], ['DELETE', '/admin/reviews/1'],
    ['GET', '/admin/ratings'], ['DELETE', '/admin/ratings/1'],
]);

test('regular users cannot access catalogue or moderation pages', function ($path) {
    $this->actingAs(User::factory()->create(), 'web')->get('/admin/'.$path)->assertRedirect('/admin/login');
})->with(['countries', 'categories', 'films', 'users', 'reviews', 'ratings']);
