<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use App\Traits\LogsActivity;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'avatar',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ─────────────────────────────────────────────
    // Relasi
    // ─────────────────────────────────────────────

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Profil petani (jika user adalah farmer).
     * ── TAMBAHAN BARU ──
     */
    public function farmerProfile()
    {
        return $this->hasOne(FarmerProfile::class, 'user_id');
    }

    /**
     * Lahan milik petani (user dengan role farmer).
     */
    public function lands()
    {
        return $this->hasMany(FarmerLand::class, 'farmer_id');
    }

    public function farmerProfile()
    {
        return $this->hasOne(FarmerProfile::class, 'user_id');
    }

    public function organization()
    {
        return $this->hasOne(Organization::class, 'user_id');
    }

    // ─────────────────────────────────────────────
    // Scope
    // ─────────────────────────────────────────────

    /**
     * Scope: hanya user dengan role farmer.
     *
     * Pemakaian: User::farmers()->get()
     */
    public function scopeFarmers($query)
    {
        return $query->whereHas('role', fn ($q) => $q->where('slug', 'farmer'));
    }

    // ─────────────────────────────────────────────
    // Helper
    // ─────────────────────────────────────────────

    /**
     * Cek apakah user memiliki role tertentu.
     */
    public function hasRole(string $slug): bool
    {
        return $this->role && $this->role->slug === $slug;
    }

    // ─────────────────────────────────────────────
    // Permission
    // ─────────────────────────────────────────────

    public function hasPermission($menuSlug, $action)
    {
        if (! $this->role) return false;

        // Super Admin bypass
        if ($this->role->slug === 'super-admin') return true;

        $menu = $this->role->menus()->where('menus.slug', $menuSlug)->first();
        if (! $menu) return false;

        return (bool) $menu->pivot->{"can_{$action}"};
    }

    // ─────────────────────────────────────────────
    // JWT
    // ─────────────────────────────────────────────

    /**
     * Identifier yang disimpan di token JWT (claim "sub").
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Claim tambahan di token. Dikosongkan karena claim "client"
     * sudah ditambahkan dari controller login.
     */
    public function getJWTCustomClaims()
    {
        return [];
    }
}
