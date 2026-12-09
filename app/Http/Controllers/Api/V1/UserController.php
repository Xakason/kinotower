<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\ProfileRequest;
use App\Http\Resources\Api\V1\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends ApiController
{
    public function show(Request $request, string $id)
    {
        return new UserResource($this->owner($request, $id)->load('gender')->loadCount(['reviews', 'ratings']));
    }

    public function update(ProfileRequest $request)
    {
        $request->user()->update($request->validated());

        return response()->json(['status' => 'success']);
    }

    public function destroy(Request $request)
    {
        DB::transaction(fn () => $request->user()->delete());

        return response()->noContent();
    }
}
