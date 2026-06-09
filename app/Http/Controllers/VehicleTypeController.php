<?php

namespace App\Http\Controllers;

use App\Models\VehicleType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VehicleTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('vehicle.index', [
            'title' => 'Vehicle Type',
            'vehicles' => VehicleType::all(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('vehicle.create', [
            'title' => 'Add New Vehicle Type',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'type' => ['required', 'string', Rule::in(['motorcycle', 'car', 'other'])],
            'first_hour_price' => 'required|integer',
            'additional_hour_price' => 'required|integer',
            'max_day_price' => 'required|integer',
        ]);

        $vehicleType = $request->only(['type', 'first_hour_price', 'additional_hour_price', 'max_day_price']);

        VehicleType::create($vehicleType);

        return redirect()->route('vehicles.index')->with('success', 'Successfully Adding Vehicle Type');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VehicleType $vehicleType)
    {
        return view('vehicle.edit', [
            'title' => 'Edit a Vehicle Type',
            'vehicle' => $vehicleType,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, VehicleType $vehicleType)
    {
        $validated = $request->validate([
            'type' => ['required', 'string', Rule::in(['motorcycle', 'car', 'other'])],
            'first_hour_price' => 'required|integer',
            'additional_hour_price' => 'required|integer',
            'max_day_price' => 'required|integer',
        ]);

        $vehicleType->update($validated);

        return redirect()->route('vehicles.index')->with('success', 'Successfully updated vehicle type');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VehicleType $vehicleType)
    {
        $vehicleType->delete();

        return redirect()->route('vehicles.index')->with('success', 'Successfully deleted vehicle type');
    }
}
