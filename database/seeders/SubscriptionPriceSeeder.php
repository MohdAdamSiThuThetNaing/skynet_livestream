<?php

namespace Database\Seeders;

use App\Models\SubscriptionPrice;
use Illuminate\Database\Seeder;
use File;
use Illuminate\Support\Arr;

class SubscriptionPriceSeeder extends Seeder
{
    public function run()
    {
        // 10 match package	9000 mmk
        // Per Game week Package 3500 mmk
        // 4 Game week Package 12000 mmk
        // All season 90000 mmk
        // 1 match 1200 mmk

        $json_file = File::get(storage_path('json/prices.json'));
        $prices = json_decode($json_file, true);

        foreach ($prices as $price) {
            SubscriptionPrice::create([
                "label" => Arr::get($price, "label"),
                "name" => Arr::get($price, "name"),
                "display_name" => Arr::get($price, "display_name"),
                "type" => Arr::get($price, "type"),
                "price" => Arr::get($price, "price"),
                "count" => Arr::get($price, "count"),
                "order" => Arr::get($price, "order")
            ]);
        }
    }
}
