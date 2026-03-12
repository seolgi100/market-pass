<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Building;

class BuildingController extends Controller
{
    public function index()
    {
        $buildings = Building::orderBy('display_order')->get();
        
        return response()->json($buildings);
    }
}