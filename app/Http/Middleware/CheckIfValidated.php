<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckIfValidated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->valide) {
            return $next($request);
        }

        return redirect()->route('en-attente'); // page d'attente
    }
}
