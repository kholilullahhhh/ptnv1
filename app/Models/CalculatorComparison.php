<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalculatorComparison extends Model
{
    protected $fillable = [
        'name',
        'scenario_ids',
        'comparison',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'scenario_ids' => 'array',
        'comparison' => 'array',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
