<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FarmerProfile extends Model
{
    use LogsActivity, SoftDeletes;

    protected $fillable = [
        'user_id',
        'farmer_group_id',
        'joined_at',
        'nik',
        'birth_date',
        'address',
        'phone',
        'bank_account',
        'is_complete',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'joined_at' => 'date',
        'is_complete' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function group()
    {
        return $this->belongsTo(FarmerGroup::class, 'farmer_group_id');
    }

    /**
     * Petani adalah ketua bila dia pemimpin kelompoknya.
     */
    public function isLeader(): bool
    {
        return $this->group !== null
            && (int) $this->group->leader_user_id === (int) $this->user_id;
    }

    /**
     * NIK hanya boleh terlihat oleh pemilik profilnya. Pengguna lain
     * (termasuk admin pada tampilan daftar) menerima bentuk tersamar
     * berisi 4 digit terakhir saja, mis. "********1234".
     */
    public function displayNik($viewer = null): ?string
    {
        if (! $this->nik) {
            return null;
        }

        $viewerId = $viewer ? (int) $viewer->id : (auth()->id() ? (int) auth()->id() : null);

        if ($viewerId === null) {
            try {
                $viewerId = auth('api')->id() ? (int) auth('api')->id() : null;
            } catch (\Throwable $e) {
                $viewerId = null;
            }
        }

        if ($viewerId !== null && $viewerId === (int) $this->user_id) {
            return $this->nik;
        }

        return strlen($this->nik) > 4
            ? '********' . substr($this->nik, -4)
            : '********';
    }

    /**
     * Accessor tampilan NIK untuk Blade/API: pemilik melihat aslinya,
     * orang lain melihat versi tersamar.
     */
    public function getNikDisplayAttribute(): ?string
    {
        return $this->displayNik();
    }
}
