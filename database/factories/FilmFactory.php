<?php

namespace Database\Factories;

use App\Models\Country;
use Illuminate\Database\Eloquent\Factories\Factory;

class FilmFactory extends Factory
{
    public function definition(): array
    {
        return ['name' => fake()->sentence(3), 'country_id' => Country::factory(), 'duration' => 120,
            'year_of_issue' => 2026, 'age' => 12, 'link_video' => 'https://example.com/movie.mp4'];
    }
}
