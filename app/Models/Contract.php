<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contract extends Model
{
    use LogsActivity, SoftDeletes;

    public const STATUSES = ['draft', 'active', 'partially_fulfilled', 'fulfilled', 'cancelled', 'expired'];

    protected $fillable = [
        'code', 'rfq_id', 'rfq_offer_id', 'buyer_id', 'seller_id', 'commodity_id', 'grade_id',
        'quantity_kg', 'unit_price', 'currency', 'total_value', 'start_date', 'end_date',
        'fulfilled_quantity_kg', 'payment_terms', 'status',
    ];

    protected $casts = [
        'quantity_kg' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'total_value' => 'decimal:2',
        'fulfilled_quantity_kg' => 'decimal:2',
        'payment_terms' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function commodity()
    {
        return $this->belongsTo(CoffeeCommodity::class, 'commodity_id');
    }

    public function grade()
    {
        return $this->belongsTo(CoffeeGrade::class, 'grade_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'contract_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'contract_id');
    }
}
