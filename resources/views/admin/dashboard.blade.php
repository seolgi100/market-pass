@extends('admin.layouts.app')

@section('page_title', '대시보드')

@section('content')

{{-- 상단: 핵심 지표 --}}
<div class="row mb-4">
    {{-- 전체 점포 --}}
    <div class="col-md-3 mb-3">
        <div class="stats-card primary">
            <div class="icon"><i class="bi bi-building"></i></div>
            <h3>{{ number_format($stats['stores'] ?? 0) }}</h3>
            <p>전체 점포 수</p>
            <div style="margin-top:10px; color:#6c757d; font-size:0.85rem;">
                오늘 등록: <b style="color:#2C3E50;">{{ number_format($stats['stores_today'] ?? 0) }}</b>
            </div>
        </div>
    </div>

    {{-- 등록된 상품 --}}
    <div class="col-md-3 mb-3">
        <div class="stats-card success">
            <div class="icon"><i class="bi bi-box-seam"></i></div>
            <h3>{{ number_format($stats['products'] ?? 0) }}</h3>
            <p>등록된 상품</p>
            <div style="margin-top:10px; color:#6c757d; font-size:0.85rem;">
                오늘 추가: <b style="color:#2C3E50;">{{ number_format($stats['products_today'] ?? 0) }}</b>
            </div>
        </div>
    </div>

    {{-- 활성 스탬프 --}}
    <div class="col-md-3 mb-3">
        <div class="stats-card info">
            <div class="icon"><i class="bi bi-award"></i></div>
            <h3>{{ number_format($stats['active_stamps'] ?? 0) }}</h3>
            <p>활성 스탬프</p>
            <div style="margin-top:10px; color:#6c757d; font-size:0.85rem;">
                진행중 이벤트: <b style="color:#2C3E50;">{{ number_format($stats['stamp_events'] ?? 0) }}</b>
            </div>
        </div>
    </div>

    {{-- 카테고리 --}}
    <div class="col-md-3 mb-3">
        <div class="stats-card warning">
            <div class="icon"><i class="bi bi-tags"></i></div>
            <h3>{{ number_format($stats['categories'] ?? 0) }}</h3>
            <p>카테고리</p>
            <div style="margin-top:10px; color:#6c757d; font-size:0.85rem;">
                미분류 점포: <b style="color:#2C3E50;">{{ number_format($stats['uncategorized_stores'] ?? 0) }}</b>
            </div>
        </div>
    </div>
</div>

