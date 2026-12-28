<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use App\Models\DietPlan;
use App\Ai\Agents\DietPlanAgent;
use App\Services\DietPlan\SaveGeneratedDietPlanService;
use App\Models\DietPlanDetail;
use App\Models\DietPlanTemplate;
use App\Models\ExchangeListItem;
use App\Models\Food;
use App\Models\TheraputicDiet;
use App\Models\FoodCategory;
use App\Models\MainFoodCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Mpdf\Mpdf;
use Illuminate\Http\JsonResponse;

class DietPlanController extends Controller
{
    public function create(int $visitId)
    {
        session()->forget('dietPlan');

        $visit = Visit::findOrFail($visitId);
        DietPlan::whereDoesntHave('details')->forceDelete();

        return view('dietPlans.create', compact('visit'));
    }

    public function storeToStep1(Request $request)
    {
        $visit = Visit::findOrFail($request->visit_id);
        Session::put("dietPlan_{$request->visit_id}", [
            'entry_type' => $request->entry_type, // 'all_days' | 'specific_days'
            'type' => $request->type,       // 'exchange_list_items' | 'macro_nutrients'
            'target_cal' =>  $visit->target_calories
        ]);

        $theraputicDiets = TheraputicDiet::with('servingPresets')->get();
        $foodCategories = FoodCategory::all();


        $presetDetailsArray = [];
        foreach ($theraputicDiets as $diet) {
            foreach ($diet->servingPresets as $preset) {
                foreach ($preset->presetDetails as $detail) {
                    $presetDetailsArray[$preset->id][$detail->food_category_id] = $detail->serving_units;
                }
            }
        }

        $session = Session::get("dietPlan_{$request->visit_id}");
        $dietPlanType = $session['type'] ?? 'macro_nutrients';
        $entryType = $session['entry_type'] ?? 'all_days';


        return view('dietPlans.step1', compact('visit', 'dietPlanType', 'entryType', 'theraputicDiets', 'foodCategories', 'presetDetailsArray'))
            ->with('success', 'Step 1 saved to session!');
    }

    public function storeTheraputicDiet(Request $request)
    {

        $visitId = $request->visit_id;
        $visit = Visit::findOrFail($visitId);

        $existing = Session::get("dietPlan_{$visitId}", []);

        $dietPlanType = $existing['type'] ?? 'macro_nutrients';
        $total_cal = $request->target_calories;
        $servingCounts = [];
        if ($dietPlanType === 'exchange_lists') {
            $total_cal = $request->total_cal;
            foreach ($request->input('categories', []) as $category) {
                $servingCounts[$category['food_category_id']] = $category['serving_units'];
            }
        }

        $newData = [
            'theraputic_diet_id' => $request->theraputic_diet_id,
            'target_carb' => $request->target_carb,
            'target_protein' => $request->target_protein,
            'target_fat' => $request->target_fat,
            'serving_preset_id' => $request->serving_preset_id,
            'total_cal' => $total_cal,
            'calc_fiber' => $request->calc_fiber,
            'categories' => $request->input('categories', []),
            'serving_counts' => $servingCounts
        ];

        Session::put("dietPlan_{$visitId}", array_merge($existing, $newData));

        $dietPlanSession = Session::get("dietPlan_{$visitId}");
        $target_carb = $dietPlanSession['target_carb'];
        $target_protein = $dietPlanSession['target_protein'];
        $target_fat = $dietPlanSession['target_fat'];
        $calc_fiber = $dietPlanSession['calc_fiber'];
        $total_cal = $dietPlanSession['total_cal'];
        $categories = $dietPlanSession['categories'];
        $servingCounts = $dietPlanSession['serving_counts'];
        $dietPlanType = $dietPlanSession['type']; // 'exchange_list_items' | 'macro_nutrients'
        $entryType = $dietPlanSession['entry_type']; // 'all_days' | 'specific_days'
        $theraputicDietId = $dietPlanSession['theraputic_diet_id'] ?? null;
        $dayNames = [
            1 => 'Saturday',
            2 => 'Sunday',
            3 => 'Monday',
            4 => 'Tuesday',
            5 => 'Wednesday',
            6 => 'Thursday',
            7 => 'Friday'
        ];

        $mainFoodCategories = MainFoodCategory::with('foodCategories')->get();
        $foodCategories = FoodCategory::all();

        // Single data source for BOTH plan types: exchange_list_items.
        // - exchange_list_items mode: serving counts are checked/discounted against servingCounts.
        // - macro_nutrients mode: the same serving counts are converted to calories/carb/protein/fat/fiber
        //   (via the exchangeFactors table in JS) and discounted against the day's macro targets instead.
        $exchangeListItemsByMainCategory = [];
        foreach ($mainFoodCategories as $mainCategory) {
            $exchangeListItemsByMainCategory[$mainCategory->id] = [
                'main_category' => $mainCategory,
                'food_categories' => []
            ];

            foreach ($mainCategory->foodCategories as $foodCategory) {
                $items = ExchangeListItem::where('food_category_id', $foodCategory->id)
                    ->select(
                        'id',
                        'name',
                        'ar_name',
                        'food_category_id',
                        'starch_serv_count',
                        'veg_serv_count',
                        'fruits_serv_count',
                        'legumes_serv_count',
                        'meat_serv_count',
                        'milk_serv_count',
                        'fat_serv_count'
                    )
                    ->with('exchangeListItemDoses.doseForm')
                    ->get();

                if ($items->isNotEmpty()) {
                    $exchangeListItemsByMainCategory[$mainCategory->id]['food_categories'][$foodCategory->id] = [
                        'food_category' => $foodCategory,
                        'items' => $items
                    ];
                }
            }
        };

        $foodsByMainCategory = [];
        foreach ($mainFoodCategories as $mainCategory) {
            $foodsByMainCategory[$mainCategory->id] = [
                'main_category' => $mainCategory,
                'food_categories' => []
            ];

            foreach ($mainCategory->foodCategories as $foodCategory) {
                $items = Food::where('food_category_id', $foodCategory->id)
                    ->select(
                        'id',
                        'name',
                        'ar_name',
                        'food_category_id',
                        'carbohydrates_g',
                        'protein_g',
                        'fat_g',
                        'ash_g',
                        'fiber_g',
                        'energy_kcal',
                    )
                    ->with('foodDoses.doseForm')
                    ->get()->map(function ($food) {
                        return [
                            'id' => $food->id,
                            'name' => $food->name,
                            'ar_name' => $food->ar_name,
                            'food_category_id' => $food->food_category_id,
                            'carbohydrates_g' => $food->carbohydrates_g,
                            'protein_g' => $food->protein_g,
                            'fat_g' => $food->fat_g,
                            'ash_g' => $food->ash_g,
                            'fiber_g' => $food->fiber_g,
                            'energy_kcal' => $food->energy_kcal,
                            'food_doses' => $food->foodDoses->map(function ($dose) {
                                return [
                                    'dose_form_id' => $dose->dose_form_id,
                                    'amount' => $dose->amount,
                                    'dose_form' => $dose->doseForm ? [
                                        'id' => $dose->doseForm->id,
                                        'name' => $dose->doseForm->name,
                                        'ar_name' => $dose->doseForm->ar_name,
                                    ] : null,
                                ];
                            }),
                        ];
                    });

                if ($items->isNotEmpty()) {
                    $foodsByMainCategory[$mainCategory->id]['food_categories'][$foodCategory->id] = [
                        'food_category' => $foodCategory,
                        'items' => $items
                    ];
                }
            }
        };
        if ($dietPlanType === "exchange_lists") {
            return view('dietPlans.step2_exchange_lists', compact(
                'visit',
                'visitId',
                'entryType',
                'dietPlanType',
                'foodCategories',
                'exchangeListItemsByMainCategory',
                'dayNames',
                'categories',
                'servingCounts',
                'theraputicDietId',
                'total_cal'
            ))->with('success', 'Therapeutic diet saved to session!');
        } else {
            return view('dietPlans.step2_macro_nutrients', compact(
                'visit',
                'visitId',
                'entryType',
                'dietPlanType',
                'foodCategories',
                'foodsByMainCategory',
                'dayNames',
                'target_carb',
                'target_protein',
                'target_fat',
                'total_cal',
                'calc_fiber',
                'categories',
                'theraputicDietId'
            ))->with('success', 'Therapeutic diet saved to session!');
        };
    }

    /**
     * Persist the diet plan header and every food added via sessionStorage
     * (submitted as JSON in `foods_payload`) into their real tables.
     * All items — regardless of diet plan type — come from exchange_list_items.
     */
    // In DietPlanController.php

    // In DietPlanController.php

