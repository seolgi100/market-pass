<!DOCTYPE html>
<html lang="ko">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', '관리자')</title>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@400;500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

  <!-- 사이드바 -->
  <div class="sidebar">
    <div class="sidebar-logo">
      <i class="bi bi-shop-window"></i>
      <h4>의정부 제일 전통시장</h4>
      <span class="badge">관리자</span>
    </div>

    <nav class="sidebar-menu">
      <div class="sidebar-menu-item">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
          <i class="bi bi-speedometer2"></i>
          <span>대시보드</span>
        </a>
      </div>

      <div class="sidebar-menu-item">
        <a href="{{ route('admin.stores.index') }}" class="sidebar-menu-link {{ request()->routeIs('admin.stores.*') ? 'active' : '' }}">
          <i class="bi bi-building"></i>
          <span>점포 관리</span>
        </a>
      </div>

      <div class="sidebar-menu-item">
        <a href="{{ route('admin.products.index') }}" class="sidebar-menu-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
          <i class="bi bi-box-seam"></i>
          <span>상품 관리</span>
        </a>
      </div>

      <div class="sidebar-menu-item">
        <a href="{{ route('admin.categories.index') }}" class="sidebar-menu-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
          <i class="bi bi-tags"></i>
          <span>카테고리 관리</span>
        </a>
      </div>

      <div class="sidebar-menu-item">
        <a href="{{ route('admin.map.index') }}" class="sidebar-menu-link {{ request()->routeIs('admin.map*')  ? 'active' : '' }}">
          <i class="bi bi-geo-alt"></i>
          <span>지도 관리</span>
        </a>
      </div>

      <div class="sidebar-menu-item">
        <a href="{{ route('admin.stamps') }}" class="sidebar-menu-link {{ request()->routeIs('admin.stamps') ? 'active' : '' }}" style="position: relative;">
          <i class="bi bi-award"></i>
          <span>스탬프 이벤트</span>
          <span class="notification-badge">5</span>
        </a>
      </div>

      <hr>

      <div class="sidebar-menu-item">
        <a href="{{ route('admin.settings') }}" class="sidebar-menu-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
          <i class="bi bi-gear"></i>
          <span>설정</span>
        </a>
      </div>

      <div class="sidebar-menu-item">
        <form method="post" action="{{ route('admin.logout') }}" style="margin:0;">
            @csrf
            <button type="submit"
                    class="sidebar-menu-link"
                    style="width:100%; background:transparent; border:0; text-align:left; cursor:pointer;">
                <i class="bi bi-box-arrow-right"></i>
                <span>로그아웃</span>
            </button>
        </form>
    </div>
    </nav>
  </div>

  <!-- 메인 콘텐츠 -->
  <div class="main-content">

    <!-- 상단 헤더 -->
    <div class="top-header">
      <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
          <h1>@yield('page_title', '대시보드')</h1>
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb" style="display: flex; list-style: none;">
              @yield('breadcrumb')
            </ol>
          </nav>
        </div>

        <div class="user-menu">
          <div class="user-avatar">A</div>
          <div>
            <div style="font-weight: 600; font-size: 0.95rem;">관리자</div>
            <div style="font-size: 0.8rem; color: #6c757d;">admin@market.com</div>
          </div>
        </div>
      </div>
    </div>

    <!-- 콘텐츠 영역 -->
    <div class="content-area">
      @yield('content')
    </div>
  </div>

  <script src="{{ asset('js/admin.js') }}"></script>
</body>
</html>
