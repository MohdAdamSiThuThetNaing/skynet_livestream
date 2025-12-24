<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Tintnaingwin\GiftCards\Traits\HasGiftCards;

class SubscriptionPrice extends Model
{
    use HasGiftCards;

    const MATCH10 = "match10";
    const WEEK1 = "week1";
    const MATCH4 = "match4";
    const ALL_SEASON= "all_season";
    const MATCH1 = "match1";
    const REPLAY = "replay";

    protected $fillable = [
        'label', 'name', 'display_name', 'description', 'type', 'price', 'count', 'order'
    ];

    public function subscribes()
    {
        return $this->hasMany(Subscribe::class);
    }
}
