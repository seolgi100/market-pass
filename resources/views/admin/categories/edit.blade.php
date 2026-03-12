@extends('admin.layouts.app')
@section('page_title','카테고리 수정')

@section('content')
@if(session('ok'))
  <div class="card"><div class="card-body">{{ session('ok') }}</div></div>
@endif

<div class="card">
  <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
    <span><i class="bi bi-pencil"></i> 카테고리 수정 #{{ $category->id }}</span>

    <form method="post" action="{{ route('admin.categories.destroy', $category->id) }}"
          onsubmit="return confirm('삭제할까요?');">
      @csrf @method('DELETE')
      <button class="btn btn-outline-primary" type="submit" style="border-color:#ff4444; color:#ff4444;">
        <i class="bi bi-trash"></i> 삭제
      </button>
    </form>
  </div>

  <div class="card-body">
    <form method="post" action="{{ route('admin.categories.update', $category->id) }}">
      @csrf @method('PUT')

      <div class="row">
        <div class="col-md-4 mb-3">
          <label>ID (수정불가)</label>
          <input value="{{ $category->id }}" disabled
                 style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px; background:#f5f5f5;">
        </div>

        <div class="col-md-4 mb-3">
          <label>아이콘</label>
          <input name="icon" value="{{ old('icon', $category->icon) }}"
                 style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;">
        </div>

        <div class="col-md-4 mb-3">
          <label>색상</label>
          <input name="color" value="{{ old('color', $category->color) }}"
                 style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;">
        </div>
      </div>

      <div class="row">
        <div class="col-md-8 mb-3">
          <label>이름(한국어)</label>
          <input name="name" value="{{ old('name', $category->name) }}"
                 style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;">
          @error('name')<div style="color:#cc0000; margin-top:0.4rem;">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4 mb-3">
          <label>정렬순서</label>
          <input name="display_order" type="number" min="0" value="{{ old('display_order', $category->display_order) }}"
                 style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;">
        </div>
      </div>

      <div class="card" style="margin-top:1rem;">
        <div class="card-header"><i class="bi bi-translate"></i> 번역 이름</div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-3 mb-3"><label>EN</label><input name="name_en" value="{{ old('name_en', $category->name_en) }}" style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;"></div>
            <div class="col-md-3 mb-3"><label>JA</label><input name="name_ja" value="{{ old('name_ja', $category->name_ja) }}" style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;"></div>
            <div class="col-md-3 mb-3"><label>ZH</label><input name="name_zh" value="{{ old('name_zh', $category->name_zh) }}" style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;"></div>
            <div class="col-md-3 mb-3"><label>VI</label><input name="name_vi" value="{{ old('name_vi', $category->name_vi) }}" style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;"></div>
          </div>
        </div>
      </div>

      <div style="display:flex; gap:0.5rem; margin-top:1rem;">
        <button class="btn btn-primary" type="submit"><i class="bi bi-check2"></i> 저장</button>
        <a class="btn btn-outline-primary" href="{{ route('admin.categories.index') }}">목록</a>
      </div>
    </form>
  </div>
</div>
@endsection
