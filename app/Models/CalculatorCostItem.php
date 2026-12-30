<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalculatorCostItem extends Model
{
    protected $fillable = [
        'scenario_id',
        'snapshot_id',
        'parameter_code',
        'code',
        'name',
        'category',
        'basis',
        'quantity',
        'unit',
        'unit_cost',
        'amount_per_unit',
        'total_amount',
        'sort_order',
    ];

    protected $casts = [
        'quantity' => 'decimal:4',
        'unit_cost' => 'decimal:4',
        'amount_per_unit' => 'decimal:4',
        'total_amount' => 'decimal:4',
    ];

    public function scenario()
    {
        return $this->belongsTo(CalculatorScenario::class, 'scenario_id');
    }

    public function snapshot()
    {
        return $this->belongsTo(CalculatorResultSnapshot::class, 'snapshot_id');
    }
}
