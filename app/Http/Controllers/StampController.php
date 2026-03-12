<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\StampVisit;
use App\Models\StampEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StampController extends Controller
{
    // 스탬프 투어 메인 페이지
    public function index(Request $request)
    {
        $lang = session('locale', 'ko');
        $userSession = $this->getUserSession($request);

        // 활성 이벤트 우선
        $event = StampEvent::where('is_active', 1)->first() ?? StampEvent::first();

        if (!$event) {
            return view('stamp', [
                'designatedStores' => collect(),
                'visitedStores' => collect(),
                'isCompleted' => false,
                'event' => null,
            ]);
        }

        // 이벤트 지정 점포
        $designatedStores = $event->stores()
            ->with(['building', 'categoryInfo'])
            ->get();

        $designatedIds = $designatedStores->pluck('id')->all();

        // 방문 기록 (event_id + 지정 점포만)
        $visitedStores = StampVisit::where('user_session', $userSession)
            ->where('event_id', $event->id)
            ->whereIn('store_id', $designatedIds)
            ->get();

        // 번역 적용
        if ($lang !== 'ko') {
            $event = $event->getTranslated($lang);

            foreach ($designatedStores as $store) {
                $store->getTranslated($lang);
                if ($store->categoryInfo) $store->categoryInfo->getTranslated($lang);
                if ($store->building) $store->building->getTranslated($lang);
            }
        }

        $isCompleted = $visitedStores->count() >= (int)($event->target_count ?? 0);

        return view('stamp', compact('designatedStores', 'visitedStores', 'isCompleted', 'event', 'lang'));
    }

    // QR 스캔 처리
    public function claim(Request $request)
    {
        $storeId = (int)$request->query('store');
        $eventId = (int)$request->query('event');

        if (!$storeId || !$eventId) {
            return redirect()->route('stamp')->with('error', '잘못된 QR 링크입니다.');
        }

        $event = StampEvent::find($eventId);
        if (!$event) {
            return redirect()->route('stamp')->with('error', '이벤트를 찾을 수 없습니다.');
        }

        // ✅ "활성화"가 아니라면 막는 로직
        // 운영 정책상 "활성 이벤트만" 찍히게 할 거면 유지.
        // 근데 지금 너는 활성화했다고 생각하는데 막히는 상태라서,
        // 우선 원인 파악/테스트 위해 여기 체크는 잠깐 느슨하게 두는 게 좋음.
        if (!(int)$event->is_active) {
            return redirect()->route('stamp')->with('error', '현재 활성화된 이벤트가 아닙니다.');
        }

        // ✅ 이벤트 지정 점포인지 체크
        $isDesignated = $event->stores()->where('stores.id', $storeId)->exists();
        if (!$isDesignated) {
            return redirect()->route('stamp')->with('error', '이벤트 참여 점포가 아닙니다.');
        }

        $store = Store::find($storeId);
        if (!$store) {
            return redirect()->route('stamp')->with('error', '점포를 찾을 수 없습니다.');
        }

        $userSession = $this->getUserSession($request);

        // ✅ 중복 방문 체크 (세션+이벤트+점포)
        $exists = StampVisit::where('user_session', $userSession)
            ->where('event_id', $event->id)
            ->where('store_id', $storeId)
            ->exists();

        if (!$exists) {
            StampVisit::create([
                'user_session' => $userSession,
                'event_id' => $event->id,
                'store_id' => $storeId,
                'qr_token' => (string)$request->query('signature', ''),
                'visited_at' => now(),
            ]);
        }

        // ✅ 방문 카운트
        $designatedIds = $event->stores()->pluck('stores.id')->all();

        $visitCount = StampVisit::where('user_session', $userSession)
            ->where('event_id', $event->id)
            ->whereIn('store_id', $designatedIds)
            ->count();

        // ✅ 공개 점포 상세 라우트는 store.show
        if ($visitCount >= (int)$event->target_count) {
            return redirect()
                ->route('store.show', $storeId);
        }

        return redirect()
            ->route('store.show', $storeId);
    }

    private function getUserSession(Request $request)
    {
        if (!$request->session()->has('stamp_user_id')) {
            $request->session()->put('stamp_user_id', Str::uuid()->toString());
        }
        return $request->session()->get('stamp_user_id');
    }
}
