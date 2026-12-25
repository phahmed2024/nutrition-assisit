<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MacroNutrient extends Model
{
   protected $table = 'foods';
    
    protected $fillable = [
        'name',
        'ar_name',
        'food_category_id',
        'carbohydrates_g',
        'protein_g',
        'fat_g',
        'ash_g',
        'fiber_g',
        'energy_kcal',
    
    ];
    public $timestamps = false;

    public function foodCategory()
    {
        return $this->belongsTo(FoodCategory::class, 'food_category_id', 'id');
    }
    public function macroNutrientDoses()
    {
        return $this->hasMany(MacroNutrientDose::class);
    }
}
