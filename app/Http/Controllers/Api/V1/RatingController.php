<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\StoreRatingRequest;
use App\Http\Resources\Api\V1\RatingResource;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;

class RatingController extends ApiController
{
    public function index(Request $request, string $userId)
    {
        $user = $this->owner($request, $userId);

        return response()->json(['ratings' => RatingResource::collection(
            $user->ratings()->with(['film' => fn ($q) => $q->withTrashed()])->orderBy('id')->get()
        )]);
    }

    public function store(StoreRatingRequest $request, string $userId)
    {
        $user = $request->owner();
        $data = $request->validated();
        try {
            $rating = $user->ratings()->create($data);
        } catch (UniqueConstraintViolationException) {
            return response()->json(['status' => 'invalid', 'message' => 'Score exist'], 401);
        }

        return (new RatingResource($rating->load('film')))->response()->setStatusCode(201);
    }

    public function destroy(Request $request, string $userId, string $id)
    {
        $user = $this->owner($request, $userId);
        $rating = ctype_digit($id) ? $user->ratings()->find($id) : null;
        abort_unless($rating, 404, 'Rating not found');
        $rating->delete();

        return response()->noContent();
    }
}
