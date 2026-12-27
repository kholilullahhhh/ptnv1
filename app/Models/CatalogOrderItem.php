<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogOrderItem extends Model
{
    protected $fillable = [
        'catalog_order_id',
        'product_id',
        'product_name',
        'product_sku',
        'product_slug',
        'unit',
        'unit_price',
        'quantity',
        'subtotal',
        'weight_grams',
        'image',
    ];

    protected $casts = [
        'unit_price' => 'integer',
        'quantity' => 'integer',
        'subtotal' => 'integer',
        'weight_grams' => 'integer',
    ];

    public function order()
    {
        return $this->belongsTo(CatalogOrder::class, 'catalog_order_id');
    }

    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id');
    }
}
