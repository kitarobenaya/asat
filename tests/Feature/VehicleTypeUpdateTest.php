<?php

use App\Models\VehicleType;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a vehicle type can be updated', function () {
    $vehicleType = VehicleType::create([
        'type' => 'motorcycle',
        'first_hour_price' => 1000,
        'additional_hour_price' => 500,
        'max_hour_duration' => 12,
    ]);

    $response = $this->put(route('vehicles.update', $vehicleType), [
        'type' => 'car',
        'first_hour_price' => 5000,
        'additional_hour_price' => 3000,
        'max_hour_duration' => 24,
    ]);

    $response->assertRedirect(route('vehicles.index'));

    $vehicleType->refresh();

    expect($vehicleType->type)->toBe('car')
        ->and($vehicleType->first_hour_price)->toBe(5000)
        ->and($vehicleType->additional_hour_price)->toBe(3000)
        ->and($vehicleType->max_hour_duration)->toBe(24);
});
