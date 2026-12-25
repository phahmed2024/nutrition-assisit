<?php

namespace App\Http\Controllers;

use App\Models\MacroNutrient;
use Illuminate\Http\Request;
use App\Models\DoseForm;
use App\Models\FoodCategory;
use App\Models\MacroNutrientDose;
use App\Models\MainFoodCategory;
use Illuminate\Support\Facades\DB;

class MacroNutrientController extends Controller
{
   public function index()
    {
        $macronutrients = MacroNutrient::with('macroNutrientDoses.doseForm')->paginate(10);
        return view('macronutrients.index', compact('macronutrients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $mainFoodCategories = MainFoodCategory::with('foodCategories')->get();
        $doseForms = DoseForm::all();
        $foodCategories = FoodCategory::all();


        return view('macronutrients.create', compact('doseForms', 'foodCategories', 'mainFoodCategories'));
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
          'macroNutrientDoses' => 'nullable|array|min:1',
        'macroNutrientDoses.*.dose_form_id' => 'required|exists:dose_forms,id',
        'macroNutrientDoses.*.amount' => 'required|numeric|min:0.01']
        );



        // If main category is "Others" (id=8), set food_category_id to 0
        if ($validated['main_food_category_id'] == 8) {
            $validated['food_category_id'] = 0;
        }

        // Create the macroNutrient
        $macroNutrient = MacroNutrient::create($validated);

        // Create doses
        foreach ($validated['macroNutrientDoses'] as $doseData) {
            $macroNutrient->macroNutrientDoses()->create([
                'dose_form_id' => $doseData['dose_form_id'],
                'amount' => $doseData['amount'],
            ]);
        }


        return redirect()->route('macronutrients.index')
            ->with('success', 'Food created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(MacroNutrient $macroNutrient) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MacroNutrient $macroNutrient)
    {
        $mainFoodCategories = MainFoodCategory::all();
        $foodCategories = FoodCategory::all();
        $macroNutrient = $macroNutrient->load('macroNutrientDoses.doseForm');
        $doseForms = DoseForm::all();
        return view('macronutrients.edit', compact('mainFoodCategories', 'foodCategories', 'macroNutrient', 'doseForms'));
    }

    /**
     * Update the specified resource in storage.
     */
  public function update(Request $request, MacroNutrient $macroNutrient)
{
    // Get all request data
    $data = $request->all();
    
    // Filter out disabled/hidden doses (doses marked for deletion)
    if (isset($data['macroNutrientDoses'])) {
        $data['macroNutrientDoses'] = array_filter($data['macroNutrientDoses'], function($dose) {
            // Keep only doses that are not marked for deletion
            return !(isset($dose['_delete']) && $dose['_delete'] == 1);
        });
        
        // Re-index the array
        $data['macroNutrientDoses'] = array_values($data['macroNutrientDoses']);
    }
    
    $validated = $request->validate([
        'name' => 'required|string|max:255|unique:foods,name,' . $macroNutrient->id,
        'ar_name' => 'nullable|string|max:45|unique:foods,ar_name,' . $macroNutrient->id,
        'main_food_category_id' => 'required|exists:main_food_categories,id',
        'food_category_id' => 'required|exists:food_categories,id',
        'carbohydrates_g' => 'nullable|numeric|min:0',
        'protein_g' => 'nullable|numeric|min:0',
        'fat_g' => 'nullable|numeric|min:0',
        'ash_g' => 'nullable|numeric|min:0',
        'fiber_g' => 'nullable|numeric|min:0',
        'energy_kcal' => 'nullable|numeric|min:0',
       
        'macroNutrientDoses' => 'required|array|min:1',
        'macroNutrientDoses.*.dose_form_id' => 'required|exists:dose_forms,id',
        'macroNutrientDoses.*.amount' => 'required|numeric|min:0.01',
    ]);

   

    // If main category is "Others" (id=8), set food_category_id to 0
    if ($validated['main_food_category_id'] == 8) {
        $validated['food_category_id'] = 0;
    }

    // Update the macroNutrient
    $macroNutrient->update($validated);

    // Handle doses
    $existingDoseIds = $macroNutrient->macroNutrientDoses()->pluck('id')->toArray();
    $processedDoseIds = [];

    if (isset($validated['macroNutrientDoses'])) {
        foreach ($validated['macroNutrientDoses'] as $doseData) {
            // Check if this is an existing dose (has ID)
            if (isset($doseData['id']) && !empty($doseData['id'])) {
                // Update existing dose
                $dose = MacroNutrientDose::find($doseData['id']);
                if ($dose && $dose->macroNutrient_id == $macroNutrient->id) {
                    $dose->update([
                        'dose_form_id' => $doseData['dose_form_id'],
                        'amount' => $doseData['amount'],
                    ]);
                    $processedDoseIds[] = $doseData['id'];
                }
            } else {
                // Create new dose
                $newDose = $macroNutrient->macroNutrientDoses()->create([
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
        MacroNutrientDose::whereIn('id', $dosesToDelete)->delete();
    }

    return redirect()->route('macronutrients.index')
        ->with('success', 'MacroNutrient updated successfully!');
}

  
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MacroNutrient $macroNutrient)
    {
        try {
            DB::beginTransaction();

            // Delete the item (will trigger boot method check)
            $macroNutrient->delete();

            DB::commit();

            return redirect()->route('macronutrients.index')
                ->with('success', 'Item deleted successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('macronutrients.index')
                ->with('error', $e->getMessage());
        }
    }
}
