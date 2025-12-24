<?php

namespace App\Models\Translations;

use App\Models\Team;
use Illuminate\Database\Eloquent\Model;

class TeamTranslation extends Model
{
    protected $fillable = ["name"];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}
