<?php
namespace App\Helpers;


class NumberHelper
{
    /**
     * Convert decimal to fraction with common fraction mapping
     * 
     * @param float $decimal
     * @return string
     */
    public static function decimalToFraction($decimal)
    {
        if ($decimal == 0) return '0';
        if ($decimal == (int)$decimal) return (string)(int)$decimal;

        $sign = $decimal < 0 ? '-' : '';
        $absDecimal = abs($decimal);
        $whole = floor($absDecimal);
        $fractional = $absDecimal - $whole;

        if ($fractional == 0) return $sign . (string)$whole;

        // Common fractions mapping with tolerance
        $commonFractions = [
            ['value' => 1/2, 'display' => '1/2'],
            ['value' => 1/3, 'display' => '1/3'],
            ['value' => 2/3, 'display' => '2/3'],
            ['value' => 1/4, 'display' => '1/4'],
            ['value' => 3/4, 'display' => '3/4'],
            ['value' => 1/5, 'display' => '1/5'],
            ['value' => 2/5, 'display' => '2/5'],
            ['value' => 3/5, 'display' => '3/5'],
            ['value' => 4/5, 'display' => '4/5'],
            ['value' => 1/6, 'display' => '1/6'],
            ['value' => 5/6, 'display' => '5/6'],
            ['value' => 1/8, 'display' => '1/8'],
            ['value' => 3/8, 'display' => '3/8'],
            ['value' => 5/8, 'display' => '5/8'],
            ['value' => 7/8, 'display' => '7/8'],
            ['value' => 1/10, 'display' => '1/10'],
            ['value' => 3/10, 'display' => '3/10'],
            ['value' => 7/10, 'display' => '7/10'],
            ['value' => 9/10, 'display' => '9/10']
        ];

        $tolerance = 0.01;
        $fractionDisplay = '';

        // Check against common fractions
        foreach ($commonFractions as $fraction) {
            if (abs($fractional - $fraction['value']) < $tolerance) {
                $fractionDisplay = $fraction['display'];
                break;
            }
        }

        // If no common fraction found, use the GCD method with 2 decimal precision
        if (empty($fractionDisplay)) {
            $roundedFractional = round($fractional * 100);
            $numerator = $roundedFractional;
            $denominator = 100;

            // Reduce the fraction
            $gcd = self::gcd($numerator, $denominator);
            $numerator /= $gcd;
            $denominator /= $gcd;

            if ($denominator == 1) {
                $fractionDisplay = '';
            } else {
                $fractionDisplay = $numerator . '/' . $denominator;
            }
        }

        // Combine whole and fraction
        if ($whole == 0) {
            return $sign . ($fractionDisplay ?: '0');
        } elseif (!empty($fractionDisplay)) {
            return  $fractionDisplay. ' ' . $sign . $whole;
        } else {
            return $sign . (string)$whole;
        }
    }

    /**
     * Calculate GCD (Greatest Common Divisor)
     * 
     * @param int $a
     * @param int $b
     * @return int
     */
    private static function gcd($a, $b)
    {
        $a = abs($a);
        $b = abs($b);
        while ($b != 0) {
            $temp = $b;
            $b = $a % $b;
            $a = $temp;
        }
        return $a;
    }
}