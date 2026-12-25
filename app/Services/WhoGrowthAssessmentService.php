<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use InvalidArgumentException;

class WhoGrowthAssessmentService
{
    /**
     * Calculate exact age in days and completed months.
     */
    public function calculateAge(
        string $dateOfBirth,
        string $measurementDate
    ): array {
        $dob = CarbonImmutable::parse($dateOfBirth)->startOfDay();

        $measurement = CarbonImmutable::parse($measurementDate)
            ->startOfDay();

        if ($measurement->lt($dob)) {
            throw new InvalidArgumentException(
                'Measurement date cannot be before date of birth.'
            );
        }

        $completedMonths = 0;

        while (
            $dob->addMonthsNoOverflow($completedMonths + 1)
                ->lte($measurement)
        ) {
            $completedMonths++;
        }

        return [
            'age_days' => (int) $dob->diffInDays($measurement),
            'completed_months' => $completedMonths,
        ];
    }

    /**
     * Select the appropriate WHO growth reference.
     */
    public function getReferenceStandard(int $completedMonths): string
    {
        if ($completedMonths < 0) {
            throw new InvalidArgumentException('Invalid age.');
        }

        if ($completedMonths <= 60) {
            return 'who2006';
        }

        if ($completedMonths <= 228) {
            return 'who2007';
        }

        return 'outside_reference';
    }
    public function getSexReference(string $sex): string
    {
        return match (strtolower(trim($sex))) {
            'male' => 'boys',
            'female' => 'girls',
            default => throw new InvalidArgumentException(
                'Patient sex must be Male or Female.'
            ),
        };
    }

    public function calculateHeightForAge(
        string $sex,
        int $ageDays,
        int $completedMonths,
        float $heightCm,
        string $standard,
        ?bool $isUnderTwo = null
    ): array {
        if ($heightCm <= 0) {
            throw new InvalidArgumentException('Invalid height.');
        }

        $referenceService = app(WhoGrowthReferenceService::class);
        $calculationService = app(WhoGrowthCalculationService::class);

        $sexReference = $this->getSexReference($sex);
        $referenceHeightCm = $heightCm;

        // Clinic measures standing height.
        // WHO 2006 under 2 years requires length-equivalent height.
        if ($standard === 'who2006' && ($isUnderTwo ?? ($ageDays < 730))) {
            $referenceHeightCm += 0.7;
        }

        if ($standard === 'who2006') {
            $reference = $referenceService->getWho2006Parameters(
                'hfa',
                $sexReference,
                $ageDays
            );

            $zscore = $calculationService->calculateZScore(
                $referenceHeightCm,
                $reference
            );
        } elseif ($standard === 'who2007') {
            $ageMonths = $ageDays / 30.4375;

            $reference = $referenceService->getParameters(
                'hfa',
                $sexReference,
                $ageMonths
            );

            $zscore = $calculationService->calculateZScore(
                $referenceHeightCm,
                $reference
            );
        } else {
            throw new InvalidArgumentException(
                'Unsupported WHO reference standard.'
            );
        }

        return [
            'indicator' => 'hfa',
            'zscore' => $zscore,
            'plausibility_flag' => $calculationService
                ->getPlausibilityFlag('hfa', $zscore),
            'reference' => $standard,
        ];
    }
    public function calculateWeightForAge(
        string $sex,
        int $ageDays,
        int $completedMonths,
        float $weightKg,
        string $standard
    ): array {
        if ($weightKg <= 0) {
            throw new InvalidArgumentException('Invalid weight.');
        }

        $referenceService = app(WhoGrowthReferenceService::class);
        $calculationService = app(WhoGrowthCalculationService::class);

        $sexReference = $this->getSexReference($sex);

        if ($standard === 'who2006') {
            $reference = $referenceService->getWho2006Parameters(
                'wfa',
                $sexReference,
                $ageDays
            );
        } elseif ($standard === 'who2007' && $completedMonths <= 120) {
            $ageMonths = $ageDays / 30.4375;

            $reference = $referenceService->getParameters(
                'wfa',
                $sexReference,
                $ageMonths
            );
        } else {
            throw new InvalidArgumentException(
                'Weight-for-age is not available for this age or reference.'
            );
        }

        $zscore = $calculationService->calculateZScore(
            $weightKg,
            $reference,
            true
        );

        return [
            'indicator' => 'wfa',
            'zscore' => $zscore,
            'plausibility_flag' => $calculationService
                ->getPlausibilityFlag('wfa', $zscore),
            'reference' => $standard,
        ];
    }

    public function calculateBmiForAge(
        string $sex,
        int $ageDays,
        int $completedMonths,
        float $bmi,
        string $standard
    ): array {
        if ($bmi <= 0) {
            throw new InvalidArgumentException('Invalid BMI.');
        }

        $referenceService = app(WhoGrowthReferenceService::class);
        $calculationService = app(WhoGrowthCalculationService::class);

        $sexReference = $this->getSexReference($sex);

        if ($standard === 'who2006') {
            $reference = $referenceService->getWho2006Parameters(
                'bfa',
                $sexReference,
                $ageDays
            );
        } elseif ($standard === 'who2007') {
            $ageMonths = $ageDays / 30.4375;

            $reference = $referenceService->getParameters(
                'bfa',
                $sexReference,
                $ageMonths
            );
        } else {
            throw new InvalidArgumentException(
                'Unsupported WHO reference standard.'
            );
        }

        $zscore = $calculationService->calculateZScore(
            $bmi,
            $reference,
            true
        );

        return [
            'indicator' => 'bfa',
            'zscore' => $zscore,
            'plausibility_flag' => $calculationService->getPlausibilityFlag(
                'bfa',
                $zscore
            ),
            'reference' => $standard,
        ];
    }

