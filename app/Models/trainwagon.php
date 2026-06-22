<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainWagon extends Model
{
    protected $table = 'trainwagons';
    protected $fillable = [
        'train_id',
        'wagon_number',
        'wagon_type',
        'capacity',
        'price_multiplier',
        'description',
    ];

    protected $casts = [
        'price_multiplier' => 'decimal:2',
    ];

    public function train(): BelongsTo
    {
        return $this->belongsTo(Train::class);
    }
}