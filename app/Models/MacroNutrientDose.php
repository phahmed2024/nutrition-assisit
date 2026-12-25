<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MacroNutrientDose extends Model
{
    protected $fillable = [
        'macro_nutrient_id',
        'dose_form_id',
        'amount'
    ];
    public function macroNutrient()
    {
        return $this->belongsTo(MacroNutrient::class);
    }
    public function doseForm()
    {
        return $this->belongsTo(DoseForm::class);
    }
    // Helper method to calculate nutrition for a given dose
    public function calculateNutrition($quantity = 1)
    {
        $food = $this->macroNutrient;
        $factor = ($this->amount * $quantity) / 100;
        
        return [
            'carbohydrates' => ($food->carbohydrates_g ?? 0) * $factor,
            'protein' => ($food->protein_g ?? 0) * $factor,
            'fat' => ($food->fat_g ?? 0) * $factor,
            'fiber' => ($food->fiber_g ?? 0) * $factor,
            'energy_kcal' => ($food->energy_kcal ?? 0) * $factor,
            'amount_g' => $this->amount * $quantity,
        ];
    }

    // Get the dose form name with amount
    public function getDisplayNameAttribute()
    {
        return $this->doseForm->name . ' (' . $this->amount . 'g = 100g)';
    }

    public $timestamps = false;
}
