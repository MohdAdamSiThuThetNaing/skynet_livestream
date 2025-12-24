<?php

namespace App\Models\Translations;

use App\Models\Match;
use Illuminate\Database\Eloquent\Model;

class MatchTranslation extends Model
{
    protected $fillable = ['title'];

    public function match()
    {
        return $this->belongsTo(Match::class);
    }

    public function model()
    {
        return $this->belongsTo(Match::class);
    }
}
