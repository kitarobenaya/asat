<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Transaction;
use App\Models\VehicleType;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class TransactionController extends Controller
{
    public function index(): View
    {
        $vehicleTypes = VehicleType::all()->keyBy('type');
        $vehicleTypesById = VehicleType::all()->keyBy('id');
        $locations = Location::all();

        $activeCounts = Transaction::query()
            ->active()
            ->select('location_id', 'vehicle_id', DB::raw('count(*) as total'))
            ->groupBy('location_id', 'vehicle_id')
            ->get()
            ->groupBy('location_id');

        $locationStats = $locations->map(function (Location $location) use ($activeCounts, $vehicleTypesById) {
            $counts = collect(['motorcycle' => 0, 'car' => 0, 'other' => 0]);

            foreach ($activeCounts->get($location->id, collect()) as $row) {
                $type = $vehicleTypesById->get($row->vehicle_id)?->type;

                if ($type) {
                    $counts[$type] = (int) $row->total;
                }
            }

            return [
                'location' => $location,
                'occupied' => $counts,
                'available' => $counts->map(fn (int $occupied, string $type) => max(0, $location->getMaxCapacityForType($type) - $occupied)),
            ];
        });

        $recentTickets = Transaction::query()
            ->with(['location', 'vehicleType'])
            ->active()
            ->latest('entry_time')
            ->limit(8)
            ->get();

        $completedTickets = Transaction::query()
            ->with(['location', 'vehicleType'])
            ->completed()
            ->latest('exit_time')
            ->limit(20)
            ->get();

        return view('transactions.index', [
            'title' => 'Transaction',
            'vehicleTypes' => $vehicleTypes,
            'locationStats' => $locationStats,
            'recentTickets' => $recentTickets,
            'completedTickets' => $completedTickets,
            'transactions' => Transaction::all(),
        ]);
    }

    public function enter(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'location_id' => 'required|exists:locations,id',
            'vehicle_type' => 'required|in:motorcycle,car,other',
        ]);

        $location = Location::findOrFail($validated['location_id']);
        $vehicleType = VehicleType::where('type', $validated['vehicle_type'])->firstOrFail();

        $occupied = Transaction::query()
            ->active()
            ->where('location_id', $location->id)
            ->where('vehicle_id', $vehicleType->id)
            ->count();

        $maxCapacity = $location->getMaxCapacityForType($vehicleType->type);

        if ($occupied >= $maxCapacity) {
            return redirect()
                ->route('transactions.index')
                ->with('error', "{$location->location_name} Capacity For {$vehicleType->type} Is Full.");
        }

        $transaction = Transaction::create([
            'location_id' => $location->id,
            'ticket_number' => Transaction::generateTicketNumber(),
            'police_number' => null,
            'vehicle_id' => $vehicleType->id,
            'entry_time' => now(),
            'first_hour_price' => $vehicleType->first_hour_price,
            'additional_hour_price' => $vehicleType->additional_hour_price,
            'max_hour_duration' => $vehicleType->getMaxHourDuration(),
            'total_hours' => 0,
            'total_price' => 0,
        ]);

        return redirect()
            ->route('transactions.index')
            ->with('success', "Ticket Succesfully Created: {$transaction->ticket_number}");
    }

    public function exit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ticket_number' => 'required|string',
            'police_number' => 'required|string',
        ]);

        $transaction = Transaction::query()
            ->active()
            ->where('ticket_number', $validated['ticket_number'])
            ->first();

        if (! $transaction) {
            return redirect()
                ->route('transactions.index')
                ->with('error', 'Ticket is not valid.');
        }

        $transaction->load('vehicleType');
        $exitTime = now();
        $fee = $transaction->calculateParkingFee($exitTime);

        $transaction->update([
            'police_number' => $validated['police_number'],
            'exit_time' => $exitTime,
            'total_hours' => $fee['total_hours'],
            'total_price' => $fee['total_price'],
        ]);

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Vehicle Out. Total Fee: Rp '.number_format($fee['total_price'], 0, ',', '.'))
            ->with('receipt_transaction_id', $transaction->id);
    }

    public function downloadReceipt(Transaction $transaction): Response
    {
        if ($transaction->exit_time === null) {
            abort(404, 'Receipt is only available for completed transactions.');
        }

        $transaction->load(['location', 'vehicleType']);

        $pdf = Pdf::loadView('transactions.receipt', [
            'transaction' => $transaction,
        ]);

        return $pdf->download("receipt-{$transaction->ticket_number}.pdf");
    }
}
