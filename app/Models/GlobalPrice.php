<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

/**
 * Harga acuan global — DATA INDIKATIF, bukan harga transaksi.
 */
class GlobalPrice extends Model
{
    use LogsActivity;

    protected $fillable = [
        'commodity_id',
        'variety_id',
        'source',
        'price',
        'currency',
        'unit',
        'effective_date',
        'fetched_at',
        'status',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'price' => 'decimal:6',
        'effective_date' => 'date',
        'fetched_at' => 'datetime',
    ];

    public function commodity()
    {
        return $this->belongsTo(CoffeeCommodity::class, 'commodity_id');
    }

    public function variety()
    {
        return $this->belongsTo(CoffeeVariety::class, 'variety_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function calculations()
    {
        return $this->hasMany(PriceCalculation::class, 'global_price_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
