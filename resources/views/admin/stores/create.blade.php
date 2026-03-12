@extends('admin.layouts.app')
@section('page_title','점포 등록')

@section('content')
<div class="card">
    <div class="card-header"><i class="bi bi-plus-circle"></i> 점포 등록</div>
    <div class="card-body">
        {{-- ✅ 파일 업로드 위해 enctype 추가 --}}
        <form method="post" action="{{ route('admin.stores.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label>점포명</label>
                <input name="name" value="{{ old('name') }}" style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;">
                @error('name')<div style="color:#cc0000; margin-top:0.4rem;">{{ $message }}</div>@enderror
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>건물</label>
                    <select name="building_id" style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;">
                        <option value="">선택</option>
                        @foreach($buildings as $b)
                            <option value="{{ $b->id }}" {{ old('building_id') == $b->id ? 'selected' : '' }}>
                                {{ $b->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('building_id')
                        <div style="color:#cc0000; margin-top:0.4rem;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label>호수</label>

                    <input
                        type="number"
                        name="number"
                        value="{{ old('number') }}"
                        min="1"
                        max="78"
                        step="1"
                        placeholder="1 ~ 78"
                        class="@error('number') is-invalid @enderror"
                        style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;"
                    >

                    {{-- ✅ 입력칸 바로 아래 메시지 --}}
                    @error('number')
                        <div style="color:#dc2626; font-size:0.85rem; margin-top:0.35rem;">
                            {{ $message }}
                        </div>
                    @else
                        <div style="color:#9ca3af; font-size:0.8rem; margin-top:0.35rem;">
                            ※ 같은 동에 이미 사용 중인 호수는 입력할 수 없어요 (최대 78번)
                        </div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label>카테고리</label>
                    <select name="category" style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;">
                        <option value="">선택</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" {{ old('category') == $c->id ? 'selected' : '' }}>
                                {{ $c->name }} ({{ $c->id }})
                            </option>
                        @endforeach
                    </select>
                    @error('category')
                        <div style="color:#cc0000; margin-top:0.4rem;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label>설명</label>
                <textarea name="description" rows="4" style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;">{{ old('description') }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>전화</label>
                    <input name="phone" value="{{ old('phone') }}" style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;">
                </div>
                <div class="col-md-6 mb-3">
                    <label>영업시간</label>
                    <input name="opening_hours" value="{{ old('opening_hours') }}" style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;">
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


            {{-- ✅ 점포 이미지 업로드 --}}
            <hr style="margin:1.5rem 0;">

            <div class="mb-3">
                <label style="font-weight:700;">점포 이미지</label>
                <div style="color:#6b7280; font-size:0.9rem; margin-bottom:0.6rem;">
                    여러 장 업로드 가능 (jpg/png/webp, 최대 5MB)
                </div>

                <input type="file" name="images[]" multiple accept="image/*"
                    style="width:100%; padding:0.7rem; border:1px solid #ddd; border-radius:10px;">

                @error('images')<div style="color:#cc0000; margin-top:0.4rem;">{{ $message }}</div>@enderror
                @error('images.*')<div style="color:#cc0000; margin-top:0.4rem;">{{ $message }}</div>@enderror
            </div>


            {{-- ✅ 대표상품(등록 시 같이 추가) --}}
            <hr style="margin:1.5rem 0;">

            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.6rem;">
                <div style="font-weight:800;"><i class="bi bi-star"></i> 대표 상품</div>

                <button type="button" class="btn btn-primary" id="btn-add-product">
                    <i class="bi bi-plus-lg"></i> 추가
                </button>
            </div>

            <div style="color:#6b7280; font-size:0.9rem; margin-bottom:0.8rem;">
                점포를 등록할 때 대표상품을 함께 추가할 수 있어요. 우측 <b>+추가</b>를 누르면 입력 줄이 생깁니다.
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                    <tr>
                        <th style="width:80px;">번호</th>
                        <th>상품명</th>
                        <th style="width:180px;">가격</th>
                        <th style="width:220px;">작업</th>
                    </tr>
                    </thead>

                    <tbody id="products-tbody">
                    @php $oldProducts = old('products', []); @endphp

                    @forelse($oldProducts as $i => $row)
                        <tr class="new-product-row">
                            <td class="idx" style="color:#6b7280;">{{ $i + 1 }}</td>

                            <td>
                                <input name="products[{{ $i }}][name]"
                                       value="{{ $row['name'] ?? '' }}"
                                       placeholder="상품명"
                                       style="width:100%; padding:0.55rem; border:1px solid #ddd; border-radius:10px;">
                                @error("products.$i.name")
                                    <div style="color:#dc2626; font-size:0.85rem; margin-top:0.35rem;">{{ $message }}</div>
                                @enderror
                            </td>

                            <td>
                                <input name="products[{{ $i }}][price]"
                                       value="{{ $row['price'] ?? '' }}"
                                       placeholder="가격"
                                       inputmode="numeric"
                                       style="width:160px; padding:0.55rem; border:1px solid #ddd; border-radius:10px;">
                                @error("products.$i.price")
                                    <div style="color:#dc2626; font-size:0.85rem; margin-top:0.35rem;">{{ $message }}</div>
                                @enderror
                            </td>

                            <td>
                                <button type="button" class="btn btn-outline-primary btn-remove-row"
                                        style="padding:0.4rem 0.9rem; border-color:#ff4444; color:#ff4444;">
                                    삭제
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr id="no-products-row">
                            <td colspan="4" style="padding:1rem; color:#6c757d;">등록할 대표상품이 아직 없음</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <template id="new-product-row-template">
                <tr class="new-product-row">
                    <td class="idx" style="color:#6b7280;">1</td>

                    <td>
                        <input class="p-name" placeholder="상품명"
                               style="width:100%; padding:0.55rem; border:1px solid #ddd; border-radius:10px;">
                    </td>

                    <td>
                        <input class="p-price" placeholder="가격" inputmode="numeric"
                               style="width:160px; padding:0.55rem; border:1px solid #ddd; border-radius:10px;">
                    </td>

                    <td>
                        <button type="button" class="btn btn-outline-primary btn-remove-row"
                                style="padding:0.4rem 0.9rem; border-color:#ff4444; color:#ff4444;">
                            삭제
                        </button>
                    </td>
                </tr>
            </template>

            <script>
            (function () {
                // ✅ 이미지 미리보기
                const imgInput = document.querySelector('input[name="images[]"]');
                const imgPreview = document.getElementById('img-preview');

                if (imgInput && imgPreview) {
                    imgInput.addEventListener('change', () => {
                        imgPreview.innerHTML = '';
                        const files = Array.from(imgInput.files || []);

                        files.forEach(file => {
                            const url = URL.createObjectURL(file);
                            const img = document.createElement('img');
                            img.src = url;
                            img.style.width = '120px';
                            img.style.height = '120px';
                            img.style.objectFit = 'cover';
                            img.style.borderRadius = '12px';
                            img.style.border = '1px solid #eee';
                            imgPreview.appendChild(img);
                        });
                    });
                }

                // ✅ 대표상품 row 추가/삭제
                const btnAdd = document.getElementById('btn-add-product');
                const tbody = document.getElementById('products-tbody');
                const tpl = document.getElementById('new-product-row-template');

                function renumber() {
                    const rows = tbody.querySelectorAll('tr.new-product-row');

                    rows.forEach((tr, idx) => {
                        const idxTd = tr.querySelector('.idx');
                        if (idxTd) idxTd.textContent = String(idx + 1);

                        const nameInput = tr.querySelector('input.p-name') || tr.querySelector('input[name*="[name]"]');
                        const priceInput = tr.querySelector('input.p-price') || tr.querySelector('input[name*="[price]"]');

                        if (nameInput) nameInput.name = `products[${idx}][name]`;
                        if (priceInput) priceInput.name = `products[${idx}][price]`;
                    });

                    if (rows.length === 0) {
                        if (!document.getElementById('no-products-row')) {
                            const tr = document.createElement('tr');
                            tr.id = 'no-products-row';
                            tr.innerHTML = `<td colspan="4" style="padding:1rem; color:#6c757d;">등록할 대표상품이 아직 없음</td>`;
                            tbody.appendChild(tr);
                        }
                    } else {
                        const empty = document.getElementById('no-products-row');
                        if (empty) empty.remove();
                    }
                }

                function addRow() {
                    const node = tpl.content.cloneNode(true);
                    const tr = node.querySelector('tr');
                    const removeBtn = node.querySelector('.btn-remove-row');

                    tr.querySelector('.p-name').name = 'products[0][name]';
                    tr.querySelector('.p-price').name = 'products[0][price]';

                    removeBtn.addEventListener('click', () => {
                        tr.remove();
                        renumber();
                    });

                    tbody.appendChild(node);
                    renumber();

                    const last = tbody.querySelector('tr.new-product-row:last-child input[name*="[name]"]');
                    if (last) last.focus();
                }

                btnAdd?.addEventListener('click', addRow);

                // old 로 렌더된 삭제버튼도 연결
                tbody.querySelectorAll('.btn-remove-row').forEach(btn => {
                    btn.addEventListener('click', () => {
                        btn.closest('tr')?.remove();
                        renumber();
                    });
                });

                renumber();
            })();
            </script>

            {{-- ✅ 저장/목록 --}}
            <div style="display:flex; gap:0.5rem; margin-top:1rem;">
                <button class="btn btn-primary" type="submit"><i class="bi bi-check2"></i> 저장</button>
                <a class="btn btn-outline-primary" href="{{ route('admin.stores.index') }}">목록</a>
            </div>

        </form>
    </div>
</div>
@endsection
