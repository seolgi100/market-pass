<div align="center">

# 🏪 MarketPass (마켓패스)

**QR 스캔 한 번으로 언어와 정보의 장벽을 넘는, K-전통시장 프리패스**

전통시장의 점포·상품 정보를 5개 국어로 보여 주고,<br>
알레르기·종교 관련 음식 정보와 스탬프 투어로 외국인과 처음 방문한 사람도 시장을 편하게 둘러보도록 돕는 웹 서비스입니다.

<br>

<img src="https://img.shields.io/badge/PHP%208.2-777BB4?style=flat-square&logo=php&logoColor=white"/>
<img src="https://img.shields.io/badge/Laravel%2012-FF2D20?style=flat-square&logo=laravel&logoColor=white"/>
<img src="https://img.shields.io/badge/MariaDB-003545?style=flat-square&logo=mariadb&logoColor=white"/>
<img src="https://img.shields.io/badge/Google%20Translation-4285F4?style=flat-square&logo=googletranslate&logoColor=white"/>
<img src="https://img.shields.io/badge/Tailwind%20CSS-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white"/>
<img src="https://img.shields.io/badge/Raspberry%20Pi-A22846?style=flat-square&logo=raspberrypi&logoColor=white"/>

<br><br>

<img src="docs/images/main.png" width="100%"/>

</div>

<br>

## 📌 프로젝트 개요

| 항목 | 내용 |
| --- | --- |
| 기간 | 2025.11 ~ 2026.01 |
| 팀 | CO:DE · 4명 (팀장) |
| 대회 | 인덕대학교 2025학년도 지역문제해결 메이커톤 (상권활성화 분야) |
| 성과 | 메이커톤 우수상 · 한국정보처리학회 ASK 2026 논문 게재 |
| 담당 | 서비스 기능 개발 (다국어 번역·캐싱 설계, 점포 안내, 스탬프 적립) |
| 배포 | 대회 기간에 팀 서버로 운영했으며, 현재는 서버를 내려 두었습니다. |

> 개발은 팀 서버에서 진행했고, 완성된 코드를 이 저장소에 한 번에 올렸습니다. 그래서 커밋 기록에는 작업 과정이 남아 있지 않습니다.

<br>

## 💡 기획 배경

전통시장은 매출이 줄고 이용층이 고령화되고 있어 관광객 같은 새로운 방문객이 필요합니다. 하지만 점포 위치와 판매 상품 정보가 체계적으로 제공되지 않아 외국인·관광객·처음 방문한 사람은 시장을 이용하기 어렵습니다. 이 문제를 풀기 위해 설치나 회원가입 없이 QR 코드만 찍으면 바로 쓸 수 있는 다국어 웹 서비스를 기획했습니다.

<br>

## 🔁 중간 피드백과 개선

| 피드백 | 개선 |
| --- | --- |
| 외국인·고령 사용자는 앱 설치 자체가 부담이라 처음 들어오는 단계에서 이탈할 수 있다는 의견 | 앱 대신 **웹앱 구조로 전환**해 설치 없이 바로 접근하도록 바꿨습니다. |
| 현장 조사에서 처음 이용하는 사람이 흐름을 한 번에 이해하기 어렵다는 점 확인 | **QR 중심의 단순한 접근 구조**로 바꿔 점포 QR을 찍으면 바로 점포 상세로 이동하게 했습니다. |
| 알레르기나 종교적 이유로 특정 음식을 먹지 못하는 사용자를 위한 정보가 필요하다는 의견 | **알레르기·육류 성분 정보**를 상품마다 표시하도록 추가했습니다. |

<br>

## ✨ 주요 기능

- **5개 국어 전환**: 한국어·영어·일본어·중국어·베트남어로 점포 정보와 화면 전체를 바꿔 볼 수 있습니다.
- **QR 점포 안내**: 점포에 붙은 QR 코드를 찍으면 해당 점포의 상세 페이지로 바로 이동합니다.
- **점포 검색·지도**: 카테고리별로 점포를 찾고, 실제 시장 배치를 옮긴 동(가·나·다·라동) 지도에서 위치를 확인할 수 있습니다.
- **점포 상세**: 대표 상품과 가격, 영업시간, 결제 방법을 보여 줍니다.
- **알레르기·육류 성분 표시**: 땅콩·갑각류·글루텐 같은 알레르기 성분과 돼지고기·소고기 같은 육류 성분을 아이콘으로 표시합니다.
- **스탬프 투어**: 지정된 점포를 방문해 QR을 찍으면 스탬프가 쌓이고, 목표 개수를 채우면 보상을 안내합니다. 로그인 없이 참여할 수 있습니다.
- **관리자**: 대시보드, 점포·상품·카테고리 관리, 점포별 QR 링크 발급, 스탬프 이벤트 설정, 지도에서 점포 선택·수정을 제공합니다.

<br>

## 🖥️ 주요 화면

**홈 · 점포 검색 · 일본어 홈**

<img src="docs/images/home-search.png" width="100%"/>

| 언어 선택 (첫 접속 · 베트남어 적용) | 점포 상세 (알레르기 성분 · 결제 방법) |
| :---: | :---: |
| <img src="docs/images/languages.png" width="100%"/> | <img src="docs/images/store-detail.png" width="100%"/> |

