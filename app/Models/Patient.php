<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Patient extends Model
{
    /** @use HasFactory<\Database\Factories\PlayerFactory> */
    use HasFactory;
    protected $fillable = [
        'user_id',
        'name',
        'date_of_birth',
        'race_id',
        'mobile',
        'email',
        'sex',
        'diabetic',
        'blood_pressure',
        'hyper_thyroid',
        'hypo_thyroid',
        'ckd',
        'akd',
        'heart_faliure',
        'git_disorders',
        'pre_sergery',
        'notes',
        'hepatic_patient',

    ];
    protected static function booted()
    {
        static::saving(function ($patient) {
            if ($patient->date_of_birth) {
                // Calculate age
                $patient->age = Carbon::parse($patient->date_of_birth)->age;

            }
        });

    }
    public function getAgeAttribute()
    {
        return Carbon::parse($this->date_of_birth)->age;
    }
    public function race()
    {
        return $this->belongsTo(Race::class, 'race_id', 'id');
    }
    public function visits()
    {
        return $this->hasMany(Visit::class, 'patient_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    // app/Models/Patient.php

public function getWeightProgress()
{
    $visitModel = new \App\Models\Visit();
    return $visitModel->getWeightProgressForPatient($this->id);
}
}
