<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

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
        \Filament\Facades\Filament::serving(function () {
            \Illuminate\Support\Facades\Event::listen(Login::class, function (Login $event) {
                $user = $event->user;

                // Jika role user, arahkan ke /
                if ($user->role === 'user') {
                    return redirect('/');
                }
            });
        });
    }
}