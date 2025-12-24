<?php

namespace Tintnaingwin\GiftCards\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Tintnaingwin\GiftCards\GiftCards
 */
class GiftCards extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'giftcards';
    }
}
