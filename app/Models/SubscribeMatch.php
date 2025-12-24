<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscribeMatch extends Model
{
    protected $fillable = [
        "match_id",
        "user_id",
        "round_id"
    ];

    public function match(){
        return $this->belongsTo(Match::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function round()
    {
        return $this->belongsTo(Round::class);
    }
}
