<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DietPlanTemplateMealNote extends Model
{
    protected $table = 'diet_plan_template_meal_notes';

    protected $fillable = [
        'diet_plan_template_id',
        'meal_id',
        'note',
    ];

    public function template()
    {
        return $this->belongsTo(DietPlanTemplate::class, 'diet_plan_template_id');
    }
}

