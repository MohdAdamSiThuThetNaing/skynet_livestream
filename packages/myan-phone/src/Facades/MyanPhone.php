<?php

namespace Tintnaingwin\MyanPhone\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Tintnaingwin\MyanPhone\MyanFont
 */
class MyanPhone extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'myanphone';
    }
}
