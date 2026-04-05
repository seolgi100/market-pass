<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StampEvent;
use App\Models\Store;
use Illuminate\Support\Facades\DB;

class StampEventSeeder extends Seeder
{
    public function run(): void
    {
        $event = StampEvent::create([
            'title' => '전통시장 스탬프 투어',
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(30)->toDateString(),
            'target_count' => 4,
            'reward_title' => '시장 투어 기념품',
            'reward_text' => '스탬프 4개 적립 시 기념품을 받을 수 있습니다.',
            'complete_text' => '스탬프 투어를 완료했습니다.',
            'is_active' => true,
        ]);

        $storeNames = ['경원닭집', '혜성먹골집', '청과마을', '행복생활'];

        foreach ($storeNames as $index => $name) {
            $store = Store::where('name', $name)->first();

            if (!$store) {
                continue;
            }

            DB::table('stamp_event_store')->updateOrInsert(
                [
                    'stamp_event_id' => $event->id,
                    'store_id' => $store->id,
                ],
                [
                    'display_order' => $index + 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}