<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExchangeListItem extends Model
{
    protected $fillable = [
        'name',
        'ar_name',
        'food_category_id',
        'starch_serv_count',
        'veg_serv_count',
        'fruits_serv_count',
        'legumes_serv_count',
        'meat_serv_count',
        'milk_serv_count',
        'fat_serv_count'
            // Add any other fields that should be mass assignable
    ];
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($item) {
            if ($item->dietPlanDetails()->exists()) {
                $planNames = $item->getUsedInDietPlans();
                throw new \Exception('Cannot delete this item as it is being used in diet plans: ' . $planNames);
            }
        });
    }
    public function foodCategory()
    {
        return $this->belongsTo(FoodCategory::class);
    }
    public function exchangeListItemDoses()
    {
        return $this->hasMany(ExchangeListItemDose::class);
    }
     public function dietPlanDetails()
    {
        return $this->hasMany(DietPlanDetail::class, 'item_id');
    }
     public function isUsedInDietPlans()
    {
        return $this->dietPlanDetails()->exists();
    }

    public function getUsedInDietPlans()
    {
        return $this->dietPlanDetails()
            ->with('dietPlan')
            ->get()
            ->map(function($detail) {
                return $detail->dietPlan->id ?? 'Unknown Plan';
            })
            ->unique()
            ->implode(', ');
    }
    public $timestamps = false;
}
