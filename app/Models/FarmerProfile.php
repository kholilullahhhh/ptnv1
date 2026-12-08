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
}
