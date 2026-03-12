@extends('layouts.app')

@section('title', __('map') . ' - 전통시장')

@section('content')
<div id="map-page" class="page active">
    <!-- 헤더 -->
    <div class="page-header gradient">
        <div class="flex items-center gap-3">
            <svg class="icon-xl text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
            </svg>
            <h1 class="text-white">{{ __('map') }}</h1>
        </div>
    </div>

    <!-- 건물 선택 버튼 (스크롤 가능) -->
    <div class="bg-white border-b px-6 py-4 category-area">
        <div class="category-scroll-container" id="buildingContainer">
            <button class="category-btn btn-primary" data-section="전체">{{ __('all') }}</button>
            @foreach($buildings as $building)
            <button class="category-btn btn-secondary" data-section="{{ $building->id }}">
                {{ $building->translated_name ?? $building->name }}
            </button>
            @endforeach
        </div>
    </div>

    <!-- 카테고리 범례 -->
    <div id="legend-container" class="px-6 py-4 bg-white mb-4 hidden">
        <div id="legend-content"></div>
    </div>

    <!-- 지도 콘텐츠 -->
    <div class="px-6 pb-6 flex justify-center items-start" style="display: flex; justify-content: center; align-items: center; min-height: 60vh; padding: 24px;">
        <div id="map-content"></div>
    </div>
</div>

<!-- 점포 정보 모달 -->
<div id="store-modal" class="modal-overlay hidden">
    <div class="modal-content">
        <div class="flex items-start justify-between mb-4">
            <div>
                <p class="text-sm text-gray-500 mb-1">
                    <span id="modal-section"></span> <span id="modal-position"></span>{{ __('store_number') }}
                </p>
                <h3 class="text-gray-900" id="modal-name"></h3>
            </div>
            <button onclick="closeStoreModal()" class="text-gray-400">
                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="space-y-3">
            <div class="flex items-center gap-2">
                <div id="modal-category-badge" class="w-4 h-4 rounded"></div>
                <p class="text-sm text-gray-700" id="modal-category"></p>
            </div>
        </div>
        <a id="modal-store-link" href="#" class="btn btn-primary w-full mt-4" style="padding: 12px; display: block; text-align: center;">
            {{ __('view_details') }}
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script>

window.translations = {
    all: '{{ __("all") }}',
    view_details: '{{ __("view_details") }}',
    store_number: '{{ __("store_number") }}',
    category: '{{ __("category") }}',
    reset_filter: '{{ __("reset_filter") }}',
    stairs: '{{ __("stairs") }}',
    market_square: '{{ __("market_square") }}',
    north: '{{ __("north") }}',
    south: '{{ __("south") }}',
    east: '{{ __("east") }}',
    west: '{{ __("west") }}'
};

window.buildingNameMap = {
    'A': '{{ $buildings->where("id", "A")->first()->translated_name ?? "가동" }}',
    'B': '{{ $buildings->where("id", "B")->first()->translated_name ?? "나동" }}',
    'C': '{{ $buildings->where("id", "C")->first()->translated_name ?? "다동" }}',
    'D': '{{ $buildings->where("id", "D")->first()->translated_name ?? "라동" }}'
};

window.categoryColors = {
@foreach($categories as $category)
    '{{ $category->name }}': '{{ $category->color }}',
@endforeach
};

window.categoryTranslations = {
@foreach($categories as $category)
    '{{ $category->name }}': '{{ $category->translated_name ?? $category->name }}',
@endforeach
};

window.sectionData = {
@foreach($buildings as $building)
    '{{ $building->id }}': [
        @php
            $buildingStores = $stores->get($building->id, collect([]));
        @endphp
        @foreach($buildingStores as $store)
            {
                id: {{ $store->id }},
                name: '{{ addslashes($store->translated_name ?? $store->name) }}',
                category: '{{ $store->categoryInfo->name }}',
                number: {{ $store->number }},
                building: {
                    id: '{{ $store->building_id }}',
                    name: '{{ $store->building->name }}'
                },
                category_info: {
                    name: '{{ $store->categoryInfo->name }}',
                    color: '{{ $store->categoryInfo->color }}'
                },
                translated: {
                    name: '{{ addslashes($store->translated_name ?? $store->name) }}',
                    category: '{{ $store->categoryInfo->translated_name ?? $store->categoryInfo->name }}',
                    building: '{{ $store->building->translated_name ?? $store->building->name }}'
                }
            },
        @endforeach
    ],
@endforeach
};

</script>
<script src="{{ asset('assets/js/map.js') }}"></script>
@endpush