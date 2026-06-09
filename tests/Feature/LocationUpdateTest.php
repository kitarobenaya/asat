<?php

use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a location can be updated', function () {
    $location = Location::create([
        'location_name' => 'Old Name',
        'max_motorcycles' => 1,
        'max_cars' => 2,
        'max_others' => 3,
    ]);

    $response = $this->post(route('locations.update', $location), [
        'location_name' => 'New Name',
        'max_motorcycles' => 10,
        'max_cars' => 20,
        'max_others' => 30,
    ]);

    $response->assertRedirect(route('locations.index'));

    $location->refresh();

    expect($location->location_name)->toBe('New Name')
        ->and($location->max_motorcycles)->toBe(10)
        ->and($location->max_cars)->toBe(20)
        ->and($location->max_others)->toBe(30);
});
