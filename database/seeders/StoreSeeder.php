<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Store;
use App\Models\Product;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        // 다동 점포 5개 샘플
        $stores = [
            [
                'building_id' => 'C',
                'number' => 1,
                'name' => '경원닭집',
                'description' => '신선한 닭고기와 오리고기를 판매하는 정육점입니다.',
                'category' => 'meat',
                'phone' => '031-123-4567',
                'opening_hours' => '08:00-19:00',
                'payment_methods' => '현금,카드,제로페이',
                'products' => [
                    ['name' => '생닭', 'price' => 8000],
                    ['name' => '오리', 'price' => 15000],
                    ['name' => '백숙', 'price' => 25000],
                ]
            ],
            [
                'building_id' => 'C',
                'number' => 2,
                'name' => '혜성먹골집',
                'description' => '전통 한식을 맛볼 수 있는 가정식 백반집입니다.',
                'category' => 'restaurant',
                'phone' => '031-123-4568',
                'opening_hours' => '11:00-21:00',
                'payment_methods' => '현금,카드',
                'products' => [
                    ['name' => '백반', 'price' => 7000],
                    ['name' => '김치찌개', 'price' => 8000],
                    ['name' => '된장찌개', 'price' => 8000],
                ]
            ],
            [
                'building_id' => 'C',
                'number' => 3,
                'name' => '청과마을',
                'description' => '싱싱한 과일과 채소를 판매합니다.',
                'category' => 'food',
                'phone' => '031-123-4569',
                'opening_hours' => '07:00-20:00',
                'payment_methods' => '현금,카드,제로페이',
                'products' => [
                    ['name' => '사과', 'price' => 5000],
                    ['name' => '배', 'price' => 8000],
                    ['name' => '감귤', 'price' => 10000],
                ]
            ],
            [
                'building_id' => 'C',
                'number' => 4,
                'name' => '미소패션',
                'description' => '합리적인 가격의 여성 의류를 판매합니다.',
                'category' => 'clothing',
                'phone' => '031-123-4570',
                'opening_hours' => '10:00-19:00',
                'payment_methods' => '현금,카드',
                'products' => [
                    ['name' => '티셔츠', 'price' => 15000],
                    ['name' => '청바지', 'price' => 35000],
                    ['name' => '원피스', 'price' => 45000],
                ]
            ],
            [
                'building_id' => 'C',
                'number' => 5,
                'name' => '행복생활',
                'description' => '다양한 생활용품을 판매하는 가게입니다.',
                'category' => 'household',
                'phone' => '031-123-4571',
                'opening_hours' => '09:00-19:00',
                'payment_methods' => '현금,카드,제로페이',
                'products' => [
                    ['name' => '수건세트', 'price' => 12000],
                    ['name' => '주방세제', 'price' => 3000],
                    ['name' => '행주', 'price' => 5000],
                ]
            ],
        ];

        foreach ($stores as $storeData) {
            $products = $storeData['products'];
            unset($storeData['products']);
            
            $store = Store::create($storeData);
            
            foreach ($products as $productData) {
                $store->products()->create($productData);
            }
        }
    }
}
