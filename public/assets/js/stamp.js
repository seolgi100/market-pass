// 스탬프 투어 데이터
const tourStartDate = '2025.01.01';
const tourEndDate = '2025.01.31';

let selectedStoreLocation = null;

// ✅ 서버/Blade에서 주입 가능하게: 없으면 기본 문구 사용
// 예) blade에서: <script>window.STAMP_COMPLETE_TEXT = @json($event->complete_text);</script>
function getCompleteMessage() {
  return (window.STAMP_COMPLETE_TEXT && String(window.STAMP_COMPLETE_TEXT).trim())
    ? String(window.STAMP_COMPLETE_TEXT).trim()
    : '모든 스템프를 얻었습니다! 상권진흥센터로 가셔서 상품을 받아가시기 바랍니다.';
}

/**
 * ✅ 완료 카드 렌더링
 * - HTML에 id="reward-card"가 있으면 카드 자체를 교체
 * - 없으면 remaining-count 텍스트만 바꾸는 fallback
 */
function renderCompletedUI(message) {
  const card = document.getElementById('reward-card');

  if (card) {
    // 카드 영역 자체를 완료 카드로 교체
    card.innerHTML = `
      <div style="
        background:#ECFDF3;
        border:1px solid rgba(16,185,129,0.25);
        border-radius:18px;
        padding:18px;
        display:flex;
        gap:14px;
        align-items:flex-start;
      ">
        <div style="
          width:44px;height:44px;border-radius:14px;
          background:#10B981;
          display:flex;align-items:center;justify-content:center;
          flex:0 0 auto;
        ">
          <span style="color:#fff;font-size:22px;line-height:1;">✓</span>
        </div>

        <div style="flex:1;">
          <div style="font-weight:900;font-size:18px;color:#065F46;margin-bottom:6px;">
            완료!
          </div>
          <div style="color:#065F46;line-height:1.4; font-weight:700;">
            ${message}
          </div>
        </div>
      </div>
    `;
    return;
  }

  // ✅ fallback: remaining-count만 텍스트 변경
  const remainingEl = document.getElementById('remaining-count');
  if (remainingEl) remainingEl.textContent = message;
}

// 스탬프 투어 초기화
function initStamp() {
  renderStamp();
}

// 스탬프 투어 페이지 렌더링
function renderStamp() {
  const stampGrid = document.getElementById('stamp-grid');
  if (!stampGrid) return;

  // 방문한 점포 가져오기
  const visitedIds = getVisitedStores();

  // 스탬프 데이터 생성
  const stamps = designatedStores.map((store, index) => {
    const isCompleted = visitedIds.includes(store.id);
    return {
      id: index + 1,
      storeId: store.id,
      storeName: store.name,
      location: store.location,
      completed: isCompleted,
      date: isCompleted ? new Date().toISOString().split('T')[0].replace(/-/g, '.') : ''
    };
  });

  const completedCount = stamps.filter(s => s.completed).length;
  const totalCount = stamps.length;
  const progress = totalCount > 0 ? (completedCount / totalCount) * 100 : 0;

  // ✅ 진행률 업데이트
  const progressEl = document.getElementById('stamp-progress');
  const countEl = document.getElementById('stamp-count');
  const remainingEl = document.getElementById('remaining-count');

  if (progressEl) progressEl.style.width = progress + '%';
  if (countEl) countEl.textContent = `${completedCount}/${totalCount} 점포 방문 완료`;

  const remain = Math.max(0, totalCount - completedCount);

  // ✅ 완료 조건: 모두 방문했을 때
  // if (totalCount > 0 && remain === 0) {
  //   const msg = getCompleteMessage();

  //   // remaining-count도 "완료"로 바꾸고 싶으면 아래 줄 유지,
  //   // 아니면 renderCompletedUI가 카드 교체/텍스트 변경을 해주니까 지워도 됨.
  //   if (remainingEl) remainingEl.textContent = '완료';

  //   // ✅ 카드 교체(가능하면), 없으면 remaining-count에 완료문구 출력
  //   renderCompletedUI(msg);
  // } else {
  //   if (remainingEl) remainingEl.textContent = `${remain}개 남음`;
  // }

  // ✅ 스탬프 그리드 렌더링
  let html = '';
  stamps.forEach((stamp, index) => {
    const designatedStore = designatedStores[index];

    // 혹시 location에 작은따옴표 들어가면 깨지니까 escape
    const safeName = String(designatedStore.name).replace(/'/g, "\\'");
    const safeLoc = String(designatedStore.location).replace(/'/g, "\\'");

    html += `
      <button onclick="showStoreLocation('${safeName}', '${safeLoc}')"
              class="stamp-card ${stamp.completed ? 'completed' : 'incomplete'}">
        <div class="flex items-center justify-between mb-3">
          <span class="text-sm text-gray-500">#${stamp.id}</span>
          ${stamp.completed ? `
            <svg class="icon-lg text-orange-600" fill="currentColor" stroke="currentColor" viewBox="0 0 24 24">
              <circle cx="12" cy="12" r="10" fill="#ffedd5"/>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" fill="none" d="M9 12l2 2 4-4"/>
            </svg>
          ` : `
            <svg class="icon-lg text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <circle cx="12" cy="12" r="10" stroke-width="2"/>
            </svg>
          `}
        </div>

        ${stamp.completed ? `
          <div>
            <p class="text-sm mb-1">${stamp.storeName}</p>
            <p class="text-xs text-gray-500">${stamp.date}</p>
          </div>
        ` : `
          <div>
            <p class="text-sm text-gray-600 mb-1">${designatedStore.name}</p>
            <p class="text-xs text-gray-400">미방문</p>
          </div>
        `}
      </button>
    `;
  });

  stampGrid.innerHTML = html;
}

// 점포 위치 모달 표시
function showStoreLocation(name, location) {
  selectedStoreLocation = { name, location };
  const modal = document.getElementById('location-modal');
  if (modal) modal.classList.remove('hidden');

  const nameEl = document.getElementById('modal-store-name');
  const locEl = document.getElementById('modal-store-location');
  if (nameEl) nameEl.textContent = name;
  if (locEl) locEl.textContent = location;
}

// 위치 모달 닫기
function closeLocationModal() {
  const modal = document.getElementById('location-modal');
  if (modal) modal.classList.add('hidden');
}
