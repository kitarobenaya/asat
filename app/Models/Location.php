<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    protected $fillable = ['location_name', 'max_motorcycles', 'max_cars', 'max_others'];

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function getMaxCapacityForType(string $type): int
    {
        return match ($type) {
            'motorcycle' => $this->max_motorcycles,
            'car' => $this->max_cars,
            'other' => $this->max_others,
            default => 0,
        };
    }
}
