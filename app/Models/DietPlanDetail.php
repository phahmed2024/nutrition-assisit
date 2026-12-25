<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DietPlanDetail extends Model
{


    protected $table = 'diet_plan_details';

    protected $fillable = [
        'diet_plan_id',
        'item_id',
        'dose_form_id',
        'quant',
        'meal_id',
        'day_no'
    ];

    public function dietPlan()
    {
        return $this->belongsTo(DietPlan::class);
    }


    public function exchangeListItem()
    {
        return $this->belongsTo(ExchangeListItem::class, 'item_id');
    }
    public function food()
    {
        return $this->belongsTo(Food::class, 'item_id');
    }
}
