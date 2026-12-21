<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class WarehouseIntake extends Model
{
    use LogsActivity;

    protected $fillable = [
        'code',
        'processing_id',
        'lot_id',
        'cooperative_id',
        'product_id',
        'quantity_kg',
        'location',
        'status',
        'received_at',
        'notes',
    ];

    protected $casts = [
        'quantity_kg' => 'decimal:2',
        'received_at' => 'datetime',
    ];

    public function processing()
    {
        return $this->belongsTo(CoffeeProcessing::class, 'processing_id');
    }

    public function lot()
    {
        return $this->belongsTo(CoffeeLot::class, 'lot_id');
    }

    public function cooperative()
    {
        return $this->belongsTo(User::class, 'cooperative_id');
    }

    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id');
    }
}
