<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\StampEvent;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StampEventController extends Controller
{
    public function edit(Request $request)
{
    $event = StampEvent::first();

    if (!$event) {
        $event = StampEvent::create([
            'title' => '스탬프 투어',
            'target_count' => 8,
            'reward_title' => '완주 보상',
            'reward_text' => '8개 점포를 모두 방문하면 전통시장 상품권을 받을 수 있습니다!',
            'is_active' => false,
        ]);
    }

    $q = trim((string) $request->query('q', ''));

    $storesQuery = Store::query()
        ->with(['building'])
        ->leftJoin('stamp_event_store as ses', function ($join) use ($event) {
            $join->on('stores.id', '=', 'ses.store_id')
                 ->where('ses.stamp_event_id', '=', $event->id);
        })
        ->select('stores.*')
        ->addSelect(DB::raw('CASE WHEN ses.store_id IS NULL THEN 0 ELSE 1 END as is_selected'))
        ->addSelect('ses.display_order as selected_order');

    if ($q !== '') {
        $storesQuery->where(function ($qq) use ($q) {
            $qq->where('stores.name', 'like', "%{$q}%");
            if (is_numeric($q)) {
                $qq->orWhere('stores.id', (int)$q)
                   ->orWhere('stores.number', (int)$q);
            }
        });
    }

    // ✅ 선택된 점포가 먼저 (1페이지에 뜸)
    // ✅ 선택된 점포는 display_order(선택순서) 우선
    $stores = $storesQuery
        ->orderByDesc('is_selected')
        ->orderByRaw('CASE WHEN selected_order IS NULL THEN 999999 ELSE selected_order END ASC')
        ->orderByDesc('stores.id')
        ->paginate(20)
        ->withQueryString();

    $selectedStoreIds = $event->stores()->pluck('stores.id')->toArray();

    return view('admin.stamp_event.edit', compact('event', 'stores', 'selectedStoreIds', 'q'));
}

    public function update(Request $request)
    {

        $event = StampEvent::firstOrFail();

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'target_count' => ['required', 'integer', 'min:1', 'max:999'],
            'reward_title' => ['nullable', 'string', 'max:255'],
            'reward_text' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],

            // ✅ stores는 "있을 때만" 처리할 거라 validation은 유지
            'stores' => ['nullable', 'array'],
            'stores.*' => ['integer', 'exists:stores,id'],
            'complete_text' => ['nullable', 'string'],
        ]);

        // ✅ active 1개만 유지
        $isActive = (bool)($request->input('is_active', false));
        if ($isActive) {
            StampEvent::where('id', '!=', $event->id)->update(['is_active' => false]);
        }

        $event->update([
            'title' => $data['title'],
            'start_date' => $data['start_date'] ?? null,
            'end_date' => $data['end_date'] ?? null,
            'target_count' => $data['target_count'],
            'reward_title' => $data['reward_title'] ?? null,
            'reward_text' => $data['reward_text'] ?? null,
            'is_active' => $isActive,
            'complete_text' => $data['complete_text'] ?? null,
        ]);

        if ($request->has('stores')) {

    // ✅ 1️⃣ 여기! 중복 제거 + 타입 보정
    $storeIds = array_values(array_unique(
        array_map('intval', $data['stores'] ?? [])
    ));

    $sync = [];
    foreach ($storeIds as $idx => $sid) {
        $sync[$sid] = ['display_order' => $idx + 1];
    }

    $event->stores()->sync($sync);
}


        // ✅ 검색중이었으면 검색어 유지해서 돌아가기(편의)
        return redirect()
            ->route('admin.stamp_event.edit', ['q' => $request->query('q')])
            ->with('ok', '스탬프 이벤트가 저장되었습니다.');
    }
}
