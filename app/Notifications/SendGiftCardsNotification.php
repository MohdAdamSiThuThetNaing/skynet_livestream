<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use NotificationChannels\Blueplanet\BlueplanetMessage;

class SendGiftCardsNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $giftCards;

    public function __construct($giftCards)
    {
        $this->giftCards = $giftCards;
    }

    public function via($notifiable): array
    {
        return ['blueplanet'];
    }

    public function toBlueplanet($notifiable): BlueplanetMessage
    {
        $count = count($this->giftCards);

        $message = "You have received $count gift cards:";

        foreach ($this->giftCards as $giftCard) {
            $message .= "\n$giftCard->code";
        }

        return (new BlueplanetMessage)
            ->content($message);
    }

    public function toArray($notifiable): array
    {
        return [
            //
        ];
    }
}
