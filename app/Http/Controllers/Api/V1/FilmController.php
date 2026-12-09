<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\Api\V1\FilmResource;
use App\Http\Resources\Api\V1\PublicReviewResource;
use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FilmController extends ApiController
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'page' => ['sometimes', 'integer', 'min:1', 'max:2147483647'],
            'size' => ['sometimes', 'integer', 'min:1', 'max:2147483647'],
            'sortBy' => ['sometimes', Rule::in(['name', 'year', 'rating'])],
            'sortDir' => ['sometimes', Rule::in(['asc', 'desc'])],
            'category' => ['sometimes', 'integer', 'min:0'],
            'country' => ['sometimes', 'integer', 'min:0'],
            'search' => ['nullable', 'string', 'max:150'],
        ]);
        $query = $this->catalogue()
            ->when($filters['category'] ?? 0, fn ($q, $id) => $q->whereHas('categories', fn ($categories) => $categories->whereKey($id)))
            ->when($filters['country'] ?? 0, fn ($q, $id) => $q->where('country_id', $id))
            ->when(isset($filters['search']), function ($q) use ($filters) {
                $search = $filters['search'];
                // Treat LIKE metacharacters as literal text, consistently on MySQL and SQLite.
                $literal = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search);
                $q->whereRaw("name LIKE ? ESCAPE '!'", ['%'.$literal.'%']);
            });
        $sort = ['name' => 'name', 'year' => 'year_of_issue', 'rating' => 'ratings_avg_ball'][$filters['sortBy'] ?? 'name'];
        $films = $query->orderBy($sort, $filters['sortDir'] ?? 'asc')->orderBy('id')
            ->paginate($filters['size'] ?? 10, ['*'], 'page', $filters['page'] ?? 1);

        return response()->json(['page' => $films->currentPage(), 'size' => $films->count(), 'total' => $films->total(),
            'films' => FilmResource::collection($films->getCollection())]);
    }

    public function show(string $id)
    {
        $film = $this->film($id);

        return new FilmResource($this->catalogue()->findOrFail($film->id));
    }

    public function reviews(string $id)
    {
        $film = $this->film($id);

        return response()->json(['reviews' => PublicReviewResource::collection(
            $film->reviews()->where('is_approved', true)->with('user')->orderBy('id')->get()
        )]);
    }

    private function catalogue()
    {
        return Film::with(['country', 'categories' => fn ($q) => $q->orderBy('categories.id')])
            ->withAvg('ratings', 'ball')
            ->withCount(['reviews' => fn ($q) => $q->where('is_approved', true)]);
    }
}
