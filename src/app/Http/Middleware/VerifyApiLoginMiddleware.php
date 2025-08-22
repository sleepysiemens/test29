<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class VerifyApiLoginMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->header('php-auth-user');
        $password = $request->header('php-auth-pw');

        if (! $user || ! $password) {
            return response()->json('Unauthorized',401);
        }

        if (! Auth::attempt(['email' => $user, 'password' => $password])) {
            return response()->json('Unauthorized',401);
        }

        return $next($request);
    }
}
