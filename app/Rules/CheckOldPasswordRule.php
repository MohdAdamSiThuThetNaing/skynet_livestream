<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Hash;

class CheckOldPasswordRule implements Rule
{
    public function passes($attribute, $value): bool
    {
        return Hash::check($value, auth('sanctum')->user()->password);
    }

    public function message(): string
    {
        return 'Current password does not match!';
    }
}
