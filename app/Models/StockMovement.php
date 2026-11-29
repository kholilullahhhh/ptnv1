<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    const UPDATED_AT = null;

    protected $fillable = [
        'lot_id', 'movement_type', 'quantity_kg', 'before_qty', 'after_qty',
        'from_owner_id', 'to_owner_id', 'reference_type', 'reference_id', 'notes', 'created_by', 'created_at',
    ];

    protected $casts = [
        'quantity_kg' => 'decimal:2',
        'before_qty' => 'decimal:2',
        'after_qty' => 'decimal:2',
        'created_at' => 'datetime',
    ];

    public function lot()
    {
        return $this->belongsTo(CoffeeLot::class, 'lot_id');
    }

    public function fromOwner()
    {
        return $this->belongsTo(User::class, 'from_owner_id');
    }

    public function toOwner()
    {
        return $this->belongsTo(User::class, 'to_owner_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
