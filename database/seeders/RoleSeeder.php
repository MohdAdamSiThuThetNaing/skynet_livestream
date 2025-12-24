<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Role::create([
            'name' => 'admin',
            'display_name' => 'admin',
            'description' => 'Admin Super'
        ]);

        Role::create([
            'name' => 'normal',
            'display_name' => 'normal user',
            'description' => 'Normal User'
        ]);
    }
}
