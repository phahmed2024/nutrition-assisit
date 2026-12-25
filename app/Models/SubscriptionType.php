<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionType extends Model
{
    //

    public $timestamps = false;

    public function subscriptionPackages()
    {
        return $this->hasMany(SubscriptionPackage::class);
    }

}
