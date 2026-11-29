<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class CollectorAssignment extends Model
{
    use LogsActivity;

    protected $fillable = [
        'land_id',
        'collector_id',
        'assigned_by',
        'status',
        'assigned_at',
        'completed_at',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function land()
    {
        return $this->belongsTo(FarmerLand::class, 'land_id');
    }

    public function collector()
    {
        return $this->belongsTo(User::class, 'collector_id');
    }

    public function assigner()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function reports()
    {
        return $this->hasMany(CollectorReport::class, 'assignment_id');
    }

    public function verifications()
    {
        return $this->hasMany(LandVerification::class, 'assignment_id');
    }
}
