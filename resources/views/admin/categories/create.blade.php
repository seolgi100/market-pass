@extends('admin.layouts.app')
@section('page_title','카테고리 추가')

@section('content')
<div class="card">
  <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
    <span><i class="bi bi-plus-circle"></i> 카테고리 추가</span>
    <a class="btn btn-outline-primary" href="{{ route('admin.categories.index') }}">목록</a>
  </div>

  <div class="card-body">
    <form method="post" action="{{ route('admin.categories.store') }}">
      @csrf

      <div class="row">
        <div class="col-md-4 mb-3">
          <label>ID (예: food, clothing)</label>
          <input name="id" value="{{ old('id') }}"
                 style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;">
          @error('id')<div style="color:#cc0000; margin-top:0.4rem;">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4 mb-3">
          <label>아이콘 (이모지)</label>
          <input name="icon" value="{{ old('icon') }}"
                 placeholder="예: 🍎"
                 style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;">
        </div>

        <div class="col-md-4 mb-3">
          <label>색상 (#HEX)</label>
          <input name="color" value="{{ old('color') }}"
                 placeholder="#10B981"
                 style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;">
        </div>
      </div>

      <div class="row">
        <div class="col-md-8 mb-3">
          <label>이름(한국어)</label>
          <input name="name" value="{{ old('name') }}"
                 style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;">
          @error('name')<div style="color:#cc0000; margin-top:0.4rem;">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4 mb-3">
          <label>정렬순서</label>
          <input name="display_order" value="{{ old('display_order') }}" type="number" min="0"
                 style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;">
        </div>
      </div>

      <div class="card" style="margin-top:1rem;">
        <div class="card-header"><i class="bi bi-translate"></i> 번역 이름</div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-3 mb-3"><label>EN</label><input name="name_en" value="{{ old('name_en') }}" style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;"></div>
            <div class="col-md-3 mb-3"><label>JA</label><input name="name_ja" value="{{ old('name_ja') }}" style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;"></div>
            <div class="col-md-3 mb-3"><label>ZH</label><input name="name_zh" value="{{ old('name_zh') }}" style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;"></div>
            <div class="col-md-3 mb-3"><label>VI</label><input name="name_vi" value="{{ old('name_vi') }}" style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;"></div>
          </div>
        </div>
      </div>

      <div style="display:flex; gap:0.5rem; margin-top:1rem;">
        <button class="btn btn-primary" type="submit"><i class="bi bi-check2"></i> 저장</button>
        <a class="btn btn-outline-primary" href="{{ route('admin.categories.index') }}">취소</a>
      </div>
    </form>
  </div>
</div>
@endsection
