<?php

use App\Models\Admin;
use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Gender;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Artisan;

test('seeders can be repeated without duplicating data or resetting the admin password', function () {
    config(['admin.password' => 'initial-password']);
    $this->seed(DatabaseSeeder::class);
    $hash = Admin::first()->password;
    config(['admin.password' => 'different-password']);
    $this->seed(DatabaseSeeder::class);
    expect(Gender::count())->toBe(2)->and(Country::count())->toBe(6)->and(Category::count())->toBe(6)
        ->and(Admin::count())->toBe(1)->and(Admin::first()->password)->toBe($hash);
});

test('catalog relationships and soft deletion work', function () {
    $country = Country::factory()->create();
    $gender = Gender::factory()->create();
    $user = User::factory()->create(['gender_id' => $gender->id]);
    $parent = Category::factory()->create();
    $category = Category::factory()->create(['parent_id' => $parent->id]);
    $film = Film::create(['name' => 'Тестовый фильм', 'country_id' => $country->id, 'duration' => 110,
        'year_of_issue' => 2026, 'age' => 12, 'link_video' => 'https://example.com/movie.mp4']);
    $film->categories()->attach($category);
    $review = Review::create(['film_id' => $film->id, 'user_id' => $user->id, 'message' => 'Хороший фильм']);
    Rating::create(['film_id' => $film->id, 'user_id' => $user->id, 'ball' => 8]);
    expect($film->country->is($country))->toBeTrue()
        ->and($country->films->first()->is($film))->toBeTrue()
        ->and($category->parent->is($parent))->toBeTrue()
        ->and($parent->children->first()->is($category))->toBeTrue()
        ->and($category->films->first()->is($film))->toBeTrue()
        ->and($user->gender->is($gender))->toBeTrue()
        ->and($user->reviews->first()->is($review))->toBeTrue()
        ->and($film->ratings->first()->ball)->toBe(8)
        ->and($review->is_approved)->toBeFalse();
    $this->actingAs(Admin::factory()->create(), 'admin')->get('/admin')->assertOk()->assertSee('Тестовый фильм');
    foreach ([$film, $category, $review, $user] as $model) {
        $model->delete();
        $this->assertSoftDeleted($model);
        expect($model::find($model->id))->toBeNull();
        $model->restore();
        expect($model::find($model->id))->not->toBeNull();
    }
});

test('all migrations roll back and run again', function () {
    Artisan::call('migrate:reset', ['--force' => true]);
    Artisan::call('migrate', ['--force' => true]);
    expect(\Illuminate\Support\Facades\Schema::hasTable('admins'))->toBeTrue();
});
