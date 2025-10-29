<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class BearerTokenAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $authorizationHeader = $request->header('Authorization');
        $configuredToken = env('API_BEARER_TOKEN', 'secret-token-123');

        if (! $authorizationHeader || ! str_starts_with($authorizationHeader, 'Bearer ')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $providedToken = substr($authorizationHeader, 7);

        if (! hash_equals($configuredToken, $providedToken)) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // Authenticate as user ID 1 by convention for this simple token auth
        Auth::loginUsingId(1);

        return $next($request);
    }
}


