<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>의정부 제일 전통시장 관리자</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-color: #FF6B35;
            --primary-dark: #E85A28;
            --secondary-color: #4ECDC4;
            --dark-bg: #2C3E50;
            --light-bg: #F8F9FA;
            --border-color: #DEE2E6;
        }

        body {
            font-family: 'Noto Sans KR', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--light-bg);
            overflow-x: hidden;
        }

        /* 사이드바 */
        .admin-layout .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 260px;
            background: linear-gradient(180deg, var(--dark-bg) 0%, #34495e 100%);
            padding-top: 1rem;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .admin-layout .sidebar-logo {
            padding: 1.5rem 1.5rem 2rem;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .admin-layout .sidebar-logo i {
            font-size: 2.5rem;
            color: var(--primary-color);
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .admin-layout .sidebar-logo h4 {
            color: white;
            font-weight: 700;
            margin: 0.5rem 0 0 0;
            font-size: 1.1rem;
        }

        .admin-layout .sidebar-logo .badge {
            background-color: var(--primary-color);
            color: white;
            font-size: 0.7rem;
            font-weight: 500;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            display: inline-block;
            margin-top: 0.5rem;
        }

        .admin-layout .sidebar-menu {
            padding: 1rem 0;
        }

        .admin-layout .sidebar-menu-item {
            margin: 0.25rem 0.75rem;
        }

        .admin-layout .sidebar-menu-link {
            display: flex;
            align-items: center;
            padding: 0.85rem 1rem;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .admin-layout .sidebar-menu-link:hover {
            background-color: rgba(255,255,255,0.1);
            color: white;
            transform: translateX(5px);
        }

        .admin-layout .sidebar-menu-link.active {
            background-color: var(--primary-color);
            color: white;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(255,107,53,0.4);
        }

        .admin-layout .sidebar-menu-link i {
            width: 24px;
            margin-right: 0.75rem;
            font-size: 1.1rem;
        }

        .admin-layout .sidebar hr {
            border-color: rgba(255,255,255,0.1);
            margin: 1rem 0.75rem;
        }

        /* 메인 콘텐츠 */
        .main-content {
            margin-left: 260px;
            padding: 0;
            min-height: 100vh;
        }

        /* 상단 헤더 */
        .top-header {
            background: white;
            padding: 1.5rem 2rem;
            border-bottom: 1px solid var(--border-color);
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .top-header h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--dark-bg);
            margin: 0;
            animation: slideInDown 0.5s ease;
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .breadcrumb {
            margin: 0.5rem 0 0 0;
            background: none;
            padding: 0;
            font-size: 0.9rem;
        }

        .breadcrumb-item {
            color: #6c757d;
        }

        .breadcrumb-item.active {
            color: var(--primary-color);
        }

        .breadcrumb-item + .breadcrumb-item::before {
            content: "›";
            color: #6c757d;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
            box-shadow: 0 4px 12px rgba(255,107,53,0.3);
        }

        /* 콘텐츠 영역 */
        .content-area {
            padding: 2rem;
        }

        /* 통계 카드 */
        .stats-card {
            background: white;
            border-radius: 16px;
            padding: 1.75rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            animation: fadeInUp 0.6s ease forwards;
            opacity: 0;
            position: relative;
            overflow: hidden;
        }

        .stats-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: radial-gradient(circle, rgba(255,107,53,0.1) 0%, transparent 70%);
            transform: translate(30%, -30%);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stats-card:nth-child(1) { animation-delay: 0.1s; }
        .stats-card:nth-child(2) { animation-delay: 0.2s; }
        .stats-card:nth-child(3) { animation-delay: 0.3s; }
        .stats-card:nth-child(4) { animation-delay: 0.4s; }

        .stats-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 12px 24px rgba(0,0,0,0.15);
        }

        .stats-card .icon {
            width: 60px;
            height: 60px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            margin-bottom: 1.25rem;
            position: relative;
            z-index: 1;
        }

        .stats-card.primary .icon {
            background: linear-gradient(135deg, rgba(255,107,53,0.2), rgba(255,107,53,0.05));
            color: var(--primary-color);
        }

        .stats-card.success .icon {
            background: linear-gradient(135deg, rgba(40,167,69,0.2), rgba(40,167,69,0.05));
            color: #28a745;
        }

        .stats-card.info .icon {
            background: linear-gradient(135deg, rgba(23,162,184,0.2), rgba(23,162,184,0.05));
            color: #17a2b8;
        }

        .stats-card.warning .icon {
            background: linear-gradient(135deg, rgba(255,193,7,0.2), rgba(255,193,7,0.05));
            color: #ffc107;
        }

        .stats-card h3 {
            font-size: 2.25rem;
            font-weight: 700;
            margin: 0;
            color: var(--dark-bg);
            position: relative;
            z-index: 1;
        }

        .stats-card p {
            color: #6c757d;
            margin: 0.5rem 0 0 0;
            font-size: 0.95rem;
            position: relative;
            z-index: 1;
        }

        /* 카드 */
        .card {
            background: white;
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            margin-bottom: 1.5rem;
            overflow: hidden;
            animation: fadeInUp 0.6s ease forwards;
            opacity: 0;
            animation-delay: 0.5s;
        }

        .card-header {
            background: linear-gradient(135deg, #fafafa 0%, white 100%);
            border-bottom: 2px solid var(--border-color);
            padding: 1.5rem 1.75rem;
            font-weight: 600;
            color: var(--dark-bg);
            font-size: 1.1rem;
        }

        .card-header i {
            color: var(--primary-color);
            margin-right: 0.5rem;
        }

        .card-body {
            padding: 1.75rem;
        }

        /* 버튼 */
        .btn {
            padding: 0.65rem 1.75rem;
            font-weight: 500;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.95rem;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(255,107,53,0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255,107,53,0.4);
        }

        .btn-outline-primary {
            background: transparent;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
        }

        .btn-outline-primary:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-2px);
        }

        /* 테이블 */
        .table-responsive {
            border-radius: 12px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table thead th {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 1rem 1.25rem;
            font-weight: 600;
            color: var(--dark-bg);
            text-align: left;
            font-size: 0.9rem;
            border-bottom: 2px solid var(--border-color);
        }

        table tbody td {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
        }

        table tbody tr {
            transition: all 0.2s ease;
        }

        table tbody tr:hover {
            background: linear-gradient(90deg, rgba(255,107,53,0.05) 0%, transparent 100%);
            transform: scale(1.01);
        }

        .badge {
            padding: 0.4rem 0.85rem;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-block;
        }

        .badge.bg-light {
            background-color: #e9ecef;
            color: #495057;
        }

        .badge.bg-success {
            background-color: #28a745;
            color: white;
        }

        /* 진행률 바 */
        .progress {
            height: 10px;
            background-color: #e9ecef;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, var(--primary-color), var(--primary-dark));
            border-radius: 10px;
            transition: width 1s ease;
            position: relative;
            overflow: hidden;
        }

        .progress-bar::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: shimmer 2s infinite;
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        .progress-bar.bg-success {
            background: linear-gradient(90deg, #28a745, #20c997);
        }

        .progress-bar.bg-info {
            background: linear-gradient(90deg, #17a2b8, #4ECDC4);
        }

        .progress-bar.bg-warning {
            background: linear-gradient(90deg, #ffc107, #ffb800);
        }

        /* 그리드 레이아웃 */
        .row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -0.75rem;
        }

        .col-md-3, .col-md-4, .col-md-8, .col-12 {
            padding: 0 0.75rem;
        }

        .col-md-3 { flex: 0 0 25%; max-width: 25%; }
        .col-md-4 { flex: 0 0 33.333%; max-width: 33.333%; }
        .col-md-8 { flex: 0 0 66.666%; max-width: 66.666%; }
        .col-12 { flex: 0 0 100%; max-width: 100%; }

        .mb-3 { margin-bottom: 1rem; }
        .mb-4 { margin-bottom: 1.5rem; }

        /* 반응형 */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .col-md-3, .col-md-4, .col-md-8 {
                flex: 0 0 100%;
                max-width: 100%;
            }
        }

        /* 알림 배지 */
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: linear-gradient(135deg, #ff4444, #cc0000);
            color: white;
            border-radius: 10px;
            padding: 0.15rem 0.5rem;
            font-size: 0.7rem;
            font-weight: 600;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
    </style>
     @stack('styles')
</head>
    <body class="admin-layout">
    <!-- 사이드바 -->
    <div class="sidebar" style="position: fixed; top: 0; left: 0; height: 100vh; width: 260px; background: linear-gradient(180deg, #2C3E50 0%, #34495e 100%); padding-top: 1rem; overflow-y: auto; z-index: 1000; box-shadow: 2px 0 10px rgba(0,0,0,0.1); transition: transform 0.3s ease;">
        <div class="sidebar-logo" style="padding: 1.5rem 1.5rem 2rem; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1);">
            <i class="bi bi-shop-window" style="font-size: 2.5rem; color: #FF6B35;"></i>
            <h4 style="color: white; font-weight: 700; margin: 0.5rem 0 0 0; font-size: 1.1rem;">의정부 제일 전통시장</h4>
            <span class="badge" style="background-color: #FF6B35; color: white; font-size: 0.7rem; font-weight: 500; padding: 0.25rem 0.75rem; border-radius: 12px; display: inline-block; margin-top: 0.5rem;">관리자</span>
        </div>

        <nav class="sidebar-menu" style="padding: 1rem 0;">
            <div class="sidebar-menu-item" style="margin: 0.25rem 0.75rem;">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" style="display: flex; align-items: center; padding: 0.85rem 1rem; color: {{ request()->routeIs('admin.dashboard') ? '#fff' : 'rgba(255,255,255,0.7)' }}; text-decoration: none; border-radius: 8px; transition: all 0.3s ease; font-size: 0.95rem; {{ request()->routeIs('admin.dashboard') ? 'background-color: #FF6B35; font-weight: 600; box-shadow: 0 4px 12px rgba(255,107,53,0.4);' : '' }}">
                    <i class="bi bi-speedometer2" style="width: 24px; margin-right: 0.75rem; font-size: 1.1rem;"></i>
                    <span>대시보드</span>
                </a>
            </div>

            <div class="sidebar-menu-item" style="margin: 0.25rem 0.75rem;">
                <a href="{{ route('admin.stores.index') }}" class="sidebar-menu-link {{ request()->routeIs('admin.stores.*') ? 'active' : '' }}" style="display: flex; align-items: center; padding: 0.85rem 1rem; color: {{ request()->routeIs('admin.stores.*') ? '#fff' : 'rgba(255,255,255,0.7)' }}; text-decoration: none; border-radius: 8px; transition: all 0.3s ease; font-size: 0.95rem; {{ request()->routeIs('admin.stores.*') ? 'background-color: #FF6B35; font-weight: 600; box-shadow: 0 4px 12px rgba(255,107,53,0.4);' : '' }}">
                    <i class="bi bi-building" style="width: 24px; margin-right: 0.75rem; font-size: 1.1rem;"></i>
                    <span>점포 관리</span>
                </a>
            </div>

            <div class="sidebar-menu-item" style="margin: 0.25rem 0.75rem;">
                <a href="{{ route('admin.categories.index') }}" class="sidebar-menu-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" style="display: flex; align-items: center; padding: 0.85rem 1rem; color: {{ request()->routeIs('admin.categories.*') ? '#fff' : 'rgba(255,255,255,0.7)' }}; text-decoration: none; border-radius: 8px; transition: all 0.3s ease; font-size: 0.95rem; {{ request()->routeIs('admin.categories.*') ? 'background-color: #FF6B35; font-weight: 600; box-shadow: 0 4px 12px rgba(255,107,53,0.4);' : '' }}">
                    <i class="bi bi-tags" style="width: 24px; margin-right: 0.75rem; font-size: 1.1rem;"></i>
                    <span>카테고리 관리</span>
                </a>
            </div>

            <div class="sidebar-menu-item" style="margin: 0.25rem 0.75rem;">
                <a href="{{ route('admin.map.index') }}" class="sidebar-menu-link {{ request()->routeIs('admin.map.*') ? 'active' : '' }}" style="display: flex; align-items: center; padding: 0.85rem 1rem; color: {{ request()->routeIs('admin.map.*') ? '#fff' : 'rgba(255,255,255,0.7)' }}; text-decoration: none; border-radius: 8px; transition: all 0.3s ease; font-size: 0.95rem; {{ request()->routeIs('admin.map.*') ? 'background-color: #FF6B35; font-weight: 600; box-shadow: 0 4px 12px rgba(255,107,53,0.4);' : '' }}">
                    <i class="bi bi-geo-alt" style="width: 24px; margin-right: 0.75rem; font-size: 1.1rem;"></i>
                    <span>지도 관리</span>
                </a>
            </div>

            <div class="sidebar-menu-item" style="margin: 0.25rem 0.75rem;">
                <a href="{{ route('admin.stamp_event.edit') }}" class="sidebar-menu-link {{ request()->routeIs('admin.stamp_event.*') ? 'active' : '' }}" style="display: flex; align-items: center; padding: 0.85rem 1rem; color: {{ request()->routeIs('admin.stamp_event.*') ? '#fff' : 'rgba(255,255,255,0.7)' }}; text-decoration: none; border-radius: 8px; transition: all 0.3s ease; font-size: 0.95rem; {{ request()->routeIs('admin.stamp_event.*') ? 'background-color: #FF6B35; font-weight: 600; box-shadow: 0 4px 12px rgba(255,107,53,0.4);' : '' }}">
                    <i class="bi bi-award" style="width: 24px; margin-right: 0.75rem; font-size: 1.1rem;"></i>
                    <span>스탬프 이벤트</span>
                </a>
            </div>

            <hr style="border-color: rgba(255,255,255,0.1); margin: 1rem 0.75rem;">

            <div class="sidebar-menu-item" style="margin: 0.25rem 0.75rem;">
                <form method="post" action="{{ route('admin.logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="sidebar-menu-link" style="width: 100%; background: transparent; border: 0; text-align: left; cursor: pointer; display: flex; align-items: center; padding: 0.85rem 1rem; color: rgba(255,255,255,0.7); text-decoration: none; border-radius: 8px; transition: all 0.3s ease; font-size: 0.95rem; font-family: 'Noto Sans KR', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;">
                        <i class="bi bi-box-arrow-right" style="width: 24px; margin-right: 0.75rem; font-size: 1.1rem;"></i>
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
                            <li class="breadcrumb-item"><a href="#" style="color: #6c757d; text-decoration: none;">홈</a></li>
                            <li class="breadcrumb-item active">@yield('page_title', '대시보드')</li>
                        </ol>
                    </nav>
                </div>
                <div class="user-menu">
                    <div class="user-avatar">
                        A
                    </div>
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

    <script>
        // 진행률 바 애니메이션
        document.addEventListener('DOMContentLoaded', function() {
            const progressBars = document.querySelectorAll('.progress-bar');
            progressBars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0';
                setTimeout(() => {
                    bar.style.width = width;
                }, 100);
            });
        });

        // 사이드바 메뉴 클릭 효과
        document.querySelectorAll('.sidebar-menu-link').forEach(link => {
            link.addEventListener('click', function(e) {
                if (this.getAttribute('href') === '#') {
                    e.preventDefault();
                }
                document.querySelectorAll('.sidebar-menu-link').forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
    @stack('scripts')
</body>
</html>