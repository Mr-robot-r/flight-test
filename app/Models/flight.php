<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Flight extends Model
{
    protected $fillable = [
        'flight_number',
        'airline_id',
        'origin_id',
        'destination_id',
        'departure',
        'arrival',
        'price',
        'seats_available',
        'aircraft_type',
    ];

    protected $casts = [
        'departure' => 'datetime',
        'arrival' => 'datetime',
        'price' => 'decimal:2',
    ];

    public function airline(): BelongsTo
    {
        return $this->belongsTo(Airline::class);
    }

    public function origin(): BelongsTo
    {
        return $this->belongsTo(City::class, 'origin_id');
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(City::class, 'destination_id');
    }
}