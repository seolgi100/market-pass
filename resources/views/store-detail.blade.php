@extends('layouts.app')

@section('title', ($store->translated_name ?? $store->name) . ' - 전통시장')

@section('content')
@php
  use Illuminate\Support\Str;

  $fallback = asset('assets/images/no-image.png');

  $img = $store->images->first();
  $path = $img?->image_path;
  $src = null;

  if ($path) {
    $path = trim($path);
    $pathNoSlash = ltrim($path, '/');

    if (Str::startsWith($path, ['http://','https://'])) {
      // https://domain/uploads/... -> https://domain/storage/uploads/...
      $src = Str::contains($path, '/uploads/')
        ? str_replace('/uploads/', '/storage/uploads/', $path)
        : $path;

    } elseif (Str::startsWith($pathNoSlash, 'assets/')) {
      // public/assets/...
      $src = asset($pathNoSlash);

    } elseif (Str::startsWith($pathNoSlash, 'uploads/')) {
      // storage link (/storage/uploads/...)
      $src = asset('storage/' . $pathNoSlash);

    } elseif (Str::startsWith($pathNoSlash, 'storage/')) {
      // 이미 storage/ 로 저장된 경우
      $src = asset($pathNoSlash);

    } else {
      // 그 외는 업로드라고 가정
      $src = asset('storage/' . $pathNoSlash);
    }
  }

  $lang = session('locale', 'ko');
@endphp

{{-- 언어 미선택(localStorage locale 없음)이면 언어 선택으로 이동 --}}
<script>
(function () {
  try {
    const lang = localStorage.getItem('locale');
    if (lang) return;

    const next = location.pathname + location.search;
    location.replace(`/language/pick?next=${encodeURIComponent(next)}`);
  } catch (e) {
    // localStorage 막히면 그냥 통과
  }
})();
</script>

