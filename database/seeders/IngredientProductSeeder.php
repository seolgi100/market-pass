<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Ingredient;
use Illuminate\Support\Facades\DB;

class IngredientProductSeeder extends Seeder
{
    public function run(): void
    {
        $map = [
            '생닭' => ['chicken'],
            '오리' => ['duck'],
            '백숙' => ['chicken'],
            '백반' => ['soybean'],
            '김치찌개' => ['pork', 'soybean'],
            '된장찌개' => ['soybean'],
        ];

        foreach ($map as $productName => $ingredientCodes) {
            $product = Product::where('name', $productName)->first();

            if (!$product) continue;

            foreach ($ingredientCodes as $code) {
                $ingredient = Ingredient::where('code', $code)->first();

                if (!$ingredient) continue;

                DB::table('ingredient_product')->updateOrInsert(
                    [
                        'product_id' => $product->id,
                        'ingredient_id' => $ingredient->id,
                    ],
                    [
                        'note' => null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }
}