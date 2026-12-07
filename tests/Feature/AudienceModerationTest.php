<?php

use App\Models\Admin;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;

beforeEach(function () {
    $this->actingAs(Admin::factory()->create(), 'admin');
});

test('users can be soft deleted viewed in the deleted list and restored', function () {
    $user = User::factory()->create();
    $this->get('/admin/users')->assertOk()->assertSee($user->email);
    $this->delete("/admin/users/{$user->id}")->assertRedirect('/admin/users');
    $this->assertSoftDeleted($user);
    $this->get('/admin/users')->assertOk()->assertDontSee($user->email);
    $this->get('/admin/users?status=deleted')->assertOk()->assertSee($user->email)->assertSee('Восстановить');
    $this->get('/admin/users?status=all')->assertOk()->assertSee($user->email);
    $this->patch("/admin/users/{$user->id}/restore")->assertRedirect('/admin/users?status=deleted');
    $this->assertNotSoftDeleted($user);
    $this->get('/admin/users')->assertOk()->assertSee($user->email);
    $this->patch("/admin/users/{$user->id}/restore")->assertNotFound();
    $this->get('/admin/users?status=invalid')->assertSessionHasErrors('status');
});

test('reviews can be filtered approved and soft deleted', function () {
    $review = Review::factory()->create(['message' => 'Отзыв нужного фильма']);
    $other = Review::factory()->create(['message' => 'Отзыв другого фильма']);
    $this->get('/admin/reviews')->assertOk()->assertSee($review->message)->assertSee($other->message);
    $this->get('/admin/reviews?film_id='.$review->film_id)->assertOk()->assertSee($review->message)->assertDontSee($other->message);
    $this->patch("/admin/reviews/{$review->id}/approved")->assertRedirect('/admin/reviews?film_id='.$review->film_id);
    expect($review->fresh()->is_approved)->toBeTrue();
    $this->get('/admin/reviews?film_id='.$review->film_id)->assertSee('Одобрен');
    $this->delete("/admin/reviews/{$review->id}")->assertRedirect('/admin/reviews?film_id='.$review->film_id);
    $this->assertSoftDeleted($review);
    $this->get('/admin/reviews')->assertDontSee($review->message);
});

test('moderation keeps deleted film and user context and escapes review text', function () {
    $review = Review::factory()->create(['message' => '<script>alert("unsafe")</script>']);
    $rating = Rating::factory()->create(['film_id' => $review->film_id, 'user_id' => $review->user_id]);
    $review->film->delete();
    $review->user->delete();
    $this->get('/admin/reviews?film_id='.$review->film_id)->assertOk()->assertSee($review->film->name)
        ->assertSee($review->user->name)->assertSee($review->message)->assertDontSee($review->message, false)->assertSee('(удалён)');
    $this->get('/admin/ratings?film_id='.$rating->film_id)->assertOk()->assertSee($review->film->name)
        ->assertSee($review->user->name)->assertSee('(удалён)');
    $this->patch("/admin/reviews/{$review->id}/approved")->assertSessionHasNoErrors();
    expect($review->fresh()->is_approved)->toBeTrue();
});

test('ratings can be listed filtered and deleted without affecting other activity', function () {
    $rating = Rating::factory()->create(['ball' => 8]);
    $other = Rating::factory()->create();
    $this->get('/admin/ratings')->assertOk()->assertSee($rating->film->name)->assertSee($other->film->name);
    $this->get('/admin/ratings?film_id='.$rating->film_id)->assertOk()
        ->assertViewHas('ratings', fn ($ratings) => $ratings->total() === 1 && $ratings->first()->is($rating));
    $this->delete("/admin/ratings/{$rating->id}")->assertRedirect('/admin/ratings?film_id='.$rating->film_id);
    $this->assertDatabaseMissing('ratings', ['id' => $rating->id]);
    $this->assertDatabaseHas('ratings', ['id' => $other->id]);
    $this->assertNotSoftDeleted($rating->film);
});

test('moderation filters reject nonexistent films', function () {
    $this->get('/admin/reviews?film_id=99999')->assertSessionHasErrors('film_id');
    $this->get('/admin/ratings?film_id=99999')->assertSessionHasErrors('film_id');
});
