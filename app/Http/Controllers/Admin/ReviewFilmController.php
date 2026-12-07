<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReviewFilmController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate(['film_id' => ['nullable', 'integer', Rule::exists('films', 'id')]]);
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
