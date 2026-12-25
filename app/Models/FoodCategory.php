<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodCategory extends Model
{
    //
    public $timestamps = false;

    public function foods()
    {
        return $this->hasMany(Food::class);
    }
      public function MainFoodCategory()
    {
        return $this->belongsTo(MainFoodCategory::class);
    }
     public function exchangeListItems()
    {
        return $this->hasMany(ExchangeListItem::class);
    }

}
