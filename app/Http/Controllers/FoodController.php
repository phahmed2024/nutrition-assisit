<?php

namespace App\Http\Controllers;

use App\Models\DoseForm;
use App\Models\Food;
use App\Models\FoodCategory;
use App\Models\FoodDose;
use App\Models\MainFoodCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FoodController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $foods = Food::with('foodDoses.doseForm')->paginate(10);
        return view('foods.index', compact('foods'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $mainFoodCategories = MainFoodCategory::with('foodCategories')->get();
        $doseForms = DoseForm::all();
        $foodCategories = FoodCategory::all();


        return view('foods.create', compact('doseForms', 'foodCategories', 'mainFoodCategories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:foods,name',
            'ar_name' => 'nullable|string|max:45|unique:foods,ar_name',
            'main_food_category_id' => 'required|exists:main_food_categories,id',
            'food_category_id' => 'required|exists:food_categories,id',
            'carbohydrates_g' => 'nullable|numeric|min:0',
            'protein_g' => 'nullable|numeric|min:0',
            'fat_g' => 'nullable|numeric|min:0',
            'ash_g' => 'nullable|numeric|min:0',
            'fiber_g' => 'nullable|numeric|min:0',
            'energy_kcal' => 'nullable|numeric|min:0',
            'water_g' => 'nullable|numeric|min:0',
            'sod_mg' => 'nullable|numeric|min:0',
            'pot_mg' => 'nullable|numeric|min:0',
            'calc_mg' => 'nullable|numeric|min:0',
            'phosp_mg' => 'nullable|numeric|min:0',
            'mag_mg' => 'nullable|numeric|min:0',
            'iron_mg' => 'nullable|numeric|min:0',
            'zinc_mg' => 'nullable|numeric|min:0',
            'cu_mg' => 'nullable|numeric|min:0',
            'vit_a_ugRE' => 'nullable|numeric|min:0',
            'vit_c_mg' => 'nullable|numeric|min:0',
            'thiamin_mg' => 'nullable|numeric|min:0',
            'riboflavin_mg' => 'nullable|numeric|min:0',
            'cholesterol_mg' => 'nullable|numeric|min:0',
             'foodDoses' => 'nullable|array|min:1',
        'foodDoses.*.dose_form_id' => 'required|exists:dose_forms,id',
        'foodDoses.*.amount' => 'required|numeric|min:0.01',
        ]);



        // If main category is "Others" (id=8), set food_category_id to 0
        if ($validated['main_food_category_id'] == 8) {
            $validated['food_category_id'] = 0;
        }

        // Create the food
        $food = Food::create($validated);

        // Create doses
        foreach ($validated['foodDoses'] as $doseData) {
            $food->foodDoses()->create([
                'dose_form_id' => $doseData['dose_form_id'],
                'amount' => $doseData['amount'],
            ]);
        }


        return redirect()->route('foods.index')
            ->with('success', 'Food created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Food $food) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Food $food)
    {
        $mainFoodCategories = MainFoodCategory::all();
        $foodCategories = FoodCategory::all();
        $food = $food->load('foodDoses.doseForm');
        $doseForms = DoseForm::all();
        return view('foods.edit', compact('mainFoodCategories', 'foodCategories', 'food', 'doseForms'));
    }

    /**
     * Update the specified resource in storage.
     */
  public function update(Request $request, Food $food)
{
    // Get all request data
    $data = $request->all();
    
    // Filter out disabled/hidden doses (doses marked for deletion)
    if (isset($data['foodDoses'])) {
        $data['foodDoses'] = array_filter($data['foodDoses'], function($dose) {
            // Keep only doses that are not marked for deletion
            return !(isset($dose['_delete']) && $dose['_delete'] == 1);
        });
        
        // Re-index the array
        $data['foodDoses'] = array_values($data['foodDoses']);
    }
    
    $validated = $request->validate([
        'name' => 'required|string|max:255|unique:foods,name,' . $food->id,
        'ar_name' => 'nullable|string|max:45|unique:foods,ar_name,' . $food->id,
        'main_food_category_id' => 'required|exists:main_food_categories,id',
        'food_category_id' => 'required|exists:food_categories,id',
        'carbohydrates_g' => 'nullable|numeric|min:0',
        'protein_g' => 'nullable|numeric|min:0',
        'fat_g' => 'nullable|numeric|min:0',
        'ash_g' => 'nullable|numeric|min:0',
        'fiber_g' => 'nullable|numeric|min:0',
        'energy_kcal' => 'nullable|numeric|min:0',
        'water_g' => 'nullable|numeric|min:0',
        'sod_mg' => 'nullable|numeric|min:0',
        'pot_mg' => 'nullable|numeric|min:0',
        'calc_mg' => 'nullable|numeric|min:0',
        'phosp_mg' => 'nullable|numeric|min:0',
        'mag_mg' => 'nullable|numeric|min:0',
        'iron_mg' => 'nullable|numeric|min:0',
        'zinc_mg' => 'nullable|numeric|min:0',
        'cu_mg' => 'nullable|numeric|min:0',
        'vit_a_ugRE' => 'nullable|numeric|min:0',
        'vit_c_mg' => 'nullable|numeric|min:0',
        'thiamin_mg' => 'nullable|numeric|min:0',
        'riboflavin_mg' => 'nullable|numeric|min:0',
        'cholesterol_mg' => 'nullable|numeric|min:0',
        'foodDoses' => 'required|array|min:1',
        'foodDoses.*.dose_form_id' => 'required|exists:dose_forms,id',
        'foodDoses.*.amount' => 'required|numeric|min:0.01',
    ]);

   

    // If main category is "Others" (id=8), set food_category_id to 0
    if ($validated['main_food_category_id'] == 8) {
        $validated['food_category_id'] = 0;
    }

    // Update the food
    $food->update($validated);

    // Handle doses
    $existingDoseIds = $food->foodDoses()->pluck('id')->toArray();
    $processedDoseIds = [];

    if (isset($validated['foodDoses'])) {
        foreach ($validated['foodDoses'] as $doseData) {
            // Check if this is an existing dose (has ID)
            if (isset($doseData['id']) && !empty($doseData['id'])) {
                // Update existing dose
                $dose = FoodDose::find($doseData['id']);
                if ($dose && $dose->food_id == $food->id) {
                    $dose->update([
                        'dose_form_id' => $doseData['dose_form_id'],
                        'amount' => $doseData['amount'],
                    ]);
                    $processedDoseIds[] = $doseData['id'];
                }
            } else {
                // Create new dose
                $newDose = $food->foodDoses()->create([
                    'dose_form_id' => $doseData['dose_form_id'],
                    'amount' => $doseData['amount'],
                ]);
                $processedDoseIds[] = $newDose->id;
            }
        }
    }

    // Delete doses that were not in the submitted data
    $dosesToDelete = array_diff($existingDoseIds, $processedDoseIds);
    if (!empty($dosesToDelete)) {
        FoodDose::whereIn('id', $dosesToDelete)->delete();
    }

    return redirect()->route('foods.index')
        ->with('success', 'Food updated successfully!');
}

  
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Food $food)
    {
        try {
            DB::beginTransaction();

            // Delete the item (will trigger boot method check)
            $food->delete();

            DB::commit();

            return redirect()->route('foods.index')
                ->with('success', 'Item deleted successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('foods.index')
                ->with('error', $e->getMessage());
        }
    }
}
