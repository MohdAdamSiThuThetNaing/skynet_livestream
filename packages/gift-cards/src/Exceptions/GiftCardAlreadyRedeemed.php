<?php

namespace Tintnaingwin\GiftCards\Exceptions;

use Tintnaingwin\GiftCards\Models\GiftCard;

class GiftCardAlreadyRedeemed extends \Exception
{
    protected $message = 'The gift code was already redeemed.';

    protected $giftCard;

    public function __construct(GiftCard $giftCard)
    {
        $this->giftCard = $giftCard;
    }

    public static function create(GiftCard $giftCard)
    {
        return new static($giftCard);
    }


}
