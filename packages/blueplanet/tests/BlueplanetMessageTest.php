<?php

namespace NotificationChannels\Blueplanet\Tests;

use NotificationChannels\Blueplanet\BlueplanetMessage;

class BlueplanetMessageTest extends TestCase
{
    /** @test */
    public function it_can_accept_a_content_when_constructing_a_message(): void
    {
        $message = new BlueplanetMessage('hello');

        $this->assertEquals('hello', $message->content);
    }

    /** @test */
    public function it_can_set_the_content(): void
    {
        $message = (new BlueplanetMessage())->content('hello');

        $this->assertEquals('hello', $message->content);
    }

    /** @test */
    public function it_can_set_the_from(): void
    {
        $message = (new BlueplanetMessage())->sender('Blueplanet');

        $this->assertEquals('Blueplanet', $message->sender);
    }
}
