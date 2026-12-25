<?php

namespace App\Services;

use Illuminate\Support\Facades\Session;

class DietPlanSessionService
{
    public static function saveStep1(int $visitId, array $data): void
    {
        Session::put("dietPlan_{$visitId}", $data);
    }

    public static function saveTheraputicDiet(int $visitId, array $data): void
    {
        Session::put("dietPlan_{$visitId}", $data);
    }

    public static function addFood(int $visitId, array $food): void
    {
        $foods = Session::get("dietPlan_{$visitId}", []);
        $foods[] = $food;
        Session::put("dietPlan_{$visitId}", $foods);
    }

    public static function saveDaySelection(int $visitId, string $dayType, int $selectedDay): void
    {
        Session::put("diet_plan_{$visitId}_day_type", $dayType);
        Session::put("diet_plan_{$visitId}_selected_day", $selectedDay);
    }
    public static function getStep(int $visitId, string $stepName): array
    {
        return Session::get("diet_plan_{$visitId}_{$stepName}", []);
    }
    public static function getAll(int $visitId): array
    {
       $dietPlan = Session::get("dietPlan_{$visitId}", []);

        return [
            'theraputic_diet_id' => $dietPlan['theraputic_diet_id'] ?? null,
            'target_carb'        => $dietPlan['target_carb'] ?? null,
            'target_protein'     => $dietPlan['target_protein'] ?? null,
            'target_fat'         => $dietPlan['target_fat'] ?? null,
            'serving_preset_id'  => $dietPlan['serving_preset_id'] ?? null,
            'total_cal'          => $dietPlan['total_cal'] ?? null,
            'calc_fiber'         => $dietPlan['calc_fiber'] ?? null,
            'entry_type'         => $dietPlan['entry_type'] ?? null,
            'type'               => $dietPlan['type'] ?? null,
        ];
    }

    public static function clear(int $visitId): void
    {
        $keys = [
            "dietPlan_{$visitId}",
                   ];
        foreach ($keys as $key) {
            Session::forget($key);
        }
    }
}
