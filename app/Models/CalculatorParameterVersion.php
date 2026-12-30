<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalculatorParameterVersion extends Model
{
    protected $fillable = [
        'parameter_id',
        'version',
        'value',
        'previous_value',
        'effective_date',
        'source',
        'notes',
        'changed_by',
    ];

    protected $casts = [
        'value' => 'decimal:6',
        'previous_value' => 'decimal:6',
        'effective_date' => 'date',
        'version' => 'integer',
    ];

    public function parameter()
    {
        return $this->belongsTo(CalculatorParameter::class, 'parameter_id');
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
