<?php

use App\Models\Location;
use App\Models\Transaction;
use App\Models\VehicleType;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createMotorcycleTransaction(Carbon $entryTime): Transaction
{
    $location = Location::create([
        'location_name' => 'Parkir A',
        'max_motorcycles' => 10,
        'max_cars' => 10,
        'max_others' => 10,
    ]);

    $vehicleType = VehicleType::create([
        'type' => 'motorcycle',
        'first_hour_price' => 2000,
        'additional_hour_price' => 1000,
        'max_day_price' => 10000,
    ]);

    return Transaction::create([
        'location_id' => $location->id,
        'ticket_number' => 'TKT-TEST-001',
        'police_number' => '',
        'vehicle_id' => $vehicleType->id,
        'entry_time' => $entryTime,
        'first_hour_price' => $vehicleType->first_hour_price,
        'additional_hour_price' => $vehicleType->additional_hour_price,
        'max_hour_duration' => $vehicleType->getMaxHourDuration(),
        'total_hours' => 0,
        'total_price' => 0,
    ]);
}

test('1 menit parkir dihitung sama dengan 1 jam', function () {
    $entry = Carbon::parse('2026-06-09 08:00:00');
    $transaction = createMotorcycleTransaction($entry);

    $fee = $transaction->calculateParkingFee($entry->copy()->addMinute());

    expect($fee['total_hours'])->toBe(1)
        ->and($fee['total_price'])->toBe(2000);
});

test('parkir 6 jam dihitung per jam pertama ditambah jam berikutnya', function () {
    $entry = Carbon::parse('2026-06-09 08:00:00');
    $transaction = createMotorcycleTransaction($entry);

    $fee = $transaction->calculateParkingFee($entry->copy()->addMinutes(6));

    expect($fee['total_hours'])->toBe(6)
        ->and($fee['total_price'])->toBe(7000);
});

test('parkir 15 jam dibatasi max per hari', function () {
    $entry = Carbon::parse('2026-06-09 08:00:00');
    $transaction = createMotorcycleTransaction($entry);

    $fee = $transaction->calculateParkingFee($entry->copy()->addMinutes(15));

    expect($fee['total_hours'])->toBe(15)
        ->and($fee['total_price'])->toBe(10000);
});

test('selisih menit parkir sama dengan total jam', function () {
    $entry = Carbon::parse('2026-06-09 04:23:00');
    $transaction = createMotorcycleTransaction($entry);

    $fee = $transaction->calculateParkingFee(Carbon::parse('2026-06-09 06:27:00'));

    expect($fee['total_hours'])->toBe(124);
});

test('parkir lebih dari 24 jam dihitung per hari dengan 60 persen max per hari', function () {
    $entry = Carbon::parse('2026-06-09 08:00:00');
    $transaction = createMotorcycleTransaction($entry);

    $fee = $transaction->calculateParkingFee($entry->copy()->addMinutes(75));

    expect($fee['total_hours'])->toBe(75)
        ->and($fee['total_price'])->toBe(18000);
});
