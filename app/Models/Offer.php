<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Offer extends Model
{
    use LogsActivity, SoftDeletes;

    public const STATUSES = ['draft', 'pending', 'accepted', 'rejected', 'expired', 'cancelled'];

    protected $fillable = [
        'code', 'direction', 'offerer_id', 'receiver_id', 'lot_id', 'commodity_id',
        'variety_id', 'grade_id', 'quantity_kg', 'unit_price', 'currency', 'total_amount',
        'status', 'valid_until', 'notes', 'accepted_at', 'transaction_id',
        'calculator_scenario_id', 'calculator_snapshot_id',
    ];

    protected $casts = [
        'quantity_kg' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'valid_until' => 'date',
        'accepted_at' => 'datetime',
    ];

    public function offerer()
    {
        return $this->belongsTo(User::class, 'offerer_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function lot()
    {
        return $this->belongsTo(CoffeeLot::class, 'lot_id');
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

    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }

    public function calculatorScenario()
    {
        return $this->belongsTo(CalculatorScenario::class, 'calculator_scenario_id');
    }

    public function calculatorSnapshot()
    {
        return $this->belongsTo(CalculatorResultSnapshot::class, 'calculator_snapshot_id');
    }
}
