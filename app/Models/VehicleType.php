<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VehicleType extends Model
{
    protected $fillable = ['type', 'first_hour_price', 'additional_hour_price', 'max_day_price'];

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'vehicle_id');
    }

    public function getMaxHourDuration(): int
    {
        return $this->max_day_price;
    }
}