    public function complete(Request $request, int $visitId)
    {
        $rules = [
            'visit_id' => 'required|integer|exists:visits,id',
            'theraputic_diet_id' => 'nullable|integer|exists:theraputic_diets,id',
            'entry_type' => 'required|string|in:all_days,specific_days',
            'type' => 'required|string|in:exchange_lists,macro_nutrients',
            'total_cal' => 'required|numeric|min:0',
            'target_cal' => 'required|numeric|min:0',
            'entries' => 'required|array|min:1',
            'entries.*.item_id' => 'required|integer',
            'entries.*.dose_form_id' => 'required|integer|exists:dose_forms,id',
            'entries.*.quant' => 'required|numeric|min:0',
            'entries.*.meal_id' => 'required|integer|exists:meals,id',
            'entries.*.day_no' => 'required|integer|min:0|max:7',
            'meal_notes' => 'sometimes|array',
            'meal_notes.*' => 'nullable|string|max:5000',
        ];

        $validated = $request->validate($rules);

        if ((int) $validated['visit_id'] !== $visitId) {
            abort(422, 'Visit ID does not match the submitted diet plan.');
        }

        $visit = Visit::findOrFail($visitId);

        // serving_counts are collected in Step 1 and kept in the diet-plan session
        // until this final step. Step 2 must not submit or overwrite them.
        $dietPlanSession = Session::get("dietPlan_{$visitId}", []);
        $servingCounts = $validated['type'] === 'exchange_lists'
            ? ($dietPlanSession['serving_counts'] ?? [])
            : null;

        DB::beginTransaction();

        try {
            $dietPlan = $visit->dietPlan;

            $header = [
                'visit_id' => $visitId,
                'theraputic_diet_id' => $validated['theraputic_diet_id'] ?? null,
                'entry_type' => $validated['entry_type'],
                'type' => $validated['type'],
                'total_cal' => $validated['total_cal'],
                'target_cal' => $validated['target_cal'],
                'serving_counts' => $servingCounts !== null
                    ? json_encode($servingCounts)
                    : null,
            ];

            if ($dietPlan) {
                $dietPlan->update($header);
                $dietPlan->details()->delete();
            } else {
                $dietPlan = DietPlan::create($header);
            }

            foreach ($validated['entries'] as $entry) {
                $itemId = (int) $entry['item_id'];
                $doseFormId = (int) $entry['dose_form_id'];
                $quant = (float) $entry['quant'];

                if ($validated['type'] === 'exchange_lists') {
                    $item = ExchangeListItem::with('exchangeListItemDoses')
                        ->findOrFail($itemId);

                    $dose = $item->exchangeListItemDoses
                        ->firstWhere('dose_form_id', $doseFormId);
                } else {
                    $item = Food::with('foodDoses')
                        ->findOrFail($itemId);

                    $dose = $item->foodDoses
                        ->firstWhere('dose_form_id', $doseFormId);
                }

                if (!$dose) {
                    throw new \Exception(
                        "Dose form {$doseFormId} does not belong to item {$itemId}."
                    );
                }

                DietPlanDetail::create([
                    'diet_plan_id' => $dietPlan->id,
                    'item_id' => $itemId,
                    'dose_form_id' => $doseFormId,
                    'quant' => $quant,
                    'meal_id' => $entry['meal_id'],
                    'day_no' => $entry['day_no'],
                ]);
            }
            if (array_key_exists('meal_notes', $validated)) {
                $this->syncMealNotes(
                    $dietPlan,
                    $validated['meal_notes']
                );
            }
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Diet plan completed successfully!',
                'diet_plan_id' => $dietPlan->id,
                'entries_saved' => count($validated['entries']),
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Diet plan complete error: ' . $e->getMessage(), [
                'visit_id' => $visitId,
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to save diet plan: ' . $e->getMessage(),
            ], 422);
        }
    }

    public function edit(DietPlan $dietPlan)
    {
        // Get the visit
        $visit = Visit::findOrFail($dietPlan->visit_id);

        // Get the therapeutic diet
        $theraputicDiet = null;
        $target_carb = 0;
        $target_protein = 0;
        $target_fat = 0;
        $target_cal = $dietPlan->target_cal ?? 0; // Use target_cal from diet_plans table

        if ($dietPlan->theraputic_diet_id) {
            $theraputicDiet = TheraputicDiet::find($dietPlan->theraputic_diet_id);
            if ($theraputicDiet) {
                // Calculate targets based on therapeutic diet percentages
                // Carb: 4 calories per gram, Protein: 4 calories per gram, Fat: 9 calories per gram
                $target_carb = ($target_cal * ($theraputicDiet->carb_percentage / 100)) / 4;
                $target_protein = ($target_cal * ($theraputicDiet->protein_percentage / 100)) / 4;
                $target_fat = ($target_cal * ($theraputicDiet->fat_percentage / 100)) / 9;
            }
        }

        // Get all diet plan details with relationships
        $dietPlanDetails = DietPlanDetail::where('diet_plan_id', $dietPlan->id)->get();

        $mealNotes = $dietPlan->mealNotes()
            ->pluck('note', 'meal_id')
            ->toArray();

        // Group details by day
        $groupedDetails = $dietPlanDetails->groupBy('day_no');

        // Prepare foods array
        $foods = [];
        $usedServings = [];

        // Exchange-list target servings are persisted on the diet plan.
        // Decode the JSON column so the edit Blade receives the same map
        // that was used when the plan was created.
        $servingCounts = [];
        if ($dietPlan->type === 'exchange_lists' && !empty($dietPlan->serving_counts)) {
            $servingCounts = is_array($dietPlan->serving_counts)
                ? $dietPlan->serving_counts
                : (json_decode($dietPlan->serving_counts, true) ?: []);
        }

        // Get all needed data based on diet plan type
        if ($dietPlan->type === 'exchange_lists') {
            $foodCategories = FoodCategory::with('exchangeListItems')->get();
            $itemsByMainCategory = $this->getExchangeListItemsGrouped();
        } else {
            $foodCategories = FoodCategory::with('foods')->get();
            $itemsByMainCategory = $this->getFoodsGrouped();
        }

        $theraputicDiets = TheraputicDiet::with('servingPresets')->get();

        // Build the foods array from diet plan details
        foreach ($dietPlanDetails as $detail) {
            // Get the item based on diet plan type
            $item = null;
            $nutrition = [];
            $doses = [];

            if ($dietPlan->type === 'exchange_lists') {
                $item = ExchangeListItem::with(['exchangeListItemDoses.doseForm', 'foodCategory'])
                    ->find($detail->item_id);
                if ($item) {
                    $doseAmount = (float) ($item->exchangeListItemDoses
                        ->firstWhere('dose_form_id', $detail->dose_form_id)
                        ?->amount ?? 1);
                    $nutrition = $this->calculateNutritionWithFactors(
                        $item,
                        ((float) ($detail->quant ?? 0)) * $doseAmount
                    );
                    // Get doses with proper formatting
                    $doses = $item->exchangeListItemDoses->map(function ($dose) {
                        return [
                            'id' => $dose->id,
                            'amount' => $dose->amount,
                            'dose_form_id' => $dose->dose_form_id,
                            'dose_form' => $dose->doseForm ? [
                                'id' => $dose->doseForm->id,
                                'name' => $dose->doseForm->name,
                                'ar_name' => $dose->doseForm->ar_name ?? '',
                            ] : null,
                        ];
                    })->toArray();
                }
            } else {
                $item = Food::with('foodDoses.doseForm')->find($detail->item_id);
                if ($item) {
                    $doseAmount = (float) ($item->foodDoses
                        ->firstWhere('dose_form_id', $detail->dose_form_id)
                        ?->amount ?? 1);
                    $factor = ((float) ($detail->quant ?? 0)) * $doseAmount;

                    $nutrition = [
                        'calories' => ($item->energy_kcal ?? 0) * $factor,
                        'carb' => ($item->carbohydrates_g ?? 0) * $factor,
                        'protein' => ($item->protein_g ?? 0) * $factor,
                        'fat' => ($item->fat_g ?? 0) * $factor,
                        'fiber' => ($item->fiber_g ?? 0) * $factor,
                    ];
                    // For foods, get doses from food_doses
                    if (method_exists($item, 'foodDoses')) {
                        $doses = $item->foodDoses->map(function ($dose) {
                            return [
                                'id' => $dose->id,
                                'amount' => $dose->amount,
                                'dose_form_id' => $dose->dose_form_id,
                                'dose_form' => $dose->doseForm ? [
                                    'id' => $dose->doseForm->id,
                                    'name' => $dose->doseForm->name,
                                    'ar_name' => $dose->doseForm->ar_name ?? '',
                                ] : null,
                            ];
                        })->toArray();
                    }
                }
            }

            if (!$item) {
                Log::warning('Item not found for detail ID: ' . $detail->id . ', Item ID: ' . $detail->item_id);
                continue;
            }

            // Prepare food entry with dose info
            $foodEntry = [
                'id' => $detail->id,
                'item_id' => $detail->item_id,
                'name' => $item->name ?? 'Unknown',
                'ar_name' => $item->ar_name ?? '',
                'food_category_id' => $item->food_category_id ?? null,
                'meal_id' => $detail->meal_id,
                'day_no' => $detail->day_no,
                'quant' => $detail->quant,
                'calories_per_unit' => $nutrition['calories'] ?? 0,
                'carb_per_unit' => $nutrition['carb'] ?? 0,
                'protein_per_unit' => $nutrition['protein'] ?? 0,
                'fat_per_unit' => $nutrition['fat'] ?? 0,
                'fiber_per_unit' => $nutrition['fiber'] ?? 0,
                'dose_info' => $detail->dose_info,
                'doses' => $doses,
                'dose_formatted' => $this->formatDoses($doses, $detail->quant ?? 1),
            ];

            // Add serving counts only for exchange list items
            if ($dietPlan->type === 'exchange_lists') {
                $foodEntry['serving_counts'] = $this->calculateServingCountsForItem($item);
            }

            $foods[] = $foodEntry;

            // Build used servings structure (only for exchange lists)
            if ($dietPlan->type === 'exchange_lists' && $detail->item_id && $item) {
                $categoryId = $item->food_category_id;
                $dayNo = $detail->day_no;

                if (!isset($usedServings[$dayNo])) {
                    $usedServings[$dayNo] = [];
                }
                if (!isset($usedServings[$dayNo][$categoryId])) {
                    $usedServings[$dayNo][$categoryId] = 0;
                }

                $servingCount = 0;
                $servingFields = [
                    'starch_serv_count',
                    'veg_serv_count',
                    'fruits_serv_count',
                    'legumes_serv_count',
                    'meat_serv_count',
                    'milk_serv_count',
                    'fat_serv_count'
                ];

                $doseAmount = (float) ($item->exchangeListItemDoses
                    ->firstWhere('dose_form_id', $detail->dose_form_id)
                    ?->amount ?? 1);

                foreach ($servingFields as $field) {
                    $servingCount += ($item->$field ?? 0)
                        * ((float) ($detail->quant ?? 0))
                        * $doseAmount;
                }

                $usedServings[$dayNo][$categoryId] += $servingCount;
            }
        }

        // Calculate serving counts (totals per category) - only for exchange lists
        if ($dietPlan->type === 'exchange_lists') {
            foreach ($usedServings as $day => $dayServings) {
                foreach ($dayServings as $categoryId => $count) {
                    if (!isset($servingCounts[$categoryId])) {
                        $servingCounts[$categoryId] = 0;
                    }
                    $servingCounts[$categoryId] += $count;
                }
            }
        }

        // Get day names
        $dayNames = [
            1 => 'Saturday',
            2 => 'Sunday',
            3 => 'Monday',
            4 => 'Tuesday',
            5 => 'Wednesday',
            6 => 'Thursday',
            7 => 'Friday'
        ];

        // Get selected day
        $selectedDay = 1;
        if (!empty($foods)) {
            $firstFood = reset($foods);
            $selectedDay = $firstFood['day_no'] ?? 1;
        }

        // For macro_nutrients, we need to pass foodsByMainCategory to the view
        $foodsByMainCategory = [];
        if ($dietPlan->type === 'macro_nutrients') {
            $mainFoodCategories = MainFoodCategory::with(['foodCategories.foods.foodDoses.doseForm'])->get();
            foreach ($mainFoodCategories as $mainCategory) {
                $foodsByMainCategory[$mainCategory->id] = [
                    'main_category' => $mainCategory,
                    'food_categories' => []
                ];
                foreach ($mainCategory->foodCategories as $foodCategory) {
                    $items = $foodCategory->foods->map(function ($food) {
                        return [
                            'id' => $food->id,
                            'name' => $food->name,
                            'ar_name' => $food->ar_name,
                            'food_category_id' => $food->food_category_id,
                            'carbohydrates_g' => $food->carbohydrates_g,
                            'protein_g' => $food->protein_g,
                            'fat_g' => $food->fat_g,
                            'ash_g' => $food->ash_g,
                            'fiber_g' => $food->fiber_g,
                            'energy_kcal' => $food->energy_kcal,
                            'food_doses' => $food->foodDoses->map(function ($dose) {
                                return [
                                    'dose_form_id' => $dose->dose_form_id,
                                    'amount' => $dose->amount,
                                    'dose_form' => $dose->doseForm ? [
                                        'id' => $dose->doseForm->id,

                                        'name' => $dose->doseForm->name,
                                        'ar_name' => $dose->doseForm->ar_name,
                                    ] : null,
                                ];
                            }),
                        ];
                    });
                    if ($items->isNotEmpty()) {
                        $foodsByMainCategory[$mainCategory->id]['food_categories'][$foodCategory->id] = [
                            'food_category' => $foodCategory,
                            'items' => $items
                        ];
                    }
                }
            }
        }

        // Debug: Log the data being passed
        Log::info('=== EDIT METHOD DATA ===');
        Log::info('Diet Plan Type: ' . $dietPlan->type);
        Log::info('Target Cal (from DB): ' . $target_cal);
        Log::info('Targets calculated:', [
            'target_carb' => $target_carb,
            'target_protein' => $target_protein,
            'target_fat' => $target_fat,
        ]);
        Log::info('Foods count: ' . count($foods));

        // Return the edit view with the data
        return view('dietPlans.edit', [
            'dietPlan' => $dietPlan,
            'visitId' => $dietPlan->visit_id,
            'visit' => $visit,
            'dietPlanType' => $dietPlan->type,
            'entryType' => $dietPlan->entry_type,
            'theraputicDietId' => $dietPlan->theraputic_diet_id,
            'target_carb' => $target_carb,
            'target_protein' => $target_protein,
            'target_fat' => $target_fat,
            'calc_fiber' => $dietPlan->calc_fiber ?? 0,
            'target_cal' => $target_cal, // Pass target_cal to view
            'total_cal' => $dietPlan->total_cal ?? 0,
            'foods' => $foods,
            'usedServings' => $usedServings,
            'servingCounts' => $servingCounts,
            'foodCategories' => $foodCategories ?? collect(),
            'theraputicDiets' => $theraputicDiets,
            'exchangeListItemsByMainCategory' => $itemsByMainCategory,
            'foodsByMainCategory' => $foodsByMainCategory,
            'dayNames' => $dayNames,
            'selectedDay' => $selectedDay,
            'groupedDetails' => $groupedDetails,
            'mealNotes' => $mealNotes,
        ]);
    }
    /**
     * Format doses for display
     */
    private function formatDoses($doses, $quantity = 1)
    {
        if (empty($doses)) {
            return '';
        }

        $formatted = [];
        foreach ($doses as $dose) {
            $amount = ($dose['amount'] ?? 0) * $quantity;
            $formName = $dose['dose_form']['name'] ?? 'Unknown';
            $formArName = $dose['dose_form']['ar_name'] ?? '';

            // Format the amount
            $amountStr = $this->formatAmount($amount);

            $formatted[] = trim($amountStr . ' ' . $formName . ($formArName ? ' - ' . $formArName : ''));
        }

        return implode(', ', $formatted);
    }

    /**
     * Format amount for display (e.g., 1.5 -> "1 1/2")
     */
    private function formatAmount($amount)
    {
        $n = floatval($amount);
        if (is_nan($n)) return $amount;

        $whole = floor($n);
        $frac = round($n - $whole, 2);

        if ($frac == 0) {
            return $whole > 0 ? (string)$whole : '0';
        }

        $fracWords = [
            0.5 => '½',
            0.25 => '¼',
            0.75 => '¾',
            0.33 => '⅓',
            0.67 => '⅔',
            0.125 => '⅛',
            0.375 => '⅜',
            0.625 => '⅝',
            0.875 => '⅞',
        ];

        $fracStr = $fracWords[$frac] ?? (string)$frac;

        if ($whole > 0) {
            return $whole . ' ' . $fracStr;
        }

        return $fracStr;
    }
    public function saveSession(Request $request)
    {
        $visitId = $request->visit_id;
        $entries = $request->entries;

        // Get existing session data
        $sessionData = Session::get("dietPlan_{$visitId}", []);
        $sessionData['entries'] = $entries;

        Session::put("dietPlan_{$visitId}", $sessionData);

        return response()->json([
            'success' => true,
            'message' => 'Data saved to session'
        ]);
    }
    /**
     * Calculate serving counts for an exchange list item
     */
    private function calculateServingCountsForItem($item)
    {
        // If item is null, return default values
        if (!$item) {
            return [
                'starch_serv_count' => 0,
                'veg_serv_count' => 0,
                'fruits_serv_count' => 0,
                'legumes_serv_count' => 0,
                'meat_serv_count' => 0,
                'milk_serv_count' => 0,
                'fat_serv_count' => 0,
            ];
        }

        // Only ExchangeListItem has serving counts
        if ($item instanceof \App\Models\ExchangeListItem) {
            return [
                'starch_serv_count' => $item->starch_serv_count ?? 0,
                'veg_serv_count' => $item->veg_serv_count ?? 0,
                'fruits_serv_count' => $item->fruits_serv_count ?? 0,
                'legumes_serv_count' => $item->legumes_serv_count ?? 0,
                'meat_serv_count' => $item->meat_serv_count ?? 0,
                'milk_serv_count' => $item->milk_serv_count ?? 0,
                'fat_serv_count' => $item->fat_serv_count ?? 0,
            ];
        }

        // Foods don't have serving counts
        return [
            'starch_serv_count' => 0,
            'veg_serv_count' => 0,
            'fruits_serv_count' => 0,
            'legumes_serv_count' => 0,
            'meat_serv_count' => 0,
            'milk_serv_count' => 0,
            'fat_serv_count' => 0,
        ];
    }

    /**
     * Calculate nutrition from an item
     * Both ExchangeListItem and Food have these fields
     */
