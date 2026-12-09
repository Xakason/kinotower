<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\Api\V1\ReviewResource;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReviewController extends ApiController
{
    public function index(Request $request, string $userId)
    {
        $user = $this->owner($request, $userId);

        return response()->json(['reviews' => ReviewResource::collection(
            $user->reviews()->with(['film' => fn ($q) => $q->withTrashed()])->orderBy('id')->get()
        )]);
    }

    public function store(Request $request, string $userId)
    {
        $user = $this->owner($request, $userId);
        $data = $request->validate(['film_id' => ['required', 'integer', Rule::exists('films', 'id')->whereNull('deleted_at')],
            'message' => ['required', 'string', 'min:4', 'max:1024']]);
        $review = $user->reviews()->create($data);

        return (new ReviewResource($review->load('film')))->response()->setStatusCode(201);
    }

    public function destroy(Request $request, string $userId, string $id)
    {
        $user = $this->owner($request, $userId);
        $review = ctype_digit($id) ? $user->reviews()->find($id) : null;
        abort_unless($review, 404, 'Review not found');
        $review->delete();

        return response()->noContent();
    }
}
