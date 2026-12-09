<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;

class PublicReviewResource extends ApiResource
{
    public function toArray(Request $request): array
    {
        return ['id' => $this->id,
            'user' => ['id' => $this->user_id, 'fio' => $this->user?->fio ?? 'Удалённый пользователь'],
            'message' => $this->message, 'created_at' => $this->timestamp()];
    }
}
