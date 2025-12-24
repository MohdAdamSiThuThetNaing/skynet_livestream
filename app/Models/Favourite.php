<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Matrix\Builder;

class Favourite extends Model
{
    protected $fillable = [
        'user_id',
        'favourable_type',
        'favourable_id',
    ];

    public function favourable()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeWithType(Builder $query, string $type): Builder
    {
        return $query->where('favourable_type', app($type)->getMorphClass());
    }
}
