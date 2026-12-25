<?php

namespace App\Http\Controllers;

use App\Models\DoseEquivalent;
use App\Models\DoseForm;
use App\Models\ExchangeListItem;
use App\Models\ExchangeListItemDose;
use App\Models\FoodCategory;
use App\Models\MainFoodCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;

class ExchangeListItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = ExchangeListItem::with([
            'foodCategory',
            'exchangeListItemDoses.doseForm'
        ]);

        // Search by English name
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        // Search by Arabic name
        if ($request->filled('ar_name')) {
            $query->where('ar_name', 'like', '%' . $request->ar_name . '%');
        }

        // --- Filter: food category only (0 = Others) ---
        if ($request->filled('food_category_id')) {
            $query->where('food_category_id', $request->input('food_category_id'));
        }
        // --- Sorting ---
        $sortBy = $request->input('sort_by', 'id');
        $sortDir = strtolower($request->input('sort_dir', 'asc')) === 'desc' ? 'desc' : 'asc';

        if ($sortBy === 'food_category') {
            $query->leftJoin('food_categories', 'exchange_list_items.food_category_id', '=', 'food_categories.id')
                ->orderBy('food_categories.name', $sortDir)
                ->select('exchange_list_items.*');
        } elseif (in_array($sortBy, ['id', 'name', 'ar_name'], true)) {
            $query->orderBy($sortBy, $sortDir);
        } else {
            $query->orderBy('id', 'asc');
        }

        $items = $query->paginate(20)->withQueryString();

        // Only food categories needed now
        $foodCategories = FoodCategory::orderBy('name')->get();

        return view('exchangeListItems.index', compact('items', 'foodCategories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $mainFoodCategories = MainFoodCategory::with('foodCategories')->get();
        $doseForms = DoseForm::all();
        $foodCategories = FoodCategory::all();


        return view('exchangeListItems.create', compact('doseForms', 'foodCategories', 'mainFoodCategories'));
    }

    public function edit(ExchangeListItem $exchangeListItem)
    {
        $mainFoodCategories = MainFoodCategory::all();
        $foodCategories = FoodCategory::all();
        $item = $exchangeListItem->load('exchangeListItemDoses.doseForm');
        $doseForms = DoseForm::all();
        return view('exchangeListItems.edit', compact('mainFoodCategories', 'foodCategories', 'item', 'doseForms'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:45|unique:exchange_list_items,name',
            'ar_name' => 'nullable|string|max:45|unique:exchange_list_items,ar_name',
            'main_food_category_id' => 'required|exists:main_food_categories,id',
            'food_category_id' => 'required|integer|min:0',
            'starch_serv_count' => 'nullable|numeric|min:0',
            'veg_serv_count' => 'nullable|numeric|min:0',
            'fruits_serv_count' => 'nullable|numeric|min:0',
            'legumes_serv_count' => 'nullable|numeric|min:0',
            'meat_serv_count' => 'nullable|numeric|min:0',
            'milk_serv_count' => 'nullable|numeric|min:0',
            'fat_serv_count' => 'nullable|numeric|min:0',
            'exchangeListItemDoses' => 'required|array|min:1',
            'exchangeListItemDoses.*.dose_form_id' => 'required|exists:dose_forms,id',
            'exchangeListItemDoses.*.amount' => 'required|numeric|between:0.01,999.99',
        ], [
            'name.unique' => 'This food item already exists.',
            'ar_name.unique' => 'This Arabic food name already exists.',
        ]);

        // Set default values for serving counts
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
            $validated[$field] = $validated[$field] ?? 0;
        }

        // If main category is "Others" (id=8), set food_category_id to 0
        if ($validated['main_food_category_id'] == 8) {
            $validated['food_category_id'] = 0;
        }

        // Create the item
        $item = ExchangeListItem::create($validated);

        // Create doses
        foreach ($validated['exchangeListItemDoses'] as $doseData) {
            $item->exchangeListItemDoses()->create([
                'dose_form_id' => $doseData['dose_form_id'],
                'amount' => $doseData['amount'],
            ]);
        }

        return redirect()->route('exchangeListItems.index')
            ->with('success', 'Exchange list item created successfully!');
    }


    public function update(Request $request, ExchangeListItem $exchangeListItem)
    {
        // Normalise: ensure the array always exists so rules run predictably
        $request->merge([
            'exchangeListItemDoses' => $request->input('exchangeListItemDoses', []),
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:45|unique:exchange_list_items,name,' . $exchangeListItem->id,
            'ar_name' => 'nullable|string|max:45|unique:exchange_list_items,ar_name,' . $exchangeListItem->id,
            'main_food_category_id' => 'required|exists:main_food_categories,id',
            'food_category_id' => 'required|integer|min:0',
            'starch_serv_count' => 'nullable|numeric|min:0',
            'veg_serv_count' => 'nullable|numeric|min:0',
            'fruits_serv_count' => 'nullable|numeric|min:0',
            'legumes_serv_count' => 'nullable|numeric|min:0',
            'meat_serv_count' => 'nullable|numeric|min:0',
            'milk_serv_count' => 'nullable|numeric|min:0',
            'fat_serv_count' => 'nullable|numeric|min:0',

            'exchangeListItemDoses' => 'required|array|min:1',
            'exchangeListItemDoses.*.id' => 'nullable|integer|exists:exchange_list_item_doses,id',
            'exchangeListItemDoses.*._delete' => 'nullable|in:1',
            'exchangeListItemDoses.*.dose_form_id' => 'nullable|integer|exists:dose_forms,id',
            'exchangeListItemDoses.*.amount' => 'nullable|numeric|between:0.01,999.99',
        ], [
            'name.unique' => 'This food item already exists.',
            'ar_name.unique' => 'This Arabic food name already exists.',
        ]);

        // Manually enforce: non-deleted rows must have dose_form_id + amount
        $doses = collect($validated['exchangeListItemDoses']);

        $kept = $doses->reject(fn($row) => !empty($row['_delete']));

        if ($kept->isEmpty()) {
            throw ValidationException::withMessages([
                'exchangeListItemDoses' => 'Please keep at least one dose.',
            ]);
        }

        foreach ($doses as $index => $row) {
            if (!empty($row['_delete'])) {
                continue;
            }
            if (empty($row['dose_form_id']) || empty($row['amount'])) {
                throw ValidationException::withMessages([
                    "exchangeListItemDoses.$index.dose_form_id" => 'Dose form is required.',
                    "exchangeListItemDoses.$index.amount" => 'Amount is required and must be greater than zero.',
                ]);
            }
        }

        // Defaults for serving counts
        $servingFields = [
            'starch_serv_count',
            'veg_serv_count',
            'fruits_serv_count',
            'legumes_serv_count',
            'meat_serv_count',
            'milk_serv_count',
            'fat_serv_count',
        ];

        foreach ($servingFields as $field) {
            $validated[$field] = $validated[$field] ?? 0;
        }

        // "Others" (id=8): force food_category_id=0 and zero servings
        if ((int) $validated['main_food_category_id'] === 8) {
            // Others → force food_category_id = 0, KEEP user-provided servings
            $validated['food_category_id'] = 0;
        } else {
            // Non-Others → zero out serving counts (they don't apply)
            foreach ($servingFields as $field) {
                $validated[$field] = 0;
            }
        }

        // Only real columns of exchange_list_items
        $attributes = Arr::only($validated, array_merge(
            ['name', 'ar_name', 'food_category_id'],
            $servingFields,
        ));

        DB::transaction(function () use ($exchangeListItem, $attributes, $doses) {
            $exchangeListItem->update($attributes);

            foreach ($doses as $row) {
                // Row marked for deletion
                if (!empty($row['_delete'])) {
                    if (!empty($row['id'])) {
                        ExchangeListItemDose::where('id', $row['id'])
                            ->where('exchange_list_item_id', $exchangeListItem->id)
                            ->delete();
                    }
                    continue;
                }

                // Existing row → update
                if (!empty($row['id'])) {
                    ExchangeListItemDose::where('id', $row['id'])
                        ->where('exchange_list_item_id', $exchangeListItem->id)
                        ->update([
                            'dose_form_id' => $row['dose_form_id'],
                            'amount' => $row['amount'],
                        ]);
                    continue;
                }

                // New row → create
                $exchangeListItem->exchangeListItemDoses()->create([
                    'dose_form_id' => $row['dose_form_id'],
                    'amount' => $row['amount'],
                ]);
            }
        });

        return redirect()->route('exchangeListItems.index')
            ->with('success', 'Exchange list item updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ExchangeListItem $exchangeListItem)
    {
        try {
            DB::beginTransaction();

            // Delete the item (will trigger boot method check)
            $exchangeListItem->delete();

            DB::commit();

            return redirect()->route('exchangeListItems.index')
                ->with('success', 'Item deleted successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('exchangeListItems.index')
                ->with('error', $e->getMessage());
        }
    }
}
