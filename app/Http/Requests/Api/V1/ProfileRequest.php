<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $unique = Rule::unique('users', 'email');
        if ($this->isMethod('PUT')) {
            $unique->ignore($this->user()?->id);
        }
        $rules = [
            'fio' => ['required', 'string', 'min:2', 'max:150'],
            'email' => ['required', 'string', 'email', 'min:4', 'max:50', $unique],
            'birthday' => ['required', 'date_format:Y-m-d'],
            'gender_id' => ['required', 'integer', Rule::exists('genders', 'id')],
        ];
        if ($this->isMethod('POST')) {
            $rules['password'] = ['required', 'string', 'min:6', 'max:65536'];
        }

        return $rules;
    }
}
