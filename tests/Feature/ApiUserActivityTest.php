<?php

use App\Models\Film;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;

beforeEach(function () {
    $this->viewer = User::factory()->create();
    $this->withToken($this->viewer->createToken('test')->plainTextToken);
});

test('users create pending reviews without assigning another user or approving themselves', function () {
    $film = Film::factory()->create();
    $other = User::factory()->create();
    $response = $this->postJson("/api/v1/users/{$this->viewer->id}/reviews", [
        'film_id' => $film->id, 'message' => 'Very Good!', 'user_id' => $other->id, 'is_approved' => true,
    ])->assertCreated()->assertJsonPath('is_approved', 0)->assertJsonPath('film.id', $film->id)->assertJsonPath('message', 'Very Good!');
    $review = Review::findOrFail($response->json('id'));
    expect($review->user_id)->toBe($this->viewer->id);
    $this->getJson("/api/v1/users/{$this->viewer->id}/reviews")->assertJsonCount(1, 'reviews')->assertJsonPath('reviews.0.is_approved', 0);
    $this->getJson("/api/v1/films/{$film->id}/reviews")->assertExactJson(['reviews' => []]);
    $this->deleteJson("/api/v1/users/{$this->viewer->id}/reviews/{$review->id}")->assertNoContent()->assertContent('');
    $this->assertSoftDeleted($review);
    $this->deleteJson("/api/v1/users/{$this->viewer->id}/reviews/{$review->id}")->assertNotFound()->assertExactJson(['message' => 'Review not found']);
});

test('reviews validate film existence and message length', function () {
    $film = Film::factory()->create();
    foreach (['abc', str_repeat('x', 1025)] as $message) {
        $this->postJson("/api/v1/users/{$this->viewer->id}/reviews", ['film_id' => $film->id, 'message' => $message])->assertJsonValidationErrors('message');
    }
    $film->delete();
    $this->postJson("/api/v1/users/{$this->viewer->id}/reviews", ['film_id' => $film->id, 'message' => 'Valid message'])->assertJsonValidationErrors('film_id');
});

test('rating creation listing duplicate error and deletion match the PDF', function () {
    $film = Film::factory()->create();
    $response = $this->postJson("/api/v1/users/{$this->viewer->id}/ratings", ['film_id' => $film->id, 'ball' => 5])
        ->assertCreated()->assertJsonPath('score', 5)->assertJsonPath('film.id', $film->id)->assertJsonMissingPath('ball');
    $this->getJson("/api/v1/users/{$this->viewer->id}/ratings")->assertJsonPath('ratings.0.score', 5)->assertJsonCount(1, 'ratings');
    $this->postJson("/api/v1/users/{$this->viewer->id}/ratings", ['film_id' => $film->id, 'ball' => 4])->assertUnauthorized()
        ->assertExactJson(['status' => 'invalid', 'message' => 'Score exist']);
    $id = $response->json('id');
    $this->deleteJson("/api/v1/users/{$this->viewer->id}/ratings/{$id}")->assertNoContent()->assertContent('');
    $this->assertDatabaseMissing('ratings', ['id' => $id]);
    $this->deleteJson("/api/v1/users/{$this->viewer->id}/ratings/{$id}")->assertNotFound()->assertExactJson(['message' => 'Rating not found']);
    $this->postJson("/api/v1/users/{$this->viewer->id}/ratings", ['film_id' => $film->id, 'ball' => 3])->assertCreated();
});

test('ratings validate range type and a live film', function () {
    $film = Film::factory()->create();
    foreach ([0, 6, 2.5, 'wrong'] as $ball) {
        $this->postJson("/api/v1/users/{$this->viewer->id}/ratings", ['film_id' => $film->id, 'ball' => $ball])->assertJsonValidationErrors('ball');
    }
    $film->delete();
    $this->postJson("/api/v1/users/{$this->viewer->id}/ratings", ['film_id' => $film->id, 'ball' => 5])->assertJsonValidationErrors('film_id');
});

test('nested user routes enforce ownership and scope record ids', function () {
    $other = User::factory()->create();
    $review = Review::factory()->create(['user_id' => $other->id]);
    $rating = Rating::factory()->create(['user_id' => $other->id, 'ball' => 5]);
    $this->getJson("/api/v1/users/{$other->id}/reviews")->assertForbidden();
    $this->postJson("/api/v1/users/{$other->id}/reviews", ['film_id' => $review->film_id, 'message' => 'Valid message'])->assertForbidden();
    $this->getJson("/api/v1/users/{$other->id}/ratings")->assertForbidden();
    $this->postJson("/api/v1/users/{$other->id}/ratings", ['film_id' => $rating->film_id, 'ball' => 5])->assertForbidden();
    $this->deleteJson("/api/v1/users/{$other->id}/reviews/{$review->id}")->assertForbidden();
    $this->deleteJson("/api/v1/users/{$other->id}/ratings/{$rating->id}")->assertForbidden();
    $this->deleteJson("/api/v1/users/{$this->viewer->id}/reviews/{$review->id}")->assertNotFound()->assertExactJson(['message' => 'Review not found']);
    $this->deleteJson("/api/v1/users/{$this->viewer->id}/ratings/{$rating->id}")->assertNotFound()->assertExactJson(['message' => 'Rating not found']);
    $this->assertNotSoftDeleted($review);
    $this->assertDatabaseHas('ratings', ['id' => $rating->id]);
});

test('unknown user errors match the specification on all nested operations', function ($method, $suffix) {
    $url = '/api/v1/users/999999/'.$suffix;
    $this->{strtolower($method).'Json'}($url)->assertNotFound()->assertExactJson(['message' => 'User not found']);
})->with([['GET', 'reviews'], ['POST', 'reviews'], ['DELETE', 'reviews/1'], ['GET', 'ratings'], ['POST', 'ratings'], ['DELETE', 'ratings/1']]);

test('personal activity keeps film references after the film is soft deleted', function () {
    $film = Film::factory()->create();
    Review::factory()->create(['user_id' => $this->viewer->id, 'film_id' => $film->id]);
    Rating::factory()->create(['user_id' => $this->viewer->id, 'film_id' => $film->id, 'ball' => 5]);
    $film->delete();
    $this->getJson("/api/v1/users/{$this->viewer->id}/reviews")->assertOk()->assertJsonPath('reviews.0.film.id', $film->id);
    $this->getJson("/api/v1/users/{$this->viewer->id}/ratings")->assertOk()->assertJsonPath('ratings.0.film.id', $film->id);
});
