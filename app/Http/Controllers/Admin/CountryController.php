<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CountryController extends Controller
{
    public function index()
    {
        return view('admin.countries.index', ['countries' => Country::withCount('films')->orderBy('name')->paginate(15)]);
    }

    public function create()
    {
        return view('admin.countries.form', ['country' => new Country]);
    }

    public function store(Request $request)
    {
        Country::create($this->validated($request));

        return redirect()->route('admin.countries.index')->with('success', 'Страна добавлена.');
    }

    public function edit(Country $country)
    {
        return view('admin.countries.form', compact('country'));
    }

    public function update(Request $request, Country $country)
    {
        $country->update($this->validated($request, $country));

        return redirect()->route('admin.countries.index')->with('success', 'Страна обновлена.');
    }

    public function destroy(Country $country)
    {
        if ($country->films()->withTrashed()->exists()) {
            throw ValidationException::withMessages(['country' => 'Нельзя удалить страну: с ней связаны фильмы, в том числе удалённые. Сначала измените страну этих фильмов.']);
        }
        $country->delete();

        return redirect()->route('admin.countries.index')->with('success', 'Страна удалена.');
    }

    private function validated(Request $request, ?Country $country = null): array
    {
        return $request->validate(['name' => ['required', 'string', 'max:50', Rule::unique('countries')->ignore($country)]]);
    }
}
