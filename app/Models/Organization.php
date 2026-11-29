<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Organization extends Model
{
    use LogsActivity, SoftDeletes;

    protected $fillable = [
        'user_id',
        'type',
        'name',
        'legal_name',
        'email',
        'phone',
        'address',
        'npwp',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }
}
