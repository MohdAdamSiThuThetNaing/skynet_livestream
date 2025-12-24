<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;
use File;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $json_file = File::get(storage_path('json/country.json'));

        $country = json_decode($json_file, true);
        $flag = $country["flag"];
        unset($country["flag"]);

        $country = Country::create($country);
        $country->addMediaFromUrl($flag)->toMediaCollection("flag");
    }
}
