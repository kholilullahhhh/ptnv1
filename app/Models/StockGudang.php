<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockGudang extends Model
{
    protected $table = 'stok_gudang';

    protected $fillable = [
        'id_klon',
        'id_petani',
        'id_kelompok',
        'harga',
        'qty',
        'lokasi',
        'satuan',
        'status',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'qty' => 'decimal:2',
    ];

    public function klon(): BelongsTo
    {
        return $this->belongsTo(CoffeeVariety::class, 'id_klon');
    }

    /** Alias relasi agar konsisten dengan penamaan lama (variety). */
    public function variety(): BelongsTo
    {
        return $this->klon();
    }

    public function petani(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_petani');
    }

    public function kelompok(): BelongsTo
    {
        return $this->belongsTo(FarmerGroup::class, 'id_kelompok');
    }
}
