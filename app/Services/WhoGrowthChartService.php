<?php

namespace App\Services;

use App\Models\Patient;
use App\Models\Visit;
use Carbon\Carbon;
use Carbon\CarbonInterface;

class WhoGrowthChartService
{
public function calculate( Patient $patient,?Visit $visit = null,?CarbonInterface $referenceDate = null): array
    {
        $dateOfBirth = $patient->date_of_birth;

        // Use the visit date when available; otherwise use today.
        $referenceDate ??= $visit?->created_at ?? now();

        if (!$dateOfBirth) {
            return [
                'available' => false,
                'message' => 'Patient date of birth is missing.',
                'age_months' => null,
                'bmi' => null,
                'indicators' => [],
            ];
        }

        $dob = Carbon::parse($dateOfBirth)->startOfDay();
        $date = Carbon::parse($referenceDate)->startOfDay();

        if ($dob->greaterThan($date)) {
            return [
                'available' => false,
                'message' => 'Date of birth cannot be after the visit date.',
                'age_months' => null,
                'bmi' => null,
                'indicators' => [],
            ];
        }

        // WHO age in completed days converted to months (30.4375 days/month).
        $ageMonths = $dob->diffInDays($date) / 30.4375;

        $height = (float) ($visit?->height_cm ?? 0);
        $weight = (float) ($visit?->weight_kg ?? 0);

        $bmi = null;

        if ($height > 0 && $weight > 0) {
            $heightM = $height / 100;
            $bmi = $weight / ($heightM * $heightM);
        }

        return [
            'available' => true,
            'age_months' => round($ageMonths, 2),
            'sex' => strtolower($patient->sex),
            'height_cm' => $height ?: null,
            'weight_kg' => $weight ?: null,
            'bmi' => $bmi ? round($bmi, 2) : null,
            'indicators' => [],
        ];
    }
}