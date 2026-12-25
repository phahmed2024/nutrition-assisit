<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Food extends Model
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
        'water_g',
        'sod_mg',
        'pot_mg',
        'calc_mg',
        'phosp_mg',
        'mag_mg',
        'iron_mg',
        'zinc_mg',
        'cu_mg',
        'vit_a_ugRE',
        'vit_c_mg',
        'thiamin_mg',
        'riboflavin_mg',
        'cholesterol_mg',
    ];
    public $timestamps = false;

    public function foodCategory()
    {
        return $this->belongsTo(FoodCategory::class, 'food_category_id', 'id');
    }
    public function foodDoses()
    {
        return $this->hasMany(FoodDose::class);
    }
}