<div class="page active">

    <!-- 상단 이미지 -->
    <div class="store-image-container store-image-lg relative">
        <img
            src="{{ $src ?: $fallback }}"
            alt="{{ $store->translated_name ?? $store->name }}"
            class="store-image"
            onerror="this.onerror=null; this.src='{{ $fallback }}';"
        >

        <!-- 뒤로가기 버튼 -->
        <a href="javascript:history.back()" class="back-button">
            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
    </div>

    <!-- 내용 -->
    <div class="px-6 py-6">

        @if(session('success'))
            <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                <p class="text-green-800 text-sm">{{ session('success') }}</p>
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                <p class="text-red-800 text-sm">{{ session('error') }}</p>
            </div>
        @endif
        @if(session('info'))
            <div class="mb-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <p class="text-blue-800 text-sm">{{ session('info') }}</p>
            </div>
        @endif

        <div class="mb-6">
            <div class="mb-2">
                <span class="badge badge-orange">{{ $store->categoryInfo->translated_name ?? $store->categoryInfo->name }}</span>
            </div>
            <h1 class="text-gray-900 mb-2">{{ $store->translated_name ?? $store->name }}</h1>
            <p class="text-gray-600">{{ $store->translated_description ?? $store->description }}</p>
        </div>

        <div class="space-y-4 mb-6 pb-6 border-b">
            <div class="flex items-start gap-3">
                <svg class="icon text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <p class="text-sm text-gray-600">{{ $store->building->translated_name ?? $store->building->name }} {{ $store->number }}{{ __('store_number') }}</p>
            </div>

            @if($store->phone)
            <div class="flex items-center gap-3">
                <svg class="icon text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                <a href="tel:{{ $store->phone }}" class="text-sm text-gray-600 hover:text-orange-600">
                    {{ $store->phone }}
                </a>
            </div>
            @endif

            @if($store->opening_hours)
            <div class="flex items-center gap-3">
                <svg class="icon text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-sm text-gray-600">{{ $store->opening_hours }}</p>
            </div>
            @endif
        </div>

        @if($store->products->count() > 0)
        <div class="mb-6">
            <h2 class="text-gray-900 mb-3">{{ __('featured_products') }}</h2>
            <div class="space-y-3">
                @foreach($store->products as $product)
                    @php
                        // ✅ 모든 재료 확인
                        $hasIngredients = $product->ingredients->count() > 0;
                    @endphp
                    
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center gap-3 flex-1">
                            <span class="text-gray-900">{{ $product->translated_name ?? $product->name }}</span>
                            
                            @if($hasIngredients)
                            <!-- 알레르기 아이콘 버튼 -->
                            <button 
                                onclick="showIngredientModal({{ $product->id }})"
                                class="ingredient-icon-btn"
                                title="{{ __('ingredient_info') }}"
                            >
                                <span class="text-lg">⚠️</span>
                            </button>
                            @endif
                        </div>
                        <span class="text-orange-600">{{ number_format($product->price) }}{{ __('currency') }}</span>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        @if($store->paymentMethods->count() > 0)
        <div>
            <h2 class="text-gray-900 mb-3">{{ __('payment_methods') }}</h2>
            <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-lg">
                <svg class="icon text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
                <div class="flex flex-wrap gap-2">
                    @php
                        $methods = $lang === 'ko'
                            ? $store->paymentMethods
                            : $store->paymentMethods->filter(fn($m) => $m->available_for_foreigners);
                    @endphp
                    @foreach($methods as $method)
                        <span class="px-3 py-1 bg-white text-gray-700 rounded-full text-sm border">
                            {{ $method->getTranslatedName($lang) }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

    </div>
</div>

<!-- 재료 정보 모달 -->
<div id="ingredient-modal" class="modal-overlay hidden">
    <div class="modal-content">
        <div class="flex items-start justify-between mb-4">
            <div>
                <h3 class="text-gray-900 mb-1" id="modal-product-name"></h3>
                <p class="text-sm text-gray-500">{{ __('ingredient_info') }}</p>
            </div>
            <button onclick="closeIngredientModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        <div id="modal-ingredient-list" class="space-y-2 mb-4">
            <!-- JavaScript로 동적 생성 -->
        </div>
        
        <button onclick="closeIngredientModal()" class="btn btn-primary w-full">
            {{ __('close') }}
        </button>
    </div>
</div>

@push('scripts')
<script>
// 페이지 로드 시 active 상태 설정
document.addEventListener('DOMContentLoaded', function() {
    // 모든 nav 링크에서 active 제거
    document.querySelectorAll('.nav-item').forEach(item => {
        item.classList.remove('active');
    });
});

// 페이지 로드 시 로딩 숨기기
window.addEventListener('load', function() {
    const loadingOverlay = document.getElementById('loading-overlay');
    if (loadingOverlay) {
        loadingOverlay.style.display = 'none';
    }
});

// 페이지 표시 시에도 로딩 숨기기 (뒤로가기 포함)
window.addEventListener('pageshow', function(event) {
    const loadingOverlay = document.getElementById('loading-overlay');
    if (loadingOverlay) {
        loadingOverlay.style.display = 'none';
    }
});

// 상품별 재료 정보 데이터 (모든 재료)
const productIngredients = {
@foreach($store->products as $product)
    {{ $product->id }}: {
        name: '{{ $product->translated_name ?? $product->name }}',
        ingredients: [
            @foreach($product->ingredients as $ingredient)
            {
                icon: '{{ $ingredient->icon }}',
                name: '{{ $ingredient->getTranslatedName($lang) }}',
                type: '{{ $ingredient->type }}'
            },
            @endforeach
        ]
    },
@endforeach
};


function showIngredientModal(productId) {
    const product = productIngredients[productId];
    if (!product || product.ingredients.length === 0) return;
    
    const modal = document.getElementById('ingredient-modal');
    const productName = document.getElementById('modal-product-name');
    const ingredientList = document.getElementById('modal-ingredient-list');
    
    productName.textContent = product.name;
    
    ingredientList.innerHTML = '';
    product.ingredients.forEach(ingredient => {
        const item = document.createElement('div');
        // type에 따라 배경색 변경
        item.className = 'flex items-center gap-3 p-3 bg-orange-50 border-orange-200 rounded-lg border';
        item.innerHTML = `
            <span class="text-2xl">${ingredient.icon}</span>
            <span class="text-gray-800">${ingredient.name}</span>
        `;
        ingredientList.appendChild(item);
    });
    
    modal.classList.remove('hidden');
}

function closeIngredientModal() {
    document.getElementById('ingredient-modal').classList.add('hidden');
}

// 모달 외부 클릭시 닫기
document.addEventListener('click', function(e) {
    if (e.target.id === 'ingredient-modal') {
        closeIngredientModal();
    }
});
</script>

<style>
.ingredient-icon-btn {
    padding: 4px 8px;
    background: #fff3cd;
    border: 1px solid #ffc107;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.2s;
}

.ingredient-icon-btn:hover {
    background: #ffc107;
    transform: scale(1.1);
}

.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    padding: 20px;
}

.modal-content {
    background: white;
    border-radius: 16px;
    padding: 24px;
    max-width: 400px;
    width: 100%;
    max-height: 80vh;
    overflow-y: auto;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
}

.hidden {
    display: none !important;
}
</style>
@endpush
@endsection