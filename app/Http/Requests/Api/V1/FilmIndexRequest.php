<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FilmIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'page' => ['sometimes', 'integer', 'min:1', 'max:2147483647'],
            'size' => ['sometimes', 'integer', 'min:1', 'max:2147483647'],
            'sortBy' => ['sometimes', Rule::in(['name', 'year', 'rating'])],
            'sortDir' => ['sometimes', Rule::in(['asc', 'desc'])],
            'category' => ['sometimes', 'integer', 'min:0'],
            'country' => ['sometimes', 'integer', 'min:0'],
            'search' => ['nullable', 'string', 'max:150'],
        ];
    }
}
