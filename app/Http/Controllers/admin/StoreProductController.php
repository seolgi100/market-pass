<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StoreProductController extends Controller
{
    public function store(Request $request, $store)
    {
        // ✅ 추가 전용 에러 bag
        $data = $request->validateWithBag('productNew', [
            'name'  => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'ingredients' => ['nullable', 'array'],
            'ingredients.*' => ['exists:ingredients,id'],
        ]);

        $productId = DB::table('products')->insertGetId([
            'store_id'    => (int) $store,
            'name'        => $data['name'],
            'price'       => $data['price'],
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        // ✅ 재료 저장
        if (!empty($data['ingredients'])) {
            $inserts = collect($data['ingredients'])->map(fn($ingId) => [
                'product_id' => $productId,
                'ingredient_id' => $ingId,
                'created_at' => now(),
                'updated_at' => now(),
            ])->toArray();
            
            DB::table('ingredient_product')->insert($inserts);
        }

        return back()->with('ok', '대표상품이 추가됨');
    }

    public function update(Request $request, $store, $product)
    {
        // ✅ 수정 전용 에러 bag (상품별로 분리)
        $bag = 'productEdit'.$product;

        $data = $request->validateWithBag($bag, [
            'name'  => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'ingredients' => ['nullable', 'array'],
            'ingredients.*' => ['exists:ingredients,id'],
        ]);

        $updated = DB::table('products')
            ->where('id', (int) $product)
            ->where('store_id', (int) $store)
            ->update([
                'name'       => $data['name'],
                'price'      => $data['price'],
                'updated_at' => now(),
            ]);

        abort_if($updated === 0, 404);

        DB::table('ingredient_product')
            ->where('product_id', (int) $product)
            ->delete();

        if (!empty($data['ingredients'])) {
            $inserts = collect($data['ingredients'])->map(fn($ingId) => [
                'product_id' => (int) $product,
                'ingredient_id' => $ingId,
                'created_at' => now(),
                'updated_at' => now(),
            ])->toArray();
            
            DB::table('ingredient_product')->insert($inserts);
        }

        return back()->with('ok', '대표상품이 저장됨');
    }

    public function destroy($store, $product)
    {
        $deleted = DB::table('products')
            ->where('id', (int) $product)
            ->where('store_id', (int) $store)
            ->delete();

        abort_if($deleted === 0, 404);

        return back()->with('ok', '대표상품이 삭제됨');
    }
}
