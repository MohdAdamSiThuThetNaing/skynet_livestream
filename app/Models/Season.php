<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Season extends Model
{
    protected $fillable = [
        "year",
        "league_id",
        "end",
        "start",
        "current"
    ];

    public function league()
    {
        return $this->belongsTo(League::class);
    }

    public function rounds()
    {
        return $this->hasMany(Round::class);
    }

    public function orders()
    {
        return $this->morphMany(Order::class, 'orderable');
    }
}
