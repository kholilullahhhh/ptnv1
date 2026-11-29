<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CoffeeCommodity extends Model
{
    use LogsActivity;

    protected $fillable = [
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
            $model->slug = $model->slug ?: Str::slug($model->name);
        });
    }

    public function varieties()
    {
        return $this->hasMany(CoffeeVariety::class, 'commodity_id');
    }

    public function grades()
    {
        return $this->hasMany(CoffeeGrade::class, 'commodity_id');
    }
}
