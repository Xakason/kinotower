<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class UserFilterRequest extends AdminRequest
{
    public function rules(): array
    {
        return ['status' => ['nullable', Rule::in(['active', 'deleted', 'all'])]];
    }
}
