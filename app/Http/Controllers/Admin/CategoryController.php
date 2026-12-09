<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Http\Requests\Admin\DestroyCategoryRequest;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index', ['categories' => Category::with('parent')->withCount('films')->orderBy('name')->paginate(15)]);
    }

    public function create()
    {
        return $this->form(new Category);
    }

    public function store(CategoryRequest $request)
    {
        Category::create($request->validated());

        return redirect()->route('admin.categories.index')->with('success', 'Жанр добавлен.');
    }

    public function edit(Category $category)
    {
        return $this->form($category);
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $category->update($request->validated());

        return redirect()->route('admin.categories.index')->with('success', 'Жанр обновлён.');
    }

    public function destroy(DestroyCategoryRequest $request, Category $category)
    {
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Жанр удалён.');
    }

    private function form(Category $category)
    {
        return view('admin.categories.form', [
            'category' => $category,
            'parents' => Category::when($category->exists, fn ($query) => $query->whereKeyNot($category->id))->orderBy('name')->get(),
        ]);
    }
}
