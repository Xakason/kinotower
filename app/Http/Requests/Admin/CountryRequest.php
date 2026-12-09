<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class CountryRequest extends AdminRequest
{
    public function rules(): array
    {
        return ['name' => ['required', 'string', 'max:50', Rule::unique('countries')->ignore($this->route('country'))]];
    }
}
