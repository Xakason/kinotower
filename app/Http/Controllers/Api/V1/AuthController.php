<?php

namespace App\Http\Controllers\Api\V1;

use App\Casts\UserPassword;
use App\Http\Requests\Api\V1\ProfileRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends ApiController
{
    public function signup(ProfileRequest $request)
    {
        return DB::transaction(function () use ($request) {
            $data = $request->validated();
            $data['password'] = UserPassword::hashPlaintext($data['password']);
            $user = User::create($data);

            return response()->json($this->session($user), 201);
        });
    }

    public function signin(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'min:4', 'max:50'],
            'password' => ['required', 'string', 'min:6', 'max:65536'],
        ]);
        $user = User::where('email', $data['email'])->first();
        $bcryptTooLong = $user && password_get_info($user->password)['algoName'] === 'bcrypt' && strlen($data['password']) > 72;
        if (! $user || $bcryptTooLong || ! password_verify($data['password'], $user->password)) {
            return response()->json(['status' => 'invalid', 'message' => 'Wrong email or password'], 401);
        }

        return response()->json($this->session($user));
    }

    public function signout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['status' => 'success']);
    }

    private function session(User $user): array
    {
        return ['status' => 'success', 'token' => $user->createToken('api-session')->plainTextToken, 'id' => $user->id, 'fio' => $user->fio];
    }
}
