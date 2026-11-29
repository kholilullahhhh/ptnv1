<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Histori kalkulasi harga indikatif — append-only.
 * TIDAK PERNAH menjadi harga transaksi (business rule #10).
 */
class PriceCalculation extends Model
{
    protected $fillable = [
        'formula_id',
        'global_price_id',
        'exchange_rate_id',
        'lot_id',
        'commodity_id',
        'grade_id',
        'quantity_kg',
        'inputs',
        'indicative_price',
        'currency',
        'calculated_at',
        'created_by',
    ];

    protected $casts = [
        'inputs' => 'array',
        'quantity_kg' => 'decimal:2',
        'indicative_price' => 'decimal:2',
        'calculated_at' => 'datetime',
    ];

    public function formula()
    {
        return $this->belongsTo(PriceFormula::class, 'formula_id');
    }

    public function globalPrice()
    {
        return $this->belongsTo(GlobalPrice::class, 'global_price_id');
    }

    public function exchangeRate()
    {
        return $this->belongsTo(ExchangeRate::class, 'exchange_rate_id');
    }

    public function lot()
    {
        return $this->belongsTo(CoffeeLot::class, 'lot_id');
    }

    public function commodity()
    {
        return $this->belongsTo(CoffeeCommodity::class, 'commodity_id');
    }

    public function grade()
    {
        return $this->belongsTo(CoffeeGrade::class, 'grade_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