**시장 지도** (전체 배치 → 동별 점포 → 카테고리 필터)

<img src="docs/images/map.png" width="100%"/>

**스탬프 투어** (방문 전 → 3곳 방문 후)

<img src="docs/images/stamp.png" width="70%"/>

<details>
<summary>관리자 화면 보기 (팀원 담당)</summary>
<br>
<img src="docs/images/admin.png" width="100%"/>
</details>

<br>

## 🌐 번역 설계와 응답 속도 개선

번역 API를 매번 호출하면 페이지가 느려지고 비용도 늘어나서, 데이터 성격에 따라 번역 방식을 나눴습니다.

| 데이터 | 처리 방식 |
| --- | --- |
| 버튼·안내 문구처럼 고정된 서비스 문구 | 언어별 JSON 파일로 미리 작성해 API 호출 없이 처리 |
| 점포 카테고리처럼 추가·삭제될 수 있는 데이터 | DB에 언어별 컬럼을 두고 저장 |
| 점포 이름·설명, 상품 이름, 스탬프 이벤트 문구처럼 상인·관리자가 직접 입력하는 텍스트 | Google Cloud Translation으로 번역하고 결과를 DB 캐시에 30일 동안 저장 |

개발자 도구로 번역 언어를 바꾼 뒤 페이지 로딩 시간을 측정했습니다.

| 상황 | 로딩 시간 |
| --- | --- |
| 캐싱 전, 처음 열 때 | 약 9초 |
| 캐싱 후, 처음 열 때 | 약 4초 |
| 캐싱 후, 이미 연 페이지를 다시 열 때 | 약 0.1초 |

번역 API는 네이버 번역 API와 비교해 비용이 낮고 무료 번역 글자 수가 훨씬 많은 Google Cloud Translation을 선택했습니다.

<br>

## 🏗️ 시스템 구성

```mermaid
flowchart LR
    U[방문객 스마트폰<br/>점포 QR 스캔] --> S
    A[관리자 브라우저] --> S

    subgraph PI[팀 서버 · 라즈베리파이]
        S[Laravel 12<br/>Blade · Tailwind CSS]
    end

    S --> DB[(MariaDB<br/>점포 · 상품 · 번역 캐시)]
    S --> GT[Google Cloud Translation]
```

라즈베리파이 서버에서 QR 인식과 웹 서비스 접근을 실제 시장과 비슷한 환경으로 테스트했습니다.

<br>

## 🗂️ ERD (핵심 테이블)

```mermaid
erDiagram
    BUILDING ||--o{ STORE : "위치"
    CATEGORY ||--o{ STORE : "분류"
    STORE ||--o{ PRODUCT : "판매"
    STORE ||--o{ STORE_IMAGE : "사진"
    PRODUCT ||--o{ INGREDIENT_PRODUCT : "성분"
    INGREDIENT ||--o{ INGREDIENT_PRODUCT : "성분"
    STORE ||--o{ STORE_PAYMENT_METHOD : "결제"
    PAYMENT_METHOD ||--o{ STORE_PAYMENT_METHOD : "결제"
    STAMP_EVENT ||--o{ STAMP_EVENT_STORE : "참여 점포"
    STORE ||--o{ STAMP_EVENT_STORE : "참여"
    STAMP_EVENT ||--o{ STAMP_VISIT : "스탬프"
    STORE ||--o{ STAMP_VISIT : "방문"
```

<br>

## 👥 팀 구성 및 담당

팀 CO:DE · 지도교수 남현우

| 이름 | 역할 | 담당 |
| --- | --- | --- |
| 홍은표 (팀장) | 풀스택 | 서비스 기능 전체: 다국어 전환·번역 캐싱 설계, 홈·검색·지도·점포 상세, 성분 표시, 스탬프 적립 |
| 윤지선 | 풀스택 | 관리자 기능 전체: 대시보드, 점포·상품·카테고리 관리, QR 링크 발급, 스탬프 이벤트 설정 |
| 윤혜진 | 서버 | 라즈베리파이 등 서버 환경 구축과 설정 |
| 김지혜 | 디자인 | 로고, 기본 화면 구조 디자인 |

<br>

## 📄 논문

| 항목 | 내용 |
| --- | --- |
| 제목 | [전통시장 활성화를 위한 다국어 안내 웹 시스템 설계 및 구현](https://koreascience.or.kr/article/CFKO202617643322154.page) |
| 학술대회 | 한국정보처리학회 ASK 2026 (Annual Symposium of KIPS), 2026.05.20 ~ 05.23 |
| 수록 | ASK 2026 논문집 제33권 제1호, 515쪽 (KIPS_C2026A0259) |
| 저자 | 홍은표(제1저자), 김지혜, 윤지선, 윤혜진, 남현우 (인덕대학교) |

<br>

## ⚙️ 기술 스택

| 구분 | 기술 |
| --- | --- |
| 언어 / 프레임워크 | PHP 8.2, Laravel 12 |
| 화면 | Blade, Tailwind CSS, Vite |
| 데이터베이스 | MariaDB |
| 번역 | Google Cloud Translation |
| 서버 | 라즈베리파이 |
