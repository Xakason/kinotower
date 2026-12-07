<?php

use App\Models\Admin;
use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Rating;
use App\Models\Review;

beforeEach(function () {
    $this->actingAs(Admin::factory()->create(), 'admin');
});

test('admin can create view edit and soft delete a film without deleting its activity', function () {
    $country = Country::factory()->create();
    $this->get('/admin/films/create')->assertOk()->assertSee($country->name);
    $data = ['name' => 'Тестовая история', 'country_id' => $country->id, 'duration' => 110,
        'year_of_issue' => 2026, 'age' => 12, 'link_video' => 'https://example.com/video.mp4',
        'link_img' => 'https://example.com/poster.jpg', 'link_kinopoisk' => null];
    $this->post('/admin/films', $data)->assertSessionHasNoErrors();
    $film = Film::where('name', $data['name'])->firstOrFail();
    $this->get("/admin/films/{$film->id}")->assertOk()->assertSee($data['name'])->assertSee('Жанры фильма');
    $this->get("/admin/films/{$film->id}/edit")->assertOk()->assertSee($data['name']);
    $this->put("/admin/films/{$film->id}", [...$data, 'name' => 'Обновлённая история', 'link_img' => null])->assertRedirect("/admin/films/{$film->id}");
    $this->assertDatabaseHas('films', ['id' => $film->id, 'name' => 'Обновлённая история', 'link_img' => null]);
    $review = Review::factory()->create(['film_id' => $film->id]);
    $rating = Rating::factory()->create(['film_id' => $film->id]);
    $this->delete("/admin/films/{$film->id}")->assertRedirect('/admin/films');
    $this->assertSoftDeleted($film);
    $this->assertNotSoftDeleted($review);
    $this->assertDatabaseHas('ratings', ['id' => $rating->id]);
    $this->get("/admin/films/{$film->id}")->assertNotFound();
});

test('film form validates required fields database ranges foreign keys and url schemes', function () {
    $this->post('/admin/films', [])->assertSessionHasErrors(['name', 'country_id', 'duration', 'year_of_issue', 'age', 'link_video']);
    $film = Film::factory()->create();
    $base = $film->only(['name', 'country_id', 'duration', 'year_of_issue', 'age', 'link_video']);
    $invalid = ['name' => str_repeat('x', 151), 'country_id' => 9999, 'duration' => 65536,
        'year_of_issue' => 1900, 'age' => 7, 'link_video' => 'javascript:alert(1)', 'link_img' => 'ftp://example.com/p.jpg'];
    foreach ($invalid as $key => $value) {
        $this->put("/admin/films/{$film->id}", [...$base, $key => $value])->assertSessionHasErrors($key);
    }
    expect($film->fresh()->name)->toBe($film->name);
});

test('film list combines country and genre filters and preserves them when paginating', function () {
    $country = Country::factory()->create();
    $category = Category::factory()->create();
    $matching = Film::factory()->count(17)->create(['country_id' => $country->id]);
    foreach ($matching as $film) {
        $film->categories()->attach($category);
    }
    $otherCountry = Film::factory()->create(['name' => 'Другая страна']);
    $otherCountry->categories()->attach($category);
    Film::factory()->create(['country_id' => $country->id, 'name' => 'Другой жанр']);
    $deleted = Film::factory()->create(['country_id' => $country->id]);
    $deleted->categories()->attach($category);
    $deleted->delete();
    $query = http_build_query(['country_id' => $country->id, 'category_id' => $category->id]);
    $this->get('/admin/films?'.$query)->assertOk()->assertDontSee('Другая страна')->assertDontSee('Другой жанр')
        ->assertSee('country_id='.$country->id, false)
        ->assertViewHas('films', fn ($films) => $films->total() === 17 && $films->count() === 15);
    $this->get('/admin/films?'.$query.'&page=2')->assertOk()
        ->assertViewHas('films', fn ($films) => $films->currentPage() === 2 && $films->count() === 2);
    $this->get('/admin/films?country_id=99999')->assertSessionHasErrors('country_id');
});

test('film genre pages allow attaching and detaching without deleting the genre', function () {
    $film = Film::factory()->create();
    $category = Category::factory()->create();
    $this->get("/admin/films/{$film->id}/categories")->assertOk();
    $this->get("/admin/films/{$film->id}/categories/create")->assertOk()->assertSee($category->name);
    $this->post("/admin/films/{$film->id}/categories", ['category_id' => $category->id])->assertRedirect("/admin/films/{$film->id}/categories");
    $this->assertDatabaseHas('category_films', ['film_id' => $film->id, 'category_id' => $category->id]);
    $this->get("/admin/films/{$film->id}/categories")->assertOk()->assertSee($category->name);
    $this->post("/admin/films/{$film->id}/categories", ['category_id' => $category->id])->assertSessionHasErrors('category_id');
    $this->delete("/admin/films/{$film->id}/categories/{$category->id}")->assertRedirect("/admin/films/{$film->id}/categories");
    $this->assertDatabaseMissing('category_films', ['film_id' => $film->id, 'category_id' => $category->id]);
    $this->assertNotSoftDeleted($category);
});

test('genre assignments reject deleted genres and unrelated nested resources', function () {
    $film = Film::factory()->create();
    $other = Film::factory()->create();
    $category = Category::factory()->create();
    $other->categories()->attach($category);
    $this->delete("/admin/films/{$film->id}/categories/{$category->id}")->assertNotFound();
    $this->assertDatabaseHas('category_films', ['film_id' => $other->id, 'category_id' => $category->id]);
    $category->delete();
    $this->post("/admin/films/{$film->id}/categories", ['category_id' => $category->id])->assertSessionHasErrors('category_id');
    $this->post("/admin/films/{$film->id}/categories", ['category_id' => 9999])->assertSessionHasErrors('category_id');
});
