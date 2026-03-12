<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use App\Models\Store;
use App\Models\PaymentMethod;

class StoreController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $stores = DB::table('stores')
            ->when($q, fn($query) => $query->where('name', 'like', "%{$q}%"))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.stores.index', compact('stores', 'q'));
    }

    public function create()
    {
        $buildings = DB::table('buildings')->orderBy('display_order')->get();
        $categories = DB::table('categories')->orderBy('display_order')->get();
        $paymentMethods = PaymentMethod::orderBy('display_order')->get();

        $selectedPaymentMethodIds = [];

        return view('admin.stores.create', compact(
            'buildings',
            'categories',
            'paymentMethods',
            'selectedPaymentMethodIds'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'building_id' => ['required', 'string', 'max:10', 'exists:buildings,id'],
            'number' => [
                'nullable',
                'integer',
                'min:1',
                'max:78',
                Rule::unique('stores')->where(fn($q) => $q->where('building_id', $request->building_id)),
            ],

            'name' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'category' => ['required','string','max:50'],
            'phone' => ['nullable','string','max:50'],
            'opening_hours' => ['nullable','string','max:255'],

            // ✅ 결제수단: id가 문자열(cash/card/...)이므로 string으로!
            'payment_methods' => ['nullable', 'array'],
            'payment_methods.*' => ['string', 'exists:payment_methods,id'],

            'images' => ['nullable', 'array'],
            'images.*' => ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],

            'products' => ['nullable','array'],
            'products.*.name' => ['nullable','string','max:255'],
            'products.*.price' => ['nullable','numeric','min:0'],
        ], [
            'number.integer' => '호수는 숫자만 입력할 수 있어요.',
            'number.min' => '호수는 1~78까지만 가능합니다.',
            'number.max' => '호수는 1~78까지만 가능합니다.',
            'number.unique' => '해당 동에 이미 같은 호수의 점포가 있어요.',
            'category.required' => '카테고리를 선택해주세요.',
        ]);

        $data['number'] = isset($data['number']) && $data['number'] !== '' ? (int)$data['number'] : null;

        $productsRaw = $request->input('products', []);
        $products = [];

        foreach ($productsRaw as $idx => $p) {
            $name = isset($p['name']) ? trim((string)$p['name']) : '';
            $price = $p['price'] ?? null;

            if ($name === '' && ($price === null || $price === '')) continue;

            if ($name === '' || $price === null || $price === '') {
                return back()
                    ->withInput()
                    ->withErrors(["products.$idx.name" => '상품명과 가격을 둘 다 입력해주세요.']);
            }

            $products[] = ['name' => $name, 'price' => (float)$price];
        }

        $files = $request->file('images', []);

        $storeId = DB::transaction(function () use ($data, $products, $files) {
            $now = now();

            $storeId = DB::table('stores')->insertGetId([
                'building_id' => $data['building_id'],
                'number' => $data['number'],
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'category' => $data['category'],
                'phone' => $data['phone'] ?? null,
                'opening_hours' => $data['opening_hours'] ?? null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // ✅ 결제수단 pivot 저장 (캐스팅 금지! 문자열 그대로 저장)
            $methodIds = $data['payment_methods'] ?? [];
            if (!empty($methodIds)) {
                $rows = array_map(fn($mid) => [
                    'store_id' => (int)$storeId,
                    'payment_method_id' => (string)$mid,
                ], $methodIds);

                DB::table('store_payment_methods')->insert($rows);
            }

            if (!empty($products)) {
                $rows = array_map(fn($p) => [
                    'store_id' => (int)$storeId,
                    'name' => $p['name'],
                    'price' => $p['price'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ], $products);

                DB::table('products')->insert($rows);
            }

            if (!empty($files)) {
                $rows = [];
                foreach (array_values($files) as $idx => $file) {
                    if (!$file) continue;

                    $path = $file->store("uploads/stores/{$storeId}", "public");

                    $rows[] = [
                        'store_id' => (int)$storeId,
                        'image_path' => $path,
                        'image_type' => 'main',
                        'display_order' => $idx + 1,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                if (!empty($rows)) {
                    DB::table('store_images')->insert($rows);
                }
            }

            return $storeId;
        });

        return redirect()->route('admin.stores.edit', $storeId)->with('ok', '점포가 등록됨');
    }

    public function edit($id)
    {
        $store = DB::table('stores')->where('id', $id)->first();
        abort_if(!$store, 404);

        $buildings = DB::table('buildings')->orderBy('display_order')->get();
        $categories = DB::table('categories')->orderBy('display_order')->get();

        $images = DB::table('store_images')
            ->where('store_id', $id)
            ->orderByRaw('display_order IS NULL, display_order ASC')
            ->get();

        $products = \App\Models\Product::where('store_id', $id)
            ->with('ingredients:id,name,icon,type')
            ->get();

        $ingredients = \App\Models\Ingredient::orderBy('sort_order')
            ->where('is_active', 1)
            ->get(['id', 'name', 'name_en', 'type', 'code', 'icon']);

        $paymentMethods = \App\Models\PaymentMethod::orderBy('display_order')->get();

        // ✅ 문자열 그대로 들고 와야 함
        $selectedPaymentMethodIds = DB::table('store_payment_methods')
            ->where('store_id', $id)
            ->pluck('payment_method_id')
            ->map(fn($v) => (string)$v)
            ->toArray();

        return view('admin.stores.edit', compact(
            'store','buildings','categories','images','products','ingredients',
            'paymentMethods','selectedPaymentMethodIds'
        ));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'building_id' => ['required', 'string', 'max:10', 'exists:buildings,id'],
            'number' => [
                'nullable','integer','min:1','max:78',
                Rule::unique('stores')
                    ->where(fn($q) => $q->where('building_id', $request->building_id))
                    ->ignore($id),
            ],

            'category' => ['required','string','max:50'],
            'name' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'phone' => ['nullable','string','max:50'],
            'opening_hours' => ['nullable','string','max:255'],

            // ✅ 결제수단: 문자열 id 기준
            'payment_methods' => ['nullable', 'array'],
            'payment_methods.*' => ['string', 'exists:payment_methods,id'],

            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'number.integer' => '호수는 숫자만 입력할 수 있습니다.',
            'number.min' => '호수는 1~78까지만 가능합니다.',
            'number.max' => '호수는 1~78까지만 가능합니다.',
            'number.unique' => '해당 동에 이미 같은 호수의 점포가 있습니다.',
            'category.required' => '카테고리를 선택해주세요.',
        ]);

        $data['number'] = isset($data['number']) && $data['number'] !== '' ? (int)$data['number'] : null;

        $file = $request->file('image');
        unset($data['image']);

        // ✅ 결제수단 분리
        $methodIds = $data['payment_methods'] ?? [];
        unset($data['payment_methods']);

        DB::transaction(function () use ($id, $data, $file, $methodIds) {
            DB::table('stores')->where('id', $id)->update([
                ...$data,
                'updated_at' => now(),
            ]);

            // ✅ pivot 동기화
            DB::table('store_payment_methods')->where('store_id', $id)->delete();

            if (!empty($methodIds)) {
                $rows = array_map(fn($mid) => [
                    'store_id' => (int)$id,
                    'payment_method_id' => (string)$mid,
                ], $methodIds);

                DB::table('store_payment_methods')->insert($rows);
            }

            if ($file) {
                $old = DB::table('store_images')
                    ->where('store_id', $id)
                    ->where('image_type', 'main')
                    ->orderByDesc('id')
                    ->first();

                if ($old) {
                    DB::table('store_images')->where('id', $old->id)->delete();
                    if (!empty($old->image_path)) {
                        Storage::disk('public')->delete($old->image_path);
                    }
                }

                $path = $file->store("uploads/stores/{$id}", "public");

                DB::table('store_images')->insert([
                    'store_id' => (int)$id,
                    'image_path' => $path,
                    'image_type' => 'main',
                    'display_order' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return back()->with('ok', '저장됨');
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            DB::table('store_payment_methods')->where('store_id', $id)->delete(); // ✅ 이것도 삭제
            DB::table('store_images')->where('store_id', $id)->delete();
            DB::table('products')->where('store_id', $id)->delete();
            DB::table('stores')->where('id', $id)->delete();
        });

        return redirect()->route('admin.stores.index')->with('ok', '삭제됨');
    }

    public function qrLink($id)
    {
        $token = hash('sha256', config('app.key') . $id);
        $url = url("/stamp/claim?store={$id}&token={$token}");

        return back()->with('qr_url', $url);
    }
}
