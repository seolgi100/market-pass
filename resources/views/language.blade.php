@extends('layouts.app')

@section('title', __('language_settings'))

@section('content')
<div class="page active">
    <div class="page-header">
        <div class="flex items-center gap-3 mb-3">
            <div class="icon-circle" style="background-color: #ff6b35;">
                <svg class="icon-lg text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                </svg>
            </div>
            <div>
                <h1 class="mb-1">{{ __('language_settings') }}</h1>
                <p class="text-sm text-gray-600">Language Settings</p>
            </div>
        </div>
    </div>

    <div class="px-6 py-6">
        @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-xl text-green-800">
            {{ session('success') }}
        </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        @foreach($languages as $code => $lang)
        <a href="{{ route('language.set') }}?lang={{ $code }}" 
        onclick="event.preventDefault(); document.getElementById('lang-form-{{ $code }}').submit();"
        class="block px-5 py-4 flex items-center gap-4 hover:bg-gray-50 transition border-b last:border-b-0">

            <div class="text-4xl">{{ $lang['flag'] }}</div>

            <!-- ✅ 여기만 수정 -->
            <div class="flex-1 flex items-center justify-between">
                <div class="font-bold text-gray-900">
                    {{ $lang['name'] }}
                </div>

                @if($currentLang === $code)
                <svg class="w-6 h-6 text-orange-600 shrink-0"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5 13l4 4L19 7"/>
                </svg>
                @endif
            </div>
        </a>

        <form id="lang-form-{{ $code }}" action="{{ route('language.set') }}" method="POST" style="display:none;">
            @csrf
            <input type="hidden" name="lang" value="{{ $code }}">
        </form>
        @endforeach
        </div>


        <div class="mt-6 p-4 bg-blue-50 rounded-xl">
            <p class="text-sm text-blue-900 text-center">
                {{ __('language_description') }}
            </p>
        </div>
    </div>
</div>

<!-- 로딩 오버레이 -->
<x-loading message="AI 번역 중..." />

@endsection

@push('scripts')
<script>
function showLoading() {
    document.getElementById('loading-overlay').style.display = 'flex';
}

// 페이지 로드 완료 시 로딩 숨기기
window.addEventListener('load', function() {
    document.getElementById('loading-overlay').style.display = 'none';
});
</script>
@endpush