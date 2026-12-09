<?php

namespace App\Http\Requests\Admin;

use App\Models\Category;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class CategoryRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150', Rule::unique('categories')->ignore($this->route('category'))],
            'parent_id' => ['nullable', 'integer', Rule::exists('categories', 'id')->whereNull('deleted_at')],
        ];
    }

    public function messages(): array
    {
        return ['name.unique' => 'Такой жанр уже существует или был удалён. Выберите другое название.'];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->has('parent_id')) {
                return;
            }
            $category = $this->route('category');
            $parent = $this->input('parent_id');
            $seen = [];
            while ($parent) {
                if (($category && (int) $parent === $category->id) || isset($seen[$parent])) {
                    $validator->errors()->add('parent_id', 'Жанр нельзя вложить в себя или в свой дочерний жанр.');

                    return;
                }
                $seen[$parent] = true;
                $parent = Category::find($parent)?->parent_id;
            }
        }];
    }
}
