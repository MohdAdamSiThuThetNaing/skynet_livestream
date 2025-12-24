<?php

namespace App\Models;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Order extends Model
{
    use Filterable;

    const MATCH='match';
    const ROUND='round';
    const SEASON='season';
    const REPLAY='replay';

    protected $fillable = [
        "orderable_id", // match, round, season
        "orderable_type",
        "tag",
        "user_id",
        "buy_type",
        "buy_id"
    ];

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orderable(): MorphTo
    {
        return $this->morphTo();
    }
}
