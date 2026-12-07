<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryFilmController extends Controller
{
    public function index(Film $film)
    {
        return view('admin.film-categories.index', ['film' => $film, 'categories' => $film->categories()->orderBy('name')->paginate(15)]);
    }

    public function create(Film $film)
    {
        return view('admin.film-categories.create', [
            'film' => $film,
            'categories' => Category::whereDoesntHave('films', fn ($query) => $query->whereKey($film->id))->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, Film $film)
    {
        $data = $request->validate(['category_id' => [
            'required', 'integer', Rule::exists('categories', 'id')->whereNull('deleted_at'),
            Rule::unique('category_films', 'category_id')->where('film_id', $film->id),
        ]], ['category_id.unique' => 'Этот жанр уже назначен фильму.']);
        $film->categories()->syncWithoutDetaching([$data['category_id']]);

        return redirect()->route('admin.films.categories.index', $film)->with('success', 'Жанр назначен фильму.');
    }

    public function destroy(Film $film, Category $category)
    {
        abort_unless($film->categories()->whereKey($category->id)->exists(), 404);
        $film->categories()->detach($category);

        return redirect()->route('admin.films.categories.index', $film)->with('success', 'Жанр убран у фильма.');
    }
}
