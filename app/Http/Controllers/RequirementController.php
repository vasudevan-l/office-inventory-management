<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRequirementRequest;
use App\Models\Requirement;
use App\Services\CabinMatchingService;
use Illuminate\Http\Request;

class RequirementController extends Controller
{
    public function index()
    {
        $requirements = Requirement::with('preferredBuilding')->latest()->get();
        return view('requirements.index', compact('requirements'));
    }

    public function create()
    {
        $buildings = \App\Models\Building::all();
        return view('requirements.create', compact('buildings'));
    }

    public function store(StoreRequirementRequest $request, CabinMatchingService $matchingService)
    {
        $requirement = Requirement::create($request->validated());
        $matchedCabins = $matchingService->matchCabins($requirement);
        
        return view('requirements.results', compact('requirement', 'matchedCabins'));
    }

    public function show(Requirement $requirement, CabinMatchingService $matchingService)
    {
        $requirement->load(['preferredBuilding', 'bookings.cabin.floor.building']);
        $matchedCabins = $matchingService->matchCabins($requirement);

        return view('requirements.show', compact('requirement', 'matchedCabins'));
    }
}
