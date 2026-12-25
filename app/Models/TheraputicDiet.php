<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TheraputicDiet extends Model
{
    //
    public $timestamps = false;


    public function servingPresets()
    {
        return $this->hasMany(ServingPreset::class);
    }
}
