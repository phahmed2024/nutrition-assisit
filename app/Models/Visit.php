<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Visit extends Model
{
    protected $guarded = [];

    public function activityLevel(): BelongsTo
    {
        return $this->belongsTo(ActivityLevel::class, 'activity_level_id');
    }

    public function ascitisLevel(): BelongsTo
    {
        return $this->belongsTo(AscitisLevel::class, 'ascitis_level_id');
    }

    public function edemaLevel(): BelongsTo
    {
        return $this->belongsTo(EdemaLevel::class, 'edema_level_id');
    }
    public function obesityStatus(): BelongsTo
    {
        return $this->belongsTo(ObesityStatus::class, 'obesity_status_id');
    }

    public function lactatingPeriod(): BelongsTo
    {
        return $this->belongsTo(LactatingPeriod::class, 'lactating_period_id');
    }

    public function pregnantPeriod(): BelongsTo
    {
        return $this->belongsTo(PregnantPeriod::class, 'pregnant_period_id');
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }
    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }
    public function dietPlan()
    {
        return $this->hasOne(DietPlan::class);
    }
    public function getWeightProgressForPatient($patientId)
    {
        $lastTwoVisits = Visit::where('patient_id', $patientId)
            ->whereNotNull('weight_kg')
            ->orderBy('created_at', 'desc')
            ->take(2)
            ->get();

        if ($lastTwoVisits->count() < 2) {
            return null;
        }

        $latest = $lastTwoVisits[0];
        $previous = $lastTwoVisits[1];

        // Calculate weight difference
        $totalDifference  = $latest->weight_kg - $previous->weight_kg;

        // Calculate days between visits

        $daysBetween = (int) floor(abs($latest->created_at->diffInDays($previous->created_at)));
        if ($daysBetween == 0) {
            return null; // Can't calculate progress for same day
        }
        // Calculate status first
        $status = $this->getProgressStatus($totalDifference, $daysBetween);
        return (object) [
            'total_progress' => round($totalDifference, 2), // in kg
            'days_between' => $daysBetween,
            'latest_weight' => $latest->weight_kg,
            'previous_weight' => $previous->weight_kg,
            'latest_date' => $latest->created_at->format('d M Y'),
            'previous_date' => $previous->created_at->format('d M Y'),
            'status' =>  $status
        ];
    }

    private function getProgressStatus($totalDifference, $daysBetween)
    {
        $weeklyRate = ($totalDifference / $daysBetween) * 7;

        if ($weeklyRate < -1) {
            return 'Rapid Weight Loss';
        }
        if ($weeklyRate < -0.5) {
            return 'Weight Loss';
        }
        if ($weeklyRate < -0.2) {
            return 'Mild Weight Loss';
        }
        if (abs($weeklyRate) <= 0.2) {
            return 'Maintained';
        }
        if ($weeklyRate < 0.5) {
            return 'Mild Weight Gain';
        }
        if ($weeklyRate < 1) {
            return 'Weight Gain';
        }
        return 'Rapid Weight Gain';
    }
    public function whoGrowthAssessment(): HasOne
    {
        return $this->hasOne(WhoGrowthAssessment::class);
    }
}
