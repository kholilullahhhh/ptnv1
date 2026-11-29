<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryStock extends Model
{
    protected $fillable = [
        'owner_id', 'lot_id', 'commodity_id', 'variety_id', 'grade_id',
        'quantity_kg', 'reserved_kg', 'location',
    ];

    protected $casts = [
        'quantity_kg' => 'decimal:2',
        'reserved_kg' => 'decimal:2',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function lot()
    {
        return $this->belongsTo(CoffeeLot::class, 'lot_id');
    }

    public function commodity()
    {
        return $this->belongsTo(CoffeeCommodity::class, 'commodity_id');
    }

    public function variety()
    {
        return $this->belongsTo(CoffeeVariety::class, 'variety_id');
    }

    public function grade()
    {
        return $this->belongsTo(CoffeeGrade::class, 'grade_id');
    }
}
