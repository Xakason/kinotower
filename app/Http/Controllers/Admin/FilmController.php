<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FilmRequest;
use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FilmController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'country_id' => ['nullable', 'integer', Rule::exists('countries', 'id')],
            'category_id' => ['nullable', 'integer', Rule::exists('categories', 'id')->whereNull('deleted_at')],
        ]);
        $films = Film::with(['country', 'categories'])
            ->when($filters['country_id'] ?? null, fn ($query, $id) => $query->where('country_id', $id))
            ->when($filters['category_id'] ?? null, fn ($query, $id) => $query->whereHas('categories', fn ($genres) => $genres->whereKey($id)))
            ->latest()->orderByDesc('id')->paginate(15)->withQueryString();

        return view('admin.films.index', [
            'films' => $films, 'countries' => Country::orderBy('name')->get(), 'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return $this->form(new Film);
    }

    public function store(FilmRequest $request)
    {
        $film = Film::create($request->validated());

        return redirect()->route('admin.films.show', $film)->with('success', 'Фильм добавлен. Теперь можно назначить жанры.');
    }

    public function show(Film $film)
    {
        $film->load(['country', 'categories'])->loadCount(['reviews', 'ratings'])->loadAvg('ratings', 'ball');

        return view('admin.films.show', compact('film'));
    }

    public function edit(Film $film)
    {
        return $this->form($film);
    }

    public function update(FilmRequest $request, Film $film)
    {
        $film->update($request->validated());

        return redirect()->route('admin.films.show', $film)->with('success', 'Фильм обновлён.');
    }

    public function destroy(Film $film)
    {
        $film->delete();

        return redirect()->route('admin.films.index')->with('success', 'Фильм удалён.');
    }

    private function form(Film $film)
    {
        return view('admin.films.form', ['film' => $film, 'countries' => Country::orderBy('name')->get()]);
    }
}
