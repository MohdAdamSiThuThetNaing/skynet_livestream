<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use MyanPhone;

class PhoneNumber implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $phone = MyanPhone::clean($value, '09');
        return MyanPhone::is_valid($phone);
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'The :attribute must be phone number.';
    }
}
