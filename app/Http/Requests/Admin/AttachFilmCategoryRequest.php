<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class AttachFilmCategoryRequest extends AdminRequest
{
    public function rules(): array
    {
        return ['category_id' => ['required', 'integer',
            Rule::exists('categories', 'id')->whereNull('deleted_at'),
            Rule::unique('category_films', 'category_id')->where('film_id', $this->route('film')->id),
        ]];
    }

    public function messages(): array
    {
        return ['category_id.unique' => 'Этот жанр уже назначен фильму.'];
    }
}
