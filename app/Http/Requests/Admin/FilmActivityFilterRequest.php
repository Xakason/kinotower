<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class FilmActivityFilterRequest extends AdminRequest
{
    public function rules(): array
    {
        return ['film_id' => ['nullable', 'integer', Rule::exists('films', 'id')]];
    }
}
