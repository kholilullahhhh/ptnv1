<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CoffeeProcessing extends Model
{
    use LogsActivity, SoftDeletes;

    public const PROCESS_TYPES = [
        'fine_robusta' => 'Fine Robusta',
        'robusta_6_1' => 'Robusta 6.1',
    ];

    public const METHODS = ['natural', 'washed', 'honey', 'wet-hulled'];

    public const STATUSES = ['processed', 'qc_passed', 'qc_failed', 'in_warehouse'];

    protected $fillable = [
        'code',
        'processor_id',
        'source_lot_id',
        'output_lot_id',
        'cooperative_id',
        'process_type',
        'method',
        'input_kg',
        'output_kg',
        'yield_percent',
        'status',
        'qc_score',
        'qc_grade_id',
        'qc_notes',
        'qc_completed_at',
        'handed_over_at',
        'location',
        'started_at',
        'completed_at',
        'notes',
    ];

    protected $casts = [
        'input_kg' => 'decimal:2',
        'output_kg' => 'decimal:2',
        'yield_percent' => 'decimal:2',
        'qc_score' => 'decimal:2',
        'qc_completed_at' => 'datetime',
        'handed_over_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function processor()
    {
        return $this->belongsTo(User::class, 'processor_id');
    }

    public function sourceLot()
    {
        return $this->belongsTo(CoffeeLot::class, 'source_lot_id')->withTrashed();
    }

    public function outputLot()
    {
        return $this->belongsTo(CoffeeLot::class, 'output_lot_id')->withTrashed();
    }

    public function cooperative()
    {
        return $this->belongsTo(User::class, 'cooperative_id');
    }

    public function qcGrade()
    {
        return $this->belongsTo(CoffeeGrade::class, 'qc_grade_id');
    }

    public function intake()
    {
        return $this->hasOne(WarehouseIntake::class, 'processing_id');
    }

    public function getProcessTypeLabelAttribute(): string
    {
        return self::PROCESS_TYPES[$this->process_type] ?? ucfirst(str_replace('_', ' ', (string) $this->process_type));
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'processed' => 'Sudah Diproses',
            'qc_passed' => 'Lolos QC',
            'qc_failed' => 'Gagal QC',
            'in_warehouse' => 'Di Gudang Koperasi',
            default => ucfirst(str_replace('_', ' ', (string) $this->status)),
        };
    }
}
