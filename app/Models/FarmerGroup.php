<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FarmerGroup extends Model
{
    use LogsActivity, SoftDeletes;

    protected $fillable = [
        'name',
        'leader_user_id',
        'address',
        'village',
        'district',
        'phone',
        'founded_at',
        'status',
        'notes',
    ];

    protected $casts = [
        'founded_at' => 'date',
    ];

    public function leader()
    {
        return $this->belongsTo(User::class, 'leader_user_id');
    }

    public function profiles()
    {
        return $this->hasMany(FarmerProfile::class, 'farmer_group_id');
    }

    /**
     * Alias dari profiles() — dipakai controller/resource mobile
     * (withCount('members')).
     */
    public function members()
    {
        return $this->hasMany(FarmerProfile::class, 'farmer_group_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Label lokasi kelompok, mis. "Desa Gunung Terang, Lampung Barat".
     */
    public function locationLabel(): string
    {
        $parts = array_filter([$this->village, $this->district]);

        return $parts === [] ? '-' : implode(', ', $parts);
    }
}