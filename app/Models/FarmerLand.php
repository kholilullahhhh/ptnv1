<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class FarmerLand extends Model
{
    use LogsActivity, SoftDeletes;

    public const STATUSES = ['draft', 'submitted', 'verified', 'rejected', 'revision'];

    /**
     * Status warna polygon pada peta (2D visualization).
     * Pending = draft/submitted (kuning), Verified = hijau,
     * Rejected = merah, Revision = oranye.
     */
    public const MAP_COLORS = [
        'draft' => '#FFC107',
        'submitted' => '#FFB300',
        'verified' => '#28A745',
        'rejected' => '#DC3545',
        'revision' => '#FD7E14',
    ];

    public const STATUS_LABELS = [
        'draft' => 'Pending',
        'submitted' => 'Menunggu Verifikasi',
        'verified' => 'Terverifikasi',
        'rejected' => 'Ditolak',
        'revision' => 'Perlu Revisi',
    ];

    protected $fillable = [
        'land_code',
        'farmer_id',
        'name',
        'address',
        'description',
        'latitude',
        'longitude',
        'area_hectares',
        'boundary_geojson',
        'centroid_latitude',
        'centroid_longitude',
        'calculated_area_sqm',
        'calculated_area_hectare',
        'plant_count',
        'detail_geojson',
        'boundary_updated_at',
        'variety_id',
        'planting_year',
        'altitude_mdpl',
        'photos',
        'status',
        'submitted_at',
        'completed_by',
        'completed_at',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'area_hectares' => 'decimal:2',
        'boundary_geojson' => 'array',
        'centroid_latitude' => 'decimal:7',
        'centroid_longitude' => 'decimal:7',
        'calculated_area_sqm' => 'decimal:2',
        'calculated_area_hectare' => 'decimal:4',
        'plant_count' => 'integer',
        'altitude_mdpl' => 'decimal:2',
        'detail_geojson' => 'array',
        'boundary_updated_at' => 'datetime',
        'photos' => 'array',
        'submitted_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (FarmerLand $land) {
            if (empty($land->land_code)) {
                $land->land_code = static::generateLandCode();
            }
        });
    }

    public static function generateLandCode(): string
    {
        do {
            $code = 'LH-' . now()->format('ym') . '-' . Str::upper(Str::random(6));
        } while (static::withTrashed()->where('land_code', $code)->exists());

        return $code;
    }

    public function farmer()
    {
        return $this->belongsTo(User::class, 'farmer_id');
    }

    public function variety()
    {
        return $this->belongsTo(CoffeeVariety::class, 'variety_id');
    }

    public function completedBy()
    {
        return $this->belongsTo(User::class, 'completed_by');
    }

    /**
     * Label ketinggian lahan, mis. "1.250 mdpl". Null bila belum diisi.
     */
    public function getAltitudeLabelAttribute(): ?string
    {
        if ($this->altitude_mdpl === null) {
            return null;
        }

        return number_format((float) $this->altitude_mdpl, 0, ',', '.') . ' mdpl';
    }

    /**
     * Data lahan dianggap lengkap jika collector sudah mencatat varietas
     * dan luas terukur/polygon. Petani tidak perlu mengisi field ini.
     */
    public function getIsDataCompleteAttribute(): bool
    {
        if ($this->variety_id === null) {
            return false;
        }

        return $this->hasBoundary() || (float) $this->area_hectares > 0;
    }

    /**
     * Lahan sudah dipegang collector dan belum selesai diverifikasi.
     */
    public function hasActiveAssignment(): bool
    {
        if ($this->relationLoaded('assignments')) {
            return $this->assignments
                ->contains(fn (CollectorAssignment $assignment) => in_array($assignment->status, ['assigned', 'in_progress'], true));
        }

        return $this->assignments()
            ->whereIn('status', ['assigned', 'in_progress'])
            ->exists();
    }

    public function assignments()
    {
        return $this->hasMany(CollectorAssignment::class, 'land_id');
    }

    public function verifications()
    {
        return $this->hasMany(LandVerification::class, 'land_id');
    }

    public function reports()
    {
        return $this->hasMany(CollectorReport::class, 'land_id');
    }

    public function harvests()
    {
        return $this->hasMany(CoffeeHarvest::class, 'land_id');
    }

    public function scopeOwnedBy($query, int $userId)
    {
        return $query->where('farmer_id', $userId);
    }

    public function scopeAssignedTo($query, int $collectorId)
    {
        return $query->whereHas('assignments', fn ($q) => $q->where('collector_id', $collectorId));
    }

    public function hasBoundary(): bool
    {
        return is_array($this->boundary_geojson) && ! empty($this->boundary_geojson);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst((string) $this->status);
    }

    public function getMapColorAttribute(): string
    {
        return self::MAP_COLORS[$this->status] ?? '#6C757D';
    }

    public function getDisplayAreaHectareAttribute(): float
    {
        return (float) ($this->calculated_area_hectare ?? $this->area_hectares ?? 0);
    }
}
