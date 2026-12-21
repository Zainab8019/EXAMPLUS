<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Langue de l'interface : fr (defaut), en, ar (affichage RTL gere dans le layout) */
class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $locale = session('locale') ?? $request->user()?->locale ?? config('app.locale');
        if (in_array($locale, ['fr', 'en', 'ar'])) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}
