<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureFranchise
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if (! $user || ! $user->hasRole('FRANCHISE')) {
            // si connecté mais pas franchise -> on renvoie vers le panel admin
            return redirect()->to('/admin');
        }

        return $next($request);
    }
}
