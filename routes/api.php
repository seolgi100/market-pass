<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BuildingController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\StoreController;
use Illuminate\Support\Facades\DB;

// v1 그룹
Route::prefix('v1')->group(function () {
    // 건물
    Route::get('/buildings', [BuildingController::class, 'index']);
    
    // 카테고리
    Route::get('/categories', [CategoryController::class, 'index']);
    
    // 점포
    Route::get('/stores', [StoreController::class, 'index']);
    Route::get('/stores/{id}', [StoreController::class, 'show']);
    
    // 필터링
    Route::get('/buildings/{buildingId}/stores', [StoreController::class, 'byBuilding']);
    Route::get('/categories/{categoryId}/stores', [StoreController::class, 'byCategory']);
});
Route::get('/stores', function () {
    $stores = DB::table('stores')
        ->leftJoin('store_images', function($join){
            $join->on('stores.id', '=', 'store_images.store_id')
                 ->where('store_images.image_type', '=', 'main');
        })
        ->select(
            'stores.id',
            'stores.name',
            'stores.category',
            'stores.building_id',
            'stores.number',
            DB::raw('MIN(store_images.image_path) as image_path') // 대표 1장
        )
        ->groupBy('stores.id', 'stores.name', 'stores.category', 'stores.building_id', 'stores.number')
        ->orderByDesc('stores.id')
        ->get();

    // image_url 가공해서 내려주기
    $stores = $stores->map(function($s){
        if (!$s->image_path) {
            $s->image_url = null;
        } else if (str_starts_with($s->image_path, 'uploads/')) {
            $s->image_url = asset('storage/'.$s->image_path);
        } else {
            // assets/images/... 같은 정적 경로
            $s->image_url = asset($s->image_path);
        }
        return $s;
    });

    return response()->json($stores);
});