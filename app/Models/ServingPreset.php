<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServingPreset extends Model
{
    //
     public $timestamps = false;
    protected $fillable = [
        'theraputic_diet_id','total_cal'];

       public function presetDetails()
    {
        return $this->hasMany(PresetDetail::class, 'serving_preset_id');
    }
     public function theraputicDiet()
     {
         return $this->belongsTo(TheraputicDiet::class, 'theraputic_diet_id', 'id');
     }
}
