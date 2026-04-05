<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Store;
use Illuminate\Support\Facades\DB;

class StorePaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        $map = [
            '경원닭집' => ['cash', 'card', 'zeropay'],
            '혜성먹골집' => ['cash', 'card'],
            '청과마을' => ['cash', 'card', 'zeropay'],
            '미소패션' => ['cash', 'card'],
            '행복생활' => ['cash', 'card', 'zeropay'],
        ];

        foreach ($map as $storeName => $methodIds) {
            $store = Store::where('name', $storeName)->first();

            if (!$store) {
                continue;
            }

            foreach ($methodIds as $methodId) {
                DB::table('store_payment_methods')->updateOrInsert(
                    [
                        'store_id' => $store->id,
                        'payment_method_id' => $methodId,
                    ],
                    [
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }
}