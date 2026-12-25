<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use App\Models\DietPlan;
use App\Models\DietPlanDetail;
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

        Log::info('=== DIET PLAN COMPLETE ===');
        Log::info('Visit ID: ' . $visitId);

        $rules = [
            // Diet plan main fields
            'visit_id' => 'required|integer|exists:visits,id',
            'theraputic_diet_id' => 'sometimes|required|integer|exists:theraputic_diets,id',
            'entry_type' => 'required|string|in:all_days,specific_days', // Adjust values as needed
            'type' => 'required|string|in:exchange_lists,macro_nutrients', // Adjust values as needed
            'total_cal' => 'required|numeric|min:0',
            'target_cal' => 'required|numeric|min:0',
            'entries' => 'required|array',
            'entries.*.dose_form_id' => 'required|integer|exists:dose_forms,id',
            'entries.*.quant' => 'required|numeric|min:0',
            'entries.*.meal_id' => 'required|integer|exists:meals,id',
            'entries.*.day_no' => 'required|integer|min:0',
        ];

        if ($request->type === 'exchange_lists') {
            $rules['entries.*.item_id'] = 'required|integer|exists:exchange_list_items,id';
        } else {
            $rules['entries.*.item_id'] = 'required|integer|exists:foods,id';
        }

        $validated = $request->validate($rules);

        Log::info('Validated entries:', $validated['entries']);

        $visit = Visit::findOrFail($visitId);

        // Delete existing diet plan details if any
        if ($visit->dietPlan) {
            $visit->dietPlan->details()->delete();
            Log::info('Deleted existing diet plan details');
        }

        // Create or get diet plan
        $dietPlan = $visit->dietPlan ?? DietPlan::create([
            'visit_id' => $visitId,
            'theraputic_diet_id' => $request->theraputic_diet_id ?? 1,
            'entry_type' => $request->entry_type,
            'type' => $request->type,
            'total_cal' => $request->total_cal ?? 0,
            'target_cal' => $request->target_cal ?? 0,
        ]);

        Log::info('Diet Plan ID: ' . $dietPlan->id);

        // Save each entry
        $savedCount = 0;
        foreach ($validated['entries'] as $entry) {
            // ✅ Use the quant value directly - it's already the total amount
            $quant = $entry['quant'];

            Log::info('Saving entry:', [
                'item_id' => $entry['item_id'],
                'quant' => $quant,
                'meal_id' => $entry['meal_id'],
                'day_no' => $entry['day_no']
            ]);

            $detail = DietPlanDetail::create([
                'diet_plan_id' => $dietPlan->id,
                'item_id' => $entry['item_id'],
                'dose_form_id' => $entry['dose_form_id'],
                'quant' => $quant,  // ✅ Store the total amount directly
                'meal_id' => $entry['meal_id'],
                'day_no' => $entry['day_no'] ?? 0,
            ]);

            $savedCount++;
            Log::info('Saved DietPlanDetail ID: ' . $detail->id . ' with quant: ' . $quant);
        }

        Log::info('Total entries saved: ' . $savedCount);

        return response()->json([
            'success' => true,
            'message' => 'Diet plan completed successfully!',
            'diet_plan_id' => $dietPlan->id,
            'entries_saved' => $savedCount
        ]);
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

        // Group details by day
        $groupedDetails = $dietPlanDetails->groupBy('day_no');

        // Prepare foods array
        $foods = [];
        $usedServings = [];
        $servingCounts = [];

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
                    $nutrition = $this->calculateNutritionWithFactors($item, $detail->quant ?? 1);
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
                $item = Food::find($detail->item_id);
                if ($item) {
                    $nutrition = [
                        'calories' => ($item->energy_kcal ?? 0) * ($detail->quant ?? 1),
                        'carb' => ($item->carbohydrates_g ?? 0) * ($detail->quant ?? 1),
                        'protein' => ($item->protein_g ?? 0) * ($detail->quant ?? 1),
                        'fat' => ($item->fat_g ?? 0) * ($detail->quant ?? 1),
                        'fiber' => ($item->fiber_g ?? 0) * ($detail->quant ?? 1),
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

                foreach ($servingFields as $field) {
                    $servingCount += ($item->$field ?? 0) * ($detail->quant ?? 1);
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
            $mainCategories = MainFoodCategory::with(['foodCategories.foods'])->get();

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
            'foods_payload' => 'nullable|string',
            'theraputic_diet_id' => 'nullable|integer|exists:theraputic_diets,id',
            'target_carb' => 'nullable|numeric|min:0',
            'target_protein' => 'nullable|numeric|min:0',
            'target_fat' => 'nullable|numeric|min:0',
            'calc_fiber' => 'nullable|numeric|min:0',
            'total_cal' => 'nullable|numeric|min:0',
            'visit_id' => 'required|integer|exists:visits,id',
        ]);

        // Decode foods payload
        $foods = [];
        $usedServings = [];
        $servingCounts = [];

        if ($request->filled('foods_payload')) {
            $decoded = json_decode($request->input('foods_payload'), true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                // Handle different payload structures
                if (isset($decoded[0]) && is_array($decoded[0])) {
                    $foods = $decoded;
                } elseif (isset($decoded['foods']) && is_array($decoded['foods'])) {
                    $foods = $decoded['foods'];
                    $usedServings = $decoded['used_servings'] ?? [];
                    $servingCounts = $decoded['serving_counts'] ?? [];
                }
            }
        }

        try {
            DB::beginTransaction();

            // NEVER replace the existing diet plan with an empty payload.
            // The edit page must submit all current entries before we delete anything.
            if (empty($foods)) {
                DB::rollBack();

                Log::warning('Diet plan update aborted: empty foods payload', [
                    'diet_plan_id' => $dietPlan->id,
                    'foods_payload_present' => $request->filled('foods_payload'),
                    'foods_payload' => $request->input('foods_payload'),
                ]);

                return redirect()->back()
                    ->with('error', 'No diet plan entries were submitted. The existing diet plan was not changed.')
                    ->withInput();
            }

            // Validate all entries BEFORE deleting the old details.
            $validFoods = [];
            $errors = [];

            foreach ($foods as $food) {
                if (!isset($food['item_id'], $food['meal_id'])) {
                    $errors[] = 'Missing item_id or meal_id for: ' . ($food['name'] ?? 'Unknown');
                    continue;
                }

                if ($request->diet_plan_type === 'exchange_lists') {
                    $exists = ExchangeListItem::where('id', $food['item_id'])->exists();
                } else {
                    $exists = Food::where('id', $food['item_id'])->exists();
                }

                if (!$exists) {
                    $errors[] = 'Item not found: ' . $food['item_id'];
                    continue;
                }

                if (!isset($food['quant']) || !is_numeric($food['quant']) || (float)$food['quant'] < 0) {
                    $errors[] = 'Invalid quantity for: ' . ($food['name'] ?? 'Unknown');
                    continue;
                }

                if (empty($food['dose_form_id'])) {
                    $errors[] = 'Missing dose for: ' . ($food['name'] ?? 'Unknown');
                    continue;
                }

                $validFoods[] = $food;
            }

            if (!empty($errors) || empty($validFoods)) {
                DB::rollBack();

                Log::warning('Diet plan update aborted: invalid foods payload', [
                    'diet_plan_id' => $dietPlan->id,
                    'errors' => $errors,
                ]);

                return redirect()->back()
                    ->with('error', 'Diet plan was not changed: ' . implode('; ', $errors))
                    ->withInput();
            }

            // Validate serving limits while the old details are still untouched.
            if ($request->diet_plan_type === 'exchange_lists') {
                $this->validateServingLimits($validFoods, $servingCounts);
            }

            // Only now is it safe to update the header and replace the details.
            $dietPlan->update([
                'type' => $request->diet_plan_type,
                'entry_type' => $request->entry_type,
                'theraputic_diet_id' => $request->theraputic_diet_id ?: null,
                'target_carb' => $request->target_carb ?: 0,
                'target_protein' => $request->target_protein ?: 0,
                'target_fat' => $request->target_fat ?: 0,
                'calc_fiber' => $request->calc_fiber ?: 0,
                'total_cal' => $request->total_cal ?: 0,
            ]);

            DietPlanDetail::where('diet_plan_id', $dietPlan->id)->delete();

            // Process and save the already validated foods.
            $savedCount = 0;

            foreach ($validFoods as $food) {
                try {
                    // Skip if essential data is missing
                    if (!isset($food['item_id']) || !isset($food['meal_id'])) {
                        $errors[] = 'Missing required fields for food item: ' . ($food['name'] ?? 'Unknown');
                        continue;
                    }

                    // Validate the item exists based on diet plan type
                    if ($request->diet_plan_type === 'exchange_lists') {
                        $exists = ExchangeListItem::where('id', $food['item_id'])->exists();
                        if (!$exists) {
                            $errors[] = 'Exchange list item not found: ' . $food['item_id'];
                            continue;
                        }
                    } else {
                        $exists = Food::where('id', $food['item_id'])->exists();
                        if (!$exists) {
                            $errors[] = 'Food item not found: ' . $food['item_id'];
                            continue;
                        }
                    }

                    // Calculate nutrition values
                    $calories = $food['calories_per_unit'] ?? 0;
                    $carb = $food['carb_per_unit'] ?? 0;
                    $protein = $food['protein_per_unit'] ?? 0;
                    $fat = $food['fat_per_unit'] ?? 0;
                    $fiber = $food['fiber_per_unit'] ?? 0;

                    // Create new detail using item_id
                    $detail = DietPlanDetail::create([
                        'diet_plan_id' => $dietPlan->id,
                        'item_id' => $food['item_id'],
                        'dose_form_id' => $food['dose_form_id'],
                        'meal_id' => $food['meal_id'] ?? null,
                        'day_no' => $food['day_no'] ?? 0,
                        'quant' => $food['quant'] ?? 0,
                        'calories' => $calories,
                        'carb' => $carb,
                        'protein' => $protein,
                        'fat' => $fat,
                        'fiber' => $fiber,
                        'dose_info' => $food['dose_info'] ?? null,
                    ]);

                    $savedCount++;
                } catch (\Exception $e) {
                    $errors[] = 'Error saving food: ' . ($food['name'] ?? 'Unknown') . ' - ' . $e->getMessage();
                    Log::error('Error saving diet plan detail: ' . $e->getMessage(), [
                        'food' => $food,
                        'diet_plan_id' => $dietPlan->id
                    ]);
                }
            }

            // Do not commit a partially rebuilt diet plan. Any save error restores
            // the original details because the whole update is inside one transaction.
            if (!empty($errors) || $savedCount !== count($validFoods)) {
                throw new \Exception('Diet plan update was not completed: ' . implode('; ', $errors));
            }

            DB::commit();

            // Clear the session data
            Session::forget("edit_dietPlan_{$dietPlan->id}");
            Session::forget("dietPlan_{$dietPlan->visit_id}");

            // Prepare success message
            $message = "Diet plan updated successfully!";
            if ($savedCount > 0) {
                $message .= " Saved {$savedCount} food items.";
            }
            if (!empty($errors)) {
                $message .= " However, there were some issues: " . implode('; ', $errors);
                return redirect()->route('visits.show', $dietPlan->visit_id)
                    ->with('warning', $message);
            }

            return redirect()->route('visits.show', $dietPlan->visit_id)
                ->with('success', $message);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Diet plan update error: ' . $e->getMessage(), [
                'diet_plan_id' => $dietPlan->id,
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->with('error', 'Failed to update diet plan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Validate serving limits for exchange lists
     */
    private function validateServingLimits($foods, $servingCounts)
    {
        $usedServings = [];

        // Calculate used servings from foods
        foreach ($foods as $food) {
            if (isset($food['item_id']) && isset($food['day_no']) && isset($food['quant'])) {
                // Get the category ID from the exchange list item
                $exchangeListItem = ExchangeListItem::find($food['item_id']);
                if ($exchangeListItem) {
                    $categoryId = $exchangeListItem->food_category_id;
                    $dayNo = $food['day_no'];

                    if (!isset($usedServings[$dayNo])) {
                        $usedServings[$dayNo] = [];
                    }
                    if (!isset($usedServings[$dayNo][$categoryId])) {
                        $usedServings[$dayNo][$categoryId] = 0;
                    }
                    // quant is physical dose units; one dose unit represents
                    // dose.amount exchange servings.
                    $doseAmount = 1;
                    if (!empty($food['dose_form_id'])) {
                        $doseAmount = (float) (\App\Models\ExchangeListItemDose::where('exchange_list_item_id', $food['item_id'])
                            ->where('dose_form_id', $food['dose_form_id'])
                            ->value('amount') ?? 1);
                    }
                    $usedServings[$dayNo][$categoryId] += ((float) $food['quant']) * $doseAmount;
                }
            }
        }

        // Validate that used servings don't exceed available
        foreach ($usedServings as $dayNo => $dayServings) {
            foreach ($dayServings as $categoryId => $used) {
                $available = $servingCounts[$categoryId] ?? 0;
                if ($used > $available) {
                    throw new \Exception(
                        "Serving limit exceeded for day {$dayNo}, category ID {$categoryId}. " .
                            "Used: {$used}, Available: {$available}"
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
            7 => 'Friday'
        ];

        $mealNames = [
            1 => 'Breakfast',
            2 => 'Snack 1',
            3 => 'Lunch',
            4 => 'Snack 2',
            5 => 'Dinner'
        ];

        $groupedData = [];

        // Group by day
        foreach ($dietPlan->details as $detail) {
            $dayNo = $detail->day_no ?? 0;
            $mealId = $detail->meal_id ?? 1;
            $dayName = $dayNames[$dayNo] ?? 'Unknown Day';
            $mealName = $mealNames[$mealId] ?? 'Unknown Meal';

            if (!isset($groupedData[$dayNo])) {
                $groupedData[$dayNo] = [
                    'day_name' => $dayName,
                    'day_no' => $dayNo,
                    'meals' => []
                ];
            }

            if (!isset($groupedData[$dayNo]['meals'][$mealId])) {
                $groupedData[$dayNo]['meals'][$mealId] = [
                    'meal_name' => $mealName,
                    'meal_id' => $mealId,
                    'items' => [],
                    'totals' => [
                        'calories' => 0,
                        'carb' => 0,
                        'protein' => 0,
                        'fat' => 0,
                        'fiber' => 0,
                        'quant' => 0
                    ]
                ];
            }

            // Calculate nutritional values
            $factor = $detail->quant ?? 0;
            $calories = ($detail->exchangeListItem->foodCategory->serv_calories ?? 0) * $factor;
            $carb = ($detail->exchangeListItem->foodCategory->carb_factor ?? 0) * $factor;
            $protein = ($detail->exchangeListItem->foodCategory->protein_factor ?? 0) * $factor;
            $fat = ($detail->exchangeListItem->foodCategory->fat_factor ?? 0) * $factor;
            $fiber = ($detail->exchangeListItem->foodCategory->fiber ?? 0) * $factor;

            // Add item to meal
            $groupedData[$dayNo]['meals'][$mealId]['items'][] = [
                'name' => $detail->exchangeListItem->name ?? '',
                'ar_name' => $detail->exchangeListItem->ar_name ?? '',
                'quant' => $detail->quant ?? 0,
                'calories' => $calories,
                'carb' => $carb,
                'protein' => $protein,
                'fat' => $fat,
                'fiber' => $fiber,
                'unit' => $detail->exchangeListItem->unit ?? 'g'
            ];

            // Update meal totals
            $groupedData[$dayNo]['meals'][$mealId]['totals']['calories'] += $calories;
            $groupedData[$dayNo]['meals'][$mealId]['totals']['carb'] += $carb;
            $groupedData[$dayNo]['meals'][$mealId]['totals']['protein'] += $protein;
            $groupedData[$dayNo]['meals'][$mealId]['totals']['fat'] += $fat;
            $groupedData[$dayNo]['meals'][$mealId]['totals']['fiber'] += $fiber;
            $groupedData[$dayNo]['meals'][$mealId]['totals']['quant'] += $detail->quant ?? 0;
        }

        // Sort days (All Days first, then Saturday to Friday)
        uksort($groupedData, function ($a, $b) {
            if ($a == 0)
                return -1;
            if ($b == 0)
                return 1;
            return $a - $b;
        });

        // Sort meals within each day
        foreach ($groupedData as &$day) {
            ksort($day['meals']);
        }

        return $groupedData;
    }
    public function preview($dietPlanId)
    {
        try {
            $dietPlan = DietPlan::with([
                'visit.patient',
                'details.exchangeListItem.foodCategory',
                'details.food.foodCategory',
                'theraputicDiet'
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
                'details.exchangeListItem.foodCategory',
                'details.food.foodCategory',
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
}
