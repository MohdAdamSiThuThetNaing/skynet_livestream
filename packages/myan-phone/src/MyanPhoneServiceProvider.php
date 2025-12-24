<?php

namespace Tintnaingwin\MyanPhone;

use Illuminate\Support\ServiceProvider;

class MyanPhoneServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application events.
     *
     * @return void
     */
    public function boot()
    {
    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton('myanphone', function ($app) {
            return new MyanPhone();
        });
    }

}
