// 전역 상태
let currentTab = 'home';
let selectedSection = '전체';
let selectedCategory = null;
let selectedLanguage = 'ko';
let searchQuery = '';
let searchCategoryFilter = '전체';

function resolveImageUrl(imageValue) {
    // ✅ 외부 placeholder 금지 → 로컬 기본 이미지로
    const FALLBACK = '/assets/images/no-image.png';

    if (!imageValue) return FALLBACK;

    let v = (typeof imageValue === 'string') ? imageValue.trim() : '';

    if (!v) return FALLBACK;

    // 이미 절대 URL이면 그대로
    if (v.startsWith('http://') || v.startsWith('https://')) return v;

    // //example.com 형태 대응
    if (v.startsWith('//')) return location.protocol + v;

    // Laravel storage 링크(/storage/...) 형태
    if (v.startsWith('/storage/')) return v;
    if (v.startsWith('storage/')) return '/' + v;

    // 업로드 파일(/uploads/...) 형태
    if (v.startsWith('/uploads/')) return v;
    if (v.startsWith('uploads/')) return '/' + v;

    // 그냥 파일명만 오면 uploads 쪽으로 간주(네 프로젝트 구조에 맞춰)
    // 필요 없으면 이 줄 삭제해도 됨
    if (!v.includes('/')) return '/uploads/' + v;

    // 나머지는 절대경로로
    return v.startsWith('/') ? v : '/' + v;
}

// ✅ 서버에서 받은 store 객체들에 대표이미지 URL을 통일해서 박아두기
function normalizeStoresImages(list) {
    return (list || []).map(s => {
        // 너 프로젝트에서 대표이미지 필드명이 뭔지 케이스가 섞일 수 있어서 다 받아줌
        const raw =
            s.image ||
            s.image_path ||
            s.main_image ||
            s.main_image_path ||
            s.thumbnail ||
            (s.images && s.images[0] && (s.images[0].image_path || s.images[0].path)) ||
            null;

        return {
            ...s,
            image: resolveImageUrl(raw), // ✅ 이후부터는 무조건 store.image만 쓰면 됨
        };
    });
}


// 초기화 (한 번만!)
document.addEventListener('DOMContentLoaded', async function () {
  setupNavigation();
  setupCategoryScroll();

  try {
    await loadStoresFromServer();
  } catch (e) {
    console.error('loadStoresFromServer failed:', e);
  }

  // ✅ 있으면만 실행
  if (typeof initSearch === 'function') initSearch();
  if (typeof renderSearch === 'function') renderSearch();

  // 필요하면 나중에
  // if (typeof initLanguage === 'function') initLanguage();
  // if (typeof initMap === 'function') initMap();
});


// 네비게이션 설정
function setupNavigation() {
    const navItems = document.querySelectorAll('.nav-item');
    navItems.forEach(item => {
        item.addEventListener('click', function () {
            const tab = this.dataset.tab;

            // 홈은 페이지 리로드
            if (tab === 'home') {
                window.location.href = '/';
                return;
            }

            function switchTab(tab) {
            const target = document.getElementById(`${tab}-page`);

            // ✅ 해당 페이지가 없으면(= 지금 URL이 단독 페이지면) 아무것도 건드리지 말 것
            if (!target) return;

            currentTab = tab;

            document.querySelectorAll('.nav-item').forEach(item => {
                item.classList.toggle('active', item.dataset.tab === tab);
            });

            document.querySelectorAll('.page').forEach(page => {
                page.classList.remove('active');
            });

            target.classList.add('active');

            switch (tab) {
                case 'search': renderSearch(); break;
                case 'language': renderLanguage(); break;
                case 'stamp': renderStamp(); break;
                case 'map': renderMap(); break;
            }
        }
        });
    });
}

// 카테고리 가로 스크롤 (마우스 휠 + 드래그)
function setupCategoryScroll() {
    const categoryArea = document.querySelector('.category-area');
    const scrollContainer = document.querySelector('.category-scroll-container');

    if (!scrollContainer || !categoryArea) return;

    // 1. 휠 스크롤
    categoryArea.addEventListener('wheel', function (e) {
        if (e.deltaY !== 0) {
            e.preventDefault();
            scrollContainer.scrollLeft += e.deltaY;
        }
    }, { passive: false });

    // 2. 마우스 드래그 스크롤
    let isDown = false;
    let startX;
    let scrollLeft;

    categoryArea.addEventListener('mousedown', (e) => {
        isDown = true;
        categoryArea.style.cursor = 'grabbing';
        startX = e.pageX - categoryArea.offsetLeft;
        scrollLeft = scrollContainer.scrollLeft;
    });

    categoryArea.addEventListener('mouseleave', () => {
        isDown = false;
        categoryArea.style.cursor = 'default';
    });

    categoryArea.addEventListener('mouseup', () => {
        isDown = false;
        categoryArea.style.cursor = 'default';
    });

    categoryArea.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - categoryArea.offsetLeft;
        const walk = (x - startX) * 2;
        scrollContainer.scrollLeft = scrollLeft - walk;
    });
}

// 탭 전환
function switchTab(tab) {
    currentTab = tab;

    // 네비게이션 활성화
    document.querySelectorAll('.nav-item').forEach(item => {
        item.classList.toggle('active', item.dataset.tab === tab);
    });

    // 페이지 표시
    document.querySelectorAll('.page').forEach(page => {
        page.classList.remove('active');
    });

    const activePage = document.getElementById(`${tab}-page`);
    if (activePage) {
        activePage.classList.add('active');
    }

    // 각 페이지별 렌더링
    switch (tab) {
        case 'search':
            renderSearch();
            break;
        case 'language':
            renderLanguage();
            break;
        case 'stamp':
            renderStamp();
            break;
        case 'map':
            renderMap();
            break;
    }
}

// LocalStorage 관련 함수 (스탬프용)
function saveVisit(storeId) {
    let visited = JSON.parse(localStorage.getItem('visitedStores') || '[]');
    if (!visited.includes(storeId)) {
        visited.unshift(storeId);
        localStorage.setItem('visitedStores', JSON.stringify(visited));
    }
}

function getVisitedStores() {
    return JSON.parse(localStorage.getItem('visitedStores') || '[]');
}

// SVG 아이콘 헬퍼
function getIcon(name) {
    const icons = {
        search: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>',
        chevronRight: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>',
        check: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>',
        globe: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>',
        x: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>'
    };
    return icons[name] || '';
}