<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Validation\Rule;

class StoreReviewRequest extends OwnedUserRequest
{
    public function rules(): array
    {
        return ['film_id' => ['required', 'integer', Rule::exists('films', 'id')->whereNull('deleted_at')],
            'message' => ['required', 'string', 'min:4', 'max:1024']];
    }
}
