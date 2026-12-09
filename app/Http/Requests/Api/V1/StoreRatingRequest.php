<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Validation\Rule;

class StoreRatingRequest extends OwnedUserRequest
{
    public function rules(): array
    {
        return ['film_id' => ['required', 'integer', Rule::exists('films', 'id')->whereNull('deleted_at')],
            'ball' => ['required', 'integer', 'between:1,5']];
    }
}
