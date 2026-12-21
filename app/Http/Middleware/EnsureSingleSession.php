<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Anti-triche : une seule session active par utilisateur (la derniere connexion gagne). */
class EnsureSingleSession
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        if ($user && $user->current_session_id && $user->current_session_id !== $request->session()->getId()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['email' => __('Votre compte est connecté sur un autre appareil.')]);
        }

        return $next($request);
    }
}
