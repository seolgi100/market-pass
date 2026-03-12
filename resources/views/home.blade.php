@extends('layouts.app')

@section('title', __('home') . ' - 전통시장')

@section('content')
@php
use Illuminate\Support\Str;

function storeImageUrl($path) {
    // ✅ fallback은 public/assets (storage 아님)
    $fallback = asset('assets/images/no-image.png');

    if (!$path) return $fallback;

    $path = trim($path);
    if ($path === '') return $fallback;

    $p = ltrim($path, '/');

    // 1) 절대 URL
    if (Str::startsWith($path, ['http://','https://'])) {
        // https://domain/uploads/... -> https://domain/storage/uploads/...
        if (Str::contains($path, '/uploads/')) {
            return str_replace('/uploads/', '/storage/uploads/', $path);
        }
        return $path;
    }

    // 2) public/assets 정적 파일
    if (Str::startsWith($p, 'assets/')) {
        return asset($p); // => /assets/...
    }

    // 3) 업로드 파일 (uploads/.. 는 /storage/uploads/.. 로 접근)
    if (Str::startsWith($p, 'uploads/')) {
        return asset('storage/' . $p); // => /storage/uploads/...
    }

    // 4) 이미 storage/ 로 저장된 경우
    if (Str::startsWith($p, 'storage/')) {
        return asset($p); // => /storage/...
    }

    // 5) 그 외는 안전하게 fallback
    return $fallback;
}
@endphp

<!-- Home Page -->
<div id="home-page" class="page active">
    <div id="home-content">
        <div class="page-header">
            <h1 class="mb-1" style="display:flex; align-items:center; gap:5px"><img src="{{ asset('assets/images/logo.png') }}" style="width:50px" alt="로고">{{ __('market_name') }}</h1>
            <p class="text-sm text-gray-600">{{ __('scan_qr_message') }}</p>
        </div>

        <div class="px-6 py-6">
            <!-- 방문 기록 -->
            @if($viewedStores->count() > 0)
            <div class="mb-8">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-gray-900">{{ __('recently_viewed') }}</h2>
                </div>
                <div class="space-y-3">
                    @foreach($viewedStores as $store)
                    @php
                        $imgPath = $store->images->first()?->image_path;
                        $imgSrc  = storeImageUrl($imgPath);
                        $fallback = asset('assets/images/no-image.png');
                    @endphp
                    <a href="{{ route('store.show', $store->id) }}"
                       onclick="showLoadingIfTranslated()"
                       class="w-full block bg-white rounded-xl shadow-sm p-4 card">
                        <div class="flex gap-4">
                            <div class="store-image-md bg-gray-200 rounded-lg overflow-hidden">
                                <img src="{{ $imgSrc }}"
                                     alt="{{ $store->translated_name ?? $store->name }}"
                                     class="store-image"
                                     onerror="this.onerror=null; this.src='{{ $fallback }}';">
                            </div>
                            <div class="flex-1 text-left">
                                <h3 class="mb-1">{{ $store->translated_name ?? $store->name }}</h3>
                                <p class="text-sm text-gray-600">{{ $store->categoryInfo->translated_name ?? $store->categoryInfo->name }}</p>
                            </div>
                            <svg class="icon text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- 추천 점포 -->
            <div>
                <h2 class="text-gray-900 mb-4">{{ __('featured_stores') }}</h2>
                <div class="grid-2">
                    @foreach($stores as $store)
                    @php
                        $imgPath = $store->images->first()?->image_path;
                        $imgSrc  = storeImageUrl($imgPath);
                        $fallback = asset('assets/images/no-image.png');
                    @endphp
                    <a href="{{ route('store.show', $store->id) }}" onclick="showLoadingIfTranslated()" class="card text-left">
                        <div class="aspect-video bg-gray-200 overflow-hidden">
                            <img src="{{ $imgSrc }}"
                                 alt="{{ $store->translated_name ?? $store->name }}"
                                 class="store-image"
                                 onerror="this.onerror=null; this.src='{{ $fallback }}';">
                        </div>
                        <div class="p-3">
                            <h3 class="text-sm mb-1">{{ $store->translated_name ?? $store->name }}</h3>
                            <p class="text-xs text-gray-500">{{ $store->categoryInfo->translated_name ?? $store->categoryInfo->name }}</p>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>

            <!-- QR 안내 -->
            <div class="mt-8 p-5 bg-orange-50 rounded-xl border border-orange-200">
                <h3 class="text-sm text-orange-900 mb-2">💡 {{ __('qr_guide_title') }}</h3>
                <ol class="text-sm text-orange-800 space-y-1" style="list-style-position: inside; list-style-type: decimal;">
                    <li>{{ __('qr_step_1') }}</li>
                    <li>{{ __('qr_step_2') }}</li>
                    <li>{{ __('qr_step_3') }}</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/search.js') }}"></script>
<script src="{{ asset('assets/js/language.js') }}"></script>
<script src="{{ asset('assets/js/map.js') }}"></script>

<script>
window.addEventListener('load', function() {
    const loadingOverlay = document.getElementById('loading-overlay');
    if (loadingOverlay) loadingOverlay.style.display = 'none';
});

window.addEventListener('pageshow', function(event) {
    const loadingOverlay = document.getElementById('loading-overlay');
    if (loadingOverlay) loadingOverlay.style.display = 'none';
});
</script>
@endpush
