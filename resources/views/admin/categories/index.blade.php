@extends('admin.layouts.app')
@section('page_title','카테고리 관리')

@section('content')
@if(session('ok'))
  <div class="card"><div class="card-body">{{ session('ok') }}</div></div>
@endif

<div class="card">
  <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
    <span><i class="bi bi-tags"></i> 카테고리 목록</span>
    <a class="btn btn-primary" href="{{ route('admin.categories.create') }}">
      <i class="bi bi-plus-circle"></i> 추가
    </a>
  </div>

  <div class="card-body">
    <form method="get" style="margin-bottom:1rem;">
      <input name="q" value="{{ $q ?? '' }}" placeholder="검색 (id / 이름 / 영어이름)"
             style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;">
    </form>

    <div class="table-responsive">
      <table>
        <thead>
        <tr>
          <th style="width:140px;">ID</th>
          <th>이름</th>
          <th style="width:110px;">아이콘</th>
          <th style="width:160px;">색상</th>
          <th style="width:110px;">정렬</th>
          <th style="width:110px;">수정</th>
        </tr>
        </thead>
        <tbody>
        @forelse($categories as $c)
          <tr>
            <td>{{ $c->id }}</td>
            <td>
              <div style="font-weight:600;">{{ $c->name }}</div>
              @if($c->name_en)<div style="color:#6c757d; font-size:0.9rem;">{{ $c->name_en }}</div>@endif
            </td>
            <td style="font-size:20px;">{{ $c->icon }}</td>
            <td>
              <span style="display:inline-flex; align-items:center; gap:8px;">
                <span style="width:14px; height:14px; border-radius:4px; background:{{ $c->color ?? '#ddd' }};"></span>
                <span>{{ $c->color }}</span>
              </span>
            </td>
            <td>{{ $c->display_order }}</td>
            <td>
              <a class="btn btn-outline-primary" href="{{ route('admin.categories.edit', $c->id) }}">
                <i class="bi bi-pencil"></i>
              </a>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" style="padding:1rem; color:#6c757d;">카테고리 없음</td>
          </tr>
        @endforelse
        </tbody>
      </table>
    </div>

    <div style="margin-top:1rem;">
      {{ $categories->links() }}
    </div>
  </div>
</div>
@endsection
