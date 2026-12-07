<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FilmRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('admin') !== null;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'country_id' => ['required', 'integer', Rule::exists('countries', 'id')],
            'duration' => ['required', 'integer', 'min:1', 'max:65535'],
            'year_of_issue' => ['required', 'integer', 'min:1901', 'max:2155'],
            'age' => ['required', 'integer', Rule::in([0, 6, 12, 16, 18])],
            'link_img' => ['nullable', 'url:http,https', 'max:255'],
            'link_kinopoisk' => ['nullable', 'url:http,https', 'max:255'],
            'link_video' => ['required', 'url:http,https', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'название', 'country_id' => 'страна', 'duration' => 'длительность',
            'year_of_issue' => 'год выпуска', 'age' => 'возрастной рейтинг',
            'link_img' => 'ссылка на постер', 'link_kinopoisk' => 'ссылка на Кинопоиск', 'link_video' => 'ссылка на видео'];
    }
}
