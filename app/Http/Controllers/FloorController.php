<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFloorRequest;
use App\Models\Floor;
use Illuminate\Http\Request;

class FloorController extends Controller
{
    public function index()
    {
        $floors = Floor::with('building', 'cabins')->get();
        return view('floors.index', compact('floors'));
    }

    public function create()
    {
        $buildings = \App\Models\Building::all();
        return view('floors.create', compact('buildings'));
    }

    public function store(StoreFloorRequest $request)
    {
        Floor::create($request->validated());
        return redirect()->route('floors.index')->with('success', 'Floor created successfully.');
    }

    public function show(Floor $floor)
    {
        $floor->load('building', 'cabins');
        return view('floors.show', compact('floor'));
    }

    public function edit(Floor $floor)
    {
        $buildings = \App\Models\Building::all();
        return view('floors.edit', compact('floor', 'buildings'));
    }

    public function update(StoreFloorRequest $request, Floor $floor)
    {
        $floor->update($request->validated());
        return redirect()->route('floors.index')->with('success', 'Floor updated successfully.');
    }

    public function destroy(Floor $floor)
    {
        $floor->delete();
        return redirect()->route('floors.index')->with('success', 'Floor deleted successfully.');
    }
}
