<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Building;

class BuildingSeeder extends Seeder
{
    public function run(): void
    {
        $buildings = [
            ['id' => 'A', 'name' => '가동', 'display_order' => 1],
            ['id' => 'B', 'name' => '나동', 'display_order' => 2],
            ['id' => 'C', 'name' => '다동', 'display_order' => 3],
            ['id' => 'D', 'name' => '라동', 'display_order' => 4],
        ];

        foreach ($buildings as $building) {
            Building::create($building);
        }
    }
}
