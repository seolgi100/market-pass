<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaymentMethod;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        $methods = [
            [
                'id' => 'cash',
                'name' => '현금',
                'name_en' => 'Cash',
                'name_ja' => '現金',
                'name_zh' => '现金',
                'name_vi' => 'Tiền mặt',
                'available_for_foreigners' => true,
                'display_order' => 1,
            ],
            [
                'id' => 'card',
                'name' => '카드',
                'name_en' => 'Card',
                'name_ja' => 'カード',
                'name_zh' => '银行卡',
                'name_vi' => 'Thẻ',
                'available_for_foreigners' => true,
                'display_order' => 2,
            ],
            [
                'id' => 'zeropay',
                'name' => '제로페이',
                'name_en' => 'ZeroPay',
                'name_ja' => 'ゼロペイ',
                'name_zh' => 'ZeroPay',
                'name_vi' => 'ZeroPay',
                'available_for_foreigners' => false,
                'display_order' => 3,
            ],
        ];

        foreach ($methods as $method) {
            PaymentMethod::updateOrCreate(
                ['id' => $method['id']],
                $method
            );
        }
    }
}