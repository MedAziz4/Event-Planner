<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\AeRegistration;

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
        // Partager le nombre d'inscriptions avec toutes les vues
        View::composer('*', function ($view) {
            $user = Auth::user();
            $registrationsCount = 0;

            if ($user) {
                $registrationsCount = AeRegistration::where('user_id', $user->id)->count();
            }

            $view->with('registrationsCount', $registrationsCount);
        });
    }
}
