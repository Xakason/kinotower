<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Validator;

class DestroyCategoryRequest extends AdminRequest
{
    public function rules(): array
    {
        return [];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            if ($this->route('category')->children()->exists()) {
                $validator->errors()->add('category', 'Сначала перенесите или удалите дочерние жанры.');
            }
        }];
    }
}
