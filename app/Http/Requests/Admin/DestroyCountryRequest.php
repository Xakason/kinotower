<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Validator;

class DestroyCountryRequest extends AdminRequest
{
    public function rules(): array
    {
        return [];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            if ($this->route('country')->films()->withTrashed()->exists()) {
                $validator->errors()->add('country', 'Нельзя удалить страну: с ней связаны фильмы, в том числе удалённые. Сначала измените страну этих фильмов.');
            }
        }];
    }
}
