<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            CountrySeeder::class,
            LeagueSeeder::class,
            VenueSeeder::class,
            TeamSeeder::class,
            RoundSeeder::class,
            MatchSeeder::class,
            AdsSeeder::class,
            SubscriptionPriceSeeder::class,
            SettingSeeder::class
        ]);
    }
}
