<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run()
    {
        \Setting::set("promotion_end_date", Carbon::parse("25 Sep 2021")->endOfDay());
        \Setting::set("facebook","https://www.facebook.com/");
        \Setting::set("instagram","https://www.instagram.com/");
        \Setting::set("telegram","https://telegram.org/");
        \Setting::set("email", "sale@skynetdth.com");
        \Setting::set("phone", "09261115103");
        \Setting::save();
    }
}
