@extends('admin.layouts.app')
@section('page_title','점포 관리')

@section('content')
@if(session('ok'))
    <div class="card"><div class="card-body">{{ session('ok') }}</div></div>
@endif


<div class="card">
    <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
        <span><i class="bi bi-building"></i> 점포 목록</span>
        <a class="btn btn-primary" href="{{ route('admin.stores.create') }}">
            <i class="bi bi-plus-circle"></i> 점포 등록
        </a>
    </div>

    <div class="card-body">
        <form method="get" style="display:flex; gap:0.5rem; margin-bottom:1rem;">
            <input name="q" value="{{ $q }}" placeholder="점포명 검색" style="padding:0.6rem 0.8rem; border:1px solid #ddd; border-radius:10px; flex:1;">
            <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i> 검색</button>
        </form>

        <div class="table-responsive">
            <table>
                <thead>
                <tr>
                    <th>ID</th>
                    <th>점포명</th>
                    <th>호수</th>
                    <th>카테고리</th>
                    <th>수정</th>
                </tr>
                </thead>
                <tbody>
                @foreach($stores as $s)
                    @php
                        // building_id : A/B/C/D → 가/나/다/라
                        $buildingKo = [
                            'A' => '가',
                            'B' => '나',
                            'C' => '다',
                            'D' => '라',
                        ];
                        $dong = $buildingKo[$s->building_id] ?? $s->building_id;
                    @endphp

                    <tr>
                        <td>{{ $s->id }}</td>
                        <td><strong>{{ $s->name }}</strong></td>
                        <td>{{ $dong }} {{ $s->number }}</td>
                        <td>{{ $s->category }}</td>
                        <td>
                            <a class="btn btn-outline-primary"
                            style="padding:0.3rem 0.75rem; font-size:0.8rem;"
                            href="{{ route('admin.stores.edit', $s->id) }}">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </td>
                    </tr>
                @endforeach

                </tbody>
            </table>
        </div>

        <div style="margin-top:1rem; display:flex; gap:0.5rem; flex-wrap:wrap;">
    @if ($stores->onFirstPage())
        <span class="btn btn-outline-primary" style="opacity:.5; pointer-events:none;">이전</span>
    @else
        <a class="btn btn-outline-primary" href="{{ $stores->previousPageUrl() }}">이전</a>
    @endif

    <span style="padding:0.65rem 1rem; color:#6c757d;">
        {{ $stores->firstItem() }} - {{ $stores->lastItem() }} / {{ $stores->total() }}
    </span>

    @if ($stores->hasMorePages())
        <a class="btn btn-outline-primary" href="{{ $stores->nextPageUrl() }}">다음</a>
    @else
        <span class="btn btn-outline-primary" style="opacity:.5; pointer-events:none;">다음</span>
    @endif
</div>

    </div>
</div>
@endsection
