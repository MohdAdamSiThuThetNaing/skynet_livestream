<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\League;
use App\Models\Season;
use Illuminate\Database\Seeder;
use File;

class LeagueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $json_file = File::get(storage_path('json/league.json'));
        $leagues = json_decode($json_file, true);

        $country = Country::firstWhere("code", "GB");

        foreach ($leagues as $data) {
            $league = $data['league'];
            $league["country_id"] = $country->id;
            $logo = $league["logo"];
            unset($league["logo"]);

            $league = League::create($league);
            $league->addMediaFromUrl($logo)->toMediaCollection("logo");

            $seasons = $data["seasons"];

            foreach ($seasons as $season) {
                $season["league_id"] = $league->id;
                unset($season["coverage"]);
                Season::create($season);
            }
        }
    }
}
