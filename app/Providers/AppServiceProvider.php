<?php

namespace App\Providers;

use Barryvdh\Debugbar\ServiceProvider as DebugbarServiceProvider;
use Illuminate\Support\ServiceProvider;
use Response;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        if ($this->app->isLocal()) {
            $this->app->register(DebugbarServiceProvider::class);
        }
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Response::macro('delete_success', function ($message = "Delete Success") {
            return response()->json([
                'success' => true,
                'message' => $message
            ]);
        });

        Response::macro('delete_fail', function ($message = "Sorry can't delete") {
            return response()->json([
                'success' => false,
                'message' => $message
            ]);
        });
    }
}
