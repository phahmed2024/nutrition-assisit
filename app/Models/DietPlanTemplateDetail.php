<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DietPlanTemplateDetail extends Model
{
    protected $table = 'diet_plan_template_details';

    protected $fillable = [
        'diet_plan_template_id',
        'item_id',
        'dose_form_id',
        'quant',
        'meal_id',
        'day_no',
    ];

    public function template()
    {
        return $this->belongsTo(DietPlanTemplate::class, 'diet_plan_template_id');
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

