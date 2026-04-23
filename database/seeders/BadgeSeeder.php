<?php

namespace Database\Seeders;

use App\Models\Badge;
use Illuminate\Database\Seeder;

class BadgeSeeder extends Seeder
{
    public function run()
    {
        Badge::create(['name' => 'Premier pas', 'description' => '50 points', 'required_points' => 50]);
        Badge::create(['name' => 'Apprenant actif', 'description' => '200 points', 'required_points' => 200]);
        Badge::create(['name' => 'Master', 'description' => '500 points', 'required_points' => 500]);
    }
}