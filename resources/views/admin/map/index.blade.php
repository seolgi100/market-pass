@extends('admin.layouts.app')
@section('page_title','지도 관리')

@section('content')

@push('styles')
  

  <style>
    /* =========================================
      1) 너가 만든 "지도 관리" 화면 전용 스타일
    ========================================= */
    .admin-map-wrap { padding: 0; }
    .admin-map-card{
      border: 1px solid #eef1f4;
      border-radius: 16px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.04);
      background:#fff;
      overflow:hidden;
    }
    .admin-map-card .card-head{
      padding: 16px 20px;
      border-bottom: 1px solid #eef1f4;
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:12px;
    }
    .admin-map-head-left{ display:flex; flex-direction:column; gap:4px; }
    .admin-map-head-title{
      font-size: 18px;
      font-weight: 900;
      letter-spacing: -0.2px;
      display:flex;
      align-items:center;
      gap:8px;
    }
    .admin-map-head-desc{
      color:#6c757d;
      font-weight:700;
      font-size: 13px;
    }
    .admin-map-actions{ display:flex; gap:8px; flex-wrap:wrap; }

    .admin-map-wrap .category-scroll-container{
      display:flex;
      gap:8px;
      overflow:auto;
      padding-bottom: 6px;
    }
    .admin-map-wrap .category-btn{
      border:1px solid #e9ecef;
      border-radius: 999px;
      padding: 10px 14px;
      font-weight:900;
      white-space:nowrap;
      background:#f8f9fa;
    }
    .admin-map-wrap .category-btn.btn-primary{
      background:#ff6b35 !important;
      color:#fff !important;
      border-color:#ff6b35 !important;
      box-shadow: 0 6px 16px rgba(255,107,53,0.20);
    }
    .admin-map-wrap .category-btn.btn-secondary{
      background:#f8f9fa !important;
      color:#1f2937 !important;
    }

    .admin-legend{
      margin-top: 12px;
      border: 1px solid #eef1f4;
      border-radius: 12px;
      padding: 10px 12px;
      background: #fff;
    }

    #map-content{
      width:100%;
      display:flex;
      justify-content:center;
    }
    .admin-map-body{ padding: 16px 20px; }

    .hidden { display: none !important; }
    .store-modal-overlay.hidden { display: none !important; }

    .store-modal-overlay{
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,.55);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 99999;
      padding: 24px;
    }
    .store-modal-box{
      background: #fff;
      border-radius: 16px;
      padding: 20px;
      width: min(420px, 92vw);
      box-shadow: 0 20px 50px rgba(0,0,0,.25);
    }
  </style>

  <link rel="stylesheet" href="{{ asset('assets/css/admin-map.css') }}">
@endpush


<div class="admin-map-wrap">
  <div class="admin-map-card">
    <div class="card-head">
      <div class="admin-map-head-left">
        <div class="admin-map-head-title">
          <i class="bi bi-map" style="color:#ff6b35;"></i> 지도 관리
        </div>
        <div class="admin-map-head-desc">
          점포 클릭 → 모달에서 “사용자 상세 보기 / 관리자 수정”으로 이동
        </div>
      </div>

      <div class="admin-map-actions">
        <a class="btn btn-outline-primary" href="{{ route('map') }}" target="_blank">
          <i class="bi bi-box-arrow-up-right"></i> 사용자 지도 보기
        </a>
      </div>
    </div>

    <div class="admin-map-body">
      {{-- ✅ 건물 선택 --}}
      <div style="border-bottom:1px solid #eef1f4; padding-bottom: 12px;">
        <div class="category-scroll-container" id="buildingContainer">
          <button class="category-btn btn-primary" data-section="전체">전체</button>
          @foreach($buildings as $building)
            <button class="category-btn btn-secondary" data-section="{{ $building->id }}">
              {{ $building->translated_name ?? $building->name }}
            </button>
          @endforeach
        </div>
      </div>

      {{-- ✅ 범례 --}}
      <div id="legend-container" class="admin-legend hidden">
        <div id="legend-content"></div>
      </div>

      {{-- ✅ 지도 --}}
      <div style="min-height: 60vh; padding-top: 14px;">
        <div id="map-content"></div>
      </div>
    </div>
  </div>
