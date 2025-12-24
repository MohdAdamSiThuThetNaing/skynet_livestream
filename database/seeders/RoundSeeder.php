<?php

namespace Database\Seeders;

use App\Models\League;
use App\Models\Round;
use Illuminate\Database\Seeder;
use File;

class RoundSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $json_file = File::get(storage_path('json/round.json'));
        $rounds = json_decode($json_file, true);

        $league = League::first();

        foreach ($rounds as $round) {
            Round::create([
                "league_id" => $league->id,
                "season_id" => $league->currentSeason->id,
                "name" => $round,
                "number" => get_number_from_string($round)
            ]);
        }
    }
}
