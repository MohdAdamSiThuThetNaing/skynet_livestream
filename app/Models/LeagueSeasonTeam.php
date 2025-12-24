<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeagueSeasonTeam extends Model
{
    protected $table = "league_season_team";

    protected $fillable = [
        "league_id",
        "season_id",
        "team_id"
    ];

    public function league(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(League::class);
    }

    public function season(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Season::class);
    }

    public function team(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Team::class);
    }
}
