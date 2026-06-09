<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'location_id',
        'ticket_number',
        'police_number',
        'vehicle_id',
        'entry_time',
        'exit_time',
        'first_hour_price',
        'additional_hour_price',
        'max_hour_duration',
        'total_hours',
        'total_price',
    ];

    protected function casts(): array
    {
        return [
            'entry_time' => 'datetime',
            'exit_time' => 'datetime',
        ];
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function vehicleType(): BelongsTo
    {
        return $this->belongsTo(VehicleType::class, 'vehicle_id');
    }

    public function scopeActive($query)
    {
        return $query->whereNull('exit_time');
    }

    public function scopeCompleted($query)
    {
        return $query->whereNotNull('exit_time');
    }

    public function isActive(): bool
    {
        return $this->exit_time === null;
    }

    public static function generateTicketNumber(): string
    {
        $ticket = 'TKT-'.now()->format('Ymd').'-'.strtoupper(substr(uniqid(), -6));

        return $ticket;
    }

    public function calculateParkingFee(\DateTimeInterface $exitTime): array
    {
        $this->loadMissing('vehicleType');

        $diffMinutes = $this->entry_time->diffInMinutes($exitTime);

        $totalHours = (int) max(1, $diffMinutes);

        $maxDayPrice = $this->vehicleType->max_day_price;

        if ($totalHours > 24) {
            $days = intdiv($totalHours, 24);
            $dailyRate = (int) round($maxDayPrice * 0.6);

            return [
                'total_hours' => $totalHours,
                'total_price' => $days * $dailyRate,
            ];
        }

        $totalPrice = $this->first_hour_price;
        if ($totalHours > 1) {
            $totalPrice += ($totalHours - 1) * $this->additional_hour_price;
        }

        return [
            'total_hours' => $totalHours,
            'total_price' => min($totalPrice, $maxDayPrice),
        ];
    }
}
