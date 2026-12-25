<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PresetDetail extends Model
{
     public $timestamps = false;
    protected $fillable = [
        'serving_preset_id','food_category_id','serving_units'];
      public function FoodCategory()
     {
         return $this->belongsTo(FoodCategory::class, 'food_category_id', 'id');
     }
      public function servingPreset()
    {
        return $this->belongsTo(ServingPreset::class, 'serving_preset_id');
    }
}
