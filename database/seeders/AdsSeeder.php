<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use File;
use App\Models\Ads;

class AdsSeeder extends Seeder
{
    public function run()
    {
        $json_file = File::get(storage_path('json/ads.json'));
        $ads = json_decode($json_file, true);

        foreach ($ads as $item) {
             Ads::create($item);
        }
    }
}
