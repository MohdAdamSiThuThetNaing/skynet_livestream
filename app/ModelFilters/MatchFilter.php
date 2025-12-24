<?php

namespace App\ModelFilters;

use EloquentFilter\ModelFilter;

class MatchFilter extends ModelFilter
{
    // This will filter 'round_id' OR 'round'
    public function round($id)
    {
        return $this->where('round', $id);
    }

    public function homeTeam($id)
    {
        return $this->where('home_team_id', $id);
    }

    public function awayTeam($id)
    {
        return $this->where('away_team_id', $id);
    }
}
