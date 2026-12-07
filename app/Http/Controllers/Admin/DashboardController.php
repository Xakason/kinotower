<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Review;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => ['Фильмы' => Film::count(), 'Категории' => Category::count(), 'Пользователи' => User::count(), 'На модерации' => Review::where('is_approved', false)->count()],
            'films' => Film::with(['country', 'categories'])->latest()->limit(8)->get(),
            'categories' => Category::withCount('films')->orderBy('name')->get(),
            'countries' => Country::withCount('films')->orderBy('name')->get(),
        ]);
    }
}
