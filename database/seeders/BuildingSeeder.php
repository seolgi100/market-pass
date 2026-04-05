<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Building;

class BuildingSeeder extends Seeder
{
    public function run(): void
    {
        $buildings = [
            [
                'id' => 'A',
                'name' => '가동',
                'name_en' => 'Building A',
                'name_ja' => 'A棟',
                'name_zh' => 'A栋',
                'name_vi' => 'Khu A',
                'display_order' => 1
            ],
            [
                'id' => 'B',
                'name' => '나동',
                'name_en' => 'Building B',
                'name_ja' => 'B棟',
                'name_zh' => 'B栋',
                'name_vi' => 'Khu B',
                'display_order' => 2
            ],
            [
                'id' => 'C',
                'name' => '다동',
                'name_en' => 'Building C',
                'name_ja' => 'C棟',
                'name_zh' => 'C栋',
                'name_vi' => 'Khu C',
                'display_order' => 3
            ],
            [
                'id' => 'D',
                'name' => '라동',
                'name_en' => 'Building D',
                'name_ja' => 'D棟',
                'name_zh' => 'D栋',
                'name_vi' => 'Khu D',
                'display_order' => 4
            ],
        ];

        foreach ($buildings as $building) {
            Building::updateOrCreate(
                ['id' => $building['id']],
                $building
            );
        }
    }
}