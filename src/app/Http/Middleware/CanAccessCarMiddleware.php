<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class CanAccessCarMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($id = $request->query('id')) {
            $user = $request->header('php-auth-user');

            $can = User::query()->where('email', $user)
                ->whereHas('cars', fn (BelongsToMany|Builder $q) => $q->where('cars.id', $id))
                ->exists();

            if (! $can) {
                return response()->json('Forbidden', 403);
            }
        }

        return $next($request);
    }
}
