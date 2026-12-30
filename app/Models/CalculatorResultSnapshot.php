<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalculatorResultSnapshot extends Model
{
    protected $fillable = [
        'scenario_id',
        'version',
        'label',
        'inputs',
        'parameters',
        'formula_version',
        'result',
        'snapshot_hash',
        'saved_by',
    ];

    protected $casts = [
        'inputs' => 'array',
        'parameters' => 'array',
        'result' => 'array',
        'version' => 'integer',
    ];

    public function scenario()
    {
        return $this->belongsTo(CalculatorScenario::class, 'scenario_id');
    }

    public function saver()
    {
        return $this->belongsTo(User::class, 'saved_by');
    }

    public function costItems()
    {
        return $this->hasMany(CalculatorCostItem::class, 'snapshot_id');
    }
}
