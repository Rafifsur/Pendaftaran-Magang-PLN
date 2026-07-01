<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'last_login',
        'profile_photo',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login' => 'datetime',
        'is_active' => 'boolean',
    ];

    // Role checking methods
    public function isAdmin()
    {
        return in_array($this->role, ['admin', 'superadmin']);
    }

    public function isSuperAdmin()
    {
        return $this->role === 'superadmin';
    }

    public function isUser()
    {
        return $this->role === 'user';
    }

    // Relationships
    public function pendaftaran()
    {
        return $this->hasMany(Pendaftaran::class);
    }

    public function reviewedApplications()
    {
        return $this->hasMany(Pendaftaran::class, 'reviewed_by');
    }

    public function adminActivities()
    {
        return $this->hasMany(AdminActivity::class, 'admin_id');
    }

    // Scopes
    public function scopeAdmins($query)
    {
        return $query->whereIn('role', ['admin', 'superadmin']);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeUsers($query)
    {
        return $query->where('role', 'user');
    }
}
