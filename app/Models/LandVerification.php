<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

/**
 * Append-only — histori verifikasi lahan (tidak boleh diubah/dihapus).
 */
class LandVerification extends Model
{
    use LogsActivity;

    protected $fillable = [
        'land_id',
        'collector_id',
        'assignment_id',
        'action',
        'notes',
        'verified_area',
        'condition_report',
        'findings',
        'photos',
        'verified_at',
    ];

    protected $casts = [
        'verified_area' => 'decimal:2',
        'findings' => 'array',
        'photos' => 'array',
        'verified_at' => 'datetime',
    ];

    public function land()
    {
        return $this->belongsTo(FarmerLand::class, 'land_id');
    }

    public function collector()
    {
        return $this->belongsTo(User::class, 'collector_id');
    }

    public function assignment()
    {
        return $this->belongsTo(CollectorAssignment::class, 'assignment_id');
    }
}
