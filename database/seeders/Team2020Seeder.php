<?php

namespace Database\Seeders;

use App\Models\League;
use App\Models\LeagueSeasonTeam;
use App\Models\Season;
use App\Models\Team;
use Illuminate\Database\Seeder;
use File;

class Team2020Seeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $json_file = File::get(storage_path('json/2020-teams.json'));
        $teams = json_decode($json_file, true);

        $league = League::first();

        $season = Season::where("league_id", $league->id)
            ->firstWhere("year", "2020");

        foreach ($teams as $data) {
            $team = $data["team"];

            $oldTeam = Team::find($team["id"]);

            if (!$oldTeam) {
                $team["venue_id"] = $data["venue"]["id"];
                $team["country_id"] = $league->country_id;
                unset($team["country"]);

                $team = Team::create($team);
            } else {
                $team = $oldTeam;
            }

            LeagueSeasonTeam::create([
                "league_id" => $league->id,
                "season_id" => $season->id,
                "team_id" => $team->id
            ]);
        }
    }
}
