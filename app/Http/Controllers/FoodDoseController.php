<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\FoodDose;
use App\Models\DoseForm;

use Illuminate\Http\Request;

class FoodDoseController extends Controller
{
    public function index()
    {
        $foods = Food::with('foodCategory')->get();
        $doseForms = DoseForm::all();
        $foodDoses = FoodDose::with(['food.foodCategory', 'doseForm'])->get();

        return view('foodDoses.index', compact('foods', 'doseForms', 'foodDoses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'food_id' => 'required|exists:foods,id',
            'dose_form_id' => 'required|exists:dose_forms,id',
            'amount' => 'required|numeric|between:0.1,10000', // Adjust the range as needed
        ]);

        // Check if combination already exists
        $exists = FoodDose::where('food_id', $request->food_id)
            ->where('dose_form_id', $request->dose_form_id)
            ->exists();

        if ($exists) {
            return redirect()->back()
                ->with('error', 'This dose form is already assigned to this food.');
        }

        FoodDose::create([
            'food_id' => $request->food_id,
            'dose_form_id' => $request->dose_form_id,
            'amount' => $request->amount,
        ]);

        return redirect()->back()
            ->with('success', 'Dose form added to food successfully!');
    }

    public function update(Request $request, FoodDose $foodDose)
    {
        $request->validate([
            'food_id' => 'required|exists:foods,id',
            'dose_form_id' => 'required|exists:dose_forms,id',
            'amount' => 'required|numeric|between:0.1,10000', // Adjust the range as needed
        ]);

        // Check if combination already exists for other record
        $exists = FoodDose::where('food_id', $request->food_id)
            ->where('dose_form_id', $request->dose_form_id)
            ->where('id', '!=', $foodDose->id)
            ->exists();

        if ($exists) {
            return redirect()->back()
                ->with('error', 'This dose form is already assigned to this food.');
        }

        $foodDose->update([
            'food_id' => $request->food_id,
            'dose_form_id' => $request->dose_form_id,
            'amount' => $request->amount,
        ]);

        return redirect()->back()
            ->with('success', 'Food dose form updated successfully!');
    }

    public function destroy(FoodDose $foodDose)
    {
        $foodDose->delete();
        return redirect()->back()
            ->with('success', 'Food dose form deleted successfully!');
    }
}
