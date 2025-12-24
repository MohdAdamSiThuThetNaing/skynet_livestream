<?php

namespace App\ModelFilters;

use EloquentFilter\ModelFilter;

class PaymentOrderFilter extends ModelFilter
{
    // This will filter 'round_id' OR 'round'
    public function user($id)
    {
        return $this->where('user_id', $id);
    }

    public function status($status)
    {
        return $this->where('status', $status);
    }

    public function fromDate($date)
    {
        return $this->whereBetween('created_at', [$date, $this->input('to_date')]);
    }

}
