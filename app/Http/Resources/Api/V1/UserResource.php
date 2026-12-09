<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;

class UserResource extends ApiResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id, 'fio' => $this->fio, 'email' => $this->email,
            'birthday' => $this->birthday?->format('Y-m-d'),
            'gender' => $this->gender ? ['id' => $this->gender->id, 'name' => $this->gender->name] : null,
            'reviewCount' => (int) $this->reviews_count, 'ratingCount' => (int) $this->ratings_count,
        ];
    }
}
