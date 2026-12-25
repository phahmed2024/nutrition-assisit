<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DietPlanMealNote extends Model
{
    protected $fillable = [
        'diet_plan_id',
        'meal_id',
        'note',
    ];

    public function dietPlan()
    {
        return $this->belongsTo(DietPlan::class);
    }
}