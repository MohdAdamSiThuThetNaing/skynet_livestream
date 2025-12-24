<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Carbon\Carbon;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user = User::create([
            'name' => 'Admin',
            'phone' => '0922262223',
            'phone_verified_at' => Carbon::now(),
            'password' => bcrypt('skyNet@2021'),
        ]);

        $user->attachRole('admin');

        $user = User::create([
            'name' => 'Aung Aung',
            'phone' => '0922262225',
            'phone_verified_at' => Carbon::now(),
            'password' => bcrypt('skyNet@2021'),
        ]);

        $user->attachRole('normal');

        $this->command->info('done users');

    }
}
