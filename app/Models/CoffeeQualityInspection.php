<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

/**
 * Append-only — histori pemeriksaan kualitas per lot.
 */
class CoffeeQualityInspection extends Model
{
    use LogsActivity;

    protected $fillable = [
        'lot_id',
        'inspector_id',
        'inspected_at',
        'total_score',
        'grade_id',
        'moisture_content',
        'defect_count',
        'cup_notes',
        'details',
        'status',
        'notes',
    ];

    protected $casts = [
        'inspected_at' => 'datetime',
        'total_score' => 'decimal:2',
        'moisture_content' => 'decimal:2',
        'details' => 'array',
    ];

    public function lot()
    {
        return $this->belongsTo(CoffeeLot::class, 'lot_id');
    }

    public function inspector()
    {
        return $this->belongsTo(User::class, 'inspector_id');
    }

    public function grade()
    {
        return $this->belongsTo(CoffeeGrade::class, 'grade_id');
    }
}
