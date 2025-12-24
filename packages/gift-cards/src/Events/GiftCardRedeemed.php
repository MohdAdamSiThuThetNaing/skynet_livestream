<?php

namespace Tintnaingwin\GiftCards\Events;

use Illuminate\Queue\SerializesModels;
use Tintnaingwin\GiftCards\Models\GiftCard;

class GiftCardRedeemed
{
    use SerializesModels;

    public $user;

    /** @var GiftCard */
    public $giftCard;

    public function __construct($user, GiftCard $giftCard)
    {
        $this->user = $user;
        $this->giftCard = $giftCard;
    }
}
