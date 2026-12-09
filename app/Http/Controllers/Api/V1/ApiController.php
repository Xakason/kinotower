<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\User;
use Illuminate\Http\Request;

abstract class ApiController extends Controller
{
    protected function film(string $id): Film
    {
        $film = ctype_digit($id) ? Film::find($id) : null;
        abort_unless($film, 404, 'Film not found');

        return $film;
    }

    protected function owner(Request $request, string $id): User
    {
        $user = ctype_digit($id) ? User::find($id) : null;
        abort_unless($user, 404, 'User not found');
        abort_unless($request->user()->is($user), 403, 'Forbidden');

        return $user;
    }
}
