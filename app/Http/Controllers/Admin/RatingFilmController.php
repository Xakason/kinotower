<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RatingFilmController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate(['film_id' => ['nullable', 'integer', Rule::exists('films', 'id')]]);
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
