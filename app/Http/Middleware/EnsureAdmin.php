<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if (! $user || ! $user->hasRole('ADMIN')) {
            // si connecté mais pas admin -> on renvoie vers le panel franchise
            return redirect()->to('/app');
        }

        return $next($request);
    }
}
