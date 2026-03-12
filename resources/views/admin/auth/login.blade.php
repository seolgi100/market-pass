<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>관리자 로그인</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background:#f5f6f8;
            font-family: system-ui, -apple-system;
            display:flex;
            justify-content:center;
            align-items:center;
            min-height:100vh;
            padding: 24px;
        }

        .login-card {
            width: 420px;           /* ✅ 조금 넓혀서 안 답답하게 */
            max-width: 92vw;        /* ✅ 모바일에서도 안전 */
            background:#fff;
            padding: 28px;          /* ✅ 카드 안쪽 여백 증가 */
            border-radius: 16px;
            box-shadow: 0 12px 36px rgba(0,0,0,.10);
        }

        h1 {
            text-align:center;
            margin: 0 0 18px;       /* ✅ 위쪽 여백 제거, 아래만 */
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.3px;
        }

        .notice {
            font-size: 13px;
            padding: 10px 12px;
            border-radius: 10px;
            margin-bottom: 12px;
        }
        .notice.ok {
            background: #ecfdf5;
            color: #047857;
        }

        .error {
            background: #fef2f2;
            color:#b91c1c;
            font-size:13px;
            padding: 10px 12px;
            border-radius: 10px;
            margin-bottom: 12px;
        }

        input {
            width:100%;
            padding: 13px 14px;
            border-radius: 12px;
            border:1px solid #ddd;
            margin-bottom: 12px;
            font-size: 14px;
            outline: none;
            background: #fff;
        }

        input:focus {
            border-color: #ff6b35;
            box-shadow: 0 0 0 3px rgba(255,107,53,.12);
        }

        button {
            width:100%;
            padding: 13px;
            border:none;
            border-radius: 12px;
            background:#ff6b35;
            color:#fff;
            font-weight:800;
            font-size: 15px;
            cursor:pointer;
            margin-top: 6px;
        }

        button:hover { background:#f35f2a; }
        button:active { transform: translateY(1px); }
    </style>
</head>
<body>

<div class="login-card">
    <h1>관리자 로그인</h1>

    @if(session('ok'))
        <div class="notice ok">
            {{ session('ok') }}
        </div>
    @endif

    @error('email')
        <div class="error">{{ $message }}</div>
    @enderror

    <form method="post" action="{{ route('admin.login.submit') }}">
        @csrf
        <input type="email" name="email" placeholder="이메일" value="{{ old('email') }}" required>
        <input type="password" name="password" placeholder="비밀번호" required>
        <button type="submit">로그인</button>
    </form>
</div>

</body>
</html>
