@extends('layouts.app')

@section('title', '언어 선택')

@section('content')
<div class="page active" style="min-height:100vh; display:flex; align-items:center; justify-content:center; padding:24px;">
  <div style="width:100%; max-width:420px; background:#fff; border-radius:16px; padding:20px; box-shadow:0 8px 30px rgba(0,0,0,.08);">
    <h2 style="font-size:20px; font-weight:700; margin-bottom:6px;">언어를 선택해주세요</h2>
    <p style="color:#6b7280; font-size:14px; margin-bottom:16px;">처음 접속하셨다면 언어 설정이 필요해요.</p>

    <form method="POST" action="{{ route('language.apply') }}" id="langPickForm">
      @csrf
      <input type="hidden" name="next" value="{{ $next }}">
      <input type="hidden" name="lang" id="langInput">

      <div style="display:grid; gap:10px;">
        @foreach($languages as $code => $label)
          <button type="button"
                  data-lang="{{ $code }}"
                  style="width:100%; padding:14px 12px; border:1px solid #e5e7eb; border-radius:12px; text-align:left; background:#fff;">
            {{ is_array($label) ? ($label['name'] ?? $label['label'] ?? $label['title'] ?? $code) : $label }}
          </button>
        @endforeach
      </div>
    </form>
  </div>
</div>

<script>
(function(){
  const form = document.getElementById('langPickForm');
  const input = document.getElementById('langInput');

  document.querySelectorAll('[data-lang]').forEach(btn => {
    btn.addEventListener('click', () => {
      const lang = btn.dataset.lang;

      // ✅ 로그인 없이 저장: localStorage
      localStorage.setItem('locale', lang);

      // ✅ 서버 세션에도 저장하고 next로 이동
      input.value = lang;
      form.submit();
    });
  });
})();
</script>
@endsection