</div>

{{-- ✅ 점포 정보 모달 --}}
<div id="store-modal" class="store-modal-overlay hidden">
  <div class="store-modal-box">
    <div class="flex items-start justify-between mb-4">
      <div>
        <p class="text-sm text-gray-500 mb-1">
          <span id="modal-section"></span> <span id="modal-position"></span>번
        </p>
        <h3 class="text-gray-900" id="modal-name"></h3>
      </div>

      <button type="button" onclick="closeStoreModal()" class="text-gray-400">✕</button>
    </div>

    <div class="space-y-3">
      <div class="flex items-center gap-2">
        <div id="modal-category-badge" class="w-4 h-4 rounded"></div>
        <p class="text-sm text-gray-700" id="modal-category"></p>
      </div>
    </div>

    <div style="display:flex; gap:0.5rem; margin-top: 12px;">
      <a id="modal-store-link" href="#"
         class="btn btn-primary w-full"
         style="padding: 12px; display:block; text-align:center;">
        사용자 상세 보기
      </a>
      <a id="modal-admin-edit-link" href="#"
         class="btn btn-outline-primary w-full"
         style="padding: 12px; display:block; text-align:center;">
        관리자 수정
      </a>
    </div>
  </div>
</div>

@push('scripts')
<script>
  // ✅ map.js가 window.* 를 보도록 전역으로 넣기
  window.translations = {
    all: '전체',
    view_details: '사용자 상세 보기',
    store_number: '번',
    category: '카테고리',
    reset_filter: '선택 초기화',
    stairs: '계단',
    market_square: '장터마당',
    north: '북',
    south: '남',
    east: '동',
    west: '서'
  };

  window.buildingNameMap = {
    @foreach($buildings as $b)
      @json($b->id): @json($b->translated_name ?? $b->name),  // name → id
    @endforeach
  };

  window.categoryColors = {
    @foreach($categories as $category)
      @json($category->name): @json($category->color),
    @endforeach
  };

  window.categoryTranslations = {
    @foreach($categories as $category)
      @json($category->name): @json($category->translated_name ?? $category->name),
    @endforeach
  };

  window.sectionData = {
    @foreach($buildings as $building)
      @json($building->id): [  // name → id (가동 → A)
        @if(isset($stores[$building->id]))
          @foreach($stores[$building->id] as $store)
          {
            id: {{ (int)$store->id }},
            name: @json($store->translated_name ?? $store->name),
            category: @json($store->categoryInfo->name),
            number: {{ (int)$store->number }},
            building: { id: @json($store->building_id), name: @json($store->building->name) },
            category_info: { name: @json($store->categoryInfo->name), color: @json($store->categoryInfo->color) },
            translated: {
              name: @json($store->translated_name ?? $store->name),
              category: @json($store->categoryInfo->translated_name ?? $store->categoryInfo->name),
              building: @json($store->building->translated_name ?? $store->building->name),
            }
          },
          @endforeach
        @endif
      ],
    @endforeach
  };

  window.__ADMIN_STORE_EDIT_BASE__ = @json(url('/panel/stores'));
</script>

<script src="{{ asset('assets/js/map.js') }}"></script>

<script>
  // ✅ 관리자 “수정” 링크만 주입
  (function(){
    const editA = document.getElementById('modal-admin-edit-link');
    const original = window.showMapStoreInfo;

    if (typeof original === 'function') {
      window.showMapStoreInfo = function(section, position, name, category){
        original(section, position, name, category);

        const storeData = window.sectionData?.[section]?.find(s => Number(s.number) === Number(position));
        if (storeData?.id && editA) {
          editA.href = window.__ADMIN_STORE_EDIT_BASE__ + '/' + storeData.id + '/edit';
        }
      }
    }
  })();
</script>
@endpush

@endsection
