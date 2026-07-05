<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCabinRequest;
use App\Models\Cabin;
use Illuminate\Http\Request;

class CabinController extends Controller
{
    public function index()
    {
        $cabins = Cabin::with('floor.building')->get();
        return view('cabins.index', compact('cabins'));
    }

    public function create()
    {
        $floors = \App\Models\Floor::with('building')->get();
        return view('cabins.create', compact('floors'));
    }

    public function store(StoreCabinRequest $request)
    {
        Cabin::create($request->validated());
        return redirect()->route('cabins.index')->with('success', 'Cabin created successfully.');
    }

    public function show(Cabin $cabin)
    {
        $cabin->load('floor.building');
        return view('cabins.show', compact('cabin'));
    }

    public function edit(Cabin $cabin)
    {
        $floors = \App\Models\Floor::with('building')->get();
        return view('cabins.edit', compact('cabin', 'floors'));
    }

    public function update(StoreCabinRequest $request, Cabin $cabin)
    {
        $cabin->update($request->validated());
        return redirect()->route('cabins.index')->with('success', 'Cabin updated successfully.');
    }

    public function destroy(Cabin $cabin)
    {
        $cabin->delete();
        return redirect()->route('cabins.index')->with('success', 'Cabin deleted successfully.');
    }
}
