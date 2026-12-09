<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FilmActivityFilterRequest;
use App\Models\Film;
use App\Models\Review;

class ReviewFilmController extends Controller
{
    public function index(FilmActivityFilterRequest $request)
    {
        $data = $request->validated();
        $filmId = $data['film_id'] ?? null;
        $reviews = Review::with(['film' => fn ($query) => $query->withTrashed(), 'user' => fn ($query) => $query->withTrashed()])
            ->when($filmId, fn ($query) => $query->where('film_id', $filmId))
            ->latest()->orderByDesc('id')->paginate(15)->withQueryString();

        return view('admin.reviews.index', [
            'reviews' => $reviews, 'films' => Film::withTrashed()->orderBy('name')->get(),
        ]);
    }

    public function approved(Review $review)
    {
        $review->update(['is_approved' => true]);

        return redirect()->route('admin.reviews.index', ['film_id' => $review->film_id])->with('success', 'Отзыв одобрен.');
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return redirect()->route('admin.reviews.index', ['film_id' => $review->film_id])->with('success', 'Отзыв удалён.');
    }
}
