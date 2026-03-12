// 점포 데이터
let storesData = [];
let categoriesData = [];
let buildingsData = [];

// 언어 데이터
const languages = [
    { code: 'ko', name: 'Korean', nativeName: '한국어', flag: '🇰🇷' },
    { code: 'en', name: 'English', nativeName: 'English', flag: '🇺🇸' },
    { code: 'zh', name: 'Chinese', nativeName: '中文', flag: '🇨🇳' },
    { code: 'ja', name: 'Japanese', nativeName: '日本語', flag: '🇯🇵' },
    { code: 'vi', name: 'Vietnamese', nativeName: 'Tiếng Việt', flag: '🇻🇳' },
    { code: 'mn', name: 'Mongolian', nativeName: 'Монгол хэл', flag: '🇲🇳' }
];

// 스탬프 투어 지정 점포
const designatedStores = [
    { id: 1, name: '행복 떡집', location: '가동 3번' },
    { id: 2, name: '정육점 삼성', location: '나동 12번' },
    { id: 3, name: '신선 채소마트', location: '가동 18번' },
    { id: 4, name: '해산물 직판장', location: '다동 7번' },
    { id: 5, name: '전통 반찬가게', location: '나동 25번' },
    { id: 6, name: '과일나라', location: '가동 9번' },
    { id: 7, name: '김밥천국', location: '다동 15번' },
    { id: 8, name: '꽃집 봄날', location: '나동 5번' }
];

// 지도 데이터 생성 함수
function generateStoreData(section, seed) {
    const stores = [];
    const categories = ['식료품', '의류', '음식점', '잡화', '꽃', '생활용품', '기타'];
    const storeNames = [
        '행복 떡집', '정육점 삼성', '신선 채소마트', '해산물 직판장', '전통 반찬가게',
        '과일나라', '김밥천국', '꽃집 봄날', '패션하우스', '신발가게',
        '핸드폰 액세서리', '이불가게', '주방용품', '도자기', '문구점',
        '떡볶이집', '분식코너', '국밥집', '순대집', '튀김집',
        '양말가게', '속옷가게', '가방가게', '시계수리', '열쇠가게',
        '전자제품', '화장품가게', '안경점', '한복집', '수예품'
    ];

    // 시드를 사용한 의사 랜덤 함수
    function seededRandom(index) {
        const x = Math.sin(seed * 12345 + index * 67890) * 10000;
        return x - Math.floor(x);
    }

    // 80개 칸 모두 점포로 채움
    for (let i = 0; i < 80; i++) {
        const categoryIndex = Math.floor(seededRandom(i * 2) * categories.length);
        const nameIndex = Math.floor(seededRandom(i * 3) * storeNames.length);
        const category = categories[categoryIndex];
        const name = storeNames[nameIndex];
        stores.push({
            position: i + 1,
            name: name,
            category: category
        });
    }
    return stores;
}
async function loadStoresFromServer() {
  const res = await fetch('/api/stores');
  const stores = await res.json();

  // search.js가 기대하는 형태로 변환
  storesData = stores.map(s => ({
    id: s.id,
    name: s.name,
    category: s.category,
    image: s.image_url // ✅ 여기서 image_url 사용
  }));
}
