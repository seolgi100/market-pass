@extends('layouts.app')

@section('title', __('search') . ' - 전통시장')

@section('content')
<div id="search-page" class="page active">
    <!-- 헤더 -->
    <div class="page-header">
        <h1 class="mb-4">{{ __('search') }}</h1>
        <form action="{{ route('search') }}" method="GET" class="relative">
            <svg class="icon input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input
                type="text"
                name="q"
                value="{{ $query }}"
                placeholder="{{ __('search_placeholder') }}"
                class="input input-with-icon"
            />
            <input type="hidden" name="category" value="{{ $categoryFilter }}">
        </form>
    </div>

    <!-- 카테고리 필터 -->
    <div class="px-6 py-4 bg-white border-b category-area">
        <div class="category-scroll-container" id="categoryContainer">
            <a href="{{ route('search', ['q' => $query]) }}"
               class="category-btn {{ empty($categoryFilter) ? 'btn-primary' : 'btn-secondary' }}"
               data-category="">
                {{ __('all') }}
            </a>

            @foreach($categories as $category)
            <a href="{{ route('search', ['q' => $query, 'category' => $category->id]) }}"
               class="category-btn {{ $categoryFilter == $category->id ? 'btn-primary' : 'btn-secondary' }}"
               data-category="{{ $category->id }}">
                <span class="emoji">{{ $category->icon }}</span>
                <span>{{ $category->translated_name ?? $category->name }}</span>
            </a>
            @endforeach
        </div>
    </div>

    <!-- 검색 결과 -->
    <div class="px-6 py-4">
        <p class="text-sm text-gray-600 mb-4">
            {{ __('total') }} <span class="text-orange-600 font-bold">{{ $stores->total() }}</span>{{ __('total_stores') }}
        </p>

        @if($stores->count() > 0)
        <div class="space-y-4">
            @foreach($stores as $store)
            <a href="{{ route('store.show', $store->id) }}" class="block bg-white rounded-xl shadow-sm overflow-hidden card">
                <div class="flex gap-4 p-4">
                    <!-- 이미지 -->
                    <div class="store-image-md bg-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                        @if($store->images->first())
                            @php
                                $p = $store->images->first()->image_path; // ex) uploads/stores/317/...
                                // uploads/... 이면 공개 URL은 /storage/uploads/...
                                $img = \Illuminate\Support\Str::startsWith($p, ['uploads/', '/uploads/'])
                                    ? asset('storage/' . ltrim($p, '/'))
                                    : ( \Illuminate\Support\Str::startsWith($p, ['http://','https://','/'])
                                        ? $p
                                        : asset($p)
                                      );
                            @endphp
                            <img src="{{ $img }}"
                                 alt="{{ $store->translated_name ?? $store->name }}"
                                 class="store-image"
                                 onerror="this.onerror=null; this.src='{{ asset('assets/images/no-image.png') }}';">
                        @else
                            <img src="{{ asset('assets/images/no-image.png') }}"
                                alt="{{ $store->translated_name ?? $store->name }}"
                                class="store-image">
                        @endif
                    </div>

                    <!-- 정보 -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between mb-1">
                            <h3 class="font-bold text-gray-900">{{ $store->translated_name ?? $store->name }}</h3>
                            <span class="text-xs px-2 py-1 rounded-full flex-shrink-0 ml-2"
                                  style="background-color: {{ $store->categoryInfo->color }}20; color: {{ $store->categoryInfo->color }};">
                                {{ $store->categoryInfo->translated_name ?? $store->categoryInfo->name }}
                            </span>
                        </div>

                        <div class="flex items-center gap-2 text-xs text-gray-500">
                            <svg class="icon-sm" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>{{ $store->building->translated_name ?? $store->building->name }} {{ $store->number }}{{ __('store_number') }}</span>
                        </div>
                    </div>

                    <!-- 화살표 -->
                    <svg class="icon text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </a>
            @endforeach
        </div>

        <!-- 페이지네이션 -->
        @if($stores->hasPages())
        <div class="flex items-center justify-between mt-6 px-4 py-4 bg-white rounded-xl shadow-sm">
            <a href="{{ $stores->previousPageUrl() }}"
               onclick="if (!this.classList.contains('pointer-events-none')) { showLoadingIfTranslated(); }"
               class="flex flex-row items-center gap-2 px-6 py-3 rounded-lg transition-all whitespace-nowrap
                    {{ $stores->onFirstPage()
                        ? 'opacity-30 pointer-events-none text-gray-400'
                        : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 active:scale-95' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                <span class="font-medium">{{ __('previous') }}</span>
            </a>

            <div class="text-center">
                <div class="text-2xl font-bold text-orange-600">{{ $stores->currentPage() }}</div>
                <div class="text-xs text-gray-500 mt-1 whitespace-nowrap">/ {{ $stores->lastPage() }} {{ __('page') }}</div>
            </div>

            <a href="{{ $stores->nextPageUrl() }}"
               onclick="if (!this.classList.contains('pointer-events-none')) { showLoadingIfTranslated(); }"
               class="flex flex-row items-center gap-2 px-6 py-3 rounded-lg transition-all whitespace-nowrap
                    {{ !$stores->hasMorePages()
                        ? 'opacity-30 pointer-events-none text-gray-400'
                        : 'bg-orange-600 text-white hover:bg-orange-700 active:scale-95' }}">
                <span class="font-medium">{{ __('next') }}</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        @endif

        @else
        <div class="text-center py-12">
            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-gray-500">{{ __('no_results') }}</p>
            <a href="{{ route('search') }}" class="btn btn-secondary mt-4">
                {{ __('view_all') }}
            </a>
        </div>
        @endif
    </div>
</div>

{{-- 로딩 오버레이가 실제로 존재하는지부터 확인 필요. 일단 유지 --}}
<x-loading />

@endsection

@push('scripts')
<script>
window.currentLang = @json(session('locale', 'ko'));

function getLoadingEl() {
    return document.getElementById('loading-overlay')
        || document.getElementById('loadingOverlay')
        || document.querySelector('.loading-overlay');
}

function showLoadingIfTranslated() {
    if (window.currentLang !== 'ko') {
        const el = getLoadingEl();
        if (el) el.style.display = 'flex';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const categoryContainer = document.getElementById('categoryContainer');
    if (!categoryContainer) return;

    const activeCategory = categoryContainer.querySelector('.btn-primary');
    if (activeCategory) {
        const containerWidth = categoryContainer.offsetWidth;
        const buttonLeft = activeCategory.offsetLeft;
        const buttonWidth = activeCategory.offsetWidth;
        categoryContainer.scrollLeft = buttonLeft - (containerWidth / 2) + (buttonWidth / 2);
    }

    document.querySelectorAll('.category-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            sessionStorage.setItem('categoryScrollPos', categoryContainer.scrollLeft);
            showLoadingIfTranslated();
        });
    });
});

window.addEventListener('load', function() {
    const el = getLoadingEl();
    if (el) el.style.display = 'none';
});
</script>
@endpush

@push('styles')
<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.category-scroll-container { scroll-behavior: smooth; }
</style>
@endpush
