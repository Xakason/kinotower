<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;

class FilmResource extends ApiResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id, 'name' => $this->name, 'duration' => (int) $this->duration,
            'year_of_issue' => (int) $this->year_of_issue, 'age' => (int) $this->age,
            'link_img' => $this->link_img, 'link_kinopoisk' => $this->link_kinopoisk, 'link_video' => $this->link_video,
            'created_at' => $this->timestamp(),
            'country' => ['id' => $this->country->id, 'name' => $this->country->name],
            'categories' => $this->categories->map(fn ($category) => ['id' => $category->id, 'name' => $category->name])->values()->all(),
            'ratingAvg' => $this->ratings_avg_ball === null ? null : (float) $this->ratings_avg_ball,
            'reviewCount' => (int) $this->reviews_count,
        ];
    }
}
