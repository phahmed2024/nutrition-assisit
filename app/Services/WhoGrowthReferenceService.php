<?php

namespace App\Services;

use RuntimeException;

class WhoGrowthReferenceService
{
    private string $referencePath;

    private array $cache = [];

    public function __construct()
    {
        $this->referencePath = storage_path('app/who-reference/2007');
    }

    /**
     * Load the WHO 2007 reference table.
     *
     * Indicators:
     * hfa = Height-for-age
     * wfa = Weight-for-age
     * bfa = BMI-for-age
     *
     * Sex:
     * boys / girls
     */
    public function getTable(string $indicator, string $sex): array
    {
        $allowedIndicators = ['hfa', 'wfa', 'bfa'];
        $allowedSexes = ['boys', 'girls'];

        if (!in_array($indicator, $allowedIndicators, true)) {
            throw new RuntimeException('Invalid WHO indicator.');
        }

        if (!in_array($sex, $allowedSexes, true)) {
            throw new RuntimeException('Invalid WHO sex.');
        }

        $key = "{$sex}_{$indicator}";

        if (isset($this->cache[$key])) {
            return $this->cache[$key];
        }

        $file = "{$this->referencePath}/{$key}.csv";

        if (!file_exists($file)) {
            throw new RuntimeException(
                "WHO reference file not found: {$file}"
            );
        }

        $handle = fopen($file, 'r');

        if (!$handle) {
            throw new RuntimeException(
                "Unable to open WHO reference file: {$file}"
            );
        }

        // WHO files are semicolon-separated.
        $headers = fgetcsv($handle, 0, ';', '"', '');

        if (!$headers) {
            fclose($handle);

            throw new RuntimeException(
                "Invalid WHO reference header: {$file}"
            );
        }

        // Remove UTF-8 BOM from the first column.
        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);

        $headers = array_map(
            fn($header) => trim($header),
            $headers
        );

        if (!$headers) {
            fclose($handle);

            throw new RuntimeException(
                "Invalid WHO reference header: {$file}"
            );
        }

        $headers = array_map(
            fn($header) => trim($header),
            $headers
        );

        $rows = [];

        while (($values = fgetcsv($handle, 0, ';', '"', '')) !== false) {

            if (count($values) !== count($headers)) {
                continue;
            }

            $row = array_combine($headers, $values);

            if (!$row || !is_numeric($row['Month'] ?? null)) {
                continue;
            }

            foreach ($row as $column => $value) {
                if ($column === 'Month') {
                    $row[$column] = (int) $value;
                } else {
                    $row[$column] = is_numeric($value)
                        ? (float) $value
                        : null;
                }
            }

            $rows[$row['Month']] = $row;
        }

        fclose($handle);

        if (empty($rows)) {
            throw new RuntimeException(
                "WHO reference table is empty: {$file}"
            );
        }

        ksort($rows);