// private function calculateNutritionFromItem($item)
// {
//     // If item is null, return default values
//     if (!$item) {
//         return [
//             'calories' => 0,
//             'carb' => 0,
//             'protein' => 0,
//             'fat' => 0,
//             'fiber' => 0,
//         ];
//     }

//     // Both ExchangeListItem and Food have these nutrition fields
//     return [
//         'calories' => $item->energy_kcal ?? 0,
//         'carb' => $item->carbohydrates_g ?? 0,
//         'protein' => $item->protein_g ?? 0,
//         'fat' => $item->fat_g ?? 0,
//         'fiber' => $item->fiber_g ?? 0,
//     ];
// }

    /**
     * Calculate nutrition with factors for exchange list items
     */
    private function calculateNutritionWithFactors($item, $quantity = 1)
    {
        if (!$item) {
            return [
                'calories' => 0,
                'carb' => 0,
                'protein' => 0,
                'fat' => 0,
                'fiber' => 0,
            ];
        }

        // For Exchange List Items, nutrition is calculated by multiplying factors
        if ($item instanceof \App\Models\ExchangeListItem) {
            // Get factors from the food category
            $foodCategory = $item->foodCategory;

            if ($foodCategory) {
                $factor = $quantity;
                return [
                    'calories' => ($foodCategory->serv_calories ?? 0) * $factor,
                    'carb' => ($foodCategory->carb_factor ?? 0) * $factor,
                    'protein' => ($foodCategory->protein_factor ?? 0) * $factor,
                    'fat' => ($foodCategory->fat_factor ?? 0) * $factor,
                    'fiber' => ($foodCategory->fiber_factor ?? 0) * $factor,
                ];
            }

            // Fallback to direct values if no food category
            return [
                'calories' => ($item->energy_kcal ?? 0) * $quantity,
                'carb' => ($item->carbohydrates_g ?? 0) * $quantity,
                'protein' => ($item->protein_g ?? 0) * $quantity,
                'fat' => ($item->fat_g ?? 0) * $quantity,
                'fiber' => ($item->fiber_g ?? 0) * $quantity,
            ];
        }

        // For Foods, use direct values (already per 100g or per serving)
        return [
            'calories' => ($item->energy_kcal ?? 0) * $quantity,
            'carb' => ($item->carbohydrates_g ?? 0) * $quantity,
            'protein' => ($item->protein_g ?? 0) * $quantity,
            'fat' => ($item->fat_g ?? 0) * $quantity,
            'fiber' => ($item->fiber_g ?? 0) * $quantity,
        ];
    }

    /**
     * Get nutrition for display (without multiplying by quantity)
     */
    private function getNutritionPerUnit($item)
    {
        if (!$item) {
            return [
                'calories' => 0,
                'carb' => 0,
                'protein' => 0,
                'fat' => 0,
                'fiber' => 0,
            ];
        }

        // For Exchange List Items, use food category factors (per serving)
        if ($item instanceof \App\Models\ExchangeListItem) {
            $foodCategory = $item->foodCategory;

            if ($foodCategory) {
                return [
                    'calories' => $foodCategory->serv_calories ?? 0,
                    'carb' => $foodCategory->carb_factor ?? 0,
                    'protein' => $foodCategory->protein_factor ?? 0,
                    'fat' => $foodCategory->fat_factor ?? 0,
                    'fiber' => $foodCategory->fiber_factor ?? 0,
                ];
            }

            // Fallback to direct values
            return [
                'calories' => $item->energy_kcal ?? 0,
                'carb' => $item->carbohydrates_g ?? 0,
                'protein' => $item->protein_g ?? 0,
                'fat' => $item->fat_g ?? 0,
                'fiber' => $item->fiber_g ?? 0,
            ];
        }

        // For Foods, use direct values (per 100g)
        return [
            'calories' => $item->energy_kcal ?? 0,
            'carb' => $item->carbohydrates_g ?? 0,
            'protein' => $item->protein_g ?? 0,
            'fat' => $item->fat_g ?? 0,
            'fiber' => $item->fiber_g ?? 0,
        ];
    }
    /**
     * Get foods grouped by main category (for macro_nutrients)
     */
    private function getFoodsGrouped()
    {
        $grouped = [];

        try {
            // Get all main categories with their food categories and foods
            $mainCategories = MainFoodCategory::with(['foodCategories.foods.foodDoses.doseForm'])->get();

            Log::info('Main categories found: ' . $mainCategories->count());

            if ($mainCategories->isEmpty()) {
                Log::warning('No main categories found');
                return $grouped;
            }

            foreach ($mainCategories as $mainCategory) {
                Log::info('Processing main category: ' . $mainCategory->id . ' - ' . $mainCategory->name);

                $grouped[$mainCategory->id] = [
                    'main_category' => $mainCategory,
                    'food_categories' => []
                ];

                foreach ($mainCategory->foodCategories as $foodCategory) {
                    Log::info('  Processing food category: ' . $foodCategory->id . ' - ' . $foodCategory->name . ' (Items: ' . $foodCategory->foods->count() . ')');

                    $items = $foodCategory->foods;

                    // Convert items to array with proper IDs
                    $itemsArray = [];
                    foreach ($items as $item) {
                        $itemsArray[] = [
                            'id' => $item->id,
                            'name' => $item->name,
                            'ar_name' => $item->ar_name ?? '',
                            'food_category_id' => $item->food_category_id,
                            'energy_kcal' => $item->energy_kcal ?? 0,
                            'carbohydrates_g' => $item->carbohydrates_g ?? 0,
                            'protein_g' => $item->protein_g ?? 0,
                            'fat_g' => $item->fat_g ?? 0,
                            'fiber_g' => $item->fiber_g ?? 0,
                            'food_doses' => $item->foodDoses->map(function ($dose) {
                                return [
                                    'id' => $dose->id,
                                    'dose_form_id' => $dose->dose_form_id,
                                    'amount' => $dose->amount,
                                    'dose_form' => $dose->doseForm ? [
                                        'id' => $dose->doseForm->id,
                                        'name' => $dose->doseForm->name,
                                        'ar_name' => $dose->doseForm->ar_name ?? '',
                                    ] : null,
                                ];
                            })->toArray(),
                        ];
                    }

                    $grouped[$mainCategory->id]['food_categories'][$foodCategory->id] = [
                        'food_category' => $foodCategory,
                        'items' => $itemsArray
                    ];
                }
            }

            Log::info('Foods grouped successfully', [
                'main_categories' => count($grouped),
                'total_items' => $this->countTotalItems($grouped)
            ]);

            return $grouped;
        } catch (\Exception $e) {
            Log::error('Error getting foods grouped: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return $grouped;
        }
    }

    private function countTotalItems($grouped)
    {
        $count = 0;
        foreach ($grouped as $mainData) {
            if (isset($mainData['food_categories'])) {
                foreach ($mainData['food_categories'] as $categoryData) {
                    $count += count($categoryData['items'] ?? []);
                }
            }
        }
        return $count;
    }
    // Helper method to get exchange list items grouped by main category
    private function getExchangeListItemsGrouped()
    {
        // Get all main categories with their food categories and items
        $mainCategories = MainFoodCategory::with(['foodCategories.exchangeListItems'])->get();

        $grouped = [];
        foreach ($mainCategories as $mainCategory) {
            $grouped[$mainCategory->id] = [
                'name' => $mainCategory->name,
                'food_categories' => []
            ];

            foreach ($mainCategory->foodCategories as $foodCategory) {
                $grouped[$mainCategory->id]['food_categories'][$foodCategory->id] = [
                    'name' => $foodCategory->name,
                    'ar_name' => $foodCategory->ar_name,
                    'items' => $foodCategory->exchangeListItems->map(function ($item) {
                        return [
                            'id' => $item->id,
                            'name' => $item->name,
                            'ar_name' => $item->ar_name,
                            'starch_serv_count' => $item->starch_serv_count,
                            'veg_serv_count' => $item->veg_serv_count,
                            'fruits_serv_count' => $item->fruits_serv_count,
                            'legumes_serv_count' => $item->legumes_serv_count,
                            'meat_serv_count' => $item->meat_serv_count,
                            'milk_serv_count' => $item->milk_serv_count,
                            'fat_serv_count' => $item->fat_serv_count,
                            'exchange_list_item_doses' => $item->exchangeListItemDoses->map(function ($dose) {
                                return [
                                    'id' => $dose->id,
                                    'amount' => $dose->amount,
                                    'dose_form' => $dose->doseForm ? [
                                        'id' => $dose->doseForm->id,
                                        'name' => $dose->doseForm->name,
                                        'ar_name' => $dose->doseForm->ar_name,
                                    ] : null,
                                ];
                            })->toArray(),
                        ];
                    })->toArray()
                ];
            }
        }

        return $grouped;
    }
    public function update(Request $request, DietPlan $dietPlan)
    {
        $request->validate([
            'diet_plan_type' => 'required|string|in:exchange_lists,macro_nutrients',
            'entry_type' => 'required|string|in:all_days,specific_days',
            'foods_payload' => 'required|string',
            'theraputic_diet_id' => 'nullable|integer|exists:theraputic_diets,id',
            'target_carb' => 'nullable|numeric|min:0',
            'target_protein' => 'nullable|numeric|min:0',
            'target_fat' => 'nullable|numeric|min:0',
            'calc_fiber' => 'nullable|numeric|min:0',
            'total_cal' => 'nullable|numeric|min:0',
            'visit_id' => 'required|integer|exists:visits,id',
            'meal_notes' => 'sometimes|array',
            'meal_notes.*' => 'nullable|string|max:5000',
        ]);

        $decoded = json_decode($request->input('foods_payload'), true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
            return redirect()->back()->with('error', 'Invalid foods data.')->withInput();
        }

        if (isset($decoded[0]) && is_array($decoded[0])) {
            $foods = $decoded;
        } else {
            $foods = $decoded['foods'] ?? [];
        }

        // serving_counts belong to Step 1. They must never come from Step 2
        // foods_payload and must not be changed by the Step 2 update.
        $servingCounts = [];
        if ($request->diet_plan_type === 'exchange_lists' && !empty($dietPlan->serving_counts)) {
            $servingCounts = is_array($dietPlan->serving_counts)
                ? $dietPlan->serving_counts
                : (json_decode($dietPlan->serving_counts, true) ?: []);
        }

        // Never erase an existing plan because the browser sent an empty payload.
        if (empty($foods)) {
            return redirect()->back()
                ->with('error', 'No food items were submitted. Existing diet plan was not changed.')
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // Validate every item and its selected dose BEFORE deleting anything.
            foreach ($foods as $index => $food) {
                if (!isset($food['item_id'], $food['meal_id'], $food['dose_form_id'], $food['quant'])) {
                    throw new \Exception("Missing required data for food item #" . ($index + 1));
                }

                $itemId = (int) $food['item_id'];
                $doseFormId = (int) $food['dose_form_id'];

                if ($request->diet_plan_type === 'exchange_lists') {
                    $item = ExchangeListItem::with('exchangeListItemDoses')->find($itemId);
                    if (!$item) {
                        throw new \Exception("Exchange list item {$itemId} was not found.");
                    }
                    $dose = $item->exchangeListItemDoses->firstWhere('dose_form_id', $doseFormId);
                } else {
                    $item = Food::with('foodDoses')->find($itemId);
                    if (!$item) {
                        throw new \Exception("Food item {$itemId} was not found.");
                    }
                    $dose = $item->foodDoses->firstWhere('dose_form_id', $doseFormId);
                }

                if (!$dose) {
                    throw new \Exception(
                        "Dose form {$doseFormId} does not belong to item {$itemId}."
                    );
                }
            }

            if ($request->diet_plan_type === 'exchange_lists') {
                $this->validateServingLimits($foods, $servingCounts);
            }

            $dietPlan->update([
                'type' => $request->diet_plan_type,
                'entry_type' => $request->entry_type,
                'theraputic_diet_id' => $request->theraputic_diet_id ?: null,
                'target_carb' => $request->target_carb ?: 0,
                'target_protein' => $request->target_protein ?: 0,
                'target_fat' => $request->target_fat ?: 0,
                'calc_fiber' => $request->calc_fiber ?: 0,
                'total_cal' => $request->total_cal ?: 0,
                'serving_counts' => $request->diet_plan_type === 'exchange_lists'
                    ? json_encode($servingCounts)
                    : null,
            ]);

            $dietPlan->details()->delete();

            foreach ($foods as $food) {
                $itemId = (int) $food['item_id'];
                $doseFormId = (int) $food['dose_form_id'];
                $quant = (float) $food['quant'];

                if ($request->diet_plan_type === 'exchange_lists') {
                    $item = ExchangeListItem::with(['foodCategory', 'exchangeListItemDoses'])->findOrFail($itemId);
                    $doseAmount = (float) ($item->exchangeListItemDoses
                        ->firstWhere('dose_form_id', $doseFormId)
                        ?->amount ?? 1);

                    $calories = (float) ($item->foodCategory->serv_calories ?? $item->energy_kcal ?? 0) * $quant * $doseAmount;
                    $carb = (float) ($item->foodCategory->carb_factor ?? $item->carbohydrates_g ?? 0) * $quant * $doseAmount;
                    $protein = (float) ($item->foodCategory->protein_factor ?? $item->protein_g ?? 0) * $quant * $doseAmount;
                    $fat = (float) ($item->foodCategory->fat_factor ?? $item->fat_g ?? 0) * $quant * $doseAmount;
                    $fiber = (float) ($item->foodCategory->fiber_factor ?? $item->fiber_g ?? 0) * $quant * $doseAmount;
                } else {
                    $item = Food::with('foodDoses')->findOrFail($itemId);
                    $doseAmount = (float) ($item->foodDoses
                        ->firstWhere('dose_form_id', $doseFormId)
                        ?->amount ?? 1);
                    $factor = $quant * $doseAmount;

                    // Food nutrients are stored per 100g; dose amount is the fraction
                    // of that 100g base represented by one physical dose.
                    $calories = (float) ($item->energy_kcal ?? 0) * $factor;
                    $carb = (float) ($item->carbohydrates_g ?? 0) * $factor;
                    $protein = (float) ($item->protein_g ?? 0) * $factor;
                    $fat = (float) ($item->fat_g ?? 0) * $factor;
                    $fiber = (float) ($item->fiber_g ?? 0) * $factor;
                }

                DietPlanDetail::create([
                    'diet_plan_id' => $dietPlan->id,
                    'item_id' => $itemId,
                    'dose_form_id' => $doseFormId,
                    'meal_id' => $food['meal_id'],
                    'day_no' => $food['day_no'] ?? 0,
                    'quant' => $quant,
                    'calories' => $calories,
                    'carb' => $carb,
                    'protein' => $protein,
                    'fat' => $fat,
                    'fiber' => $fiber,
                    'dose_info' => $food['dose_info'] ?? null,
                ]);
            }
            if ($request->has('meal_notes')) {
                $this->syncMealNotes(
                    $dietPlan,
                    $request->input('meal_notes', [])
                );
            }
            DB::commit();

            Session::forget("edit_dietPlan_{$dietPlan->id}");
            Session::forget("dietPlan_{$dietPlan->visit_id}");

            return redirect()->route('visits.show', $dietPlan->visit_id)
                ->with('success', 'Diet plan updated successfully!');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Diet plan update error: ' . $e->getMessage(), [
                'diet_plan_id' => $dietPlan->id,
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->back()
                ->with('error', 'Failed to update diet plan: ' . $e->getMessage())
                ->withInput();
        }
    }
    private function syncMealNotes(DietPlan $dietPlan, array $mealNotes): void
    {
        foreach ($mealNotes as $mealId => $note) {

            $note = trim((string) ($note ?? ''));

            if ($note === '') {
                $dietPlan->mealNotes()
                    ->where('meal_id', (int) $mealId)
                    ->delete();

                continue;
            }

            $dietPlan->mealNotes()->updateOrCreate(
                [
                    'meal_id' => (int) $mealId,
                ],
                [
                    'note' => $note,
                ]
            );
        }
    }
    /**
     * Validate serving limits for exchange lists
     */
    private function validateServingLimits($foods, $servingCounts)
    {
        $usedServings = [];

        foreach ($foods as $food) {
            if (!isset($food['item_id'], $food['day_no'], $food['quant'], $food['dose_form_id'])) {
                continue;
            }

            $item = ExchangeListItem::with('exchangeListItemDoses')
                ->find($food['item_id']);

            if (!$item) {
                throw new \Exception("Exchange list item {$food['item_id']} was not found.");
            }

            $dose = $item->exchangeListItemDoses
                ->firstWhere('dose_form_id', (int) $food['dose_form_id']);

            if (!$dose) {
                throw new \Exception(
                    "Dose form {$food['dose_form_id']} does not belong to exchange item {$food['item_id']}."
                );
            }

            $categoryId = $item->food_category_id;
            $dayNo = (int) $food['day_no'];
            $usedServings[$dayNo][$categoryId] = ($usedServings[$dayNo][$categoryId] ?? 0)
                + ((float) $food['quant'] * (float) ($dose->amount ?? 1));
        }

        foreach ($usedServings as $dayNo => $dayServings) {
            foreach ($dayServings as $categoryId => $used) {
                $available = (float) ($servingCounts[$categoryId] ?? 0);
                if ($used > $available) {
                    throw new \Exception(
                        "Serving limit exceeded for day {$dayNo}, category ID {$categoryId}. " .
                            "Used: " . round($used, 2) . ", Available: " . round($available, 2)
                    );
                }
            }
        }
    }
    private function groupDietPlanData($dietPlan)
    {
        $dayNames = [
            0 => 'All Days',
            1 => 'Saturday',
            2 => 'Sunday',
            3 => 'Monday',
            4 => 'Tuesday',
            5 => 'Wednesday',
            6 => 'Thursday',
            7 => 'Friday',
        ];

        $mealNames = [
            1 => 'Breakfast',
            2 => 'Snack 1',
            3 => 'Lunch',
            4 => 'Snack 2',
            5 => 'Dinner',
        ];

        $groupedData = [];

        foreach ($dietPlan->details as $detail) {
            $dayNo = (int) ($detail->day_no ?? 0);
            $mealId = (int) ($detail->meal_id ?? 1);

            if (!isset($groupedData[$dayNo])) {
                $groupedData[$dayNo] = [
                    'day_name' => $dayNames[$dayNo] ?? 'Unknown Day',
                    'day_no' => $dayNo,
                    'meals' => [],
                ];
            }

            if (!isset($groupedData[$dayNo]['meals'][$mealId])) {
                $groupedData[$dayNo]['meals'][$mealId] = [
                    'meal_name' => $mealNames[$mealId] ?? 'Unknown Meal',
                    'meal_id' => $mealId,
                    'items' => [],
                ];
            }

            if ($dietPlan->type === 'exchange_lists') {
                $item = $detail->exchangeListItem;
                $doseForm = $item?->exchangeListItemDoses
                    ?->firstWhere('dose_form_id', $detail->dose_form_id)
                    ?->doseForm;
            } else {
                $item = $detail->food;
                $doseForm = $item?->foodDoses
                    ?->firstWhere('dose_form_id', $detail->dose_form_id)
                    ?->doseForm;
            }

            if (!$item) {
                continue;
            }

            // Print data is intentionally view-only: no nutrition calculations.
            $groupedData[$dayNo]['meals'][$mealId]['items'][] = [
                'name' => $item->name ?? '',
                'ar_name' => $item->ar_name ?? '',
                'dose_form' => $doseForm?->name ?? null,
                'dose_form_ar_name' => $doseForm?->ar_name ?? null,
                'quant' => $detail->quant ?? 0,
            ];
        }

        uksort($groupedData, function ($a, $b) {
            if ((int) $a === 0) return -1;
            if ((int) $b === 0) return 1;
            return (int) $a <=> (int) $b;
        });

        foreach ($groupedData as &$day) {
            ksort($day['meals']);
        }
        unset($day);

        return $groupedData;
    }
    public function preview($dietPlanId)
    {
        try {
            $dietPlan = DietPlan::with([
                'visit.patient',
                'details.exchangeListItem.exchangeListItemDoses.doseForm',
                'details.food.foodDoses.doseForm',
                'theraputicDiet',
                'mealNotes'
            ])->findOrFail($dietPlanId);

            $groupedData = $this->groupDietPlanData($dietPlan);

            // Return the view directly for preview
            return view('dietPlans.print', compact('dietPlan', 'groupedData'));
        } catch (\Exception $e) {
            Log::error('Preview Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to preview: ' . $e->getMessage());
        }
    }
    public function print($dietPlanId, Request $request)
    {
        try {
            // Check if it's a preview request
            if ($request->has('preview')) {
                $dietPlan = DietPlan::with([
                    'visit.patient',
                    'details.exchangeListItem.foodCategory',
                    'details.food.foodCategory',
                    'theraputicDiet'
                ])->findOrFail($dietPlanId);

                $groupedData = $this->groupDietPlanData($dietPlan);
                return view('dietPlans.print', compact('dietPlan', 'groupedData'));
            }

            // Clear output buffers for PDF generation
            while (ob_get_level()) {
                ob_end_clean();
            }
            ob_start();

            // Fetch the diet plan with relations
            $dietPlan = DietPlan::with([
                'visit.patient',
                'details.exchangeListItem.exchangeListItemDoses.doseForm',
                'details.food.foodDoses.doseForm',
                'theraputicDiet'
            ])->findOrFail($dietPlanId);

            // Group details by day and meal
            $groupedData = $this->groupDietPlanData($dietPlan);

            // Generate HTML from view
            $html = view('dietPlans.print', compact('dietPlan', 'groupedData'))->render();
            ob_clean();

            // Configure MPDF with proper settings
            $mpdf = new Mpdf([
                'mode' => 'utf-8',
                'format' => 'A4',
                'default_font_size' => 12,
                'default_font' => 'dejavusans',
                'margin_left' => 15,
                'margin_right' => 15,
                'margin_top' => 15,
                'margin_bottom' => 15,
                'margin_header' => 10,
                'margin_footer' => 10,
                'tempDir' => storage_path('app/temp'),
            ]);

            // Write HTML to PDF
            $mpdf->WriteHTML($html);

            // Generate PDF as string
            $pdfContent = $mpdf->Output('', 'S');
            ob_end_clean();

            // Return PDF as response
            return response($pdfContent, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="dietplan_' . $dietPlanId . '.pdf"',
                'Content-Length' => strlen($pdfContent),
                'Cache-Control' => 'private, max-age=0, must-revalidate',
                'Pragma' => 'public',
            ]);
        } catch (\Exception $e) {
            while (ob_get_level() > 0) {
                ob_end_clean();
            }
            Log::error('PDF Generation Error: ' . $e->getMessage());
            Log::error($e->getTraceAsString());

            if (headers_sent($file, $line)) {
                Log::error("Headers already sent in $file on line $line");
                return redirect()->back()->with('error', 'Cannot generate PDF: Headers already sent. Check for output in ' . $file . ' line ' . $line);
            }

            return redirect()->back()->with('error', 'Failed to generate PDF: ' . $e->getMessage());
        }
    }
    public function destroy(DietPlan $dietPlan)
    {
        $visitId = $dietPlan->visit_id;
        // Delete all related diet_plan_details first
        $dietPlan->details()->delete();
        $dietPlan->delete();

        return redirect()->route('visits.show', $visitId)
            ->with('success', 'Diet plan deleted successfully!');
    }
    public function saveAsTemplate(Request $request, DietPlan $dietPlan)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $dietPlan->load([
            'details',
            'mealNotes',
            'visit.patient',
        ]);

        // Ensure the source plan belongs to the logged-in user.
        abort_unless(
            $dietPlan->visit?->patient?->user_id == auth()->id(),
            403
        );

        DB::transaction(function () use ($request, $dietPlan) {

            $template = DietPlanTemplate::create([
                'user_id' => auth()->id(),
                'title' => $request->title,
                'type' => $dietPlan->type,
                'entry_type' => $dietPlan->entry_type,
                'theraputic_diet_id' => $dietPlan->theraputic_diet_id,
                'target_cal' => $dietPlan->target_cal,
                'total_cal' => $dietPlan->total_cal,
                'serving_counts' => $dietPlan->serving_counts,
            ]);

            foreach ($dietPlan->details as $detail) {
                $template->details()->create([
                    'item_id' => $detail->item_id,
                    'dose_form_id' => $detail->dose_form_id,
                    'quant' => $detail->quant,
                    'meal_id' => $detail->meal_id,
                    'day_no' => $detail->day_no,
                ]);
            }

            foreach ($dietPlan->mealNotes as $note) {
                $template->mealNotes()->create([
                    'meal_id' => $note->meal_id,
                    'note' => $note->note,
                ]);
            }
        });

        return back()->with('success', 'Diet plan saved as a template successfully.');
    }
    public function templates(Visit $visit)
    {
        // Verify that this visit belongs to the logged-in user.
        abort_unless(
            $visit->patient?->user_id == auth()->id(),
            403
        );

        $templates = DietPlanTemplate::where('user_id', auth()->id())
            ->with('theraputicDiet')
            ->latest()
            ->paginate(15);

        return view('dietPlans.templates', compact('templates', 'visit'));
    }
    public function templatePreview(Visit $visit, DietPlanTemplate $template)
    {
        abort_unless(
            $visit->patient?->user_id == auth()->id(),
            403
        );

        abort_unless($template->user_id == auth()->id(), 403);

        $template->load([
            'details.exchangeListItem.exchangeListItemDoses.doseForm',
            'details.food.foodDoses.doseForm',
            'theraputicDiet',
            'mealNotes',
        ]);

        $groupedData = $this->groupDietPlanData($template);

        return view('dietPlans.template-preview', compact(
            'template',
            'visit',
            'groupedData'
        ));
    }
    public function applyTemplate(Visit $visit, DietPlanTemplate $template)
    {
        // Verify visit ownership.
        abort_unless(
            $visit->patient?->user_id == auth()->id(),
            403
        );

        // Verify template ownership.
        abort_unless($template->user_id == auth()->id(), 403);

        $template->load(['details', 'mealNotes']);

        DB::transaction(function () use ($visit, $template) {

            // Create a new diet plan for this visit.
            $dietPlan = DietPlan::create([
                'visit_id' => $visit->id,
                'type' => $template->type,
                'entry_type' => $template->entry_type,
                'theraputic_diet_id' => $template->theraputic_diet_id,
                'target_cal' => $template->target_cal,
                'total_cal' => $template->total_cal,
                'serving_counts' => $template->serving_counts,
            ]);

            // Copy all diet plan details.
            foreach ($template->details as $detail) {
                $dietPlan->details()->create([
                    'item_id' => $detail->item_id,
                    'dose_form_id' => $detail->dose_form_id,
                    'quant' => $detail->quant,
                    'meal_id' => $detail->meal_id,
                    'day_no' => $detail->day_no,
                ]);
            }

            // Copy meal notes.
            foreach ($template->mealNotes as $note) {
                $dietPlan->mealNotes()->create([
                    'meal_id' => $note->meal_id,
                    'note' => $note->note,
                ]);
            }
        });

        return redirect()
            ->route('visits.show', $visit->id)
            ->with('success', 'Diet plan template applied successfully.');
    }
    public function generateAiEntries(Request $request, int $visitId): JsonResponse
    {
        set_time_limit(120);

        $validated = $request->validate([
            'type' => 'required|string|in:exchange_lists,macro_nutrients',
            'entry_type' => 'required|string|in:all_days,specific_days',
            'theraputic_diet_id' => 'nullable|integer',
            'instructions' => 'nullable|string|max:2000',
        ]);

        $visit = Visit::with('patient')->findOrFail($visitId);
        $sessionData = Session::get("dietPlan_{$visitId}", []);
        $servingCounts = $validated['type'] === 'exchange_lists'
            ? ($sessionData['serving_counts'] ?? [])
            : null;

        try {
            $targetCal = (float) ($sessionData['total_cal'] ?? $visit->target_calories ?? 1800);
            $promptText = $this->buildAiPrompt($validated, $visit, $sessionData, $targetCal, $servingCounts);

            $agent = new DietPlanAgent(
                planType: $validated['type'],
                entryType: $validated['entry_type'],
                theraputicDietId: !empty($validated['theraputic_diet_id']) ? (int) $validated['theraputic_diet_id'] : null,
                targetCal: $targetCal,
                servingCounts: $servingCounts,
            );

            $response = $this->promptWithRetry($agent, $promptText, $visitId);
            $data = $response->toArray();
            $rawEntries = is_array($data['entries'] ?? null) ? $data['entries'] : [];

            [$hydratedEntries, $usedServings] = $this->hydrateAiEntries(
                $rawEntries,
                $validated['type'],
                $validated['entry_type'],
                $servingCounts
            );

            if ($validated['type'] === 'exchange_lists' && !empty($servingCounts)) {
                $hydratedEntries = $this->topUpExchangeServings(
                    $hydratedEntries,
                    $usedServings,
                    $servingCounts,
                    $validated['entry_type']
                );
            }

            if ($validated['type'] === 'macro_nutrients' && $targetCal > 0 && !empty($hydratedEntries)) {
                $hydratedEntries = $this->scaleMacroEntries(
                    $hydratedEntries,
                    $targetCal,
                    $validated['entry_type']
                );
            }

            return response()->json([
                'success' => true,
                'entries' => $hydratedEntries,
                'meal_notes' => is_array($data['meal_notes'] ?? null) ? $data['meal_notes'] : [],
            ]);
        } catch (\Throwable $e) {
            Log::error('AI Step 2 generation error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    private function buildAiPrompt(
        array $validated,
        Visit $visit,
        array $sessionData,
        float $targetCal,
        ?array $servingCounts
    ): string {
        $contextLines = [];

        if (!empty($validated['instructions'])) {
            $contextLines[] = "PRIORITY SPECIALIST INSTRUCTIONS (follow closely): {$validated['instructions']}";
        }

        $contextLines[] = "Build a {$validated['type']} diet plan ({$validated['entry_type']}) for visit #{$visit->id} targeting {$targetCal} kcal.";
        $contextLines[] = 'First call the catalog search tool to retrieve real items, item_id values, and dose_form_id values. Do NOT return an empty entries array.';
        $contextLines[] = 'Distribute entries across ALL 5 meals: meal_id 1 = Breakfast, 2 = Snack 1, 3 = Lunch, 4 = Snack 2, 5 = Dinner, using only IDs returned by the catalog tool.';

        if ($validated['type'] === 'macro_nutrients') {
            $macroTargets = array_filter([
                'calories_kcal' => $targetCal,
                'carbs_g' => (float) ($sessionData['target_carb'] ?? 0),
                'protein_g' => (float) ($sessionData['target_protein'] ?? 0),
                'fat_g' => (float) ($sessionData['target_fat'] ?? 0),
                'fiber_g' => (float) ($sessionData['calc_fiber'] ?? 0),
            ], static fn(float $v): bool => $v > 0);

            if (!empty($macroTargets)) {
                $contextLines[] = 'REQUIRED DAILY MACRO TARGETS: ' . json_encode($macroTargets)
                    . '. Fill as close to 100% of ALL targets as possible without exceeding calories_kcal.';
            }
        }

        if (!empty($servingCounts)) {
            $nonZeroTargets = array_filter(
                $servingCounts,
                static fn($v): bool => (float) $v > 0
            );

            if (!empty($nonZeroTargets)) {
                $contextLines[] = 'REQUIRED TARGET SERVINGS per food_category_id: ' . json_encode($nonZeroTargets)
                    . '. Fill 100% of EVERY category listed (do not leave any category short or empty, and do not exceed the target).';
            }
        }

        return implode("\n", $contextLines);
    }

    private function promptWithRetry(DietPlanAgent $agent, string $promptText, int $visitId): mixed
    {
        $maxAttempts = 3;
        $models = ['gemini-3.5-flash-lite', 'gemini-3.5-flash-lite', 'gemini-3.1-flash-lite'];

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            $model = $models[$attempt - 1] ?? 'gemini-3.5-flash-lite';

            try {
                return $agent->prompt($promptText, model: $model);
            } catch (\Throwable $e) {
                $message = strtolower($e->getMessage());
                $isTransient = str_contains($message, 'overload')
                    || str_contains($message, 'unavailable')
                    || str_contains($message, 'rate limit')
                    || str_contains($message, 'resource_exhausted')
                    || str_contains($message, '429')
                    || str_contains($message, '503')
                    || str_contains($message, 'timed out')
                    || str_contains($message, 'timeout');

                if (!$isTransient || $attempt === $maxAttempts) {
                    throw $e;
                }

                Log::warning('Transient AI error, retrying prompt', [
                    'visit_id' => $visitId,
                    'attempt' => $attempt,
                    'max_attempts' => $maxAttempts,
                    'error' => $e->getMessage(),
                ]);

                sleep($attempt);
            }
        }

        throw new \RuntimeException('AI prompt retry loop exited unexpectedly.');
    }

    /**
     * @return array{0: array<int, array<string, mixed>>, 1: array<string, float>}
     */
       /**
     * @return array{0: array<int, array<string, mixed>>, 1: array<string, float>}
     */
    private function hydrateAiEntries(
        array $rawEntries,
        string $planType,
        string $entryType,
        ?array $servingCounts
    ): array {
        $hydratedEntries = [];
        $usedServings = [];
        $skippedCount = 0;

        foreach ($rawEntries as $index => $entry) {
            if (!is_array($entry)) {
                $skippedCount++;
                continue;
            }

            $itemId = (int) ($entry['item_id'] ?? 0);
            $doseFormId = (int) ($entry['dose_form_id'] ?? 0);

            $rawQuant = $entry['quant'] ?? 0;
            if (is_string($rawQuant) && !is_numeric($rawQuant)) {
                if (preg_match('/-?\d+(?:\.\d+)?/', $rawQuant, $matches)) {
                    $rawQuant = $matches[0];
                }
            }
            $quant = (float) $rawQuant;

            $mealId = (int) ($entry['meal_id'] ?? (($index % 5) + 1));
            if ($mealId < 1 || $mealId > 5) {
                $mealId = ($index % 5) + 1;
            }

            $dayNo = $entryType === 'specific_days'
                ? max(1, min(7, (int) ($entry['day_no'] ?? 1)))
                : 0;

            if ($quant <= 0) {
                $skippedCount++;
                continue;
            }

            if ($planType === 'exchange_lists') {
                $item = ExchangeListItem::with(['foodCategory', 'exchangeListItemDoses'])->find($itemId);

                if (!$item && !empty($entry['name']) && is_string($entry['name'])) {
                    $item = ExchangeListItem::with(['foodCategory', 'exchangeListItemDoses'])
                        ->where('name', 'like', '%' . trim($entry['name']) . '%')
                        ->first();
                }

                if (!$item) {
                    $skippedCount++;
                    continue;
                }

                $dose = $item->exchangeListItemDoses->firstWhere('dose_form_id', $doseFormId)
                    ?? $item->exchangeListItemDoses->first();
                if (!$dose) {
                    $skippedCount++;
                    continue;
                }

                $doseAmount = (float) ($dose->amount ?? 1);
                $safeDoseAmount = $doseAmount > 0 ? $doseAmount : 1.0;
                $servingUnits = $quant / $safeDoseAmount;
                $catId = (int) $item->food_category_id;
                $scopeKey = $entryType === 'specific_days' ? "{$dayNo}_{$catId}" : "all_{$catId}";

                if (!empty($servingCounts) && isset($servingCounts[$catId]) && (float) $servingCounts[$catId] > 0) {
                    $maxServings = (float) $servingCounts[$catId];
                    $alreadyUsed = (float) ($usedServings[$scopeKey] ?? 0.0);
                    $remainingServings = $maxServings - $alreadyUsed;

                    if ($remainingServings <= 0.001) {
                        $skippedCount++;
                        continue;
                    }

                    if ($servingUnits > $remainingServings) {
                        $quant = $remainingServings * $safeDoseAmount;
                    }

                    $quant = round($quant, 2);
                    if ($quant <= 0) {
                        $skippedCount++;
                        continue;
                    }

                    $usedServings[$scopeKey] = $alreadyUsed + ($quant / $safeDoseAmount);
                } else {
                    $quant = round($quant, 2);
                    if ($quant <= 0) {
                        $skippedCount++;
                        continue;
                    }
                }

                $hydratedEntries[] = [
                    'id' => uniqid('ai_', true),
                    'item_id' => (int) $item->id,
                    'dose_form_id' => (int) $dose->dose_form_id,
                    'quant' => $quant,
                    'meal_id' => $mealId,
                    'day_no' => $dayNo,
                    'food_category_id' => $catId,
                    'main_category_id' => (int) ($item->foodCategory?->main_food_category_id ?? 0),
                ];
            } else {
                $food = Food::with(['foodDoses', 'foodCategory'])->find($itemId);
                if (!$food) {
                    $skippedCount++;
                    continue;
                }

                $dose = $food->foodDoses->firstWhere('dose_form_id', $doseFormId)
                    ?? $food->foodDoses->first();
                if (!$dose) {
                    $skippedCount++;
                    continue;
                }

                $quant = round($quant, 2);
                if ($quant <= 0) {
                    $skippedCount++;
                    continue;
                }

                $factor = $quant * (float) ($dose->amount ?? 0);
                $hydratedEntries[] = [
                    'id' => uniqid('ai_', true),
                    'item_id' => (int) $food->id,
                    'dose_form_id' => (int) $dose->dose_form_id,
                    'quant' => $quant,
                    'calories' => (float) ($food->energy_kcal ?? 0) * $factor,
                    'carbohydrates' => (float) ($food->carbohydrates_g ?? 0) * $factor,
                    'protein' => (float) ($food->protein_g ?? 0) * $factor,
                    'fat' => (float) ($food->fat_g ?? 0) * $factor,
                    'fiber' => (float) ($food->fiber_g ?? 0) * $factor,
                    'meal_id' => $mealId,
                    'day_no' => $dayNo,
                    'food_category_id' => (int) $food->food_category_id,
                    'main_category_id' => (int) ($food->foodCategory?->main_food_category_id ?? 0),
                ];
            }
        }

        if ($hydratedEntries === [] && $rawEntries !== []) {
            Log::warning('All AI raw entries were skipped during hydration', [
                'plan_type' => $planType,
                'entry_type' => $entryType,
                'raw_count' => count($rawEntries),
                'skipped_count' => $skippedCount,
                'sample_raw_entry' => $rawEntries[0] ?? null,
            ]);
        }

        return [$hydratedEntries, $usedServings];
    }

       /**
     * @param  array<int, array<string, mixed>>  $hydratedEntries
     * @param  array<string, float>  $usedServings
     * @param  array<int|string, mixed>  $servingCounts
     * @return array<int, array<string, mixed>>
     */
    private function topUpExchangeServings(
        array $hydratedEntries,
        array $usedServings,
        array $servingCounts,
        string $entryType
    ): array {
        $mealCycle = [1, 3, 5, 2, 4]; // Breakfast, Lunch, Dinner, Snack 1, Snack 2
        $fillIndex = 0;

        if ($entryType === 'specific_days') {
            $daysToFill = array_values(array_unique(array_map('intval', array_column($hydratedEntries, 'day_no'))));
            if (empty($daysToFill)) {
                $daysToFill = [1];
            }
        } else {
            $daysToFill = [0];
        }

        foreach ($daysToFill as $dayNo) {
            foreach ($servingCounts as $catId => $targetVal) {
                $catId = (int) $catId;
                $maxServings = (float) $targetVal;
                if ($maxServings <= 0) {
                    continue;
                }

                $scopeKey = $entryType === 'specific_days' ? "{$dayNo}_{$catId}" : "all_{$catId}";
                $used = (float) ($usedServings[$scopeKey] ?? 0.0);
                $shortfall = round($maxServings - $used, 2);

                if ($shortfall <= 0.01) {
                    continue;
                }

                $toppedUp = false;
                foreach ($hydratedEntries as &$hEntry) {
                    if ((int) $hEntry['food_category_id'] === $catId && (int) $hEntry['day_no'] === $dayNo) {
                        $item = ExchangeListItem::with('exchangeListItemDoses')->find($hEntry['item_id']);
                        $dose = $item?->exchangeListItemDoses->firstWhere('dose_form_id', $hEntry['dose_form_id']);
                        $doseAmount = (float) ($dose?->amount ?? 1);
                        $safeDoseAmount = $doseAmount > 0 ? $doseAmount : 1.0;

                        $hEntry['quant'] = round((float) $hEntry['quant'] + ($shortfall * $safeDoseAmount), 2);
                        $usedServings[$scopeKey] = $used + $shortfall;
                        $toppedUp = true;
                        break;
                    }
                }
                unset($hEntry);

                if (!$toppedUp) {
                    $fallbackItem = ExchangeListItem::with(['foodCategory', 'exchangeListItemDoses'])
                        ->where('food_category_id', $catId)
                        ->whereHas('exchangeListItemDoses')
                        ->first();

                    $dose = $fallbackItem?->exchangeListItemDoses->first();
                    if ($fallbackItem && $dose) {
                        $doseAmount = (float) ($dose->amount ?? 1);
                        $safeDoseAmount = $doseAmount > 0 ? $doseAmount : 1.0;
                        $quant = round($shortfall * $safeDoseAmount, 2);

                        if ($quant > 0) {
                            $mealId = $mealCycle[$fillIndex % count($mealCycle)];
                            $fillIndex++;

                            $hydratedEntries[] = [
                                'id' => uniqid('ai_fill_', true),
                                'item_id' => (int) $fallbackItem->id,
                                'dose_form_id' => (int) $dose->dose_form_id,
                                'quant' => $quant,
                                'meal_id' => $mealId,
                                'day_no' => $dayNo,
                                'food_category_id' => $catId,
                                'main_category_id' => (int) ($fallbackItem->foodCategory?->main_food_category_id ?? 0),
                            ];
                            $usedServings[$scopeKey] = $used + $shortfall;
                        }
                    }
                }
            }
        }

        return $hydratedEntries;
    }


    /**
     * @param  array<int, array<string, mixed>>  $hydratedEntries
     * @return array<int, array<string, mixed>>
     */
    private function scaleMacroEntries(
        array $hydratedEntries,
        float $targetCal,
        string $entryType
    ): array {
        $daysToScale = $entryType === 'specific_days'
            ? array_values(array_unique(array_map('intval', array_column($hydratedEntries, 'day_no'))))
            : [0];

        foreach ($daysToScale as $dayNo) {
            $dayCal = 0.0;
            foreach ($hydratedEntries as $hEntry) {
                if ((int) $hEntry['day_no'] === $dayNo) {
                    $dayCal += (float) ($hEntry['calories'] ?? 0);
                }
            }

            if ($dayCal <= 0) {
                continue;
            }

            $ratio = $targetCal / $dayCal;
            if ($ratio >= 0.98 && $ratio <= 1.02) {
                continue;
            }

            $ratio = max(0.5, min(2.5, $ratio));

            foreach ($hydratedEntries as &$hEntry) {
                if ((int) $hEntry['day_no'] !== $dayNo) {
                    continue;
                }

                $food = Food::with('foodDoses')->find($hEntry['item_id']);
                $dose = $food?->foodDoses->firstWhere('dose_form_id', $hEntry['dose_form_id'])
                    ?? $food?->foodDoses->first();

                if (!$food || !$dose) {
                    continue;
                }

                $newQuant = max(0.25, round((float) $hEntry['quant'] * $ratio, 2));
                $factor = $newQuant * (float) ($dose->amount ?? 0);

                $hEntry['quant'] = $newQuant;
                $hEntry['calories'] = (float) ($food->energy_kcal ?? 0) * $factor;
                $hEntry['carbohydrates'] = (float) ($food->carbohydrates_g ?? 0) * $factor;
                $hEntry['protein'] = (float) ($food->protein_g ?? 0) * $factor;
                $hEntry['fat'] = (float) ($food->fat_g ?? 0) * $factor;
                $hEntry['fiber'] = (float) ($food->fiber_g ?? 0) * $factor;
            }
            unset($hEntry);
        }

        return $hydratedEntries;
    }


    public function generateWithAi(Request $request, int $visitId,   SaveGeneratedDietPlanService $saveService)
    {
        $validated = $request->validate([
            'type' => 'required|string|in:exchange_lists,macro_nutrients',
            'entry_type' => 'required|string|in:all_days,specific_days',
            'theraputic_diet_id' => 'nullable|integer|exists:theraputic_diets,id',
            'instructions' => 'nullable|string|max:2000',
            'replace_existing' => 'sometimes|boolean',
        ]);

        $visit = Visit::with('patient')->findOrFail($visitId);

        $sessionData = Session::get("dietPlan_{$visitId}", []);
        $servingCounts = $validated['type'] === 'exchange_lists'
            ? ($sessionData['serving_counts'] ?? null)
            : null;

        try {
            $agent = new DietPlanAgent(
                planType: $validated['type'],
                entryType: $validated['entry_type'],
                theraputicDietId: $validated['theraputic_diet_id'] ?? null,
                targetCal: (float) ($visit->target_calories ?? 1800),
                servingCounts: $servingCounts,
            );

            $response = $agent->prompt(
                "Build a {$validated['type']} diet plan ({$validated['entry_type']}) for visit #{$visit->id} targeting {$visit->target_calories} kcal."
                    . (!empty($validated['instructions']) ? " Specialist notes: {$validated['instructions']}" : '')
            );

            $payload = $response->toArray();
            $payload['type'] = $validated['type'];
            $payload['entry_type'] = $validated['entry_type'];
            $payload['theraputic_diet_id'] = $validated['theraputic_diet_id'] ?? null;
            $payload['target_cal'] = $visit->target_calories;
            if ($servingCounts !== null) {
                $payload['serving_counts'] = $servingCounts;
            }

            $dietPlan = $saveService->saveForVisit(
                visit: $visit,
                payload: $payload,
                replaceExisting: (bool) ($validated['replace_existing'] ?? false),
            );

            return redirect()
                ->route('dietPlans.edit', $dietPlan->id)
                ->with('success', 'AI diet plan generated. Please review and adjust before saving.');
        } catch (\Throwable $e) {
            Log::error('AI diet plan generation failed', [
                'visit_id' => $visitId,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Could not generate AI diet plan: ' . $e->getMessage());
        }
    }
}
