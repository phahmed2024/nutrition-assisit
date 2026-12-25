<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoseForm extends Model
{
     public $timestamps = false;
     public function sourceEquivalents()
    {
        return $this->hasMany(DoseEquivalent::class, 'source_dose_id');
    }

    public function targetEquivalents()
    {
        return $this->hasMany(DoseEquivalent::class, 'target_dose_id');
    }

    public function itemDoses()
    {
        return $this->hasMany(ExchangeListItemDose::class);
    }
     public function foodDoses()
    {
        return $this->hasMany(FoodDose::class);
    }
}
