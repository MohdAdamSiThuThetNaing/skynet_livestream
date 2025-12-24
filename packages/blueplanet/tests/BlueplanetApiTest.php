<?php

namespace NotificationChannels\Blueplanet\Tests;

use NotificationChannels\Blueplanet\BlueplanetApi;

class BlueplanetApiTest extends TestCase
{
    /** @test */
    public function it_has_config_with_default(): void
    {
        $endpoint = 'https://blueplanet.com/api/v1/sms/delivery';

        config()->set('services.blueplanet.endpoint', $endpoint);

        $blueplanet = $this->getExtendedBlueplanetApi(config('services.blueplanet'));

        $this->assertEquals($endpoint, $blueplanet->getEndpoint());
    }

    private function getExtendedBlueplanetApi($config)
    {
        return new class($config) extends BlueplanetApi {
            public function getEndpoint(): string
            {
                return $this->endpoint;
            }

            public function getToken(): string
            {
                return $this->token;
            }
        };
    }
}
