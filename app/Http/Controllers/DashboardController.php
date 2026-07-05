<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Cabin;
use App\Models\Floor;
use App\Models\Requirement;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuildings = Building::count();
        $totalFloors = Floor::count();
        $totalCabins = Cabin::count();
        
        $cabinStatusCounts = Cabin::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
        
        $recentRequirements = Requirement::with('preferredBuilding')
            ->latest()
            ->take(5)
            ->get();
        
        return view('dashboard', compact(
            'totalBuildings',
            'totalFloors',
            'totalCabins',
            'cabinStatusCounts',
            'recentRequirements'
        ));
    }
}
