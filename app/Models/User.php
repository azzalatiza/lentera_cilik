<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    // Model autentikasi yang terhubung ke tabel 'users' di database MySQL (role: admin, kader, orang_tua)
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'posyandu_id',
        'no_hp',
        'foto_profil',
        'is_active',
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
            'is_active' => 'boolean',
        ];
    }

    /**
     * Check if user has admin role.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user has kader role.
     */
    public function isKader(): bool
    {
        return $this->role === 'kader';
    }

    /**
     * Check if user has orang_tua role.
     */
    public function isOrangTua(): bool
    {
        return $this->role === 'orang_tua';
    }

    /**
     * Check if user matches given role(s).
     */
    public function hasRole(string|array $roles): bool
    {
        if (is_array($roles)) {
            return in_array($this->role, $roles, true);
        }

        return $this->role === $roles;
    }

    /**
     * Get associated orang tua profile if role is orang_tua.
     */
    public function orangTua(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(OrangTua::class, 'user_id');
    }

    /**
     * Get associated kader profile if role is kader.
     */
    public function kader(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Kader::class, 'user_id');
    }

    /**
     * Unit Posyandu tempat kader ditugaskan.
     */
    public function posyandu(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Posyandu::class, 'posyandu_id');
    }

    /**
     * Get activity logs initiated by user.
     */
    public function activityLogs(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ActivityLog::class, 'user_id');
    }
}
