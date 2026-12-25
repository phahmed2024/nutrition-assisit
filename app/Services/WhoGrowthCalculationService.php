<?php

namespace App\Services;

use InvalidArgumentException;

class WhoGrowthCalculationService
{
    /**
     * Calculate WHO 2007 z-score.
     *
     * $applySd23:
     * true  = WHO correction beyond +/- 3 SD
     * false = standard LMS calculation
     */
    public function calculateZScore(
        float $measurement,
        array $reference,
        bool $applySd23 = false
    ): float {

        if ($measurement <= 0) {
            throw new InvalidArgumentException(
                'Measurement must be greater than zero.'
            );
        }

        $L = (float) $reference['L'];
        $M = (float) $reference['M'];
        $S = (float) $reference['S'];

        if ($M <= 0 || $S <= 0) {
            throw new InvalidArgumentException(
                'Invalid WHO LMS reference parameters.'
            );
        }

        // Standard LMS calculation.
        if (abs($L) < 0.000001) {
            $z = log($measurement / $M) / $S;
        } else {
            $z = (
                pow($measurement / $M, $L) - 1
            ) / ($L * $S);
        }

        // Height-for-age uses standard LMS without SD23 correction.
        if (!$applySd23 || abs($z) <= 3) {
            return round($z, 4);
        }

        // WHO correction for weight-based indicators above +3 SD.
        if ($z > 3) {

            $sd3 = (float) $reference['SD3'];
            $sd2 = (float) $reference['SD2'];

            $interval = $sd3 - $sd2;

            if ($interval <= 0) {
                throw new InvalidArgumentException(
                    'Invalid positive SD23 reference interval.'
                );
            }

            return round(
                3 + (($measurement - $sd3) / $interval),
                4
            );
        }

        // WHO correction for weight-based indicators below -3 SD.
        $sd3 = (float) $reference['SD3neg'];
        $sd2 = (float) $reference['SD2neg'];

        $interval = $sd2 - $sd3;

        if ($interval <= 0) {
            throw new InvalidArgumentException(
                'Invalid negative SD23 reference interval.'
            );
        }

        return round(
            -3 + (($measurement - $sd3) / $interval),
            4
        );
    }
    public function getPlausibilityFlag(
    string $indicator,
    float $zscore
): int {

    $limits = [
        'wfa' => [-6, 5],
        'hfa' => [-6, 6],
        'wfl' => [-5, 5],
        'wfh' => [-5, 5],
        'bfa' => [-5, 5],
    ];

    if (!isset($limits[$indicator])) {
        throw new InvalidArgumentException(
            'Unsupported WHO indicator.'
        );
    }

    [$lower, $upper] = $limits[$indicator];

    return ($zscore < $lower || $zscore > $upper) ? 1 : 0;
}
}

