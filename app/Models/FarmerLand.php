<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FarmerLand extends Model
{
    use LogsActivity, SoftDeletes;

    public const STATUSES = ['draft', 'submitted', 'verified', 'rejected', 'revision'];

    protected $fillable = [
        'farmer_id',
        'name',
        'address',
        'latitude',
        'longitude',
        'area_hectares',
        'variety_id',
        'planting_year',
        'photos',
        'status',
        'submitted_at',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'area_hectares' => 'decimal:2',
        'photos' => 'array',
        'submitted_at' => 'datetime',
    ];

    public function farmer()
    {
        return $this->belongsTo(User::class, 'farmer_id');
    }

    public function variety()
    {
        return $this->belongsTo(CoffeeVariety::class, 'variety_id');
    }

    public function assignments()
    {
        return $this->hasMany(CollectorAssignment::class, 'land_id');
    }

    public function verifications()
    {
        return $this->hasMany(LandVerification::class, 'land_id');
    }

    public function reports()
    {
        return $this->hasMany(CollectorReport::class, 'land_id');
    }

    public function harvests()
    {
        return $this->hasMany(CoffeeHarvest::class, 'land_id');
    }

    public function scopeOwnedBy($query, int $userId)
    {
        return $query->where('farmer_id', $userId);
    }
}
