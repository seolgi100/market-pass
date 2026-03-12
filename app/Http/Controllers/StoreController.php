<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\StampEvent;
use App\Models\StampVisit;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StoreController extends Controller
{
    public function show(Request $request, $id)
    {
        $lang = session('locale', 'ko');

        $store = Store::with([
            'building',
            'categoryInfo',
            'products.ingredients',
            'images',
            'paymentMethods'
        ])->findOrFail($id);

        // 번역 적용
        if ($lang !== 'ko') {
            $store->getTranslated($lang);

            if ($store->categoryInfo) {
                $store->categoryInfo->getTranslated($lang);
            }

            if ($store->building) {
                $store->building->getTranslated($lang);
            }

            if ($store->products) {
                $store->products->each(function ($product) use ($lang) {
                    $product->getTranslated($lang);
                });
            }
        }

        $this->recordView($request, $id);

        // ✅ 스탬프 상태(이벤트/방문여부)
        $stamp = $this->getStampStatusForStore($request, (int)$id);

        return view('store-detail', compact('store', 'lang', 'stamp'));
    }

    private function recordView(Request $request, $storeId)
    {
        $viewed = $request->session()->get('viewed_stores', []);

        $viewed = array_diff($viewed, [$storeId]);
        array_unshift($viewed, $storeId);

        $viewed = array_slice($viewed, 0, 10);

        $request->session()->put('viewed_stores', $viewed);
    }

    /**
     * 현재 활성 스탬프 이벤트 기준으로
     * - 이 점포가 이벤트 지정 점포인지
     * - 내가 이 점포를 찍었는지
     * - 내 진행률
     */
    private function getStampStatusForStore(Request $request, int $storeId): array
    {
        // ✅ 활성 이벤트 1개(없으면 null)
        $event = StampEvent::where('is_active', 1)->first();

        if (!$event) {
            return [
                'event' => null,
                'is_designated' => false,
                'is_visited' => false,
                'visited_at' => null,
                'visited_count' => 0,
                'target_count' => 0,
                'progress_percent' => 0,
                'stamp_url' => route('stamp'),
            ];
        }

        // ✅ StampController와 동일한 유저 세션 키로 통일
        $userSession = $this->getUserSession($request);

        // ✅ pivot 기반으로 “지정 점포인지” 확인
        $isDesignated = $event->stores()->where('stores.id', $storeId)->exists();

        // ✅ 내가 이 점포 찍었는지 (컬럼은 user_session)
        $visit = StampVisit::where('event_id', $event->id)
            ->where('store_id', $storeId)
            ->where('user_session', $userSession)
            ->first();

        // ✅ 내 총 방문 개수(지정 점포만 카운트)
        $designatedIds = $event->stores()->pluck('stores.id')->all();

        $visitedCount = StampVisit::where('event_id', $event->id)
            ->where('user_session', $userSession)
            ->whereIn('store_id', $designatedIds)
            ->count();

        $targetCount = (int)($event->target_count ?? 0);
        $progress = ($targetCount > 0)
            ? min(100, ($visitedCount / $targetCount) * 100)
            : 0;

        return [
            'event' => $event,
            'is_designated' => $isDesignated,
            'is_visited' => $visit !== null,
            'visited_at' => $visit?->visited_at,
            'visited_count' => $visitedCount,
            'target_count' => $targetCount,
            'progress_percent' => $progress,
            'stamp_url' => route('stamp'),
        ];
    }

    private function getUserSession(Request $request): string
    {
        // ✅ StampController와 동일하게 stamp_user_id 사용
        if (!$request->session()->has('stamp_user_id')) {
            $request->session()->put('stamp_user_id', Str::uuid()->toString());
        }
        return $request->session()->get('stamp_user_id');
    }
}
