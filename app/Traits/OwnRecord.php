<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;

trait OwnRecord
{
    public function is_super(): bool
    {
		if(Auth::user()->is_super == 1) {
			return true;
		}
		return false;
	}

	public function is_admin(): bool
    {
		if(Auth::user()->is_admin == 1) {
			return true;
		}
		return false;
	}
}
