<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class CoffeeHarvest extends Model
{
    use LogsActivity;

    protected $fillable = [
        'farmer_id',
        'land_id',
        'variety_id',
        'harvest_date',
        'season',
        'quantity_kg',
        'notes',
    ];

    protected $casts = [
        'harvest_date' => 'date',
        'quantity_kg' => 'decimal:2',
    ];

    public function farmer()
    {
        return $this->belongsTo(User::class, 'farmer_id');
    }

    public function land()
    {
        return $this->belongsTo(FarmerLand::class, 'land_id');
    }

    public function variety()
    {
        return $this->belongsTo(CoffeeVariety::class, 'variety_id');
    }

    public function lots()
    {
        return $this->hasMany(CoffeeLot::class, 'harvest_id');
    }

    public function scopeOwnedBy($query, int $userId)
    {
        return $query->where('farmer_id', $userId);
    }
}
