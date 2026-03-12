// 즉시 실행 함수로 감싸서 전역 스코프 오염 방지
(function () {
  'use strict';

  // ✅ 전역 데이터 기본값
  window.sectionData = window.sectionData || {};        // { 'A': [...], 'B': [...], 'C': [...], 'D': [...] }
  window.categoryColors = window.categoryColors || {};  // { 'food': '#...', ... }

  window.translations = window.translations || {
    north: '북',
    south: '남',
    east: '동',
    west: '서',
    stairs: '계단',
    market_square: '시장 광장',
    category: '카테고리',
    reset_filter: '필터 초기화',
  };
  window.categoryTranslations = window.categoryTranslations || {};
  window.buildingNameMap = window.buildingNameMap || {
    A: '가동',
    B: '나동',
    C: '다동',
    D: '라동',
  };

  // ✅ map.js가 홈에서도 로드될 수 있으니, "지도 페이지 DOM"이 없으면 아무것도 하지 않게
  function isMapPageReady() {
    return !!document.getElementById('map-content');
  }

  // 지역 변수
  let selectedSection = '전체';     // '전체' | 'A' | 'B' | 'C' | 'D'
  let selectedCategory = null;

  // 페이지 로드 시 초기화
  document.addEventListener('DOMContentLoaded', function () {
    if (!isMapPageReady()) return;
    initMap();
  });

  function initMap() {
    // ✅ "건물 선택 버튼"만 잡는다 (홈/검색 버튼과 충돌 방지)
    const sectionButtons = document.querySelectorAll('.category-btn[data-section]');

    sectionButtons.forEach(btn => {
      btn.addEventListener('click', function (e) {
        e.preventDefault();

        const sec = String(this.dataset.section || '').trim();
        selectedSection = sec === '' ? '전체' : sec;  // 기대값: 전체/A/B/C/D
        selectedCategory = null;

        sectionButtons.forEach(b => {
          b.classList.remove('btn-primary');
          b.classList.add('btn-secondary');
        });
        this.classList.add('btn-primary');
        this.classList.remove('btn-secondary');

        renderMap();
      });
    });

    renderMap();
  }

  // ✅ 표시용 이름(한글/번역)
  function getBuildingDisplayName(sectionKey) {
    return (window.buildingNameMap && window.buildingNameMap[sectionKey]) ? window.buildingNameMap[sectionKey] : sectionKey;
  }

  function normalizeSection(sec) {
    const s = String(sec || '').trim();
    const validSections = ['A', 'B', 'C', 'D', '전체'];
    return validSections.includes(s) ? s : '전체';
  }

  // 지도 페이지 렌더링
  function renderMap() {
    const mapContent = document.getElementById('map-content');
    const legendContainer = document.getElementById('legend-container');

    if (!mapContent || !legendContainer) return;

    const t = window.translations;

    selectedSection = normalizeSection(selectedSection);

    if (selectedSection === '전체') {
      legendContainer.classList.add('hidden');

      // ✅ 전체 화면(overview) - 클릭은 A/B/C/D로
      mapContent.innerHTML = `
        <div class="map-overview">
          <div class="map-overview-row">
            <button type="button" onclick="window.selectMapSection('D')" class="map-section-card">
              <div class="map-section-content section-ra">
                <span class="text-gray-800">${getBuildingDisplayName('D')}</span>
              </div>
            </button>

            <div class="stairs-indicator">
              <div class="direction-badge mb-1">${t.north}</div>
              <p class="text-xs text-gray-600">${t.stairs}</p>
              <div class="stairs-visual">
                <div class="stairs-row">
                  <div class="stair-step stair-1 rounded-t"></div>
                  <div class="stair-step stair-1 rounded-t"></div>
                </div>
                <div class="stairs-row">
                  <div class="stair-step stair-2"></div>
                  <div class="stair-step stair-2"></div>
                </div>
                <div class="stairs-row">
                  <div class="stair-step stair-3 rounded-b"></div>
                  <div class="stair-step stair-3 rounded-b"></div>
                </div>
              </div>
            </div>

            <button type="button" onclick="window.selectMapSection('C')" class="map-section-card">
              <div class="map-section-content section-da">
                <span class="text-gray-800">${getBuildingDisplayName('C')}</span>
              </div>
            </button>
          </div>

          <div class="map-overview-row">
            <div class="direction-badge">${t.west}</div>
            <div class="market-center">
              <p class="text-white text-xs text-center">${t.market_square}</p>
            </div>
            <div class="direction-badge">${t.east}</div>
          </div>

          <div class="map-overview-row">
            <button type="button" onclick="window.selectMapSection('A')" class="map-section-card">
              <div class="map-section-content section-ga">
                <span class="text-gray-800">${getBuildingDisplayName('A')}</span>
              </div>
            </button>

            <div class="stairs-indicator">
              <p class="text-xs text-gray-600">${t.stairs}</p>
              <div class="stairs-visual">
                <div class="stairs-row">
                  <div class="stair-step stair-1 rounded-t"></div>
                  <div class="stair-step stair-1 rounded-t"></div>
                </div>
                <div class="stairs-row">
                  <div class="stair-step stair-2"></div>
                  <div class="stair-step stair-2"></div>
                </div>
                <div class="stairs-row">
                  <div class="stair-step stair-3 rounded-b"></div>
                  <div class="stair-step stair-3 rounded-b"></div>
                </div>
              </div>
              <div class="direction-badge mt-1">${t.south}</div>
            </div>

            <button type="button" onclick="window.selectMapSection('B')" class="map-section-card">
              <div class="map-section-content section-na">
                <span class="text-gray-800">${getBuildingDisplayName('B')}</span>
              </div>
            </button>
          </div>
        </div>
      `;
      return;
    }

    // ✅ 개별 동 화면
    legendContainer.classList.remove('hidden');
    renderLegend();

    const gridHtml = generateSectionGrid(selectedSection);
    mapContent.innerHTML = `
      <div class="bg-white rounded-lg p-4 shadow-sm overflow-x-auto">
        <h2 class="text-gray-800 mb-4">${getBuildingDisplayName(selectedSection)}</h2>
        <div class="flex justify-center">
          ${gridHtml}
        </div>
      </div>
    `;
  }

  // 범례 렌더링
  function renderLegend() {
    const legendContent = document.getElementById('legend-content');
    if (!legendContent) return;

    const t = window.translations;
    const categoryColors = window.categoryColors;
    const categoryTranslations = window.categoryTranslations;

    let html = `
      <div class="flex items-center justify-between mb-3">
        <p class="text-sm text-gray-600">${t.category}</p>
        ${selectedCategory ? `
          <button type="button" onclick="window.resetCategoryFilter()" class="text-xs text-orange-600 font-medium">
            ${t.reset_filter}
          </button>
        ` : ''}
      </div>
      <div class="legend-grid">
    `;

    Object.entries(categoryColors).forEach(([category, color]) => {
      const translatedCategory = categoryTranslations[category] || category;
      const isSelected = selectedCategory === category;
      const isOther = selectedCategory && selectedCategory !== category;

      html += `
        <button type="button" onclick="window.toggleMapCategory('${escapeJs(category)}')"
                class="flex items-center justify-center px-3 py-2 rounded-lg transition ${isSelected ? 'bg-orange-100 border-2 border-orange-600'
          : isOther ? 'opacity-40 border border-gray-200'
            : 'border border-gray-200'
        }">
          <div class="w-3 h-3 rounded" style="background-color: ${color}"></div>
          <span class="text-xs text-gray-700">${translatedCategory}</span>
        </button>
      `;
    });


    html += '</div>';
    legendContent.innerHTML = html;
  }

  // 개별 동 그리드 생성 (✅ section은 A/B/C/D만 들어옴)
  function generateSectionGrid(section) {

    const data = (window.sectionData && window.sectionData[section]) ? window.sectionData[section] : [];

    const cols = 8;
    const rows = 10;

    // ✅ A/B/C/D 기준으로 corner/stairs 통일
    const corners = {
      'A': [0, 0],
      'B': [7, 0],
      'C': [7, 9],
      'D': [0, 9],
    };

    const stairs = {
      'A': [{ row: 2, col: 4, label: '▣' }, { row: 7, col: 3, label: '▣' }],
      'B': [{ row: 2, col: 3, label: '▣' }, { row: 7, col: 4, label: '▣' }],
      'C': [{ row: 2, col: 4, label: '▣' }, { row: 7, col: 3, label: '▣' }],
      'D': [{ row: 2, col: 3, label: '▣' }, { row: 7, col: 4, label: '▣' }],
    };

    const [cornerCol, cornerRow] = corners[section] || [0, 0];
    const sectionStairs = stairs[section] || [];

    const numberMap = {};
    const stairMap = {};
    let storeNumber = 1;

    sectionStairs.forEach(stair => {
      stairMap[`${stair.row}-${stair.col}`] = stair.label;
    });

    // 번호 매핑 생성(지그재그)
    for (let row = 0; row < rows; row++) {
      const isEvenRow = row % 2 === 0;

      if (isEvenRow) {
        for (let col = 0; col < cols; col++) {
          const isCorner = col === cornerCol && row === cornerRow;
          const isStair = stairMap[`${row}-${col}`];
          if (!isCorner && !isStair) numberMap[`${row}-${col}`] = storeNumber++;
        }
      } else {
        for (let col = cols - 1; col >= 0; col--) {
          const isCorner = col === cornerCol && row === cornerRow;
          const isStair = stairMap[`${row}-${col}`];
          if (!isCorner && !isStair) numberMap[`${row}-${col}`] = storeNumber++;
        }
      }
    }

    let gridHtml = '<div class="map-grid">';

    for (let rowBlock = 0; rowBlock < 5; rowBlock++) {
      gridHtml += '<div class="map-block-row">';

      for (let rowInBlock = 0; rowInBlock < 2; rowInBlock++) {
        const row = rowBlock * 2 + rowInBlock;
        gridHtml += '<div class="map-row">';

        for (let blockIdx = 0; blockIdx < 4; blockIdx++) {
          gridHtml += '<div class="map-block-col">';

          for (let colInBlock = 0; colInBlock < 2; colInBlock++) {
            const col = blockIdx * 2 + colInBlock;
            const isCorner = col === cornerCol && row === cornerRow;
            const stairLabel = stairMap[`${row}-${col}`];
            const cellNumber = numberMap[`${row}-${col}`];

            if (isCorner) {
              gridHtml += `
                <div class="map-cell corner disabled">
                  <svg class="icon-sm text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                  </svg>
                </div>
              `;
              continue;
            }

            if (stairLabel) {
              gridHtml += `
                <div class="map-cell stair disabled">
                  <span class="text-xs text-white">${stairLabel}</span>
                </div>
              `;
              continue;
            }

            const store = data.find(s => Number(s.number) === Number(cellNumber));
            const displayNumber = cellNumber || 0;

            const isFiltered = selectedCategory && store?.category !== selectedCategory;

            const categoryColor = store?.category_info?.color || '#f3f4f6';
            const textColor = store ? 'white' : '#9ca3af';

            const storeName = store?.translated?.name || store?.name || '';
            const storeCategory = store?.translated?.category || store?.category || '';

            gridHtml += `
              <button type="button"
                      onclick="window.showMapStoreInfo(
                        '${escapeJs(section)}',
                        ${displayNumber},
                        '${escapeJs(storeName)}',
                        '${escapeJs(storeCategory)}'
                      )"
                      class="map-cell ${isFiltered ? 'filtered' : ''}"
                      style="background-color: ${categoryColor};"
                      ${!store ? 'disabled' : ''}>
                <span style="color: ${textColor}; font-weight: 400;">${displayNumber}</span>
              </button>
            `;
          }

          gridHtml += '</div>';
        }

        gridHtml += '</div>';
      }

      gridHtml += '</div>';
    }

    gridHtml += '</div>';
    return gridHtml;
  }

  function escapeJs(v) {
    return String(v ?? '')
      .replace(/\\/g, '\\\\')
      .replace(/'/g, "\\'")
      .replace(/\n/g, '\\n')
      .replace(/\r/g, '\\r');
  }

  // 전역 함수
  window.selectMapSection = function (section) {
    if (!isMapPageReady()) return;

    selectedSection = normalizeSection(section || '전체');
    selectedCategory = null;

    // 상단 버튼 상태 동기화
    document.querySelectorAll('.category-btn[data-section]').forEach(btn => {
      btn.classList.remove('btn-primary');
      btn.classList.add('btn-secondary');

      const sec = String(btn.dataset.section || '').trim();
      if (sec === selectedSection) {
        btn.classList.add('btn-primary');
        btn.classList.remove('btn-secondary');
      }
    });

    renderMap();
  };

  window.toggleMapCategory = function (category) {
    if (!isMapPageReady()) return;
    selectedCategory = (selectedCategory === category) ? null : category;
    renderMap();
  };

  window.resetCategoryFilter = function () {
    if (!isMapPageReady()) return;
    selectedCategory = null;
    renderMap();
  };

  window.showMapStoreInfo = function (section, position, name, category) {
    if (!isMapPageReady()) return;
    if (!name) return;

    const modal = document.getElementById('store-modal');
    if (!modal) return;

    modal.classList.remove('hidden');

    const secEl = document.getElementById('modal-section');
    const posEl = document.getElementById('modal-position');
    const nameEl = document.getElementById('modal-name');
    const catEl = document.getElementById('modal-category');

    if (secEl) secEl.textContent = getBuildingDisplayName(section); // ✅ A/B/C/D → 가동/나동…
    if (posEl) posEl.textContent = position;

    const storeData = (window.sectionData[section] || []).find(s => Number(s.number) === Number(position));
    if (storeData?.translated) {
      if (nameEl) nameEl.textContent = storeData.translated.name || name;
      if (catEl) catEl.textContent = storeData.translated.category || category;
    } else {
      if (nameEl) nameEl.textContent = name;
      if (catEl) catEl.textContent = category;
    }

    const categoryColor = window.categoryColors[storeData?.category || category] || '#d1d5db';
    const categoryBadge = document.getElementById('modal-category-badge');
    if (categoryBadge) categoryBadge.style.backgroundColor = categoryColor;

    if (storeData) {
      const storeLink = document.getElementById('modal-store-link');
      if (storeLink) storeLink.href = `/store/${storeData.id}`;
    }
  };

  window.closeStoreModal = function () {
    const modal = document.getElementById('store-modal');
    if (modal) modal.classList.add('hidden');
  };

  // 모달 외부 클릭시 닫기
  document.addEventListener('click', function (e) {
    if (e.target && e.target.classList && e.target.classList.contains('modal-overlay')) {
      window.closeStoreModal();
      if (typeof window.closeLocationModal === 'function') window.closeLocationModal();
    }
  });

})();
