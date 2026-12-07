<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Драма', 'Комедия', 'Фантастика', 'Приключения', 'Документальный', 'Анимация'] as $name) {
            Category::withTrashed()->firstOrCreate(['name' => $name]);
        }
    }
}