        return $this->cache[$key] = $rows;
    }

    /**
     * Get interpolated WHO reference values
     * for an exact decimal age in months.
     */
    public function getParameters(
        string $indicator,
        string $sex,
        float $ageMonths
    ): array {

        $table = $this->getTable($indicator, $sex);

        $firstMonth = min(array_keys($table));
        $lastMonth = max(array_keys($table));

        if ($ageMonths < $firstMonth || $ageMonths > $lastMonth) {
            throw new RuntimeException(
                "Age {$ageMonths} is outside the {$indicator} reference range."
            );
        }

        $lowerMonth = (int) floor($ageMonths);
        $upperMonth = (int) ceil($ageMonths);

        if ($lowerMonth === $upperMonth) {
            return $table[$lowerMonth];
        }

        $lower = $table[$lowerMonth];
        $upper = $table[$upperMonth];

        $fraction = $ageMonths - $lowerMonth;

        $result = ['Month' => $ageMonths];

        foreach ($lower as $column => $value) {

            if ($column === 'Month') {
                continue;
            }

            $upperValue = $upper[$column] ?? null;

            $result[$column] = $value === null || $upperValue === null
                ? null
                : $value + (
                    ($upperValue - $value) * $fraction
                );
        }

        return $result;
    }
    public function getChartReferenceTable(
        string $indicator,
        string $sex,
        string $reference
    ): array {
        $allowedIndicators = ['hfa', 'wfa', 'bfa', 'wfl', 'wfh'];
        $allowedSexes = ['boys', 'girls'];
        $allowedReferences = ['2006', '2007'];

        if (
            !in_array($indicator, $allowedIndicators, true) ||
            !in_array($sex, $allowedSexes, true) ||
            !in_array($reference, $allowedReferences, true)
        ) {
            throw new RuntimeException('Invalid WHO chart reference.');
        }

        $file = storage_path(
            "app/who-reference/{$reference}/{$sex}_{$indicator}.csv"
        );

        if (!file_exists($file)) {
            throw new RuntimeException("WHO chart file not found: {$file}");
        }

        $handle = fopen($file, 'r');

        if (!$handle) {
            throw new RuntimeException("Unable to open WHO chart file: {$file}");
        }

        $headers = fgetcsv($handle, 0, ';', '"', '');

        if (!$headers) {
            fclose($handle);
            throw new RuntimeException('Invalid WHO chart CSV header.');
        }

        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);
        $headers = array_map('trim', $headers);

        $rows = [];

        while (($values = fgetcsv($handle, 0, ';', '"', '')) !== false) {
            if (count($values) !== count($headers)) {
                continue;
            }

            $row = array_combine($headers, $values);

            if (!$row) {
                continue;
            }

            $axisColumn = null;

            foreach (['Day', 'Month', 'Length', 'Height'] as $column) {
                if (isset($row[$column])) {
                    $axisColumn = $column;
                    break;
                }
            }

            if (
                $axisColumn === null ||
                !is_numeric($row[$axisColumn])
            ) {
                continue;
            }

            foreach ($row as $column => $value) {
                $row[$column] = is_numeric($value)
                    ? (float) $value
                    : null;
            }

            $rows[] = $row;
        }

        fclose($handle);

        return $rows;
    }
    /**
     * Read WHO 2006 reference parameters.
     *
     * Indicators:
     * hfa = Height-for-age
     * wfa = Weight-for-age
     * bfa = BMI-for-age
     * wfl = Weight-for-length
     * wfh = Weight-for-height
     */
    public function getWho2006Parameters(
        string $indicator,
        string $sex,
        float $coordinate
    ): array {

        $axes = [
            'hfa' => 'Day',
            'wfa' => 'Day',
            'bfa' => 'Day',
            'wfl' => 'Length',
            'wfh' => 'Height',
        ];

        if (!isset($axes[$indicator])) {
            throw new \RuntimeException('Invalid WHO 2006 indicator.');
        }

        if (!in_array($sex, ['boys', 'girls'], true)) {
            throw new \RuntimeException('Invalid WHO sex.');
        }

        $cacheKey = "2006_{$sex}_{$indicator}";

        if (!isset($this->cache[$cacheKey])) {

            $file = storage_path(
                "app/who-reference/2006/{$sex}_{$indicator}.csv"
            );

            if (!file_exists($file)) {
                throw new \RuntimeException(
                    "WHO 2006 file not found: {$file}"
                );
            }

            $handle = fopen($file, 'r');

            if (!$handle) {
                throw new \RuntimeException(
                    "Cannot open WHO file: {$file}"
                );
            }

            $headers = fgetcsv($handle, 0, ';', '"', '');

            if (!$headers) {
                fclose($handle);

                throw new \RuntimeException('Invalid WHO CSV header.');
            }

            $headers[0] = preg_replace(
                '/^\xEF\xBB\xBF/',
                '',
                $headers[0]
            );

            $headers = array_map('trim', $headers);

            $rows = [];

            while (($values = fgetcsv($handle, 0, ';', '"', '')) !== false) {

                if (count($values) !== count($headers)) {
                    continue;
                }

                $row = array_combine($headers, $values);

                if (!is_numeric($row[$axes[$indicator]] ?? null)) {
                    continue;
                }

                foreach ($row as $column => $value) {
                    $row[$column] = is_numeric($value)
                        ? (float) $value
                        : null;
                }

                $rows[] = $row;
            }

            fclose($handle);

            if (empty($rows)) {
                throw new \RuntimeException(
                    "WHO 2006 table is empty: {$file}"
                );
            }

            $this->cache[$cacheKey] = $rows;
        }

        return $this->interpolateWho2006(
            $this->cache[$cacheKey],
            $axes[$indicator],
            $coordinate
        );
    }

    /**
     * Find exact or interpolated WHO 2006 reference values.
     */
    private function interpolateWho2006(
        array $rows,
        string $axis,
        float $coordinate
    ): array {

        $first = $rows[0][$axis];
        $last = $rows[count($rows) - 1][$axis];

        if ($coordinate < $first || $coordinate > $last) {
            throw new \RuntimeException(
                "Coordinate {$coordinate} is outside the WHO reference range."
            );
        }

        $lower = null;
        $upper = null;

        foreach ($rows as $row) {

            $value = $row[$axis];

            if (abs($value - $coordinate) < 0.000001) {
                return $row;
            }

            if ($value < $coordinate) {
                $lower = $row;
                continue;
            }

            if ($value > $coordinate) {
                $upper = $row;
                break;
            }
        }

        if (!$lower || !$upper) {
            throw new \RuntimeException(
                'Unable to interpolate WHO reference values.'
            );
        }

        $fraction = (
            $coordinate - $lower[$axis]
        ) / (
            $upper[$axis] - $lower[$axis]
        );

        $result = [];

        foreach ($lower as $column => $value) {

            if ($column === $axis) {
                $result[$column] = $coordinate;
                continue;
            }

            $result[$column] = $value === null
                ? null
                : $value + (
                    ($upper[$column] - $value) * $fraction
                );
        }

        return $result;
    }
}
