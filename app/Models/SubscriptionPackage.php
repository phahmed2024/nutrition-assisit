<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionPackage extends Model
{
    protected $fillable = [
       'subscription_type_id',
        'period_months',
        'price',
    ];
    public function subscriptionType()
    {
        return $this->belongsTo(SubscriptionType::class);
    }
}
