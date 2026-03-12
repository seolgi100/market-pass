<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\Category;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        // 번역 컬럼도 함께 SELECT
        $categories = Category::select(
            'id', 'name', 'icon', 'color', 'display_order',
            'name_en', 'name_ja', 'name_zh', 'name_vi'
        )->orderBy('display_order')->get();
        
        $query = $request->input('q', '');
        $categoryFilter = $request->input('category', '');
        $lang = session('locale', 'ko');
        
        $storesQuery = Store::with([
            'categoryInfo:id,name,color,name_en,name_ja,name_zh,name_vi', // 번역 컬럼 추가
            'building:id,name,name_en,name_ja,name_zh,name_vi', // 번역 컬럼 추가
            'images'
        ]);
        
        // 검색어 필터 (한국어 + 번역된 이름 모두 검색)
        if (!empty($query)) {
            // 한국어로 검색 OR 번역된 이름으로도 검색
            // 일단 모든 점포를 가져온 후 필터링
            $allStores = clone $storesQuery;
            $allStoresData = $allStores->get();
            
            // 번역 적용
            if ($lang !== 'ko') {
                foreach ($allStoresData as $store) {
                    $store->getTranslated($lang);
                }
            }
            
            // 번역된 이름으로 필터링
            $matchingStoreIds = $allStoresData->filter(function($store) use ($query, $lang) {
                $searchName = $lang === 'ko' ? $store->name : ($store->translated_name ?? $store->name);
                return stripos($searchName, $query) !== false;
            })->pluck('id')->toArray();
            
            // ID로 다시 쿼리
            if (!empty($matchingStoreIds)) {
                $storesQuery->whereIn('id', $matchingStoreIds);
            } else {
                $storesQuery->whereRaw('1 = 0'); // 결과 없음
            }
        }
        
        if (!empty($categoryFilter)) {
            $storesQuery->where('category', $categoryFilter);
        }
        
        $stores = $storesQuery->paginate(5)->withQueryString();
        
        // 번역 적용
        if ($lang !== 'ko') {
            foreach ($categories as $category) {
                $category->getTranslated($lang);
            }
            
            foreach ($stores as $store) {
                $store->getTranslated($lang);
                
                if ($store->categoryInfo) {
                    $store->categoryInfo->getTranslated($lang);
                }
                
                if ($store->building) {
                    $store->building->getTranslated($lang);
                }
            }
        }
        
        return view('search', compact('categories', 'stores', 'query', 'categoryFilter', 'lang'));
    }
}