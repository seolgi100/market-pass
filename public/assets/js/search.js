// ==============================
// search.js (전체) - 이미지 경로 통일 버전
// ==============================

const FALLBACK_IMG = '/assets/images/no-image.png';

// ✅ 이미지 URL 보정만 담당 (외부 placeholder 금지)
function resolveImageUrl(imageValue) {
  if (!imageValue) return FALLBACK_IMG;

  const src = String(imageValue).trim();
  if (!src) return FALLBACK_IMG;

  // 1) 절대 URL
  if (src.startsWith('http://') || src.startsWith('https://')) {
    // https://domain/uploads/... -> https://domain/storage/uploads/...
    if (src.includes('/uploads/')) return src.replace('/uploads/', '/storage/uploads/');
    return src;
  }

  // 2) public/assets 정적 이미지
  if (src.startsWith('/assets/')) return src;
  if (src.startsWith('assets/')) return '/' + src;

  // 3) storage 링크로 접근해야 하는 업로드 이미지
  // uploads/... or /uploads/...  => /storage/uploads/...
  if (src.startsWith('uploads/')) return '/storage/' + src;
  if (src.startsWith('/uploads/')) return '/storage' + src;

  // 4) 이미 /storage 로 시작하면 그대로
  if (src.startsWith('/storage/')) return src;
  if (src.startsWith('storage/')) return '/' + src;

  // 5) 그 외는 fallback
  return FALLBACK_IMG;
}

// 검색 페이지 초기화
function initSearch() {
  const searchInput = document.getElementById('search-input');
  const categoryButtons = document.querySelectorAll('.category-btn');

  if (searchInput) {
    searchInput.addEventListener('input', function (e) {
      searchQuery = e.target.value;
      renderSearch();
    });
  }

  categoryButtons.forEach((btn) => {
    btn.addEventListener('click', function () {
      searchCategoryFilter = this.dataset.category;
      categoryButtons.forEach((b) => b.classList.remove('active'));
      this.classList.add('active');
      renderSearch();
    });
  });
}

// 검색 페이지 렌더링
function renderSearch() {
  const searchResults = document.getElementById('search-results');
  const searchCountEl = document.getElementById('search-count');

  // ✅ search 페이지 DOM이 없으면 조용히 종료
  if (!searchResults || !searchCountEl) return;

  const categoryMap = {
    '전체': [],
    '떡/한과': ['떡 · 한과'],
    '정육/수산': ['정육 · 축산', '수산 · 해산물'],
    '채소/과일': ['채소 · 과일'],
  };

  const q = (searchQuery || '').toLowerCase();
  const list = Array.isArray(storesData) ? storesData : [];

  const filteredStores = list.filter((store) => {
    const name = String(store?.name ?? '').toLowerCase();
    const category = String(store?.category ?? '').toLowerCase();

    const matchesSearch = name.includes(q) || category.includes(q);

    const matchesCategory =
      searchCategoryFilter === '전체' ||
      categoryMap[searchCategoryFilter]?.includes(store?.category);

    return matchesSearch && matchesCategory;
  });

  searchCountEl.textContent = filteredStores.length;

  let html = '';
  filteredStores.forEach((store) => {
    const imgSrc = resolveImageUrl(store?.image);

    html += `
      <button onclick="viewStoreDetail(${store.id}); switchTab('home');" class="w-full card">
        <div class="flex gap-4 p-4">
          <div class="store-image-sm bg-gray-200 rounded-lg overflow-hidden">
            <img src="${imgSrc}" alt="${store.name ?? ''}" class="store-image"
                 onerror="this.onerror=null; this.src='${FALLBACK_IMG}';">
          </div>
          <div class="flex-1 text-left">
            <h3 class="mb-1">${store.name ?? ''}</h3>
            <p class="text-sm text-gray-600">${store.category ?? ''}</p>
          </div>
          <svg class="icon text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
          </svg>
        </div>
      </button>
    `;
  });

  searchResults.innerHTML = html;
}
