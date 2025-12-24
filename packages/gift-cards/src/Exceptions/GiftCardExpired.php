<?php

namespace Tintnaingwin\GiftCards\Exceptions;

use Tintnaingwin\GiftCards\Models\GiftCard;

class GiftCardExpired extends \Exception
{
    protected $message = 'The gift code is already expired.';

    protected $giftCard;

    public static function create(GiftCard $giftCard)
    {
        return new static($giftCard);
    }

    public function __construct(GiftCard $giftCard)
    {
        $this->giftCard = $giftCard;
    }
}
