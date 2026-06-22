<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class City extends Model
{
    protected $fillable = [
        'code',
        'name',
        'country',
    ];

    public function originFlights(): HasMany
    {
        return $this->hasMany(Flight::class, 'origin_id');
    }

    public function destinationFlights(): HasMany
    {
        return $this->hasMany(Flight::class, 'destination_id');
    }

    public function originTrains(): HasMany
    {
        return $this->hasMany(Train::class, 'origin_id');
    }

    public function destinationTrains(): HasMany
    {
        return $this->hasMany(Train::class, 'destination_id');
    }
}