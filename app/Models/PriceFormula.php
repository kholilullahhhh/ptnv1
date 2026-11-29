<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class PriceFormula extends Model
{
    use LogsActivity;

    protected $fillable = [
        'name',
        'commodity_id',
        'variety_id',
        'grade_id',
        'processing_cost_per_kg',
        'distribution_cost_per_kg',
        'margin_percent',
        'target_currency',
        'is_active',
        'version',
    ];

    protected $casts = [
        'processing_cost_per_kg' => 'decimal:2',
        'distribution_cost_per_kg' => 'decimal:2',
        'margin_percent' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function commodity()
    {
        return $this->belongsTo(CoffeeCommodity::class, 'commodity_id');
    }

    public function variety()
    {
        return $this->belongsTo(CoffeeVariety::class, 'variety_id');
    }

    public function grade()
    {
        return $this->belongsTo(CoffeeGrade::class, 'grade_id');
    }

    public function calculations()
    {
        return $this->hasMany(PriceCalculation::class, 'formula_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
