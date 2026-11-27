<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonationRequest extends Model
{
    protected $fillable = [
        'food_donation_id',
        'ngo_organisation_id',
        'requested_by',
        'requested_quantity',
        'purpose',
        'status',
    ];

    public function donation()
    {
        return $this->belongsTo(FoodDonation::class, 'food_donation_id');
    }

    public function ngo()
    {
        return $this->belongsTo(
            Organisation::class,
            'ngo_organisation_id'
        );
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }
}
