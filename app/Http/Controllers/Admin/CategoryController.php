<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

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

    public function store(Request $request)
    {
        Category::create($this->validated($request));

        return redirect()->route('admin.categories.index')->with('success', 'Жанр добавлен.');
    }

    public function edit(Category $category)
    {
        return $this->form($category);
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->validated($request, $category));

        return redirect()->route('admin.categories.index')->with('success', 'Жанр обновлён.');
    }

    public function destroy(Category $category)
    {
        if ($category->children()->exists()) {
            throw ValidationException::withMessages(['category' => 'Сначала перенесите или удалите дочерние жанры.']);
        }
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

    private function validated(Request $request, ?Category $category = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150', Rule::unique('categories')->ignore($category)],
            'parent_id' => ['nullable', 'integer', Rule::exists('categories', 'id')->whereNull('deleted_at')],
        ], ['name.unique' => 'Такой жанр уже существует или был удалён. Выберите другое название.']);
        $parent = $data['parent_id'] ?? null;
        $seen = [];
        while ($parent) {
            if (($category && (int) $parent === $category->id) || isset($seen[$parent])) {
                throw ValidationException::withMessages(['parent_id' => 'Жанр нельзя вложить в себя или в свой дочерний жанр.']);
            }
            $seen[$parent] = true;
            $parent = Category::find($parent)?->parent_id;
        }

        return $data;
    }
}
