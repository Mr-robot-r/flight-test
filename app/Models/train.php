<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Train extends Model
{
    protected $fillable = [
        'code',
        'name',
        'type',
        'iata_code',
        'origin_id',
        'destination_id',
        'departure_time',
        'arrival_time',
        'base_price',
    ];

    protected $casts = [
        'base_price' => 'decimal:2',
    ];

    public function origin(): BelongsTo
    {
        return $this->belongsTo(City::class, 'origin_id');
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(City::class, 'destination_id');
    }

    public function wagons(): HasMany
    {
        return $this->hasMany(TrainWagon::class);
    }
}