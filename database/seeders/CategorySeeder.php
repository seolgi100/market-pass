<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'id' => 'food',
                'name' => '식료품',
                'name_en' => 'Groceries',
                'name_ja' => '食料品',
                'name_zh' => '食品杂货',
                'name_vi' => 'Thực phẩm',
                'color' => '#10B981',
                'icon' => '🍎',
                'display_order' => 1
            ],
            [
                'id' => 'clothing',
                'name' => '의류',
                'name_en' => 'Clothing',
                'name_ja' => '衣類',
                'name_zh' => '服装',
                'name_vi' => 'Quần áo',
                'color' => '#3B82F6',
                'icon' => '👕',
                'display_order' => 2
            ],
            [
                'id' => 'restaurant',
                'name' => '음식점',
                'name_en' => 'Restaurant',
                'name_ja' => '飲食店',
                'name_zh' => '餐馆',
                'name_vi' => 'Nhà hàng',
                'color' => '#F59E0B',
                'icon' => '🍜',
                'display_order' => 3
            ],
            [
                'id' => 'household',
                'name' => '생활용품',
                'name_en' => 'Household Goods',
                'name_ja' => '生活用品',
                'name_zh' => '生活用品',
                'name_vi' => 'Đồ gia dụng',
                'color' => '#EAB308',
                'icon' => '🏠',
                'display_order' => 4
            ],
            [
                'id' => 'accessory',
                'name' => '잡화',
                'name_en' => 'Accessories',
                'name_ja' => '雑貨',
                'name_zh' => '杂货',
                'name_vi' => 'Phụ kiện',
                'color' => '#EC4899',
                'icon' => '👜',
                'display_order' => 5
            ],
            [
                'id' => 'beauty',
                'name' => '미용',
                'name_en' => 'Beauty',
                'name_ja' => '美容',
                'name_zh' => '美容',
                'name_vi' => 'Làm đẹp',
                'color' => '#A855F7',
                'icon' => '💄',
                'display_order' => 6
            ],
            [
                'id' => 'meat',
                'name' => '정육/수산',
                'name_en' => 'Meat / Seafood',
                'name_ja' => '精肉・水産',
                'name_zh' => '肉类/水产',
                'name_vi' => 'Thịt / Hải sản',
                'color' => '#EF4444',
                'icon' => '🥩',
                'display_order' => 7
            ],
            [
                'id' => 'etc',
                'name' => '기타',
                'name_en' => 'Others',
                'name_ja' => 'その他',
                'name_zh' => '其他',
                'name_vi' => 'Khác',
                'color' => '#9CA3AF',
                'icon' => '📦',
                'display_order' => 8
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['id' => $category['id']],
                $category
            );
        }
    }
}
