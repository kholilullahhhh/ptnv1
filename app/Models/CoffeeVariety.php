<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CoffeeVariety extends Model
{
    use LogsActivity;

    // Tabel master klon kopi (sebelumnya coffee_varieties).
    protected $table = 'clones';

    protected $fillable = [
        'commodity_id',
        'klon',
        'name',
        'slug',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $model) {
            $model->slug = $model->slug ?: Str::slug($model->klon ?? $model->name);
        });
    }

    /** Alias kompatibilitas: kode lama memakai $variety->name untuk nama klon. */
    public function getNameAttribute(): ?string
    {
        return $this->attributes['klon'] ?? null;
    }

    public function setNameAttribute($value): void
    {
        $this->attributes['klon'] = $value;
    }

    public function commodity()
    {
        return $this->belongsTo(CoffeeCommodity::class, 'commodity_id');
    }
}
