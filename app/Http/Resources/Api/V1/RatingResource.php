<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;

class RatingResource extends ApiResource
{
    public function toArray(Request $request): array
    {
        return ['id' => $this->id, 'film' => ['id' => $this->film->id, 'name' => $this->film->name],
            'score' => (int) $this->ball, 'created_at' => $this->timestamp()];
    }
}
