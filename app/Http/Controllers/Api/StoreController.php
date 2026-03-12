<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Store;

class StoreController extends Controller
{
    public function index()
    {
        $stores = Store::with(['building', 'categoryInfo', 'images'])
            ->get();
        
        return response()->json($stores);
    }
    
    public function show($id)
    {
        $store = Store::with([
            'building',
            'categoryInfo',
            'products',
            'images'
        ])->findOrFail($id);
        
        return response()->json($store);
    }
    
    public function byBuilding($buildingId)
    {
        $stores = Store::with(['categoryInfo', 'images'])
            ->where('building_id', $buildingId)
            ->get();
        
        return response()->json($stores);
    }
    
    public function byCategory($categoryId)
    {
        $stores = Store::with(['building', 'images'])
            ->where('category', $categoryId)
            ->get();
        
        return response()->json($stores);
    }
}