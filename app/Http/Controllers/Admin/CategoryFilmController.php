<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AttachFilmCategoryRequest;
use App\Models\Category;
use App\Models\Film;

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

    public function store(AttachFilmCategoryRequest $request, Film $film)
    {
        $data = $request->validated();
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
