<?php

namespace App\ModelFilters;

use EloquentFilter\ModelFilter;

class AdsFilter extends ModelFilter
{
    public function name($name)
    {
        return $this->where('slug', $name);
    }

    public function page($page)
    {
        return $this->where('page', $page);
    }
}
