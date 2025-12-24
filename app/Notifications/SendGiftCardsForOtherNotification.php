<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Notifications\Notification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use NotificationChannels\Blueplanet\BlueplanetMessage;
use Tintnaingwin\GiftCards\Models\GiftCard;

class SendGiftCardsForOtherNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected User $user;
    protected GiftCard $giftCard;

    public function __construct(GiftCard $giftCard, User $user)
    {
        $this->giftCard = $giftCard;
        $this->user = $user;
    }

    public function via($notifiable): array
    {
        return ['blueplanet'];
    }

    public function toBlueplanet($notifiable): BlueplanetMessage
    {
        $url = url('/');

        $message = "{$this->user->name} sent you a {$this->giftCard->subscription_price->display_name} gift card {$this->giftCard->code} Visit $url to use it.";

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
