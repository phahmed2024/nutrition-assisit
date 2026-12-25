<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class DoseEquivalent extends Model
{
    protected $table = 'dose_equivalents';
    protected $fillable = ['source_dose_id', 'target_dose_id', 'ratio'];

    public function sourceDose()
    {
        return $this->belongsTo(DoseForm::class, 'source_dose_id');
    }

    public function targetDose()
    {
        return $this->belongsTo(DoseForm::class, 'target_dose_id');
    }
}