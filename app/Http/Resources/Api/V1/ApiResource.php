<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Resources\Json\JsonResource;

abstract class ApiResource extends JsonResource
{
    public static $wrap = null;

    protected function timestamp(): ?string
    {
        return $this->created_at?->copy()->utc()->format('Y-m-d\TH:i:s.v\Z');
    }
}
