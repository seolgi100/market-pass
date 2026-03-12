<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ingredient;

class IngredientSeeder extends Seeder
{
    public function run(): void
    {
        // 동물성 재료
        $animalIngredients = [
            [
                'code' => 'beef', 
                'name' => '소고기', 
                'name_en' => 'Beef',
                'name_ja' => '牛肉',
                'name_zh' => '牛肉',
                'name_vi' => 'Thịt bò',
                'icon' => '🥩', 
                'sort_order' => 1
            ],
            [
                'code' => 'pork', 
                'name' => '돼지고기', 
                'name_en' => 'Pork',
                'name_ja' => '豚肉',
                'name_zh' => '猪肉',
                'name_vi' => 'Thịt lợn',
                'icon' => '🐷', 
                'sort_order' => 2
            ],
            [
                'code' => 'chicken', 
                'name' => '닭고기', 
                'name_en' => 'Chicken',
                'name_ja' => '鶏肉',
                'name_zh' => '鸡肉',
                'name_vi' => 'Thịt gà',
                'icon' => '🐔', 
                'sort_order' => 3
            ],
            [
                'code' => 'duck', 
                'name' => '오리고기', 
                'name_en' => 'Duck',
                'name_ja' => '鴨肉',
                'name_zh' => '鸭肉',
                'name_vi' => 'Thịt vịt',
                'icon' => '🦆', 
                'sort_order' => 4
            ],
            [
                'code' => 'lamb', 
                'name' => '양고기', 
                'name_en' => 'Lamb',
                'name_ja' => '羊肉',
                'name_zh' => '羊肉',
                'name_vi' => 'Thịt cừu',
                'icon' => '🐑', 
                'sort_order' => 5
            ],
            [
                'code' => 'fish', 
                'name' => '생선', 
                'name_en' => 'Fish',
                'name_ja' => '魚',
                'name_zh' => '鱼',
                'name_vi' => 'Cá',
                'icon' => '🐟', 
                'sort_order' => 6
            ],
            [
                'code' => 'crustacean', 
                'name' => '갑각류', 
                'name_en' => 'Crustacean',
                'name_ja' => '甲殻類',
                'name_zh' => '甲壳类',
                'name_vi' => 'Động vật giáp xác',
                'icon' => '🦐', 
                'sort_order' => 7
            ],
            [
                'code' => 'mollusk', 
                'name' => '연체류', 
                'name_en' => 'Mollusk',
                'name_ja' => '軟体動物',
                'name_zh' => '软体动物',
                'name_vi' => 'Động vật thân mềm',
                'icon' => '🦑', 
                'sort_order' => 8
            ],
            [
                'code' => 'other_meat', 
                'name' => '기타 육류', 
                'name_en' => 'Other meat',
                'name_ja' => 'その他の肉',
                'name_zh' => '其他肉类',
                'name_vi' => 'Thịt khác',
                'icon' => '🍖', 
                'sort_order' => 9
            ],
        ];

        foreach ($animalIngredients as $ingredient) {
            Ingredient::updateOrCreate(
                ['code' => $ingredient['code']], // 유니크 기준
                [
                    'type' => 'animal',
                    'name' => $ingredient['name'],
                    'name_en' => $ingredient['name_en'],
                    'name_ja' => $ingredient['name_ja'],
                    'name_zh' => $ingredient['name_zh'],
                    'name_vi' => $ingredient['name_vi'],
                    'icon' => $ingredient['icon'],
                    'sort_order' => $ingredient['sort_order'],
                    'is_active' => true,
                ]
            );
        }

        // 알레르기 유발 재료
        $allergenIngredients = [
            [
                'code' => 'egg', 
                'name' => '계란', 
                'name_en' => 'Egg',
                'name_ja' => '卵',
                'name_zh' => '鸡蛋',
                'name_vi' => 'Trứng',
                'icon' => '🥚', 
                'sort_order' => 10
            ],
            [
                'code' => 'milk', 
                'name' => '우유', 
                'name_en' => 'Milk',
                'name_ja' => '牛乳',
                'name_zh' => '牛奶',
                'name_vi' => 'Sữa',
                'icon' => '🥛', 
                'sort_order' => 11
            ],
            [
                'code' => 'cheese', 
                'name' => '치즈', 
                'name_en' => 'Cheese',
                'name_ja' => 'チーズ',
                'name_zh' => '奶酪',
                'name_vi' => 'Phô mai',
                'icon' => '🧀', 
                'sort_order' => 12
            ],
            [
                'code' => 'butter', 
                'name' => '버터', 
                'name_en' => 'Butter',
                'name_ja' => 'バター',
                'name_zh' => '黄油',
                'name_vi' => 'Bơ',
                'icon' => '🧈', 
                'sort_order' => 13
            ],
            [
                'code' => 'cream', 
                'name' => '크림', 
                'name_en' => 'Cream',
                'name_ja' => 'クリーム',
                'name_zh' => '奶油',
                'name_vi' => 'Kem',
                'icon' => '🍶', 
                'sort_order' => 14
            ],
            [
                'code' => 'nuts', 
                'name' => '견과류', 
                'name_en' => 'Nuts',
                'name_ja' => 'ナッツ類',
                'name_zh' => '坚果',
                'name_vi' => 'Các loại hạt',
                'icon' => '🥜', 
                'sort_order' => 15
            ],
            [
                'code' => 'peanut', 
                'name' => '땅콩', 
                'name_en' => 'Peanut',
                'name_ja' => 'ピーナッツ',
                'name_zh' => '花生',
                'name_vi' => 'Đậu phộng',
                'icon' => '🥜', 
                'sort_order' => 16
            ],
            [
                'code' => 'soybean', 
                'name' => '콩(대두)', 
                'name_en' => 'Soybean',
                'name_ja' => '大豆',
                'name_zh' => '大豆',
                'name_vi' => 'Đậu nành',
                'icon' => '🫘', 
                'sort_order' => 17
            ],
            [
                'code' => 'wheat', 
                'name' => '밀', 
                'name_en' => 'Wheat',
                'name_ja' => '小麦',
                'name_zh' => '小麦',
                'name_vi' => 'Lúa mì',
                'icon' => '🌾', 
                'sort_order' => 18
            ],
            [
                'code' => 'gluten', 
                'name' => '글루텐', 
                'name_en' => 'Gluten',
                'name_ja' => 'グルテン',
                'name_zh' => '麸质',
                'name_vi' => 'Gluten',
                'icon' => '🍞', 
                'sort_order' => 19
            ],
            [
                'code' => 'sesame', 
                'name' => '참깨', 
                'name_en' => 'Sesame',
                'name_ja' => 'ゴマ',
                'name_zh' => '芝麻',
                'name_vi' => 'Mè',
                'icon' => '⚪', 
                'sort_order' => 20
            ],
        ];

        foreach ($allergenIngredients as $ingredient) {
            Ingredient::updateOrCreate(
                ['code' => $ingredient['code']],
                [
                    'type' => 'allergen',
                    'name' => $ingredient['name'],
                    'name_en' => $ingredient['name_en'],
                    'name_ja' => $ingredient['name_ja'],
                    'name_zh' => $ingredient['name_zh'],
                    'name_vi' => $ingredient['name_vi'],
                    'icon' => $ingredient['icon'],
                    'sort_order' => $ingredient['sort_order'],
                    'is_active' => true,
                ]
            );
        }
    }
}