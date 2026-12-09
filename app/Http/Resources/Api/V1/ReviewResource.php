<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;

class ReviewResource extends ApiResource
{
    public function toArray(Request $request): array
    {
        return ['id' => $this->id, 'film' => ['id' => $this->film->id, 'name' => $this->film->name],
            'message' => $this->message, 'is_approved' => (int) $this->is_approved, 'created_at' => $this->timestamp()];
    }
}
