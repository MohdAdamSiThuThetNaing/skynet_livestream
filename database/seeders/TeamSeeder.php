<?php

namespace Database\Seeders;

use App\Models\League;
use App\Models\LeagueSeasonTeam;
use App\Models\Season;
use App\Models\Team;
use Illuminate\Database\Seeder;
use File;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $json_file = File::get(storage_path('json/teams.json'));
        $teams = json_decode($json_file, true);

        $league = League::first();

        $season = Season::where("league_id", $league->id)->firstWhere("current", true);

        foreach ($teams as $data) {
            $team = $data["team"];
            $team["venue_id"] = $data["venue"]["id"];
            $team["country_id"] = $league->country_id;
            $logo = $team["logo"];
            unset($team["country"]);
            unset($team["logo"]);

            $team = Team::create($team);
            $team->addMediaFromUrl($logo)->toMediaCollection("logo");

            LeagueSeasonTeam::create([
                "league_id" => $league->id,
                "season_id" => $season->id,
                "team_id" => $team->id
            ]);
        }
    }
}
