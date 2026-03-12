@extends('admin.layouts.app')
@section('page_title','점포 수정')

@section('content')
@if(session('ok'))
    <div class="card"><div class="card-body">{{ session('ok') }}</div></div>
@endif

<div class="card">
    <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
        <span><i class="bi bi-pencil"></i> 점포 수정 #{{ $store->id }}</span>

        <form method="post" action="{{ route('admin.stores.destroy', $store->id) }}" onsubmit="return confirm('삭제할까요?');">
            @csrf @method('DELETE')
            <button class="btn btn-outline-primary" type="submit"><i class="bi bi-trash"></i> 삭제</button>
        </form>
    </div>

    <div class="card-body">
        {{-- ✅ 점포 수정 폼 --}}
        {{-- ✅ 이미지 업로드 때문에 enctype 꼭 필요 --}}
        <form method="post" action="{{ route('admin.stores.update', $store->id) }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="mb-3">
                <label>점포명</label>
                <input name="name" value="{{ old('name', $store->name) }}" style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;">
                @error('name')<div style="color:#cc0000; margin-top:0.4rem;">{{ $message }}</div>@enderror
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>건물</label>
                    <select name="building_id" style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;">
                        <option value="">선택</option>
                        @foreach($buildings as $b)
                            <option value="{{ $b->id }}" @selected((string)$store->building_id === (string)$b->id)>
                                {{ $b->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label>호수</label>

                    <input
                        type="number"
                        name="number"
                        value="{{ old('number', $store->number) }}"
                        min="1"
                        max="78"
                        step="1"
                        placeholder="1 ~ 78"
                        class="@error('number') is-invalid @enderror"
                        style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;"
                    >

                    {{-- ✅ 호수 입력칸 바로 아래 메시지 --}}
                    @error('number')
                        <div style="color:#dc2626; font-size:0.85rem; margin-top:0.35rem;">
                            {{ $message }}
                        </div>
                    @else
                        <div style="color:#9ca3af; font-size:0.8rem; margin-top:0.35rem;">
                            ※ 같은 동에 이미 사용 중인 호수는 입력할 수 없습니다. (최대 78번)
                        </div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label>카테고리</label>
                    <select name="category" style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;">
                        <option value="">선택</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" @selected((string)$store->category === (string)$c->id)>
                                {{ $c->name }} ({{ $c->id }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label>설명</label>
                <textarea name="description" rows="4" style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;">{{ old('description', $store->description) }}</textarea>
            </div>

            <div class="mb-3" style="display:grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div>
                    <label style="display:block; font-weight:700; margin-bottom:6px;">전화</label>
                    <input
                        name="phone"
                        value="{{ old('phone', $store->phone) }}"
                        style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;"
                    >
                </div>

                <div>
                    <label style="display:block; font-weight:700; margin-bottom:6px;">영업시간</label>
                    <input
                        name="opening_hours"
                        value="{{ old('opening_hours', $store->opening_hours) }}"
                        style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;"
                    >
                </div>
            </div>



            <div class="mb-3">
                <label style="display:block; font-weight:700; margin-bottom:6px;">결제수단</label>

                <div style="display:flex; flex-wrap:wrap; gap:10px; padding:12px; border:1px solid #e5e7eb; border-radius:12px; background:#fafafa;">
                    @foreach($paymentMethods as $pm)
                        @php
                            $checked = in_array((string)$pm->id, $selectedPaymentMethodIds ?? [], true);
                        @endphp

                        <label style="display:flex; align-items:center; gap:8px; padding:8px 12px; background:#fff; border:1px solid #e5e7eb; border-radius:999px; cursor:pointer;">
                            <input
                                type="checkbox"
                                name="payment_methods[]"
                                value="{{ $pm->id }}"
                                @checked($checked)
                            >
                            <span>{{ $pm->name }}</span>
                        </label>
                    @endforeach
                </div>

                @error('payment_methods')
                    <div style="color:#dc2626; font-size:0.85rem; margin-top:0.35rem;">{{ $message }}</div>
                @enderror
            </div>


            {{-- ✅✅✅ 여기부터 이미지 섹션 추가 (대표 선택 + 추가 업로드) --}}
            {{-- ✅ 대표 이미지 (1장 교체) --}}
            <hr style="margin:1.2rem 0;">

            <div class="mb-3">
                <div style="font-weight:800; margin-bottom:0.5rem;">
                    <i class="bi bi-image"></i> 대표 이미지
                </div>
                @php
                // edit()에서 내려준 $images 컬렉션 중 첫 번째(대표 1장만 쓸 거라 첫 번째만)
                $mainImg = isset($images) ? $images->first() : null;
                $src = null;

                if ($mainImg && !empty($mainImg->image_path)) {
                    $path = (string)$mainImg->image_path;

                    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                        $src = $path;
                    } else {
                        $abs = storage_path('app/public/' . ltrim($path, '/'));
                        if (file_exists($abs)) {
                            $src = asset('storage/' . ltrim($path, '/'));
                        }
                    }
                }
                @endphp
                <div style="display:flex; gap:14px; align-items:flex-start; flex-wrap:wrap;">
                    <div style="width:220px;">
                        <div style="color:#6b7280; font-size:0.9rem; margin-bottom:0.4rem;">현재 이미지</div>

                        @if($src)
                            <img src="{{ $src }}"
                                style="width:220px; height:140px; object-fit:cover; border-radius:12px; border:1px solid #e5e7eb;"
                                onerror="this.onerror=null; this.src='{{ asset('assets/images/no-image.png') }}';">
                        @else
                            <div style="width:220px; height:140px; border-radius:12px; border:1px solid #e5e7eb;
                                        background:#f3f4f6; display:flex; align-items:center; justify-content:center; color:#6b7280;">
                                없음
                            </div>
                        @endif
                    </div>

                    <div style="flex:1; min-width:260px;">
                        <label style="display:block; margin-bottom:0.4rem;">새 이미지로 교체</label>
                        <input type="file"
                            name="image"
                            accept="image/*"
                            style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;">

                        @error('image')
                            <div style="color:#cc0000; margin-top:0.4rem;">{{ $message }}</div>
                        @enderror

                        <div style="color:#9ca3af; font-size:0.8rem; margin-top:0.35rem;">
                            ※ 파일 선택 후 저장하면 기존 대표 이미지는 교체됩니다.
                        </div>
                    </div>
                </div>
            </div>

            {{-- ✅✅✅ 이미지 섹션 끝 --}}

            <div style="display:flex; gap:0.5rem;">
                <button class="btn btn-primary" type="submit"><i class="bi bi-check2"></i> 저장</button>
                <a class="btn btn-outline-primary" href="{{ route('admin.stores.index') }}">목록</a>
            </div>
        </form>

        {{-- ✅ 구분선 --}}
        <hr style="margin:1.5rem 0;">

        {{-- ✅ 대표 상품 헤더 + 추가 버튼 --}}
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.6rem;">
            <div style="font-weight:800;"><i class="bi bi-star"></i> 대표 상품</div>

            <button type="button" class="btn btn-primary" id="btn-add-product">
                <i class="bi bi-plus-lg"></i> 추가
            </button>
        </div>

        <div style="color:#6b7280; font-size:0.9rem; margin-bottom:0.8rem;">
            우측 상단 <b>+ 추가</b>를 누르면 아래에 입력 줄이 생깁니다. 입력 후 <b>저장</b>하면 등록돼요.
        </div>

        {{-- ✅ 대표상품 추가 에러 (productNew bag) --}}
        @php $productNewErrors = $errors->getBag('productNew'); @endphp
        @if($productNewErrors->any())
            <div style="color:#dc2626; font-size:0.9rem; margin-bottom:0.6rem;">
                {{ $productNewErrors->first() }}
            </div>
        @endif

        <div class="table-responsive">
            <table>
                <thead>
                <tr>
                    <th style="width:80px;">ID</th>
                    <th>상품명</th>
                    <th style="width:140px;">가격</th>
                    <th style="width:140px;">재료</th>
                    <th style="width:220px;">작업</th>
                </tr>
                </thead>

                <tbody id="products-tbody">
                @forelse($products as $p)
                    @php 
                        $editBagName = 'productEdit'.$p->id; 
                        $editErrors = $errors->getBag($editBagName);
                        // 기존 상품의 재료 IDs
                        $productIngredientIds = isset($p->ingredients) 
                            ? $p->ingredients->pluck('id')->toArray() 
                            : [];
                    @endphp

                    <tr>
                        <td>{{ $p->id }}</td>

                        <td>
                            <input
                                name="name"
                                value="{{ $p->name }}"
                                form="edit-form-{{ $p->id }}"
                                style="width:100%; padding:0.55rem; border:1px solid #ddd; border-radius:10px;"
                            >
                            @if($editErrors->has('name'))
                                <div style="color:#dc2626; font-size:0.85rem; margin-top:0.35rem;">
                                    {{ $editErrors->first('name') }}
                                </div>
                            @endif
                        </td>

                        <td>
                            <input
                                name="price"
                                value="{{ $p->price }}"
                                form="edit-form-{{ $p->id }}"
                                style="width:100%; padding:0.55rem; border:1px solid #ddd; border-radius:10px;"
                            >
                            @if($editErrors->has('price'))
                                <div style="color:#dc2626; font-size:0.85rem; margin-top:0.35rem;">
                                    {{ $editErrors->first('price') }}
                                </div>
                            @endif
                        </td>

                        <td>
                            <button type="button" 
                                    class="btn btn-outline-primary btn-open-ingredient-modal"
                                    data-product-id="{{ $p->id }}"
                                    data-ingredients="{{ json_encode($productIngredientIds) }}"
                                    style="padding:0.4rem 0.9rem; width:100%;">
                                <i class="bi bi-list-ul"></i>
                                <span class="ingredient-count">{{ count($productIngredientIds) }}개</span>
                            </button>
                        </td>

                        <td style="white-space:nowrap;">
                            <form id="edit-form-{{ $p->id }}"
                                method="post"
                                action="{{ route('admin.stores.products.update', [$store->id, $p->id]) }}"
                                style="display:inline-block;">
                                @csrf
                                @method('PUT')
                                <button class="btn btn-outline-primary" type="submit" style="padding:0.4rem 0.9rem;">
                                    저장
                                </button>
                            </form>

                            <form method="post"
                                action="{{ route('admin.stores.products.destroy', [$store->id, $p->id]) }}"
                                onsubmit="return confirm('이 상품 삭제할까요?');"
                                style="display:inline-block; margin-left:6px;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-primary" type="submit"
                                        style="padding:0.4rem 0.9rem; border-color:#ff4444; color:#ff4444;">
                                    삭제
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr id="no-products-row">
                        <td colspan="5" style="padding:1rem; color:#6c757d;">대표상품이 아직 없음</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- ✅ 신규 입력 행 템플릿 --}}
        <template id="new-product-row-template">
            <tr class="new-product-row">
                <td style="color:#6b7280;">신규</td>

                <td>
                    <input name="name" placeholder="상품명"
                        style="width:100%; padding:0.55rem; border:1px solid #ddd; border-radius:10px;">
                    <div class="err-name" style="display:none; color:#dc2626; font-size:0.85rem; margin-top:0.35rem;"></div>
                </td>

                <td>
                    <input name="price" placeholder="가격" inputmode="numeric"
                        style="width:100%; padding:0.55rem; border:1px solid #ddd; border-radius:10px;">
                    <div class="err-price" style="display:none; color:#dc2626; font-size:0.85rem; margin-top:0.35rem;"></div>
                </td>

                <td>
                    <button type="button" 
                            class="btn btn-outline-primary btn-open-ingredient-modal"
                            data-product-id="new"
                            data-ingredients="[]"
                            style="padding:0.4rem 0.9rem; width:100%;">
                        <i class="bi bi-list-ul"></i>
                        <span class="ingredient-count">0개</span>
                    </button>
                </td>

                <td style="white-space:nowrap;">
                    <form method="post" class="new-product-form" style="display:inline-block;">
                        @csrf
                        <button class="btn btn-primary" type="submit" style="padding:0.4rem 0.9rem;">
                            저장
                        </button>
                    </form>

                    <button type="button"
                            class="btn btn-outline-primary btn-cancel-new"
                            style="padding:0.4rem 0.9rem; margin-left:6px;">
                        취소
                    </button>
                </td>
            </tr>
        </template>
    </div>
</div>

{{-- ✅✅✅ 재료 선택 모달 --}}
<div id="ingredient-modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
    <div style="background:#fff; border-radius:16px; width:90%; max-width:700px; max-height:80vh; display:flex; flex-direction:column;">
        {{-- 헤더 --}}
        <div style="padding:1.2rem 1.5rem; border-bottom:1px solid #e5e7eb; display:flex; justify-content:space-between; align-items:center;">
            <h5 style="margin:0; font-weight:700;">
                <i class="bi bi-card-checklist"></i> 재료 선택
            </h5>
            <button type="button" id="close-modal" style="background:none; border:none; font-size:1.5rem; cursor:pointer; color:#6b7280;">
                &times;
            </button>
        </div>

        {{-- 검색 + 선택된 재료 표시 --}}
        <div style="padding:1rem 1.5rem; border-bottom:1px solid #e5e7eb;">
            <input type="text" 
                   id="ingredient-search" 
                   placeholder="🔍 재료명 검색..."
                   style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px; margin-bottom:0.8rem;">
            
            <div id="selected-tags" style="display:flex; flex-wrap:wrap; gap:0.5rem; min-height:32px;">
                {{-- 선택된 재료 배지들 --}}
            </div>
        </div>

        {{-- 탭 --}}
        <div style="padding:0 1.5rem; border-bottom:1px solid #e5e7eb; display:flex; gap:0.5rem;">
            <button type="button" class="ingredient-tab active" data-type="all" 
                    style="padding:0.8rem 1.2rem; border:none; background:none; cursor:pointer; border-bottom:3px solid #ff6b35; font-weight:600;">
                전체
            </button>
            <button type="button" class="ingredient-tab" data-type="animal"
                    style="padding:0.8rem 1.2rem; border:none; background:none; cursor:pointer; border-bottom:3px solid transparent; color:#6b7280;">
                동물성
            </button>
            <button type="button" class="ingredient-tab" data-type="allergen"
                    style="padding:0.8rem 1.2rem; border:none; background:none; cursor:pointer; border-bottom:3px solid transparent; color:#6b7280;">
                알러젠
            </button>
        </div>

        {{-- 재료 리스트 --}}
        <div id="ingredient-list" style="padding:1rem 1.5rem; overflow-y:auto; flex:1;">
            {{-- 동적으로 채워짐 --}}
        </div>

        {{-- 푸터 --}}
        <div style="padding:1rem 1.5rem; border-top:1px solid #e5e7eb; display:flex; justify-content:flex-end; gap:0.5rem;">
            <button type="button" id="cancel-modal" class="btn btn-outline-primary">취소</button>
            <button type="button" id="confirm-modal" class="btn btn-primary">확인</button>
        </div>
    </div>
</div>

<script>
(function () {
    const btnAdd = document.getElementById('btn-add-product');
    const tbody = document.getElementById('products-tbody');
    const tpl = document.getElementById('new-product-row-template');

    const allIngredients = @json($ingredients ?? []);

    let currentProductId = null;
    let currentSelectedIds = [];
    let currentFormId = null;

    const modal = document.getElementById('ingredient-modal');
    const searchInput = document.getElementById('ingredient-search');
    const ingredientList = document.getElementById('ingredient-list');
    const selectedTags = document.getElementById('selected-tags');

    function addNewRow(prefill = null) {
        const emptyRow = document.getElementById('no-products-row');
        if (emptyRow) emptyRow.remove();

        const node = tpl.content.cloneNode(true);
        const tr = node.querySelector('tr');
        const form = node.querySelector('form.new-product-form');
        const cancelBtn = node.querySelector('.btn-cancel-new');
        const nameInput = node.querySelector('input[name="name"]');
        const priceInput = node.querySelector('input[name="price"]');

        // ✅ form action 세팅 + inputs를 해당 form에 연결
        const formId = 'new-form-' + Date.now();
        form.id = formId;
        form.action = @json(route('admin.stores.products.store', $store->id));

        nameInput.setAttribute('form', formId);
        priceInput.setAttribute('form', formId);

        cancelBtn.addEventListener('click', () => tr.remove());

        if (prefill) {
            if (prefill.name != null) nameInput.value = prefill.name;
            if (prefill.price != null) priceInput.value = prefill.price;
        }

        tbody.appendChild(node);

        // focus
        const lastName = tbody.querySelector('tr.new-product-row:last-child input[name="name"]');
        if (lastName) lastName.focus();
    }

    btnAdd?.addEventListener('click', () => addNewRow());

    // ✅ 서버 validation 실패 후(추가) old 값 있으면 자동으로 신규행 하나 띄움
    // ✅ 대표상품 "추가" validation 실패했을 때만 신규행 자동 생성
        const hasNewBagErrors = @json($errors->getBag('productNew')->any());

        if (hasNewBagErrors) {
            // product 추가 폼에서 넘어온 old(name/price)만 쓰도록(이 때만 의미 있음)
            const oldPName = @json(old('name'));
            const oldPPrice = @json(old('price'));

            addNewRow({ name: oldPName, price: oldPPrice });

            // 에러 메시지 표시(추가 폼만)
            const errName = @json($errors->getBag('productNew')->first('name'));
            const errPrice = @json($errors->getBag('productNew')->first('price'));

            const lastRow = tbody.querySelector('tr.new-product-row:last-child');
            if (lastRow) {
                if (errName) {
                    const box = lastRow.querySelector('.err-name');
                    box.textContent = errName;
                    box.style.display = 'block';
                }
                if (errPrice) {
                    const box = lastRow.querySelector('.err-price');
                    box.textContent = errPrice;
                    box.style.display = 'block';
                }
            }
        }


    document.addEventListener('click', function(e) {
        if (e.target.closest('.btn-open-ingredient-modal')) {
            const btn = e.target.closest('.btn-open-ingredient-modal');
            currentProductId = btn.dataset.productId;
            currentSelectedIds = JSON.parse(btn.dataset.ingredients || '[]');
            
            // 해당 행의 form ID 찾기
            const row = btn.closest('tr');
            const form = row.querySelector('form[id^="edit-form-"], form[id^="new-form-"]');
            currentFormId = form ? form.id : null;

            openModal();
        }
    });

    function openModal() {
        modal.style.display = 'flex';
        searchInput.value = '';
        renderIngredients('all', '');
        renderSelectedTags();
    }

    // 모달 닫기
    document.getElementById('close-modal').addEventListener('click', closeModal);
    document.getElementById('cancel-modal').addEventListener('click', closeModal);

    function closeModal() {
        modal.style.display = 'none';
        currentProductId = null;
        currentSelectedIds = [];
        currentFormId = null;
    }

    // 확인 버튼
    document.getElementById('confirm-modal').addEventListener('click', function() {
        // ✅ 선택된 재료를 hidden input으로 폼에 추가
        if (currentFormId) {
            const form = document.getElementById(currentFormId);
            if (form) {
                // 기존 ingredient[] inputs 제거
                form.querySelectorAll('input[name="ingredients[]"]').forEach(inp => inp.remove());

                // 새로 추가
                currentSelectedIds.forEach(id => {
                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = 'ingredients[]';
                    hidden.value = id;
                    form.appendChild(hidden);
                });
            }
        }

        // ✅ 버튼의 카운트 업데이트
        const btn = document.querySelector(`.btn-open-ingredient-modal[data-product-id="${currentProductId}"]`);
        if (btn) {
            const countSpan = btn.querySelector('.ingredient-count');
            if (countSpan) {
                countSpan.textContent = currentSelectedIds.length + '개';
            }
            btn.dataset.ingredients = JSON.stringify(currentSelectedIds);
        }

        closeModal();
    });

    // 탭 전환
    document.querySelectorAll('.ingredient-tab').forEach(tab => {
        tab.addEventListener('click', function() {
            document.querySelectorAll('.ingredient-tab').forEach(t => {
                t.classList.remove('active');
                t.style.borderBottomColor = 'transparent';
                t.style.fontWeight = 'normal';
                t.style.color = '#6b7280';
            });
            this.classList.add('active');
            this.style.borderBottomColor = '#ff6b35';
            this.style.fontWeight = '600';
            this.style.color = '#000';

            const type = this.dataset.type;
            renderIngredients(type, searchInput.value);
        });
    });

    // 검색
    searchInput.addEventListener('input', function() {
        const activeTab = document.querySelector('.ingredient-tab.active');
        const type = activeTab ? activeTab.dataset.type : 'all';
        renderIngredients(type, this.value);
    });

    // 재료 리스트 렌더링
    function renderIngredients(type, searchTerm) {
        let filtered = allIngredients;

        // 타입 필터
        if (type !== 'all') {
            filtered = filtered.filter(ing => ing.type === type);
        }

        // 검색어 필터
        if (searchTerm) {
            const term = searchTerm.toLowerCase();
            filtered = filtered.filter(ing => 
                ing.name.toLowerCase().includes(term) ||
                (ing.name_en && ing.name_en.toLowerCase().includes(term)) ||
                (ing.code && ing.code.toLowerCase().includes(term))
            );
        }

        ingredientList.innerHTML = '';

        if (filtered.length === 0) {
            ingredientList.innerHTML = '<div style="color:#6b7280; text-align:center; padding:2rem;">검색 결과가 없습니다</div>';
            return;
        }

        filtered.forEach(ing => {
            const isChecked = currentSelectedIds.includes(ing.id);
            const label = document.createElement('label');
            label.style.cssText = 'display:flex; align-items:center; padding:0.7rem; border-radius:8px; cursor:pointer; transition:background 0.2s;';
            label.onmouseover = () => label.style.background = '#f9fafb';
            label.onmouseout = () => label.style.background = 'transparent';

            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.value = ing.id;
            checkbox.checked = isChecked;
            checkbox.style.cssText = 'width:18px; height:18px; margin-right:0.7rem;';

            checkbox.addEventListener('change', function() {
                if (this.checked) {
                    if (!currentSelectedIds.includes(ing.id)) {
                        currentSelectedIds.push(ing.id);
                    }
                } else {
                    currentSelectedIds = currentSelectedIds.filter(id => id !== ing.id);
                }
                renderSelectedTags();
            });

            const icon = document.createElement('span');
            icon.textContent = ing.icon || '•';
            icon.style.cssText = 'font-size:1.3rem; margin-right:0.5rem;';

            const text = document.createElement('span');
            text.textContent = ing.name;
            text.style.flex = '1';

            const badge = document.createElement('span');
            badge.textContent = ing.type === 'animal' ? '동물성' : '알러젠';
            badge.style.cssText = `font-size:0.75rem; padding:0.2rem 0.5rem; border-radius:4px; background:${ing.type === 'animal' ? '#fef3c7' : '#fee2e2'}; color:${ing.type === 'animal' ? '#92400e' : '#991b1b'};`;

            label.appendChild(checkbox);
            label.appendChild(icon);
            label.appendChild(text);
            label.appendChild(badge);

            ingredientList.appendChild(label);
        });
    }

    // 모달 외부 클릭 시 닫기
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeModal();
        }
    });
})();
</script>

<style>
table {
    width: 100%;
    border-collapse: collapse;
}

table th,
table td {
    padding: 0.8rem;
    border-bottom: 1px solid #e5e7eb;
    text-align: left;
}

table th {
    background: #f9fafb;
    font-weight: 600;
    color: #374151;
}

table tbody tr:hover {
    background: #f9fafb;
}
</style>

@endsection
