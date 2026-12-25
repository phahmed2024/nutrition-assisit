<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DietPlan extends Model
{

    protected $table = 'diet_plans';


    protected $fillable = [
        'visit_id',
        'type',
        'entry_type',
        'theraputic_diet_id',
        'total_cal',
        'target_cal',
        'serving_counts'
    ];

    public function visit()
    {
        return $this->belongsTo(Visit::class);
    }

    public function theraputicDiet()
    {
        return $this->belongsTo(TheraputicDiet::class);
    }

    public function details()
    {
        return $this->hasMany(DietPlanDetail::class);
    }
    public function mealNotes()
{
    return $this->hasMany(DietPlanMealNote::class);
}
    protected $casts = [
        'serving_counts' => 'array',
    ];
}
