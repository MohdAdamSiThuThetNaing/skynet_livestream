<?php

namespace Database\Seeders;

use App\Models\Venue;
use Illuminate\Database\Seeder;
use File;

class VenueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $json_file = File::get(storage_path('json/venues.json'));
        $venues = json_decode($json_file, true);

        foreach ($venues as $venue) {
            $image = $venue["image"];
            unset($venue["image"]);

            $venue = Venue::create($venue);
            $venue->addMediaFromUrl($image)->toMediaCollection("image");
        }
    }
}
