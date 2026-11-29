<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CollectorReport extends Model
{
    const UPDATED_AT = null;

    protected $fillable = [
        'assignment_id',
        'land_id',
        'collector_id',
        'report',
        'checked_area',
        'coffee_type_observed',
        'plant_condition',
        'photos',
        'recommendation',
        'created_at',
    ];

    protected $casts = [
        'checked_area' => 'decimal:2',
        'photos' => 'array',
        'created_at' => 'datetime',
    ];

    public function assignment()
    {
        return $this->belongsTo(CollectorAssignment::class, 'assignment_id');
    }

    public function land()
    {
        return $this->belongsTo(FarmerLand::class, 'land_id');
    }

    public function collector()
    {
        return $this->belongsTo(User::class, 'collector_id');
    }
}
