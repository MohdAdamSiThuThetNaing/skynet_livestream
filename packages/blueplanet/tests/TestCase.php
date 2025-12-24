<?php

namespace NotificationChannels\Blueplanet\Tests;

use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use NotificationChannels\Blueplanet\BlueplanetServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

class TestCase extends Orchestra
{
    use MockeryPHPUnitIntegration;

    /**
     * @param \Illuminate\Foundation\Application $app
     *
     * @return array
     */
    protected function getPackageProviders($app)
    {
        return [
            BlueplanetServiceProvider::class,
        ];
    }

    /**
     * Define environment setup.
     *
     * @param  \Illuminate\Foundation\Application  $app
     * @return void
     */
    protected function getEnvironmentSetUp($app)
    {
        $app['config']->set('services.blueplanet', [
            'endpoint' => 'https://blueplanet.com/api/v1/sms/delivery',
            'domain' => 'https://skynetapi.blueplanet.com.mm',
            'client_id' => 0,
            'client_secret' => '',
            'username' => '',
            'password' => '',
        ]);
    }
}
