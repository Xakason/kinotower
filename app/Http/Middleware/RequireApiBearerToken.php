<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;

class RequireApiBearerToken
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->bearerToken()) {
            throw new AuthenticationException;
        }

        return $next($request);
    }
}