    public function calculateWeightForLengthHeight(
        string $sex,
        float $heightCm,
        float $weightKg,
        string $indicator
    ): array {
        if ($heightCm <= 0 || $weightKg <= 0) {
            throw new InvalidArgumentException('Invalid height or weight.');
        }

        if (!in_array($indicator, ['wfl', 'wfh'], true)) {
            throw new InvalidArgumentException('Indicator must be wfl or wfh.');
        }

        $referenceService = app(WhoGrowthReferenceService::class);
        $calculationService = app(WhoGrowthCalculationService::class);

        $sexReference = $this->getSexReference($sex);

        // Clinic records standing height for all children.
        // WHO requires length-equivalent measurement under 2 years.
        $referenceHeightCm = $indicator === 'wfl'
            ? $heightCm + 0.7
            : $heightCm;

        $reference = $referenceService->getWho2006Parameters(
            $indicator,
            $sexReference,
            $referenceHeightCm
        );

        $zscore = $calculationService->calculateZScore(
            $weightKg,
            $reference,
            true
        );

        return [
            'indicator' => $indicator,
            'zscore' => $zscore,
            'plausibility_flag' => $calculationService->getPlausibilityFlag(
                $indicator,
                $zscore
            ),
            'reference' => 'who2006',
            'reference_height_cm' => $referenceHeightCm,
        ];
    }

    public function calculateAssessment(
        string $sex,
        string $dateOfBirth,
        string $measurementDate,
        float $heightCm,
        float $weightKg
    ): array {
        if ($heightCm <= 0 || $weightKg <= 0) {
            throw new InvalidArgumentException('Invalid height or weight.');
        }

        $age = $this->calculateAge($dateOfBirth, $measurementDate);

        $ageDays = $age['age_days'];
        $completedMonths = $age['completed_months'];

        $standard = $this->getReferenceStandard($completedMonths);

        if ($standard === 'outside_reference') {
            throw new InvalidArgumentException(
                'Age is outside the WHO growth reference range.'
            );
        }

        $dob = CarbonImmutable::parse($dateOfBirth)->startOfDay();
        $visitDate = CarbonImmutable::parse($measurementDate)->startOfDay();

        // Exact second birthday check
        $isUnderTwo = $visitDate->lt($dob->addYearsNoOverflow(2));

        // BMI uses the recorded measurement, without changing stored height.
        // Keep the original BMI for clinical display.
        $recordedBmi = $weightKg / (($heightCm / 100) ** 2);

        // WHO BMI-for-age uses length-equivalent height under 2 years.
        $whoHeightCm = $isUnderTwo
            ? $heightCm + 0.7
            : $heightCm;

        $whoBmi = $weightKg / (($whoHeightCm / 100) ** 2);

        $results = [
            'age' => [
                'days' => $ageDays,
                'completed_months' => $completedMonths,
            ],
            'reference' => $standard,
            'bmi' => round($recordedBmi, 2),
            'who_bmi' => round($whoBmi, 2),
            'indicators' => [],
        ];

        // Height-for-age
        $results['indicators']['hfa'] = $this->calculateHeightForAge(
            $sex,
            $ageDays,
            $completedMonths,
            $heightCm,
            $standard,
            $isUnderTwo
        );

        // Weight-for-age
        if ($standard === 'who2006' || $completedMonths <= 120) {
            $results['indicators']['wfa'] = $this->calculateWeightForAge(
                $sex,
                $ageDays,
                $completedMonths,
                $weightKg,
                $standard
            );
        }

        // BMI-for-age
        $results['indicators']['bfa'] = $this->calculateBmiForAge(
            $sex,
            $ageDays,
            $completedMonths,
            $whoBmi,
            $standard
        );

        // Weight-for-length / weight-for-height (WHO 2006 only)
        if ($standard === 'who2006') {
            $indicator = $isUnderTwo ? 'wfl' : 'wfh';

            // WHO 2006 reference range:
            // WFL: 45–110 cm
            // WFH: 65–120 cm
            $minHeight = $isUnderTwo ? 45 : 65;
            $maxHeight = $isUnderTwo ? 110 : 120;

            if ($heightCm >= $minHeight && $heightCm <= $maxHeight) {
                $results['indicators'][$indicator] =
                    $this->calculateWeightForLengthHeight(
                        $sex,
                        $heightCm,
                        $weightKg,
                        $indicator
                    );
            } else {
                // Keep the other WHO indicators, especially BFA,
                // even when WFL/WFH cannot be calculated.
                $results['indicators'][$indicator] = [
                    'indicator' => $indicator,
                    'zscore' => null,
                    'plausibility_flag' => 'outside_reference_range',
                    'reference' => 'who2006',
                ];
            }
        }

        return $results;
    }
}
