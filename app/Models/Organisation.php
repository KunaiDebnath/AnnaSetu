<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organisation extends Model
{
    protected $fillable = [
        'name',
        'type',
        'email',
        'phone',
        'address',
        'city',
        'verification_status',
        'verified_by',
    ];

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'organisation_members'
        )->withPivot('role', 'status')
            ->withTimestamps();
    }

    public function donations()
    {
        return $this->hasMany(FoodDonation::class);
    }
}
