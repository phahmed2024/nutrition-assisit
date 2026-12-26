<?php

namespace App\Services\DietPlan;

use App\Models\DietPlan;
use App\Models\ExchangeListItem;
use App\Models\Food;
use App\Models\Visit;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaveGeneratedDietPlanService
{
    /**
     * Expected $payload shape:
     * [
     *   'type' => 'exchange_lists'|'macro_nutrients',
     *   'entry_type' => 'all_days'|'specific_days',
     *   'theraputic_diet_id' => int|null,
     *   'target_cal' => float|int|null,
     *   'serving_counts' => array<int|string, float|int>|null,
     *   'entries' => [
     *     [
     *       'item_id' => int,
     *       'dose_form_id' => int,
     *       'quant' => float|int,
     *       'meal_id' => int,
     *       'day_no' => int,
     *     ]
     *   ],
     *   'meal_notes' => [ meal_id => 'note string' ],
     * ]
     */
    public function saveForVisit(Visit $visit, array $payload, bool $replaceExisting = false): DietPlan
    {
        $type = $payload['type'] ?? 'macro_nutrients';
        if (!in_array($type, ['exchange_lists', 'macro_nutrients'], true)) {
            throw ValidationException::withMessages([
                'type' => ['Invalid diet plan type. Must be exchange_lists or macro_nutrients.'],
            ]);
        }

        $entryType = $payload['entry_type'] ?? 'all_days';
        if (!in_array($entryType, ['all_days', 'specific_days'], true)) {
            throw ValidationException::withMessages([
                'entry_type' => ['Invalid entry_type. Must be all_days or specific_days.'],
            ]);
        }

        $entries = $payload['entries'] ?? [];
        if (!is_array($entries) || count($entries) === 0) {
            throw ValidationException::withMessages([
                'entries' => ['At least one diet plan entry is required.'],
            ]);
        }

        $servingCounts = null;
        if ($type === 'exchange_lists' && !empty($payload['serving_counts']) && is_array($payload['serving_counts'])) {
            $servingCounts = [];
            foreach ($payload['serving_counts'] as $categoryId => $count) {
                $servingCounts[(int) $categoryId] = (float) $count;
            }
        }

        $preparedDetails = [];
        $usedServingsByDayCategory = [];
        $totalCalories = 0.0;

        foreach ($entries as $index => $entry) {
            foreach (['item_id', 'dose_form_id', 'quant', 'meal_id', 'day_no'] as $requiredKey) {
                if (!array_key_exists($requiredKey, $entry) || $entry[$requiredKey] === null || $entry[$requiredKey] === '') {
                    throw ValidationException::withMessages([
                        "entries.{$index}.{$requiredKey}" => ["Missing required field {$requiredKey} on entry #{$index}."],
                    ]);
                }
            }

            $itemId = (int) $entry['item_id'];
            $doseFormId = (int) $entry['dose_form_id'];
            $quant = (float) $entry['quant'];
            $mealId = (int) $entry['meal_id'];
            $dayNo = (int) $entry['day_no'];

            if ($quant <= 0) {
                throw ValidationException::withMessages([
                    "entries.{$index}.quant" => ['Quantity must be greater than 0.'],
                ]);
            }

            if ($dayNo < 0 || $dayNo > 7) {
                throw ValidationException::withMessages([
                    "entries.{$index}.day_no" => ['day_no must be between 0 and 7.'],
                ]);
            }

            if ($type === 'exchange_lists') {
                $item = ExchangeListItem::with(['foodCategory', 'exchangeListItemDoses'])->find($itemId);
                if (!$item) {
                    throw ValidationException::withMessages([
                        "entries.{$index}.item_id" => ["ExchangeListItem #{$itemId} does not exist."],
                    ]);
                }

                $dose = $item->exchangeListItemDoses->firstWhere('dose_form_id', $doseFormId);
                if (!$dose) {
                    throw ValidationException::withMessages([
                        "entries.{$index}.dose_form_id" => ["Dose form #{$doseFormId} is not valid for ExchangeListItem #{$itemId}."],
                    ]);
                }

                $doseAmount = (float) ($dose->amount ?? 1);
                $multiplier = $quant * $doseAmount;
                $cat = $item->foodCategory;

                $calories = (float) ($cat?->serv_calories ?? $item->energy_kcal ?? 0) * $multiplier;

                $categoryId = (int) ($item->food_category_id ?? 0);
                if ($categoryId > 0) {
                    $usedServingsByDayCategory[$dayNo][$categoryId] =
                        ($usedServingsByDayCategory[$dayNo][$categoryId] ?? 0.0) + $multiplier;
                }
            } else {
                $item = Food::with('foodDoses')->find($itemId);
                if (!$item) {
                    throw ValidationException::withMessages([
                        "entries.{$index}.item_id" => ["Food #{$itemId} does not exist."],
                    ]);
                }

                $dose = $item->foodDoses->firstWhere('dose_form_id', $doseFormId);
                if (!$dose) {
                    throw ValidationException::withMessages([
                        "entries.{$index}.dose_form_id" => ["Dose form #{$doseFormId} is not valid for Food #{$itemId}."],
                    ]);
                }

                $doseAmount = (float) ($dose->amount ?? 1);
                $multiplier = $quant * $doseAmount;
                $calories = (float) ($item->energy_kcal ?? 0) * $multiplier;
            }

            $totalCalories += $calories;

            // Matches diet_plan_details columns: item_id, dose_form_id, quant, meal_id, day_no
            $preparedDetails[] = [
                'item_id' => $itemId,
                'dose_form_id' => $doseFormId,
                'quant' => round($quant, 2),
                'meal_id' => $mealId,
                'day_no' => $dayNo,
            ];
        }

        // Enforce exchange list category limits per day if provided.
        if ($type === 'exchange_lists' && is_array($servingCounts)) {
            foreach ($usedServingsByDayCategory as $dayNo => $byCategory) {
                foreach ($byCategory as $categoryId => $used) {
                    $limit = $servingCounts[$categoryId] ?? null;
                    if ($limit !== null && $used > $limit + 0.001) {
                        throw ValidationException::withMessages([
                            'serving_counts' => [
                                "Day {$dayNo}, category #{$categoryId} exceeded target servings ({$used} > {$limit}).",
                            ],
                        ]);
                    }
                }
            }
        }

        $targetCal = isset($payload['target_cal']) && $payload['target_cal'] !== null
            ? (float) $payload['target_cal']
            : (float) ($visit->target_calories ?? 0);

        $mealNotes = is_array($payload['meal_notes'] ?? null) ? $payload['meal_notes'] : [];

        return DB::transaction(function () use (
            $visit,
            $replaceExisting,
            $type,
            $entryType,
            $payload,
            $targetCal,
            $totalCalories,
            $servingCounts,
            $preparedDetails,
            $mealNotes
        ) {
            if ($replaceExisting && $visit->dietPlan) {
                $existingPlan = $visit->dietPlan;
                $existingPlan->details()->delete();
                $existingPlan->mealNotes()->delete();
                $existingPlan->delete();
            }

            $dietPlan = DietPlan::create([
                'visit_id' => $visit->id,
                'type' => $type,
                'entry_type' => $entryType,
                'theraputic_diet_id' => $payload['theraputic_diet_id'] ?? null,
                'target_cal' => $targetCal,
                'total_cal' => round($totalCalories, 2),
                'serving_counts' => $servingCounts,
            ]);

            foreach ($preparedDetails as $detailRow) {
                $dietPlan->details()->create($detailRow);
            }

            foreach ($mealNotes as $mealId => $note) {
                $cleanNote = trim((string) ($note ?? ''));
                if ($cleanNote !== '') {
                    $dietPlan->mealNotes()->create([
                        'meal_id' => (int) $mealId,
                        'note' => $cleanNote,
                    ]);
                }
            }

            return $dietPlan->load(['details', 'mealNotes']);
        });
    }
}
