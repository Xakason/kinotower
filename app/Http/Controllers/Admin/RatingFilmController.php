<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FilmActivityFilterRequest;
use App\Models\Film;
use App\Models\Rating;

class RatingFilmController extends Controller
{
    public function index(FilmActivityFilterRequest $request)
    {
        $data = $request->validated();
        $ratings = Rating::with(['film' => fn ($query) => $query->withTrashed(), 'user' => fn ($query) => $query->withTrashed()])
            ->when($data['film_id'] ?? null, fn ($query, $id) => $query->where('film_id', $id))
            ->latest()->orderByDesc('id')->paginate(15)->withQueryString();

        return view('admin.ratings.index', ['ratings' => $ratings, 'films' => Film::withTrashed()->orderBy('name')->get()]);
    }

    public function destroy(Rating $rating)
    {
        $filmId = $rating->film_id;
        $rating->delete();

        return redirect()->route('admin.ratings.index', ['film_id' => $filmId])->with('success', 'Оценка удалена.');
    }
}
