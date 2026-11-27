<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodDonation extends Model
{
    protected $fillable = [
        'organisation_id',
        'created_by',
        'title',
        'food_category',
        'quantity',
        'unit',
        'prepared_at',
        'expires_at',
        'pickup_address',
        'pickup_instructions',
        'storage_condition',
        'status',
    ];

    public function organisation()
    {
        return $this->belongsTo(Organisation::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function requests()
    {
        return $this->hasMany(DonationRequest::class, 'food_donation_id');
    }

    public function approvedRequest()
    {
        return $this->hasOne(DonationRequest::class, 'food_donation_id')->where('status', 'approved');
    }
}
