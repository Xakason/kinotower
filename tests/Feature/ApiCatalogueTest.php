<?php

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Gender;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;

test('film list matches the API contract with aggregates and ISO timestamps', function () {
    $film = Film::factory()->create(['name' => 'Black Mirror', 'created_at' => '2023-01-31 21:59:35']);
    $category = Category::factory()->create(['name' => 'Fantasy']);
    $film->categories()->attach($category);
    Rating::factory()->create(['film_id' => $film->id, 'ball' => 4]);
    Rating::factory()->create(['film_id' => $film->id, 'ball' => 5]);
    Review::factory()->create(['film_id' => $film->id, 'is_approved' => true]);
    Review::factory()->create(['film_id' => $film->id, 'is_approved' => false]);
    $deleted = Review::factory()->create(['film_id' => $film->id, 'is_approved' => true]);
    $deleted->delete();
    $expected = ['id' => $film->id, 'name' => 'Black Mirror', 'duration' => 120, 'year_of_issue' => 2026,
        'age' => 12, 'link_img' => null, 'link_kinopoisk' => null, 'link_video' => $film->link_video,
        'created_at' => '2023-01-31T21:59:35.000Z',
        'country' => ['id' => $film->country_id, 'name' => $film->country->name],
        'categories' => [['id' => $category->id, 'name' => 'Fantasy']], 'ratingAvg' => 4.5, 'reviewCount' => 1];
    $this->get('/api/v1/films')->assertOk()->assertHeader('Content-Type', 'application/json')
        ->assertExactJson(['page' => 1, 'size' => 1, 'total' => 1, 'films' => [$expected]]);
    $this->getJson('/api/v1/films/'.$film->id)->assertOk()->assertExactJson($expected);
});

test('film search combines filters and pagination returns actual size', function () {
    $country = Country::factory()->create();
    $genre = Category::factory()->create();
    foreach (['Space Alpha', 'Space Beta', 'Space Gamma'] as $name) {
        $film = Film::factory()->create(['name' => $name, 'country_id' => $country->id]);
        $film->categories()->attach($genre);
    }
    Film::factory()->create(['name' => 'Other movie', 'country_id' => $country->id]);
    $other = Film::factory()->create(['name' => 'Space Another country']);
    $other->categories()->attach($genre);
    $query = http_build_query(['country' => $country->id, 'category' => $genre->id, 'search' => 'Space', 'page' => 2, 'size' => 2]);
    $this->getJson('/api/v1/films?'.$query)->assertOk()->assertJsonPath('page', 2)->assertJsonPath('size', 1)
        ->assertJsonPath('total', 3)->assertJsonPath('films.0.name', 'Space Gamma');
    $this->getJson('/api/v1/films?'.$query.'&sortDir=desc')->assertJsonPath('films.0.name', 'Space Alpha');
    $this->getJson('/api/v1/films?page=100&size=2')->assertJsonPath('page', 100)->assertJsonPath('size', 0)->assertJsonPath('films', []);
    $this->getJson('/api/v1/films?country=999999')->assertJsonPath('total', 0);
});

test('film sorts map year and rating and break ties consistently', function () {
    $a = Film::factory()->create(['name' => 'Alpha', 'year_of_issue' => 2000]);
    $b = Film::factory()->create(['name' => 'Beta', 'year_of_issue' => 2020]);
    $c = Film::factory()->create(['name' => 'Gamma', 'year_of_issue' => 2020]);
    Rating::factory()->create(['film_id' => $a->id, 'ball' => 2]);
    Rating::factory()->create(['film_id' => $b->id, 'ball' => 4]);
    Rating::factory()->create(['film_id' => $b->id, 'ball' => 5]);
    $this->getJson('/api/v1/films?sortBy=year&sortDir=desc')
        ->assertJsonPath('films.0.id', $b->id)->assertJsonPath('films.1.id', $c->id);
    $this->getJson('/api/v1/films?sortBy=rating&sortDir=desc')
        ->assertJsonPath('films.0.id', $b->id)->assertJsonPath('films.0.ratingAvg', 4.5)->assertJsonPath('films.2.ratingAvg', null);
    $this->getJson('/api/v1/films')->assertJsonPath('films.0.id', $a->id);
});

