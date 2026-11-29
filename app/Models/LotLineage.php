<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Append-only — jejak asal lot (penggabungan/pengolahan).
 */
class LotLineage extends Model
{
    const UPDATED_AT = null;

    protected $fillable = [
        'source_lot_id',
        'target_lot_id',
        'quantity_kg',
        'created_at',
    ];

    protected $casts = [
        'quantity_kg' => 'decimal:2',
        'created_at' => 'datetime',
    ];

    public function sourceLot()
    {
        return $this->belongsTo(CoffeeLot::class, 'source_lot_id');
    }

    public function targetLot()
    {
        return $this->belongsTo(CoffeeLot::class, 'target_lot_id');
    }
}
