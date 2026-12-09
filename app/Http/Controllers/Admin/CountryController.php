<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CountryRequest;
use App\Http\Requests\Admin\DestroyCountryRequest;
use App\Models\Country;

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

    public function store(CountryRequest $request)
    {
        Country::create($request->validated());

        return redirect()->route('admin.countries.index')->with('success', 'Страна добавлена.');
    }

    public function edit(Country $country)
    {
        return view('admin.countries.form', compact('country'));
    }

    public function update(CountryRequest $request, Country $country)
    {
        $country->update($request->validated());

        return redirect()->route('admin.countries.index')->with('success', 'Страна обновлена.');
    }

    public function destroy(DestroyCountryRequest $request, Country $country)
    {
        $country->delete();

        return redirect()->route('admin.countries.index')->with('success', 'Страна удалена.');
    }
}
