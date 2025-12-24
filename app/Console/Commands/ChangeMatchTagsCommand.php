<?php

namespace App\Console\Commands;

use App\Models\Match;
use Illuminate\Console\Command;

class ChangeMatchTagsCommand extends Command
{
    protected $signature = 'change:match-tags';

    protected $description = 'All Match';

    public function handle()
    {
        $matches = Match::all();

        foreach ($matches as $match) {
            $match->syncTags([$match->homeTeam->slug, $match->awayTeam->slug]);
        }
    }
}
