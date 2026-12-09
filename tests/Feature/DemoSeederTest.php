<?php

use App\Models\Film;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Support\Facades\Hash;

test('demo fixtures populate linked users films reviews and valid ratings', function () {
    $this->seed(DemoSeeder::class);
    expect(Film::count())->toBe(18)->and(Film::withTrashed()->count())->toBe(20)
        ->and(User::count())->toBe(5)->and(User::withTrashed()->count())->toBe(6)
        ->and(Review::count())->toBe(20)->and(Review::withTrashed()->count())->toBe(24)
        ->and(Review::where('is_approved', true)->count())->toBe(13)
        ->and(Rating::count())->toBe(25)
        ->and(Rating::whereNotBetween('ball', [1, 5])->count())->toBe(0);
    $viewer = User::where('email', 'viewer1@demo.kinotower.test')->firstOrFail();
    expect(Hash::check('DemoPass123!', $viewer->password))->toBeTrue()->and($viewer->ratings()->count())->toBe(0);
    foreach (Film::all() as $film) {
        expect($film->country)->not->toBeNull()->and($film->categories)->not->toBeEmpty();
    }
    $this->getJson('/api/v1/films?page=2')->assertOk()->assertJsonPath('size', 8)->assertJsonPath('total', 18);
    $this->postJson('/api/v1/auth/signin', ['email' => $viewer->email, 'password' => 'DemoPass123!'])
        ->assertOk()->assertJsonPath('fio', $viewer->fio);
});

test('demo seed is repeatable without resetting passwords moderation or soft deletes', function () {
    $this->seed(DemoSeeder::class);
    $viewer = User::where('email', 'viewer1@demo.kinotower.test')->firstOrFail();
    $viewer->update(['fio' => 'Changed Viewer', 'password' => 'ChangedPass123!']);
    $review = Review::where('is_approved', false)->firstOrFail();
    $review->update(['is_approved' => true]);
    $film = Film::firstOrFail();
    $film->delete();
    $this->seed(DemoSeeder::class);
    expect(Film::withTrashed()->count())->toBe(20)->and(User::withTrashed()->count())->toBe(6)
        ->and(Review::withTrashed()->count())->toBe(24)->and(Rating::count())->toBe(25)
        ->and($viewer->fresh()->fio)->toBe('Changed Viewer')
        ->and(Hash::check('ChangedPass123!', $viewer->fresh()->password))->toBeTrue()
        ->and($review->fresh()->is_approved)->toBeTrue();
    $this->assertSoftDeleted($film);
});

test('demo data cannot be seeded in production', function () {
    $this->app->instance('env', 'production');
    expect(fn () => $this->seed(DemoSeeder::class))->toThrow(LogicException::class);
    expect(User::count())->toBe(0)->and(Film::count())->toBe(0);
});
