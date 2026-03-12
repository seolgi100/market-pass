@extends('admin.layouts.app')
@section('page_title','스탬프 이벤트')

@section('content')
<style>
    /* ✅ 페이지 전체를 가운데 정렬 + 최대폭 제한 + 좌우 여백 */
    .page-wrap{
    padding: 0.25rem 1.25rem;   /* ✅ 여백은 여기서만 */
    }

    @media (max-width: 992px){
        .page-wrap{ padding: 0.25rem 0.9rem; }
    }
    @media (max-width: 480px){
        .page-wrap{ padding: 0.25rem 0.75rem; }
    }


    .page-title-row{
        display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap;
        margin-bottom: 1rem;
    }
    .page-title{
        font-size: 1.25rem; font-weight: 800; letter-spacing: -0.3px;
        display:flex; align-items:center; gap:0.6rem;
    }
    .badge-soft{
        display:inline-flex; align-items:center; gap:0.35rem;
        padding: 0.35rem 0.6rem; border-radius: 999px;
        background: rgba(255,107,53,0.12); color:#ff6b35; font-weight:700;
        font-size: 0.9rem;
    }

    .card-soft{
    border: 1px solid #eef1f4;
    border-radius: 16px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.04);
    overflow:hidden;

    margin: 0 0 24px 0 !important;  /* ✅ 좌우 margin 제거 */
    width: 100%;
    box-sizing: border-box;
    }
    
    
    .card-soft .card-header{
        background:#fff;
        border-bottom: 1px solid #eef1f4;
        padding: 1rem 1.25rem;
        display:flex; align-items:center; justify-content:space-between; gap: 1rem; flex-wrap:wrap;
    }
    .card-soft .card-body{ padding: 1.25rem; }

    .section-title{
        font-weight: 800; margin: 0; font-size: 1rem;
        display:flex; align-items:center; gap:0.5rem;
    }
    .muted{ color:#6c757d; }

    .form-label{ font-weight:700; font-size:0.95rem; margin-bottom:0.4rem; }
    .input, .textarea, .select{
        width:100%;
        padding:0.75rem 0.85rem;
        border:1px solid #e9ecef;
        border-radius: 12px;
        background: #fff;
        outline:none;
        transition: box-shadow .15s ease, border-color .15s ease;
    }
    .input:focus, .textarea:focus, .select:focus{
        border-color: rgba(255,107,53,0.55);
        box-shadow: 0 0 0 0.2rem rgba(255,107,53,0.15);
    }
    .textarea{ resize: vertical; }

    .grid-2{ display:grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .grid-3{ display:grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; }
    @media (max-width: 992px){
        .grid-2, .grid-3{ grid-template-columns: 1fr; }
    }

    .toolbar{
        display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap;
        padding: 1rem;
        border: 1px solid #eef1f4;
        border-radius: 16px;
        background: #fff;
        margin-top: 1rem;
    }
    .toolbar .left{
        display:flex; flex-direction:column; gap:0.25rem;
    }
    .toolbar .right{
        display:flex; gap:0.5rem; align-items:center; flex-wrap:wrap;
    }
    .btn-soft{
        border-radius: 12px;
        padding: 0.6rem 0.85rem;
        font-weight: 800;
    }
    .btn-orange{
        background:#ff6b35;
        border-color:#ff6b35;
        color:#fff;
    }
    .btn-orange:hover{ filter: brightness(0.97); color:#fff; }
    .btn-outline-orange{
        border:1px solid rgba(255,107,53,0.55);
        color:#ff6b35;
        background:#fff;
    }
    .btn-outline-orange:hover{
        background: rgba(255,107,53,0.07);
        color:#ff6b35;
    }

    .table-wrap{
        margin-top: 0.75rem;
        border: 1px solid #eef1f4;
        border-radius: 16px;
        overflow:hidden;
        background:#fff;
    }
    table.admin-table{
        width:100%;
        border-collapse: collapse;
        margin:0;
    }
    table.admin-table thead th{
        background:#f8f9fa;
        font-size: 0.85rem;
        color:#6c757d;
        text-transform:none;
        letter-spacing:-0.2px;
        padding: 0.85rem 0.9rem;
        border-bottom: 1px solid #eef1f4;
        white-space: nowrap;
    }
    table.admin-table tbody td{
        padding: 0.85rem 0.9rem;
        border-bottom: 1px solid #f1f3f5;
        vertical-align: middle;
    }
    table.admin-table tbody tr:hover{
        background: #fcfcfd;
    }

    .qr-row{
        display:flex; gap:0.5rem; align-items:center;
    }
    .qr-row input{
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
        font-size: 0.85rem;
        background:#fafafa;
    }
    .small-note{
        font-size: 0.88rem;
        color:#6c757d;
    }
    .ok-toast{
        border: 1px solid rgba(40,167,69,0.25);
        background: rgba(40,167,69,0.08);
        color:#1e7e34;
        border-radius: 16px;
        padding: 0.85rem 1rem;
        margin-bottom: 1rem;
        font-weight: 700;
    }
    .err-text{ color:#cc0000; margin-top:0.4rem; font-weight:600; font-size:0.9rem; }

    .checkline{
        display:flex; align-items:center; gap:0.55rem;
        padding: 0.65rem 0.85rem;
        border: 1px solid #eef1f4;
        border-radius: 12px;
        background:#fff;
        height: calc(2.75rem + 2px);
    }
    .qr-row{
        display:flex;
        align-items:center;
        gap:.5rem;
        }

        .qr-input{
        min-width:320px;
        max-width:320px;
        }

        .qr-actions{
        display:flex;
        align-items:center;
        gap:.4rem;
        white-space:nowrap;
        }

        .qr-hint{
        white-space:nowrap;
        }
        

    
</style>

<div class="page-wrap">
    @if(session('ok'))
        <div class="ok-toast">
            <i class="bi bi-check2-circle"></i> {{ session('ok') }}
        </div>
    @endif

    <div class="page-title-row">
        <div class="page-title">
            <i class="bi bi-award" style="color:#ff6b35;"></i>
            스탬프 이벤트
            <span class="badge-soft">
                <i class="bi bi-shop"></i>
                선택 <span id="selectedCountTop">{{ count($selectedStoreIds) }}</span>개
            </span>
        </div>

        <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
            <a class="btn btn-soft btn-outline-orange" href="{{ route('stamp') }}" target="_blank">
                <i class="bi bi-box-arrow-up-right"></i> 사용자 페이지 보기
            </a>
        </div>
    </div>

    <div class="card card-soft">
    <form method="post" action="{{ route('admin.stamp_event.update') }}">
        @csrf
        @method('PUT')

        <div class="card-header">
            <div class="section-title">
                <i class="bi bi-gear"></i> 이벤트 설정
            </div>
            <div class="small-note">
                제목/기간/목표/보상을 설정하고, 아래에서 참여 점포를 선택하세요.
            </div>
        </div>

        <div class="card-body">

            <div class="grid-2">
                <div>
                    <div class="form-label">이벤트 제목</div>
                    <input class="input" name="title" value="{{ old('title', $event->title) }}">
                    @error('title')<div class="err-text">{{ $message }}</div>@enderror
                </div>

                <div>
                    <div class="form-label">보상 제목</div>
                    <input class="input" name="reward_title" value="{{ old('reward_title', $event->reward_title) }}">
                </div>
            </div>

            <div class="grid-3" style="margin-top:1rem;">
                <div>
                    <div class="form-label">시작일</div>
                    <input class="input" type="date" name="start_date"
                        value="{{ old('start_date', optional($event->start_date)->format('Y-m-d')) }}">
                </div>

                <div>
                    <div class="form-label">종료일</div>
                    <input class="input" type="date" name="end_date"
                        value="{{ old('end_date', optional($event->end_date)->format('Y-m-d')) }}">
                    @error('end_date')<div class="err-text">{{ $message }}</div>@enderror
                </div>

                <div>
                    <div class="form-label">목표 스탬프 수</div>
                    <input class="input" type="number" name="target_count"
                        value="{{ old('target_count', $event->target_count) }}">
                </div>
            </div>

            <div class="grid-2" style="margin-top:1rem;">
                <div>
                    <div class="form-label">보상 설명</div>
                    <textarea class="textarea" name="reward_text" rows="3">{{ old('reward_text', $event->reward_text) }}</textarea>
                </div>

                <div>
                    <div class="form-label">완료 문구(모든 스탬프 달성 시)</div>
                    <textarea class="textarea" name="complete_text" rows="3"
                        placeholder="예) 모든 스탬프를 얻었습니다! 상권진흥센터로 가셔서 상품을 받아가시기 바랍니다.">{{ old('complete_text', $event->complete_text) }}</textarea>
                    @error('complete_text')<div class="err-text">{{ $message }}</div>@enderror
                </div>
            </div>

            <div style="margin-top:1rem;">
                <div class="active-box">
                    <div class="form-label">이벤트 활성화</div>

                    <label class="checkline">
                        <input type="checkbox" name="is_active" value="1"
                            {{ old('is_active', $event->is_active) ? 'checked' : '' }}>
                        <span class="check-title">사용자 화면에 이벤트 적용</span>
                    </label>

                    <div class="active-note">
                        이 옵션을 선택하지 않으면 QR 스캔/스탬프 적립이 적용되지 않습니다.<br>
                        <span class="active-note-strong">이벤트를 운영할 때 반드시 활성화하세요.</span>
                    </div>
                </div>
            </div>

            {{-- ✅ (2) 지정 점포 선택 툴바 --}}
            <div class="toolbar">
                <div class="left">
                    <div class="section-title">
                        <i class="bi bi-shop"></i> 지정 점포 선택
                    </div>
                    <div class="muted">
                        선택된 점포: <b id="selectedCount">{{ count($selectedStoreIds) }}</b>개
                    </div>
                </div>

                <div class="right">
                    <input id="storeSearch" class="input" placeholder="점포명 검색"
                        value="{{ request('q') }}"
                        style="min-width:240px; max-width:280px;">
                    <button type="button" class="btn btn-soft btn-outline-orange" id="searchBtn">검색</button>

                    @if(request('q'))
                        <a href="{{ route('admin.stamp_event.edit') }}" class="btn btn-soft btn-outline-orange">초기화</a>
                    @endif

                    <div style="margin-top:0.75rem; display:flex; justify-content:flex-end; gap:0.5rem; flex-wrap:wrap;">
                        <button type="button" class="btn btn-soft btn-outline-orange" id="selectAllBtn">전체 선택</button>
                        <button type="button" class="btn btn-soft btn-outline-orange" id="clearAllBtn">전체 해제</button>
                    </div>
                </div>
            </div>

            <div class="table-wrap">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                        <tr>
                            <th style="width:80px;">선택</th>
                            <th style="width:90px;">ID</th>
                            <th style="width:600px;">점포명</th>
                            <th style="width:220px;">위치</th>
                            <th style="width:400px;">스탬프 QR 링크</th>
                        </tr>
                        </thead>
                        <tbody id="storeTableBody">
                        @foreach($stores as $s)
                            @php
                                $checked = in_array($s->id, $selectedStoreIds);

                                $qrUrl = null;
                                if ($checked) {
                                    $relative = \Illuminate\Support\Facades\URL::signedRoute(
                                        'stamp.claim',
                                        ['store' => $s->id, 'event' => $event->id],
                                        null,
                                        false
                                    );
                                    $qrUrl = url($relative);
                                }
                            @endphp
                            <tr data-name="{{ mb_strtolower($s->name ?? '') }}">
                                <td>
                                    <input type="checkbox" class="storeCheck" name="stores[]"
                                        value="{{ $s->id }}" {{ $checked ? 'checked' : '' }}>
                                </td>
                                <td class="muted" style="font-weight:700;">
                                    {{ $s->is_selected ? ($s->selected_order ?? '-') : $s->id }}
                                </td>
                                <td style="font-weight:800;">{{ $s->name }}</td>
                                <td class="muted">
                                    {{ optional($s->building)->name }} {{ $s->number }}
                                </td>
                                <td>
                                    <div class="qr-row {{ $checked ? '' : 'qr-row-empty' }}">
                                        <input class="input qr-input" readonly
                                            value="{{ $checked ? $qrUrl : '' }}"
                                            placeholder="{{ $checked ? '' : '미지정(선택 후 저장하면 생성됨)' }}">

                                        <div class="qr-actions">
                                            @if($checked)
                                                <a class="btn btn-soft btn-outline-orange" href="{{ $qrUrl }}" target="_blank">열기</a>
                                                <button type="button"
                                                    class="btn btn-soft btn-outline-orange copyBtn"
                                                    data-copy="{{ $qrUrl }}">
                                                    복사
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

           <div style="
                margin-top:1.5rem;
                display:flex;
                align-items:center;
                justify-content:space-between;
                gap:1rem;
                flex-wrap:wrap;
            ">
                {{-- 왼쪽: 페이지네이션 --}}
                <div style="display:flex; align-items:center; gap:0.5rem; flex-wrap:wrap;">
                    @if ($stores->onFirstPage())
                        <span class="btn btn-outline-primary" style="opacity:.5; pointer-events:none;">이전</span>
                    @else
                        <a class="btn btn-outline-primary" href="{{ $stores->previousPageUrl() }}">이전</a>
                    @endif

                    <span style="padding:0.65rem 1rem; color:#6c757d; font-weight:600;">
                        {{ $stores->firstItem() ?? 0 }} - {{ $stores->lastItem() ?? 0 }} / {{ $stores->total() }}
                    </span>

                    @if ($stores->hasMorePages())
                        <a class="btn btn-outline-primary" href="{{ $stores->nextPageUrl() }}">다음</a>
                    @else
                        <span class="btn btn-outline-primary" style="opacity:.5; pointer-events:none;">다음</span>
                    @endif
                </div>

                {{-- 오른쪽: 저장 --}}
                <button class="btn btn-soft btn-orange" type="submit">
                    <i class="bi bi-check2"></i> 저장
                </button>
            </div>


        </div>
    </form>
</div>


<script>
(function(){
    const checks = Array.from(document.querySelectorAll('.storeCheck'));
    const selectedCount = document.getElementById('selectedCount');
    const selectedCountTop = document.getElementById('selectedCountTop');

    function updateCount(){
        const n = checks.filter(c => c.checked).length;
        if (selectedCount) selectedCount.textContent = n;
        if (selectedCountTop) selectedCountTop.textContent = n;
    }
    checks.forEach(c => c.addEventListener('change', updateCount));
    updateCount();

    const selectAllBtn = document.getElementById('selectAllBtn');
    if (selectAllBtn) {
        selectAllBtn.addEventListener('click', () => {
            checks.forEach(c => c.checked = true);
            updateCount();
        });
    }

    const clearAllBtn = document.getElementById('clearAllBtn');
    if (clearAllBtn) {
        clearAllBtn.addEventListener('click', () => {
            checks.forEach(c => c.checked = false);
            updateCount();
        });
    }

    // ✅ 검색: PUT 폼 안이라 form(GET) 중첩을 못 써서, URL 이동으로 처리
    const searchInput = document.getElementById('storeSearch');
    const searchBtn = document.getElementById('searchBtn');

    function goSearch(){
        const q = (searchInput?.value || '').trim();
        const url = new URL("{{ route('admin.stamp_event.edit') }}", window.location.origin);
        if (q) url.searchParams.set('q', q);
        window.location.href = url.toString();
    }

    if (searchBtn) searchBtn.addEventListener('click', goSearch);
    if (searchInput) {
        searchInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                goSearch();
            }
        });
    }

    document.querySelectorAll('.copyBtn').forEach(btn => {
        btn.addEventListener('click', async () => {
            const text = btn.getAttribute('data-copy');
            const old = btn.textContent;
            try {
                await navigator.clipboard.writeText(text);
                btn.textContent = '복사됨';
                setTimeout(() => btn.textContent = old, 800);
            } catch(e) {
                alert('복사 실패: 브라우저 권한 확인');
            }
        });
    });
})();
</script>


@endsection
