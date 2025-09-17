<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
         View::composer('layouts.membre', function ($view) {
        $user = Auth::user();
        $sous_role = $user?->sous_role; // utilise null safe operator pour éviter les erreurs
        $view->with('sous_role', $sous_role);
    });
    }
}
