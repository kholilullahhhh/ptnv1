<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalculatorResult extends Model
{
    protected $fillable = [
        'scenario_id',
        'result',
        'parameter_snapshot_hash',
        'total_farm_cost_per_kg_ceri',
        'harga_ceri_merah',
        'hpp_per_kg_gb',
        'selling_price_per_kg_gb',
        'profit_monthly',
        'bep_units_kg',
        'bep_revenue',
        'calculated_at',
        'calculated_by',
    ];

    protected $casts = [
        'result' => 'array',
        'total_farm_cost_per_kg_ceri' => 'decimal:4',
        'harga_ceri_merah' => 'decimal:4',
        'hpp_per_kg_gb' => 'decimal:4',
        'selling_price_per_kg_gb' => 'decimal:4',
        'profit_monthly' => 'decimal:4',
        'bep_units_kg' => 'decimal:4',
        'bep_revenue' => 'decimal:4',
        'calculated_at' => 'datetime',
    ];

    public function scenario()
    {
        return $this->belongsTo(CalculatorScenario::class, 'scenario_id');
    }

    public function calculator()
    {
        return $this->belongsTo(User::class, 'calculated_by');
    }
}
