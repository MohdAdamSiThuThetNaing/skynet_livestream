<?php

namespace App\Notifications;

use App\Models\OtpCode;
use Illuminate\Notifications\Notification;
use NotificationChannels\Blueplanet\BlueplanetMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendOtpNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $code, $type;

    public function __construct($code, $type = 'verify')
    {
        $this->code = $code;
        $this->type = $type;
    }

    public function via($notifiable): array
    {
        return ['blueplanet'];
    }

    public function toBlueplanet($notifiable): BlueplanetMessage
    {
        if($this->type == OtpCode::VERIFY) {
            $message = $this->code . ' is your OTP Code for registration';
        } else {
            $message = "your OTP is " . $this->code . " to reset password";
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
