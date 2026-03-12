// 언어 설정 초기화
function initLanguage() {
    // localStorage에서 언어 설정 불러오기
    const saved = localStorage.getItem('selectedLanguage');
    if (saved) {
        selectedLanguage = saved;
    }
    renderLanguage();
}

// 언어 설정 페이지 렌더링
function renderLanguage() {
    const languageList = document.getElementById('language-list');
    
    let html = '';
    languages.forEach(lang => {
        const isSelected = selectedLanguage === lang.code;
        html += `
            <button onclick="selectLanguage('${lang.code}')" class="w-full px-5 py-4 flex items-center gap-4 hover-opacity transition border-b">
                <div class="language-flag">${lang.flag}</div>
                <div class="flex-1 text-left">
                    <div class="mb-1">${lang.nativeName}</div>
                    <div class="text-sm text-gray-500">${lang.name}</div>
                </div>
                ${isSelected ? `
                    <svg class="icon-lg text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                ` : ''}
            </button>
        `;
    });
    
    languageList.innerHTML = html;
}

// 언어 선택
function selectLanguage(code) {
    selectedLanguage = code;
    renderLanguage();
}

// 언어 적용
function applyLanguage() {
    localStorage.setItem('selectedLanguage', selectedLanguage);
    alert('언어가 적용되었습니다');
}
