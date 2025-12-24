<?php

namespace NotificationChannels\Blueplanet;

use Illuminate\Notifications\ChannelManager;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\ServiceProvider;

class BlueplanetServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     */
    public function boot()
    {
    }

    /**
     * Register the application services.
     */
    public function register()
    {
        $this->app->singleton(BlueplanetApi::class, static function ($app){
            return new BlueplanetApi(config('services.blueplanet'));
        });

        Notification::resolved(function (ChannelManager $service) {
            $service->extend('blueplanet', function ($app) {
                return new BlueplanetChannel($app[BlueplanetApi::class], $this->app['config']['services.blueplanet.sender']);
            });
        });
    }
}
