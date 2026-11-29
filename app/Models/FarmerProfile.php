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
        'nik',
        'birth_date',
        'address',
        'phone',
        'bank_account',
        'is_complete',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'is_complete' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
