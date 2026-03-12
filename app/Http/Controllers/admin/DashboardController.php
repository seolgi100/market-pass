<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // ✅ 오늘 0시
        $today = now()->startOfDay();

        // ✅ 핵심 지표
        $stores = (int) DB::table('stores')->count();
        $storesToday = (int) DB::table('stores')->where('created_at', '>=', $today)->count();

        $products = (int) DB::table('products')->count();
        $productsToday = (int) DB::table('products')->where('created_at', '>=', $today)->count();

        $categories = (int) DB::table('categories')->count();

        // ⚠️ 미분류 기준: stores.category 가 NULL/'' 인 경우 (너 스키마가 category 문자열이라 이게 맞음)
        $uncategorizedStores = (int) DB::table('stores')
            ->where(function ($q) {
                $q->whereNull('category')->orWhere('category', '');
            })
            ->count();

        // ✅ 대표상품 없는 점포: products에 store_id가 없는 stores
        $storesNoProducts = (int) DB::table('stores')
            ->leftJoin('products', 'products.store_id', '=', 'stores.id')
            ->whereNull('products.id')
            ->count();

        // ✅ 스탬프 이벤트(활성/전체)
        $activeStampEvents = (int) DB::table('stamp_events')->where('is_active', 1)->count();
        $stampEvents = (int) DB::table('stamp_events')->count();

        // ✅ “활성 스탬프”는 보통 활성 이벤트에 지정된 점포 수를 의미하게 잡는게 자연스러움
        // (원하면 다른 정의로 바꿔도 됨)
        $activeEventId = DB::table('stamp_events')->where('is_active', 1)->value('id');

        $activeStamps = 0;
        if ($activeEventId) {
            $activeStamps = (int) DB::table('stamp_event_store')
                ->where('stamp_event_id', $activeEventId)
                ->count();
        }

        $stats = [
            'stores' => $stores,
            'stores_today' => $storesToday,
            'products' => $products,
            'products_today' => $productsToday,
            'active_stamps' => $activeStamps,
            'stamp_events' => $activeStampEvents, // “진행중 이벤트” 숫자
            'categories' => $categories,
            'uncategorized_stores' => $uncategorizedStores,
            'stores_no_products' => $storesNoProducts,
        ];

        // ✅ 최근 등록된 점포
        $latestStores = DB::table('stores as s')
            ->leftJoin('buildings as b', 'b.id', '=', 's.building_id')
            ->select([
                's.id',
                's.name',
                's.number',
                's.created_at',
                DB::raw('b.name as building_name'),
            ])
            ->orderByDesc('s.id')
            ->limit(5)
            ->get();

        // ✅ 최근 등록된 상품
        $latestProducts = DB::table('products as p')
            ->leftJoin('stores as s', 's.id', '=', 'p.store_id')
            ->select([
                'p.id',
                'p.name',
                'p.price',
                'p.store_id',
                DB::raw('s.name as store_name'),
            ])
            ->orderByDesc('p.id')
            ->limit(5)
            ->get();

        /**
         * ✅ 스탬프 현황
         * issued  = 방문 기록 총 개수
         * claimed = “완료”는 정의가 필요함
         *
         * 간단하게: "목표 개수(target_count)를 채운 user_session 수"를 완료로 본다.
         * (활성 이벤트 기준)
         */
        $stampStatus = ['issued' => 0, 'claimed' => 0];

        if ($activeEventId) {
            $issued = (int) DB::table('stamp_visits')
                ->where('event_id', $activeEventId)
                ->count();

            $targetCount = (int) DB::table('stamp_events')
                ->where('id', $activeEventId)
                ->value('target_count');

            $claimed = 0;
            if ($targetCount > 0) {
                // 지정 점포만 카운트해서 완료 판정
                $designatedIds = DB::table('stamp_event_store')
                    ->where('stamp_event_id', $activeEventId)
                    ->pluck('store_id')
                    ->all();

                if (!empty($designatedIds)) {
                    $claimed = (int) DB::table('stamp_visits')
                        ->select('user_session')
                        ->where('event_id', $activeEventId)
                        ->whereIn('store_id', $designatedIds)
                        ->groupBy('user_session')
                        ->havingRaw('COUNT(DISTINCT store_id) >= ?', [$targetCount])
                        ->count();
                }
            }

            $stampStatus = ['issued' => $issued, 'claimed' => $claimed];
        }

        return view('admin.dashboard', compact('stats', 'latestStores', 'latestProducts', 'stampStatus'));
    }
}
