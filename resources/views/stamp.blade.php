@extends('layouts.app')

@section('title', __('stamp_tour') . ' - 전통시장')

@section('content')
@php
    // ✅ 이벤트 기준 값 (없을 경우 기본값)
    $target = max(1, (int) ($event->target_count ?? 8));
    $visited = $visitedStores->count();
    
    $percent = min(100, ($visited / $target) * 100);
    $remaining = max(0, $target - $visited);

    $displayRewardTitle = $lang === 'ko' 
        ? ($event->reward_title ?? __('stamp_reward'))
        : ($event->translated_reward_title ?? $event->reward_title ?? __('stamp_reward'));
        
    $displayRewardText = $lang === 'ko'
        ? ($event->reward_text ?? __('stamp_reward_desc'))
        : ($event->translated_reward_text ?? $event->reward_text ?? __('stamp_reward_desc'));

    $displayCompleteText = $lang === 'ko'
        ? ($event->complete_text ?? __('stamp_tour_complete'))
        : ($event->translated_complete_text ?? $event->complete_text ?? __('stamp_tour_complete'));

@endphp

<div id="stamp-page" class="page active">
    <div class="page-header gradient">
        <div class="flex items-center gap-3 mb-2">
            <svg class="icon-xl text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
            <h1 class="text-white">{{ __('stamp_tour') }}</h1>
        </div>

        <div class="flex items-center gap-2 mb-4" style="color: rgba(255,255,255,0.9)">
            <svg class="icon-sm" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>

            <p class="text-sm">
                {{ __('stamp_period') }}:
                {{ optional($event->start_date)->format('Y.m.d') }}
                ~
                {{ optional($event->end_date)->format('Y.m.d') }}
            </p>
        </div>

        <div class="progress-bar">
            <div class="progress-fill" style="width: {{ $percent }}%"></div>
        </div>

        <p class="text-sm" style="color: rgba(255,255,255,0.9)">
            {{ $visited }}/{{ $target }} {{ __('stamp_completed_count') }}
        </p>
    </div>

    @if(session('success'))
        <div class="px-6 pt-4">
            <div class="p-4 bg-green-50 border border-green-200 rounded-lg">
                <p class="text-green-800 text-sm">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="px-6 pt-4">
            <div class="p-4 bg-red-50 border border-red-200 rounded-lg">
                <p class="text-red-800 text-sm">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    @if(session('info'))
        <div class="px-6 pt-4">
            <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <p class="text-blue-800 text-sm">{{ session('info') }}</p>
            </div>
        </div>
    @endif

    <div class="px-6 py-6">
        @php
            $completeText = $event->translated_complete_text
                ?: ($event->complete_text ?: __('stamp_complete_default'));
        @endphp

        <div style="
            background: #FFF9F5; 
            border: 2px solid #f89f6c; 
            border-radius: 20px; 
            padding: 20px;
            margin-bottom: 24px;
            box-shadow: 0 4px 12px rgba(255, 107, 0, 0.05);
        ">
            <div class="flex items-start gap-4">
                <div style="
                    width: 48px; height: 48px; 
                    background: #FF7E36; 
                    border-radius: 14px; 
                    display: flex; align-items: center; justify-content: center;
                    flex-shrink: 0;
                    box-shadow: 0 4px 10px rgba(255, 126, 54, 0.3);
                ">
                    <svg style="width: 24px; height: 24px; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
                    </svg>
                </div>

                <div class="flex-1">
                    @if($remaining <= 0)
                        {{-- 완료 상태 --}}
                        <h2 style="font-size: 18px; font-weight: 800; color: #432818; margin-bottom: 4px; letter-spacing: -0.5px;">
                            {{__('stamp_tour_complete')}}
                        </h2>
                        <p style="font-size: 14px; color: #7F5539; line-height: 1.5; margin-bottom: 12px;">
                            {{ $displayCompleteText }}
                        </p>
                        
                    @else
                        {{-- ✅ 진행중 상태 --}}
                        <h2 style="font-size: 18px; font-weight: 800; color: #432818; margin-bottom: 4px; letter-spacing: -0.5px;">
                            {{ $displayRewardTitle }}
                        </h2>
                        <p style="font-size: 14px; color: #7F5539; line-height: 1.5; margin-bottom: 12px;">
                            {{ $displayRewardText }}
                        </p>
                        
                        <div style="
                            display: inline-flex; align-items: center;
                            background: #FFF0E6; color: #FF7E36; 
                            border: 1px solid #FFD8BF;
                            font-size: 12px; font-weight: 700; 
                            padding: 4px 10px; border-radius: 6px;
                        ">
                            <span style="margin-right: 4px;">🎯</span> {{ $remaining }}{{ __('stamp_remaining') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div>
            <h2 class="text-gray-800 mb-4">{{ __('my_stamps') }}</h2>
            <div class="grid-2">
                @foreach($designatedStores as $index => $store)

                    @php
                        $visit = $visitedStores->firstWhere('store_id', $store->id);
                        $isCompleted = $visit !== null;
                        $displayName = $store->translated_name ?? $store->name;
                        $displayLocation = ($store->building->translated_name ?? $store->building->name) . ' ' . $store->number . __('store_number');
                        $completeText =
                            ($lang ?? 'ko') === 'ko'
                                ? ($event->complete_text ?? __('stamp_complete_default'))
                                : (($event->translated_complete_text ?? null) ?: ($event->complete_text ?? __('stamp_complete_default')));
                    @endphp

                    <button onclick="showStoreLocation('{{ $displayName }}', '{{ $displayLocation }}')"
                            class="stamp-card {{ $isCompleted ? 'completed' : 'incomplete' }}">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-sm text-gray-500">#{{ $index + 1 }}</span>

                            @if($isCompleted)
                                <svg class="icon-lg text-orange-600" fill="currentColor" stroke="currentColor" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10" fill="#ffedd5"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" fill="none" d="M9 12l2 2 4-4"/>
                                </svg>
                            @else
                                <svg class="icon-lg text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10" stroke-width="2"/>
                                </svg>
                            @endif
                        </div>

                        @if($isCompleted)
                            <div class="text-left">
                                <p class="text-sm mb-1 font-medium">{{ $displayName }}</p>
                                <p class="text-xs text-gray-500">{{ $visit->visited_at->format('Y.m.d') }}</p>
                            </div>
                        @else
                            <div class="text-left">
                                <p class="text-sm text-gray-600 mb-1">{{ $displayName }}</p>
                                <p class="text-xs text-gray-400">{{ __('not_visited') }}</p>
                            </div>
                        @endif
                    </button>
                @endforeach
            </div>
        </div>

        <div class="mt-8 p-5 bg-blue-50 rounded-xl">
            <h3 class="text-sm text-blue-900 mb-3">📌 {{ __('stamp_guide_title') }}</h3>
            <div class="space-y-3 text-sm text-blue-800">
                <div>
                    <p style="font-weight: 500; margin-bottom: 4px;">{{ __('stamp_how_to') }}</p>
                    <ol style="list-style-position: inside; list-style-type: decimal; color: #1e40af;">
                        <li>{{ __('stamp_step_1') }}</li>
                        <li>{{ __('stamp_step_2') }}</li>
                        <li>{{ __('stamp_step_3') }}</li>
                    </ol>
                </div>
                <div style="padding-top: 8px; border-top: 1px solid rgba(147, 197, 253, 0.5);">
                    <p class="text-xs" style="color: #2563eb;">
                        {{ __('stamp_notice') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="location-modal" class="modal-overlay hidden">
    <div class="modal-content">
        <div class="flex items-start justify-between mb-4">
            <div class="flex items-center gap-2">
                <svg class="icon text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <h3 class="text-gray-900">{{ __('store_location') }}</h3>
            </div>

            <button onclick="closeLocationModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="space-y-2">
            <p class="text-gray-900 font-medium" id="modal-store-name"></p>
            <div class="flex items-center gap-2 bg-orange-50 rounded-lg px-4 py-3">
                <svg class="icon-sm text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <p class="text-sm text-orange-900" id="modal-store-location"></p>
            </div>
        </div>

        <button onclick="closeLocationModal()" class="btn btn-primary w-full mt-4" style="padding: 12px;">
            {{ __('confirm') }}
        </button>
    </div>
</div>
@endsection

@push('scripts')
<script>
// 점포 위치 모달 표시
function showStoreLocation(name, location) {
    document.getElementById('location-modal').classList.remove('hidden');
    document.getElementById('modal-store-name').textContent = name;
    document.getElementById('modal-store-location').textContent = location;
}

// 위치 모달 닫기
function closeLocationModal() {
    document.getElementById('location-modal').classList.add('hidden');
}

// 모달 외부 클릭시 닫기
document.addEventListener('click', function(e) {
    if (e.target.id === 'location-modal') {
        closeLocationModal();
    }
});
</script>
@endpush