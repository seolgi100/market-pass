<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Category;
use App\Models\Store;
use Illuminate\Http\Request;

class MapController extends Controller
{
    public function index(Request $request)
    {
        // 건물/카테고리 목록
        $buildings = Building::orderBy('id')->get();
        $categories = Category::orderBy('display_order')->get();

        // 점포들(건물/카테고리 eager load)
        $allStores = Store::with(['building', 'categoryInfo'])
            ->orderBy('number')
            ->get();

        // building_id 별로 그룹핑 (map.blade.php가 $stores[$building->id] 구조를 기대함)
        $stores = $allStores->groupBy('building_id');

        return view('admin.map.index', compact('buildings', 'categories', 'stores'));
    }
}
