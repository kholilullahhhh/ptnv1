<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CoffeeLot extends Model
{
    use LogsActivity, SoftDeletes;

    public const STATUSES = ['available', 'reserved', 'sold', 'shipped', 'consumed'];

    protected $fillable = [
        'code',
        'harvest_id',
        'owner_id',
        'variety_id',
        'grade_id',
        'commodity_id',
        'quantity_kg',
        'remaining_kg',
        'processing_method',
        'status',
        'origin_land_id',
        'location',
    ];

    protected $casts = [
        'quantity_kg' => 'decimal:2',
        'remaining_kg' => 'decimal:2',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function harvest()
    {
        return $this->belongsTo(CoffeeHarvest::class, 'harvest_id');
    }

    public function variety()
    {
        return $this->belongsTo(CoffeeVariety::class, 'variety_id');
    }

    public function commodity()
    {
        return $this->belongsTo(CoffeeCommodity::class, 'commodity_id');
    }

    public function grade()
    {
        return $this->belongsTo(CoffeeGrade::class, 'grade_id');
    }

    public function originLand()
    {
        return $this->belongsTo(FarmerLand::class, 'origin_land_id');
    }

    public function inspections()
    {
        return $this->hasMany(CoffeeQualityInspection::class, 'lot_id');
    }

    public function sourceLineages()
    {
        return $this->hasMany(LotLineage::class, 'source_lot_id');
    }

    public function targetLineages()
    {
        return $this->hasMany(LotLineage::class, 'target_lot_id');
    }

    public function processingOutput()
    {
        return $this->hasOne(CoffeeProcessing::class, 'output_lot_id');
    }

    public function warehouseIntake()
    {
        return $this->hasOne(WarehouseIntake::class, 'lot_id');
    }

    public function scopeOwnedBy($query, int $userId)
    {
        return $query->where('owner_id', $userId);
    }
}
