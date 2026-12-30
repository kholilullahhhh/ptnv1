<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class CalculatorParameter extends Model
{
    use LogsActivity;

    public const CATEGORIES = [
        'konversi' => 'Konversi & Default',
        'budidaya' => 'Budidaya',
        'panen' => 'Panen',
        'pascapanen' => 'Pascapanen & Pengolahan',
        'operasional' => 'Operasional Tetap',
        'pasar' => 'Pasar & Kurs',
        'distribusi' => 'Distribusi Nilai',
    ];

    protected $fillable = [
        'code',
        'name',
        'category',
        'basis',
        'unit',
        'value_type',
        'current_value',
        'source',
        'effective_date',
        'is_active',
        'sort_order',
        'notes',
    ];

    protected $casts = [
        'current_value' => 'decimal:6',
        'effective_date' => 'date',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::created(function (self $parameter) {
            if (! $parameter->versions()->exists()) {
                $parameter->versions()->create([
                    'version' => 1,
                    'value' => $parameter->current_value,
                    'previous_value' => null,
                    'effective_date' => $parameter->effective_date,
                    'source' => $parameter->source,
                    'notes' => 'Nilai awal parameter',
                    'changed_by' => Auth::id(),
                ]);
            }
        });

        static::updated(function (self $parameter) {
            $oldValue = $parameter->getOriginal('current_value');
            if (abs((float) $oldValue - (float) $parameter->current_value) < 0.000001) {
                return;
            }

            $nextVersion = ((int) $parameter->versions()->max('version')) + 1;

            $parameter->versions()->create([
                'version' => $nextVersion,
                'value' => $parameter->current_value,
                'previous_value' => $oldValue,
                'effective_date' => $parameter->effective_date,
                'source' => $parameter->source,
                'notes' => request()->input('change_notes') ?: 'Perubahan nilai parameter',
                'changed_by' => Auth::id(),
            ]);
        });
    }

    public function versions()
    {
        return $this->hasMany(CalculatorParameterVersion::class, 'parameter_id')->orderByDesc('version');
    }

    public function latestVersion()
    {
        return $this->hasOne(CalculatorParameterVersion::class, 'parameter_id')->latestOfMany('version');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeCategory($query, ?string $category)
    {
        return $query->when($category, fn ($q) => $q->where('category', $category));
    }
}
