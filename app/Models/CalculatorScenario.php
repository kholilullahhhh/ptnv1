<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CalculatorScenario extends Model
{
    use LogsActivity, SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'description',
        'module',
        'status',
        'commodity_id',
        'variety_id',
        'grade_id',
        'land_id',
        'farmer_id',
        'lot_id',
        'global_price_id',
        'exchange_rate_id',
        'price_formula_id',
        'inputs',
        'formula_version',
        'last_calculated_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'inputs' => 'array',
        'last_calculated_at' => 'datetime',
    ];

    public function result()
    {
        return $this->hasOne(CalculatorResult::class, 'scenario_id');
    }

    public function results()
    {
        return $this->hasMany(CalculatorResult::class, 'scenario_id');
    }

    public function snapshots()
    {
        return $this->hasMany(CalculatorResultSnapshot::class, 'scenario_id')->orderByDesc('version');
    }

    public function latestSnapshot()
    {
        return $this->hasOne(CalculatorResultSnapshot::class, 'scenario_id')->latestOfMany('version');
    }

    public function costItems()
    {
        return $this->hasMany(CalculatorCostItem::class, 'scenario_id');
    }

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

    public function land()
    {
        return $this->belongsTo(FarmerLand::class, 'land_id');
    }

    public function farmer()
    {
        return $this->belongsTo(User::class, 'farmer_id');
    }

    public function lot()
    {
        return $this->belongsTo(CoffeeLot::class, 'lot_id');
    }

    public function globalPrice()
    {
        return $this->belongsTo(GlobalPrice::class, 'global_price_id');
    }

    public function exchangeRate()
    {
        return $this->belongsTo(ExchangeRate::class, 'exchange_rate_id');
    }

    public function priceFormula()
    {
        return $this->belongsTo(PriceFormula::class, 'price_formula_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function offers()
    {
        return $this->hasMany(Offer::class, 'calculator_scenario_id');
    }
}
