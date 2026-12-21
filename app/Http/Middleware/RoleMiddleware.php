<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Droits d'acces par role : Route::middleware('role:admin') ou 'role:admin,teacher' */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $user = $request->user();
        if (! $user) {
            return redirect()->route('login');
        }
        abort_unless(in_array($user->role, $roles, true), 403, 'Acces refuse');

        return $next($request);
    }
}
