<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\Building;
use App\Models\Category;
use Illuminate\Http\Request;

class MapController extends Controller
{
    public function index()
    {
        $lang = session('locale', 'ko');
        
        // 전체 점포 데이터 (건물별로 정리)
        $allStores = Store::with(['building', 'categoryInfo'])
            ->orderBy('building_id')
            ->orderBy('number')
            ->get();
        
        // 건물 목록
        $buildings = Building::orderBy('display_order')->get();
        
        // 카테고리 목록
        $categories = Category::orderBy('display_order')->get();
        
        // 번역 적용
        if ($lang !== 'ko') {
            foreach ($buildings as $building) {
                $building->getTranslated($lang);
            }
            
            foreach ($categories as $category) {
                $category->getTranslated($lang);
            }
            
            foreach ($allStores as $store) {
                $store->getTranslated($lang);
                
                if ($store->categoryInfo) {
                    $store->categoryInfo->getTranslated($lang);
                }
                
                if ($store->building) {
                    $store->building->getTranslated($lang);
                }
            }
        }
        
        // 건물별로 그룹화
        $stores = $allStores->groupBy('building_id');
        
        return view('map', compact('stores', 'buildings', 'categories'));
    }
}