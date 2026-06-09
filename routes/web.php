<?php

use App\Http\Controllers\LocationController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\VehicleTypeController;
use Illuminate\Support\Facades\Route;

// Locations Admin
Route::get('/', function () {
    return redirect('/locations');
})->name('dashboard.index');

Route::get('/locations', [LocationController::class, 'index'])->name('locations.index');
Route::get('/locations/create', [LocationController::class, 'create'])->name('locations.create');
Route::post('/locations', [LocationController::class, 'store'])->name('locations.store');
Route::get('/locations/{location}/edit', [LocationController::class, 'edit'])->name('locations.edit');
Route::put('/locations/{location}/update', [LocationController::class, 'update'])->name('locations.update');
Route::delete('/locations/{location}/delete', [LocationController::class, 'destroy'])->name('locations.destroy');

Route::get('/vehicles', [VehicleTypeController::class, 'index'])->name('vehicles.index');
Route::get('/vehicles/create', [VehicleTypeController::class, 'create'])->name('vehicles.create');
Route::post('/vehicles', [VehicleTypeController::class, 'store'])->name('vehicles.store');
Route::get('/vehicles/{vehicleType}/edit', [VehicleTypeController::class, 'edit'])->name('vehicles.edit');
Route::put('/vehicles/{vehicleType}/update', [VehicleTypeController::class, 'update'])->name('vehicles.update');
Route::delete('/vehicles/{vehicleType}/delete', [VehicleTypeController::class, 'destroy'])->name('vehicles.destroy');

Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
Route::post('/transactions/enter', [TransactionController::class, 'enter'])->name('transactions.enter');
Route::post('/transactions/exit', [TransactionController::class, 'exit'])->name('transactions.exit');
Route::get('/transactions/{transaction}/receipt', [TransactionController::class, 'downloadReceipt'])->name('transactions.receipt');
