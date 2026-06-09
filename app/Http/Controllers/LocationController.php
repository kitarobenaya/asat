<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('locations.index', [
            'title' => 'Location',
            'locations' => Location::all(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('locations.create', [
            'title' => 'Add New Location',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'location_name' => 'required|string',
            'max_motorcycles' => 'required|integer',
            'max_cars' => 'required|integer',
            'max_others' => 'required|integer',
        ]);

        $location = $request->only(['location_name', 'max_motorcycles', 'max_cars', 'max_others']);

        Location::create($location);

        return redirect()->route('locations.index')->with('success', 'Successfully Adding Location');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Location $location)
    {
        return view('locations.edit', [
            'title' => 'Edit a Location',
            'location' => $location,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Location $location)
    {
        $validated = $request->validate([
            'location_name' => 'required|string',
            'max_motorcycles' => 'required|integer',
            'max_cars' => 'required|integer',
            'max_others' => 'required|integer',
        ]);

        $location->update($validated);

        return redirect()->route('locations.index')->with('success', 'Successfully updated location');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Location $location)
    {
        $location->delete();

        return redirect()->route('locations.index')->with('success', 'Successfully deleted location');
    }
}
