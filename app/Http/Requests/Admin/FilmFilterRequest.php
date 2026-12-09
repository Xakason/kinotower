<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class FilmFilterRequest extends AdminRequest
{
    public function rules(): array
    {
        return ['country_id' => ['nullable', 'integer', Rule::exists('countries', 'id')],
            'category_id' => ['nullable', 'integer', Rule::exists('categories', 'id')->whereNull('deleted_at')]];
    }
}
