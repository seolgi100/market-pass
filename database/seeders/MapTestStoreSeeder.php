<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Store;

class MapTestStoreSeeder extends Seeder
{
    public function run(): void
    {
        $buildings = ['A', 'B', 'C', 'D'];

        $categories = [
            'food',
            'clothing',
            'restaurant',
            'household',
            'accessory',
            'beauty',
            'meat',
            'etc',
        ];

        foreach ($buildings as $buildingIndex => $buildingId) {
            for ($number = 1; $number <= 77; $number++) {
                $existing = Store::where('building_id', $buildingId)
                    ->where('number', $number)
                    ->first();

                if ($existing) {
                    continue;
                }

                $category = $categories[($number - 1) % count($categories)];

                $store = Store::create([
                    'building_id' => $buildingId,
                    'number' => $number,
                    'name' => "{$buildingId}동 {$number}호 점포",
                    'description' => "{$buildingId}동 {$number}호 테스트 점포입니다.",
                    'category' => $category,
                    'phone' => '02-0000-' . str_pad((string)(1000 + $number + ($buildingIndex * 100)), 4, '0', STR_PAD_LEFT),
                    'opening_hours' => '09:00-20:00',
                ]);

                $products = [
                    ['name' => '대표상품 A', 'price' => 5000],
                    ['name' => '대표상품 B', 'price' => 8000],
                    ['name' => '대표상품 C', 'price' => 12000],
                ];

                foreach ($products as $productData) {
                    $store->products()->create($productData);
                }
            }
        }
    }
}