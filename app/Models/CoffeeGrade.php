<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class CoffeeGrade extends Model
{
    use LogsActivity;

    protected $fillable = [
        'commodity_id',
        'code',
        'name',
        'min_score',
        'max_score',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'min_score' => 'decimal:2',
        'max_score' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function commodity()
    {
        return $this->belongsTo(CoffeeCommodity::class, 'commodity_id');
    }
}
