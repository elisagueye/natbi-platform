<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SousRoleMiddleware
{
    public function handle(Request $request, Closure $next, $sousRole): Response
    {
        if (auth()->check() && auth()->user()->sous_role === $sousRole) {
            return $next($request);
        }

        abort(403, 'Accès refusé – sous-rôle requis : ' . $sousRole);
    }
}
