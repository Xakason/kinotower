<?php

use App\Models\Admin;
use App\Models\Category;
use App\Models\Country;
use App\Models\Film;

beforeEach(function () {
    $this->actingAs(Admin::factory()->create(), 'admin');
});

test('countries have working list create and edit forms', function () {
    $country = Country::factory()->create();
    $this->get('/admin/countries')->assertOk()->assertSee($country->name);
    $this->get('/admin/countries/create')->assertOk()->assertSee('Название страны');
    $this->get("/admin/countries/{$country->id}/edit")->assertOk()->assertSee($country->name);
});

test('admin can create update and delete an unused country', function () {
    $this->post('/admin/countries', ['name' => 'Тестовая страна'])->assertRedirect('/admin/countries');
    $country = Country::where('name', 'Тестовая страна')->firstOrFail();
    $this->put("/admin/countries/{$country->id}", ['name' => 'Новая страна'])->assertRedirect('/admin/countries');
    $this->assertDatabaseHas('countries', ['id' => $country->id, 'name' => 'Новая страна']);
    $this->delete("/admin/countries/{$country->id}")->assertRedirect('/admin/countries');
    $this->assertDatabaseMissing('countries', ['id' => $country->id]);
});

test('country validation rejects empty oversized and duplicate names', function () {
    $country = Country::factory()->create();
    foreach (['', str_repeat('x', 51), $country->name] as $name) {
        $this->post('/admin/countries', compact('name'))->assertSessionHasErrors('name');
    }
    $this->put("/admin/countries/{$country->id}", ['name' => $country->name])->assertSessionHasNoErrors();
    expect(Country::count())->toBe(1);
});

test('a country used by a film cannot be deleted including soft deleted films', function () {
    $film = Film::factory()->create();
    $this->delete("/admin/countries/{$film->country_id}")->assertSessionHasErrors('country');
    $film->delete();
    $this->delete("/admin/countries/{$film->country_id}")->assertSessionHasErrors('country');
    $this->assertDatabaseHas('countries', ['id' => $film->country_id]);
});

test('genres have working list create and edit forms', function () {
    $category = Category::factory()->create();
    $this->get('/admin/categories')->assertOk()->assertSee($category->name);
    $this->get('/admin/categories/create')->assertOk()->assertSee('Родительский жанр');
    $this->get("/admin/categories/{$category->id}/edit")->assertOk()->assertSee($category->name);
});

test('admin can create update and soft delete a genre', function () {
    $parent = Category::factory()->create();
    $this->post('/admin/categories', ['name' => 'Новый жанр', 'parent_id' => $parent->id])->assertRedirect('/admin/categories');
    $category = Category::where('name', 'Новый жанр')->firstOrFail();
    $this->put("/admin/categories/{$category->id}", ['name' => 'Изменённый жанр', 'parent_id' => null])->assertRedirect('/admin/categories');
    $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Изменённый жанр', 'parent_id' => null]);
    $this->delete("/admin/categories/{$category->id}")->assertRedirect('/admin/categories');
    $this->assertSoftDeleted($category);
    $this->post('/admin/categories', ['name' => 'Изменённый жанр'])->assertSessionHasErrors('name');
});

test('genre hierarchy rejects self links descendant cycles and deletion of a parent', function () {
    $parent = Category::factory()->create();
    $child = Category::factory()->create(['parent_id' => $parent->id]);
    $grandchild = Category::factory()->create(['parent_id' => $child->id]);
    foreach ([$parent, $child, $grandchild] as $invalidParent) {
        $this->put("/admin/categories/{$parent->id}", ['name' => $parent->name, 'parent_id' => $invalidParent->id])->assertSessionHasErrors('parent_id');
    }
    $this->delete("/admin/categories/{$parent->id}")->assertSessionHasErrors('category');
    expect($parent->fresh()->parent_id)->toBeNull();
    $this->assertNotSoftDeleted($parent);
});

test('genres reject duplicate names and nonexistent or deleted parents', function () {
    $category = Category::factory()->create();
    $this->post('/admin/categories', ['name' => $category->name])->assertSessionHasErrors('name');
    $this->post('/admin/categories', ['name' => str_repeat('x', 151)])->assertSessionHasErrors('name');
    $this->post('/admin/categories', ['name' => 'Новый жанр', 'parent_id' => 9999])->assertSessionHasErrors('parent_id');
    $category->delete();
    $this->post('/admin/categories', ['name' => 'Новый жанр', 'parent_id' => $category->id])->assertSessionHasErrors('parent_id');
});
