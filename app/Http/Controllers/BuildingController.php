<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBuildingRequest;
use App\Models\Building;
use Illuminate\Http\Request;

class BuildingController extends Controller
{
    public function index()
    {
        $buildings = Building::with('floors')->get();
        return view('buildings.index', compact('buildings'));
    }

    public function create()
    {
        return view('buildings.create');
    }

    public function store(StoreBuildingRequest $request)
    {
        $data = $request->validated();
        $data['images'] = $this->normalizeImages($request->input('images'));

        Building::create($data);
        return redirect()->route('buildings.index')->with('success', 'Building created successfully.');
    }

    public function show(Building $building)
    {
        $building->load('floors.cabins');
        return view('buildings.show', compact('building'));
    }

    public function edit(Building $building)
    {
        return view('buildings.edit', compact('building'));
    }

    public function update(StoreBuildingRequest $request, Building $building)
    {
        $data = $request->validated();
        $data['images'] = $this->normalizeImages($request->input('images'));

        $building->update($data);
        return redirect()->route('buildings.index')->with('success', 'Building updated successfully.');
    }

    protected function normalizeImages($images): ?array
    {
        if (is_array($images)) {
            return array_values(array_filter(array_map('trim', $images)));
        }

        if (is_string($images)) {
            return array_values(array_filter(array_map('trim', preg_split('/,/', $images) ?: [])));
        }

        return null;
    }

    public function destroy(Building $building)
    {
        $building->delete();
        return redirect()->route('buildings.index')->with('success', 'Building deleted successfully.');
    }
}
