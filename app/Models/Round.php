<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Round extends Model
{
    protected $fillable = [
        "league_id",
        "number",
        "name"
    ];

    public function league()
    {
        return $this->belongsTo(League::class);
    }

    public function teams()
    {
        return $this->hasMany(Team::class);
    }

    public function season()
    {
        return $this->belongsTo(Season::class);
    }

    public function orders()
    {
        return $this->morphMany(Order::class, 'orderable');
    }
}
