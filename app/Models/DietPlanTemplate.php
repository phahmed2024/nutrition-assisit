<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DietPlanTemplate extends Model
{
    protected $table = 'diet_plan_templates';

    protected $fillable = [
        'user_id',
        'title',
        'type',
        'entry_type',
        'theraputic_diet_id',
        'target_cal',
        'total_cal',
        'serving_counts',
    ];

    protected $casts = [
        'serving_counts' => 'array',
    ];

    public function details()
    {
        return $this->hasMany(DietPlanTemplateDetail::class);
    }

    public function mealNotes()
    {
        return $this->hasMany(DietPlanTemplateMealNote::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function theraputicDiet()
    {
        return $this->belongsTo(TheraputicDiet::class);
    }
}
