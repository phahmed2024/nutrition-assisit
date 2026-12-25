<?php

namespace App\Http\Controllers;

use App\Models\FoodCategory;
use App\Models\PresetDetail;
use App\Models\ServingPreset;
use App\Models\TheraputicDiet;
use Illuminate\Http\Request;

class ServingPresetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $theraputicDiets = TheraputicDiet::with('servingPresets')->get();

        return view('servingPresets.index', compact('theraputicDiets'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $theraputicDiets = TheraputicDiet::all();
        $foodCategories = FoodCategory::all();

        return view('servingPresets.create', compact('theraputicDiets', 'foodCategories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(Request $request)
    // {

    //     // Create the parent preset
    //     $preset = ServingPreset::create([
    //         'theraputic_diet_id' => $request->theraputic_diet_id,
    //         'total_cal' => $request->total_cal,
    //     ]);

    //     // Loop through detail rows
    //     foreach ($request->details as $detail) {
    //         presetDetail::create([
    //             'serving_preset_id' => $preset->id,
    //             'food_category_id' => $detail['food_category_id'],
    //             'serving_units' => $detail['serving_units'],
    //         ]);
    //     }
    //     return redirect()->route('servingPresets.edit')->with('success', 'Serving preset created successfully.');

    // }
    public function store(Request $request)
    {
        // Validate with unique constraint
        $request->validate([
            'theraputic_diet_id' => 'required|exists:theraputic_diets,id',
            'total_cal' => [
                'required',
                'integer',
                'min:1',
                'unique:serving_presets,total_cal,NULL,id,theraputic_diet_id,' . $request->theraputic_diet_id
            ],
            'details' => 'required|array|min:1',
            'details.*.food_category_id' => 'required|exists:food_categories,id',
            'details.*.serving_units' => 'required|numeric|min:0|max:20',
        ]);

        // Create the parent preset
        $preset = ServingPreset::create([
            'theraputic_diet_id' => $request->theraputic_diet_id,
            'total_cal' => $request->total_cal,
        ]);

        // Loop through detail rows
        foreach ($request->details as $detail) {
            PresetDetail::create([
                'serving_preset_id' => $preset->id,
                'food_category_id' => $detail['food_category_id'],
                'serving_units' => $detail['serving_units'],
            ]);
        }

        return redirect()->route('servingPresets.edit')
            ->with('success', 'Serving preset created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ServingPreset $servingPreset) {}

    /**
     * Show the form for editing the specified resource.
     */
    // public function edit()
    // {
    //     $theraputicDiets = TheraputicDiet::with('servingPresets.presetDetails.foodCategory')->get();
    //     $foodCategories = FoodCategory::all();
    //     return view('servingPresets.edit', compact('theraputicDiets', 'foodCategories'));
    // }

    public function edit(Request $request)
    {
        $theraputicDiets = TheraputicDiet::with('servingPresets.presetDetails.foodCategory')->get();


        $presetsServingUnits = [];
        foreach ($theraputicDiets as $diet) {
            foreach ($diet->servingPresets as $preset) {
                $presetsServingUnits[$preset->id] = [];
                foreach ($preset->presetDetails as $detail) {
                    $presetsServingUnits[$preset->id][$detail->food_category_id] = [
                        'detail_id' => $detail->id,
                        'serving_units' => $detail->serving_units
                    ];
                }
            }
        }

        return view('servingPresets.edit', compact('theraputicDiets', 'presetsServingUnits'));
    }




    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
       
        $preset = ServingPreset::findOrFail($id);

        // Update the main preset if needed
        $preset->update([
            'theraputic_diet_id' => $request->theraputic_diet_id,
            'total_cal' => $request->total_cal,
        ]);

        // Remove all existing details belonging to this preset
        PresetDetail::where('serving_preset_id', $preset->id)->delete();

        // Insert the submitted details again
        foreach ($request->details as $detail) {
            PresetDetail::create([
                'serving_preset_id' => $preset->id,
                'food_category_id'   => $detail['food_category_id'],
                'serving_units'     => $detail['serving_units'],
            ]);
        }

        return redirect()
            ->route('servingPresets.edit', $preset->id)
            ->with('success', 'Serving Preset updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ServingPreset $servingPreset)
    {
        //
    }
}
