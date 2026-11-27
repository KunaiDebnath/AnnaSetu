<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';

    public const ROLE_ORGANIZATION = 'organization';

    public const ROLE_NGO = 'ngo';

    public const ROLES = [
        self::ROLE_ADMIN,
        self::ROLE_ORGANIZATION,
        self::ROLE_NGO,
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Generic role check: $user->hasRole('ngo') or $user->hasRole('ngo', 'admin')
    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isOrganization(): bool
    {
        return $this->role === self::ROLE_ORGANIZATION;
    }

    public function isNgo(): bool
    {
        return $this->role === self::ROLE_NGO;
    }

    public function organisations()
    {
        return $this->belongsToMany(Organisation::class, 'organisation_members')
            ->withPivot('role', 'status')
            ->withTimestamps();
    }

    public function foodDonations()
    {
        return $this->hasMany(FoodDonation::class, 'created_by');
    }
}