test('film search treats zero and SQL LIKE characters literally', function () {
    Film::factory()->create(['name' => 'Mission 0']);
    Film::factory()->create(['name' => '100%_Real!']);
    Film::factory()->create(['name' => 'Another']);
    $this->getJson('/api/v1/films?search=0')->assertJsonPath('total', 2);
    $this->getJson('/api/v1/films?search='.urlencode('%_'))->assertJsonPath('total', 1)->assertJsonPath('films.0.name', '100%_Real!');
});

test('invalid catalogue parameters always return JSON validation errors', function ($query, $field) {
    $this->get('/api/v1/films?'.$query, ['Accept' => 'text/html'])->assertStatus(422)
        ->assertHeader('Content-Type', 'application/json')->assertJsonValidationErrors($field);
})->with([['page=0', 'page'], ['size=0', 'size'], ['sortBy=password', 'sortBy'], ['sortDir=bad', 'sortDir'],
    ['country=-1', 'country'], ['category[]=1', 'category']]);

test('deleted films and genres are excluded and missing films use exact errors', function () {
    $film = Film::factory()->create();
    $category = Category::factory()->create();
    $film->categories()->attach($category);
    $category->delete();
    $this->getJson('/api/v1/films/'.$film->id)->assertJsonPath('categories', []);
    $film->delete();
    $this->getJson('/api/v1/films')->assertJsonPath('total', 0);
    foreach ([$film->id, 999999, 'invalid'] as $id) {
        $this->get('/api/v1/films/'.$id)->assertNotFound()->assertExactJson(['message' => 'Film not found']);
        $this->get('/api/v1/films/'.$id.'/reviews')->assertNotFound()->assertExactJson(['message' => 'Film not found']);
    }
});

test('reference endpoints include parents and live film counts in id order', function () {
    $parent = Category::factory()->create();
    $child = Category::factory()->create(['parent_id' => $parent->id]);
    $film = Film::factory()->create();
    $film->categories()->attach($child);
    $deleted = Film::factory()->create(['country_id' => $film->country_id]);
    $deleted->categories()->attach($child);
    $deleted->delete();
    $gender = Gender::factory()->create();
    $this->getJson('/api/v1/categories')->assertExactJson(['categories' => [
        ['id' => $parent->id, 'name' => $parent->name, 'parentCategory' => null, 'filmCount' => 0],
        ['id' => $child->id, 'name' => $child->name, 'parentCategory' => ['id' => $parent->id, 'name' => $parent->name], 'filmCount' => 1],
    ]]);
    $this->getJson('/api/v1/countries')->assertExactJson(['countries' => [
        ['id' => $film->country_id, 'name' => $film->country->name, 'filmCount' => 1],
    ]]);
    $this->getJson('/api/v1/genders')->assertExactJson(['genders' => [['id' => $gender->id, 'name' => $gender->name]]]);
});

test('public film reviews expose only approved live reviews with no private profile fields', function () {
    $film = Film::factory()->create();
    $user = User::factory()->create(['fio' => 'Ivanov Ivan']);
    $review = Review::factory()->create(['film_id' => $film->id, 'user_id' => $user->id, 'is_approved' => true,
        'message' => 'Very Good!', 'created_at' => '2023-02-15 21:59:35']);
    Review::factory()->create(['film_id' => $film->id, 'message' => 'Hidden pending']);
    $this->getJson('/api/v1/films/'.$film->id.'/reviews')->assertExactJson(['reviews' => [[
        'id' => $review->id, 'user' => ['id' => $user->id, 'fio' => 'Ivanov Ivan'],
        'message' => 'Very Good!', 'created_at' => '2023-02-15T21:59:35.000Z',
    ]]])->assertDontSee($user->email);
    $user->delete();
    $this->getJson('/api/v1/films/'.$film->id.'/reviews')->assertJsonPath('reviews.0.user.fio', 'Удалённый пользователь');
});
