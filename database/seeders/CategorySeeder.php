<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['id' => 'food', 'name' => '식료품', 'color' => '#10B981', 'icon' => '🍎', 'display_order' => 1],
            ['id' => 'clothing', 'name' => '의류', 'color' => '#3B82F6', 'icon' => '👕', 'display_order' => 2],
            ['id' => 'restaurant', 'name' => '음식점', 'color' => '#F59E0B', 'icon' => '🍜', 'display_order' => 3],
            ['id' => 'household', 'name' => '생활용품', 'color' => '#EAB308', 'icon' => '🏠', 'display_order' => 4],
            ['id' => 'accessory', 'name' => '잡화', 'color' => '#EC4899', 'icon' => '👜', 'display_order' => 5],
            ['id' => 'beauty', 'name' => '미용', 'color' => '#A855F7', 'icon' => '💄', 'display_order' => 6],
            ['id' => 'meat', 'name' => '정육/수산', 'color' => '#EF4444', 'icon' => '🥩', 'display_order' => 7],
            ['id' => 'etc', 'name' => '기타', 'color' => '#9CA3AF', 'icon' => '📦', 'display_order' => 8],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
