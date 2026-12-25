<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = [
        'subscription_package_id',
        'duration_months',
        'price',
        'user_id',
        'payment_details',
    ];
    public function subscriptionPackage()
    {
        return $this->belongsTo(SubscriptionPackage::class, 'subscription_package_id');
    }
 
    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