{{-- 2열 레이아웃 --}}
<div class="row">

    {{-- 왼쪽: 퀵 액션 + 최근 등록 --}}
    <div class="col-md-8 mb-4">
        <div class="card" style="opacity:1; animation:none;">
            <div class="card-header">
                <i class="bi bi-lightning-charge"></i> 빠른 작업
            </div>
            <div class="card-body">
                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                    <a class="btn btn-primary" href="{{ route('admin.stores.create') }}">
                        <i class="bi bi-plus-circle"></i> 점포 등록
                    </a>
                    <a class="btn btn-outline-primary" href="{{ route('admin.stores.index') }}">
                        <i class="bi bi-building"></i> 점포 목록
                    </a>
                    <a class="btn btn-outline-primary" href="{{ route('admin.categories.index') }}">
                        <i class="bi bi-tags"></i> 카테고리
                    </a>
                    <a class="btn btn-outline-primary" href="{{ route('admin.map.index') }}">
                        <i class="bi bi-geo-alt"></i> 지도 관리
                    </a>
                    <a class="btn btn-outline-primary" href="{{ route('admin.stamp_event.edit') }}">
                        <i class="bi bi-award"></i> 스탬프 이벤트
                    </a>
                </div>
            </div>
        </div>

        {{-- 최근 등록된 점포 --}}
        <div class="card" style="opacity:1; animation:none;">
            <div class="card-header">
                <i class="bi bi-clock-history"></i> 최근 등록된 점포
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table>
                        <thead>
                        <tr>
                            <th style="width:90px;">ID</th>
                            <th>점포명</th>
                            <th style="width:160px;">건물/호수</th>
                            <th style="width:180px;">등록일</th>
                            <th style="width:140px;">바로가기</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse(($latestStores ?? []) as $s)
                            <tr>
                                <td>{{ $s->id }}</td>
                                <td style="font-weight:600;">{{ $s->name }}</td>
                                <td style="color:#6c757d;">
                                    {{ $s->building_name ?? '-' }} / {{ $s->number ?? '-' }}
                                </td>
                                <td style="color:#6c757d;">{{ $s->created_at }}</td>
                                <td>
                                    <a class="btn btn-outline-primary" style="padding:0.35rem 0.8rem;"
                                       href="{{ route('admin.stores.edit', $s->id) }}">
                                        수정
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding:1rem; color:#6c757d;">
                                    최근 등록된 점포가 없습니다.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <div style="margin-top:12px; display:flex; justify-content:flex-end;">
                    <a href="{{ route('admin.stores.index') }}" class="btn btn-outline-primary">
                        전체 보기 <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- 최근 등록된 상품 --}}
        <div class="card" style="opacity:1; animation:none;">
            <div class="card-header">
                <i class="bi bi-bag-check"></i> 최근 등록된 상품
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table>
                        <thead>
                        <tr>
                            <th style="width:90px;">ID</th>
                            <th>상품명</th>
                            <th style="width:180px;">가격</th>
                            <th style="width:220px;">점포</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse(($latestProducts ?? []) as $p)
                            <tr>
                                <td>{{ $p->id }}</td>
                                <td style="font-weight:600;">{{ $p->name }}</td>
                                <td style="color:#6c757d;">{{ number_format($p->price) }}</td>
                                <td style="color:#6c757d;">
                                    #{{ $p->store_id }} {{ $p->store_name ?? '' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="padding:1rem; color:#6c757d;">
                                    최근 등록된 상품이 없습니다.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    {{-- 오른쪽: 상태 카드들 --}}
    <div class="col-md-4 mb-4">

        {{-- 스탬프 현황(진행률) --}}
        <div class="card" style="opacity:1; animation:none;">
            <div class="card-header">
                <i class="bi bi-graph-up"></i> 스탬프 현황
            </div>
            <div class="card-body">
                @php
                    $issued = (int)($stampStatus['issued'] ?? 0);
                    $claimed = (int)($stampStatus['claimed'] ?? 0);
                    $rate = $issued > 0 ? round(($claimed / $issued) * 100) : 0;
                @endphp

                <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                    <div style="font-weight:700;">완료율</div>
                    <div style="font-weight:800; color:#FF6B35;">{{ $rate }}%</div>
                </div>

                <div class="progress" style="height:12px;">
                    <div class="progress-bar" style="width: {{ $rate }}%;"></div>
                </div>

                <div style="margin-top:12px; display:flex; gap:10px; flex-wrap:wrap; color:#6c757d; font-size:0.9rem;">
                    <div style="flex:1; min-width:120px; background:#f8f9fa; padding:10px; border-radius:12px;">
                        <div style="font-size:0.8rem;">발급</div>
                        <div style="font-weight:800; color:#2C3E50;">{{ number_format($issued) }}</div>
                    </div>
                    <div style="flex:1; min-width:120px; background:#f8f9fa; padding:10px; border-radius:12px;">
                        <div style="font-size:0.8rem;">완료</div>
                        <div style="font-weight:800; color:#2C3E50;">{{ number_format($claimed) }}</div>
                    </div>
                </div>

                <div style="margin-top:12px;">
                    <a class="btn btn-outline-primary" style="width:100%; justify-content:center;"
                       href="{{ route('admin.stamp_event.edit') }}">
                        이벤트 관리 <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- 체크리스트 --}}
        <div class="card" style="opacity:1; animation:none;">
            <div class="card-header">
                <i class="bi bi-check2-square"></i> 운영 체크
            </div>
            <div class="card-body" style="color:#2C3E50;">
                <div style="display:flex; align-items:center; justify-content:space-between; padding:10px 0; border-bottom:1px solid #f0f0f0;">
                    <div style="display:flex; align-items:center; gap:8px;">
                        <i class="bi bi-dot" style="color:#FF6B35; font-size:1.5rem;"></i>
                        <div>
                            <div style="font-weight:700;">미분류 점포</div>
                            <div style="font-size:0.85rem; color:#6c757d;">카테고리 설정이 필요</div>
                        </div>
                    </div>
                    <div style="font-weight:900;">{{ number_format($stats['uncategorized_stores'] ?? 0) }}</div>
                </div>

                <div style="display:flex; align-items:center; justify-content:space-between; padding:10px 0; border-bottom:1px solid #f0f0f0;">
                    <div style="display:flex; align-items:center; gap:8px;">
                        <i class="bi bi-dot" style="color:#4ECDC4; font-size:1.5rem;"></i>
                        <div>
                            <div style="font-weight:700;">대표상품 없는 점포</div>
                            <div style="font-size:0.85rem; color:#6c757d;">상품 1개 이상 권장</div>
                        </div>
                    </div>
                    <div style="font-weight:900;">{{ number_format($stats['stores_no_products'] ?? 0) }}</div>
                </div>

                <div style="display:flex; gap:10px; margin-top:12px;">
                    <a class="btn btn-primary" style="flex:1; justify-content:center;" href="{{ route('admin.stores.index') }}">
                        점포 확인
                    </a>
                    <a class="btn btn-outline-primary" style="flex:1; justify-content:center;" href="{{ route('admin.categories.index') }}">
                        카테고리
                    </a>
                </div>
            </div>
        </div>

        {{-- 시스템 상태 --}}
        <div class="card" style="opacity:1; animation:none;">
            <div class="card-header">
                <i class="bi bi-hdd-network"></i> 시스템
            </div>
            <div class="card-body">
                <div style="display:flex; justify-content:space-between; color:#6c757d; margin-bottom:10px;">
                    <span>서버시간</span>
                    <b style="color:#2C3E50;">{{ now() }}</b>
                </div>
                <div style="display:flex; justify-content:space-between; color:#6c757d; margin-bottom:10px;">
                    <span>관리자</span>
                    <b style="color:#2C3E50;">{{ session('admin_email') ?? 'admin' }}</b>
                </div>
                <div style="display:flex; justify-content:space-between; color:#6c757d;">
                    <span>세션</span>
                    <b style="color:#2C3E50;">로그인됨</b>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
