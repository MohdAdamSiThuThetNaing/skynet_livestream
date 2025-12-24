<?php

namespace App\ModelFilters;

use Carbon\Carbon;
use EloquentFilter\ModelFilter;

class UserFilter extends ModelFilter
{
    public function startDate($date)
    {
        return $this->whereDate('users.created_at', '>=', $this->parseDate($date));
    }

    public function endDate($date)
    {
        return $this->whereDate('users.created_at', '<=', $this->parseDate($date));
    }

    public function parseDate($date)
    {
        return Carbon::parse($date)->format('Y-m-d');
    }
}
