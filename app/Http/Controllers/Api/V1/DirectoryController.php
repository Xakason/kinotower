<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Category;
use App\Models\Country;
use App\Models\Gender;

class DirectoryController extends ApiController
{
    public function categories()
    {
        return response()->json(['categories' => Category::with('parent')->withCount('films')->orderBy('id')->get()->map(
            fn ($category) => ['id' => $category->id, 'name' => $category->name,
                'parentCategory' => $category->parent ? ['id' => $category->parent->id, 'name' => $category->parent->name] : null,
                'filmCount' => $category->films_count]
        )]);
    }

    public function countries()
    {
        return response()->json(['countries' => Country::withCount('films')->orderBy('id')->get()->map(
            fn ($country) => ['id' => $country->id, 'name' => $country->name, 'filmCount' => $country->films_count]
        )]);
    }

    public function genders()
    {
        return response()->json(['genders' => Gender::orderBy('id')->get(['id', 'name'])]);
    }
}
