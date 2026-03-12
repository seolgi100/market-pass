<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        if (!session()->has('locale')) {
        return redirect()->route('language.pick', [
            'next' => $request->fullUrl()
        ]);
    }
        $lang = session('locale', 'ko');
        
        // 추천 점포
        $stores = Store::with(['categoryInfo', 'building', 'images'])
            ->limit(10)
            ->get();
        
        // 방문 기록 가져오기
        $viewedStoreIds = $request->session()->get('viewed_stores', []);
        
        // 방문한 점포 정보 가져오기 (최대 3개)
        $viewedStores = collect();
        if (!empty($viewedStoreIds)) {
            $viewedStores = Store::with(['categoryInfo', 'images'])
                ->whereIn('id', array_slice($viewedStoreIds, 0, 3))
                ->get()
                ->sortBy(function($store) use ($viewedStoreIds) {
                    return array_search($store->id, $viewedStoreIds);
                });
        }
        
        // 번역 적용
        if ($lang !== 'ko') {
            foreach ($stores as $store) {
                $store->getTranslated($lang);
                
                if ($store->categoryInfo) {
                    $store->categoryInfo->getTranslated($lang);
                }
                
                if ($store->building) {
                    $store->building->getTranslated($lang);
                }
            }
            
            foreach ($viewedStores as $store) {
                $store->getTranslated($lang);
                
                if ($store->categoryInfo) {
                    $store->categoryInfo->getTranslated($lang);
                }
            }
        }
        
        return view('home', compact('stores', 'viewedStores'));
    }
    
    public function search(Request $request)
    {
        $query = Store::with(['categoryInfo', 'building']);
        
        if ($request->has('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }
        
        if ($request->has('category')) {
            $query->where('category', $request->category);
        }
        
        $stores = $query->get();
        
        return view('search', compact('stores'));
    }
    
    public function map()
    {
        return view('map');
    }
}