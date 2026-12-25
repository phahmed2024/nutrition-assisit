@extends('layout.main')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Edit Food</h1>
        <a href="{{ route('foods.index') }}"
            class="bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition duration-200">
            Back to List
        </a>
    </div>

    @if($errors->any())
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded" role="alert">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded" role="alert">
        <p>{{ session('success') }}</p>
    </div>
    @endif

    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <form action="{{ route('foods.update', $food->id) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')

            <!-- Basic Information -->
            <div class="mb-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Basic Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block font-medium text-gray-700 mb-2">Name *</label>
                        <input type="text"
                            name="name"
                            id="name"
                            value="{{ old('name', $food->name) }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                            placeholder="Enter food name"
                            required>
                        @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="ar_name" class="block text-sm font-medium text-gray-700 mb-2">Arabic Name</label>
                        <input type="text"
                            name="ar_name"
                            id="ar_name"
                            value="{{ old('ar_name', $food->ar_name) }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                            placeholder="Enter Arabic name">
                        @error('ar_name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Category Selection -->
            <div class="mb-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Category Selection</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="main_food_category_id" class="block text-sm font-medium text-gray-700 mb-2">Main Food Category *</label>
                        <select name="main_food_category_id"
                            id="main_food_category_id"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                            required>
                            <option value="">Select Main Category</option>
                            @foreach($mainFoodCategories ?? [] as $mainCategory)
                            <option value="{{ $mainCategory->id }}"
                                {{ old('main_food_category_id', $food->foodCategory->main_food_category_id ?? null) == $mainCategory->id ? 'selected' : '' }}>
                                {{ $mainCategory->name }} - {{ $mainCategory->ar_name ?? '' }}
                            </option>
                            @endforeach
                        </select>
                        @error('main_food_category_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="food_category_id" class="block text-sm font-medium text-gray-700 mb-2">Food Category *</label>
                        <select name="food_category_id"
                            id="food_category_id"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                            required>
                            <option value="">Select Food Category</option>
                            @php
                            $selectedFoodId = old('food_category_id', $food->food_category_id);
                            @endphp
                            @foreach($foodCategories ?? [] as $category)
                            <option value="{{ $category->id }}"
                                {{ $selectedFoodId == $category->id ? 'selected' : '' }}>
                                {{ $category->name }} - {{ $category->ar_name ?? '' }}
                            </option>
                            @endforeach
                        </select>
                        @error('food_category_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Nutritional Values -->
            <div class="mb-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Nutritional Values</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div>
                        <label for="carbohydrates_g" class="block text-sm font-medium text-gray-700 mb-2">Carbohydrates (g)</label>
                        <input type="number"
                            name="carbohydrates_g"
                            id="carbohydrates_g"
                            value="{{ old('carbohydrates_g', $food->carbohydrates_g ?? 0) }}"
                            min="0"
                            step="0.01"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="protein_g" class="block text-sm font-medium text-gray-700 mb-2">Protein (g)</label>
                        <input type="number"
                            name="protein_g"
                            id="protein_g"
                            value="{{ old('protein_g', $food->protein_g ?? 0) }}"
                            min="0"
                            step="0.01"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="fat_g" class="block text-sm font-medium text-gray-700 mb-2">Fat (g)</label>
                        <input type="number"
                            name="fat_g"
                            id="fat_g"
                            value="{{ old('fat_g', $food->fat_g ?? 0) }}"
                            min="0"
                            step="0.01"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="ash_g" class="block text-sm font-medium text-gray-700 mb-2">Ash (g)</label>
                        <input type="number"
                            name="ash_g"
                            id="ash_g"
                            value="{{ old('ash_g', $food->ash_g ?? 0) }}"
                            min="0"
                            step="0.01"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="fiber_g" class="block text-sm font-medium text-gray-700 mb-2">Fiber (g)</label>
                        <input type="number"
                            name="fiber_g"
                            id="fiber_g"
                            value="{{ old('fiber_g', $food->fiber_g ?? 0) }}"
                            min="0"
                            step="0.01"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="energy_kcal" class="block text-sm font-medium text-gray-700 mb-2">Energy (kcal)</label>
                        <input type="number"
                            name="energy_kcal"
                            id="energy_kcal"
                            value="{{ old('energy_kcal', $food->energy_kcal ?? 0) }}"
                            min="0"
                            step="1"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="water_g" class="block text-sm font-medium text-gray-700 mb-2">Water (g)</label>
                        <input type="number"
                            name="water_g"
                            id="water_g"
                            value="{{ old('water_g', $food->water_g ?? 0) }}"
                            min="0"
                            step="0.01"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="sod_mg" class="block text-sm font-medium text-gray-700 mb-2">Sodium (mg)</label>
                        <input type="number"
                            name="sod_mg"
                            id="sod_mg"
                            value="{{ old('sod_mg', $food->sod_mg ?? 0) }}"
                            min="0"
                            step="1"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="pot_mg" class="block text-sm font-medium text-gray-700 mb-2">Potassium (mg)</label>
                        <input type="number"
                            name="pot_mg"
                            id="pot_mg"
                            value="{{ old('pot_mg', $food->pot_mg ?? 0) }}"
                            min="0"
                            step="1"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="calc_mg" class="block text-sm font-medium text-gray-700 mb-2">Calcium (mg)</label>
                        <input type="number"
                            name="calc_mg"
                            id="calc_mg"
                            value="{{ old('calc_mg', $food->calc_mg ?? 0) }}"
                            min="0"
                            step="1"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="phosp_mg" class="block text-sm font-medium text-gray-700 mb-2">Phosphorus (mg)</label>
                        <input type="number"
                            name="phosp_mg"
                            id="phosp_mg"
                            value="{{ old('phosp_mg', $food->phosp_mg ?? 0) }}"
                            min="0"
                            step="1"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="mag_mg" class="block text-sm font-medium text-gray-700 mb-2">Magnesium (mg)</label>
                        <input type="number"
                            name="mag_mg"
                            id="mag_mg"
                            value="{{ old('mag_mg', $food->mag_mg ?? 0) }}"
                            min="0"
                            step="1"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="iron_mg" class="block text-sm font-medium text-gray-700 mb-2">Iron (mg)</label>
                        <input type="number"
                            name="iron_mg"
                            id="iron_mg"
                            value="{{ old('iron_mg', $food->iron_mg ?? 0) }}"
                            min="0"
                            step="0.01"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="zinc_mg" class="block text-sm font-medium text-gray-700 mb-2">Zinc (mg)</label>
                        <input type="number"
                            name="zinc_mg"
                            id="zinc_mg"
                            value="{{ old('zinc_mg', $food->zinc_mg ?? 0) }}"
                            min="0"
                            step="0.01"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="cu_mg" class="block text-sm font-medium text-gray-700 mb-2">Copper (mg)</label>
                        <input type="number"
                            name="cu_mg"
                            id="cu_mg"
                            value="{{ old('cu_mg', $food->cu_mg ?? 0) }}"
                            min="0"
                            step="0.01"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="vit_a_ugRE" class="block text-sm font-medium text-gray-700 mb-2">Vitamin A (µg RE)</label>
                        <input type="number"
                            name="vit_a_ugRE"
                            id="vit_a_ugRE"
                            value="{{ old('vit_a_ugRE', $food->vit_a_ugRE ?? 0) }}"
                            min="0"
                            step="1"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="vit_c_mg" class="block text-sm font-medium text-gray-700 mb-2">Vitamin C (mg)</label>
                        <input type="number"
                            name="vit_c_mg"
                            id="vit_c_mg"
                            value="{{ old('vit_c_mg', $food->vit_c_mg ?? 0) }}"
                            min="0"
                            step="0.01"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="thiamin_mg" class="block text-sm font-medium text-gray-700 mb-2">Thiamin (mg)</label>
                        <input type="number"
                            name="thiamin_mg"
                            id="thiamin_mg"
                            value="{{ old('thiamin_mg', $food->thiamin_mg ?? 0) }}"
                            min="0"
                            step="0.01"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="riboflavin_mg" class="block text-sm font-medium text-gray-700 mb-2">Riboflavin (mg)</label>
                        <input type="number"
                            name="riboflavin_mg"
                            id="riboflavin_mg"
                            value="{{ old('riboflavin_mg', $food->riboflavin_mg ?? 0) }}"
                            min="0"
                            step="0.01"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="cholesterol_mg" class="block text-sm font-medium text-gray-700 mb-2">Cholesterol (mg)</label>
                        <input type="number"
                            name="cholesterol_mg"
                            id="cholesterol_mg"
                            value="{{ old('cholesterol_mg', $food->cholesterol_mg ?? 0) }}"
                            min="0"
                            step="1"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>
                </div>
            </div>

            <!-- Doses Management -->
            <div class="mb-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Doses Management</h2>
                <p class="text-sm text-gray-600 mb-4">Add at least one dose for this food item.</p>

                <div id="doses-container" class="space-y-3">
                    @php
                    $doseIndex = 0;
                    $hasDoses = false;
                    @endphp

                    @if(old('foodDoses'))
                    @foreach(old('foodDoses') as $index => $dose)
                    @php $hasDoses = true; @endphp
                    <div class="dose-item flex items-center gap-4 bg-gray-50 p-3 rounded-lg border border-gray-200">
                        @if(isset($dose['id']) && !empty($dose['id']))
                        <input type="hidden" name="foodDoses[{{ $index }}][id]" value="{{ $dose['id'] }}">
                        @endif
                        <div class="flex-1">
                            <select name="foodDoses[{{ $index }}][dose_form_id]"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                                <option value="">Select Dose Form</option>
                                @foreach($doseForms as $doseForm)
                                <option value="{{ $doseForm->id }}" {{ ($dose['dose_form_id'] ?? '') == $doseForm->id ? 'selected' : '' }}>
                                    {{ $doseForm->name }} ({{ $doseForm->ar_name }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex-1">
                            <input type="text"
                                name="foodDoses[{{ $index }}][amount]"
                                value="{{ $dose['amount'] ?? '' }}"
                                placeholder="Amount (e.g., 0.5, 1, 1.5)"
                                class="dose-amount-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                required>
                        </div>
                        <div class="flex-1">
                            <span class="text-sm font-medium text-gray-700">Fraction:</span>
                            <span class="dose-fraction-display text-sm text-blue-600 font-semibold ml-2">
                                @php
                                $fraction = isset($dose['amount']) ? \App\Helpers\NumberHelper::decimalToFraction($dose['amount']) : '0';
                                @endphp
                                {{ $fraction }}
                            </span>
                        </div>
                        <button type="button"
                            onclick="removeDose(this)"
                            class="text-red-600 hover:text-red-800 bg-red-100 hover:bg-red-200 px-3 py-2 rounded-lg transition duration-200">
                            Remove
                        </button>
                    </div>
                    @php $doseIndex++; @endphp
                    @endforeach
                    @elseif($food->foodDoses->count() > 0)
                    @foreach($food->foodDoses as $dose)
                    @php $hasDoses = true; @endphp
                    <div class="dose-item flex items-center gap-4 bg-gray-50 p-3 rounded-lg border border-gray-200">
                        <input type="hidden" name="foodDoses[{{ $doseIndex }}][id]" value="{{ $dose->id }}">
                        <div class="flex-1">
                            <select name="foodDoses[{{ $doseIndex }}][dose_form_id]"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                                <option value="">Select Dose Form</option>
                                @foreach($doseForms as $doseForm)
                                <option value="{{ $doseForm->id }}" {{ $dose->dose_form_id == $doseForm->id ? 'selected' : '' }}>
                                    {{ $doseForm->name }} ({{ $doseForm->ar_name }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex-1">
                            <input type="text"
                                name="foodDoses[{{ $doseIndex }}][amount]"
                                value="{{ $dose->amount }}"
                                placeholder="Amount (e.g., 0.5, 1, 1.5)"
                                class="dose-amount-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                required>
                        </div>
                        <div class="flex-1">
                            <span class="text-sm font-medium text-gray-700">Fraction:</span>
                            <span class="dose-fraction-display text-sm text-blue-600 font-semibold ml-2">
                                @php
                                $fraction = \App\Helpers\NumberHelper::decimalToFraction($dose->amount);
                                @endphp
                                {{ $fraction }}
                            </span>
                        </div>
                        <button type="button"
                            onclick="removeDose(this)"
                            class="text-red-600 hover:text-red-800 bg-red-100 hover:bg-red-200 px-3 py-2 rounded-lg transition duration-200">
                            Remove
                        </button>
                    </div>
                    @php $doseIndex++; @endphp
                    @endforeach
                    @endif

                    @if(!$hasDoses)
                    <div id="no-doses-message" class="text-center py-8 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
                        <p class="text-gray-500">No doses added yet. Click "Add Dose" below to get started.</p>
                    </div>
                    @endif
                </div>

                <button type="button"
                    onclick="addDose()"
                    class="mt-4 text-blue-600 hover:text-blue-800 bg-blue-100 hover:bg-blue-200 px-4 py-2 rounded-lg transition duration-200">
                    + Add Dose
                </button>
            </div>

            <!-- Submit Buttons -->
            <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                <a href="{{ route('foods.index') }}"
                    class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition duration-200">
                    Cancel
                </a>
                <button type="submit"
                    id="submitBtn"
                    class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-md transition duration-200">
                    Update Food
                </button>
            </div>
        </form>
    </div>
</div>

<template id="dose-template">
    <div class="dose-item flex items-center gap-4 bg-gray-50 p-3 rounded-lg border border-gray-200">
        <div class="flex-1">
            <select name="foodDoses[__INDEX__][dose_form_id]"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                <option value="">Select Dose Form</option>
                @foreach($doseForms as $doseForm)
                <option value="{{ $doseForm->id }}">
                    {{ $doseForm->name }} ({{ $doseForm->ar_name }})
                </option>
                @endforeach
            </select>
        </div>
        <div class="flex-1">
            <input type="text"
                name="foodDoses[__INDEX__][amount]"
                step="0.25"
                placeholder="Amount (e.g., 0.5, 1, 1.5)"
                class="dose-amount-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                required>
        </div>
        <div class="flex-1">
            <span class="text-sm font-medium text-gray-700">Fraction:</span>
            <span class="dose-fraction-display text-sm text-blue-600 font-semibold ml-2">0</span>
        </div>
        <button type="button"
            onclick="removeDose(this)"
            class="text-red-600 hover:text-red-800 bg-red-100 hover:bg-red-200 px-3 py-2 rounded-lg transition duration-200">
            Remove
        </button>
    </div>
</template>

<script>
    let doseCounter = {{$doseIndex ?? 0}};
    const allFoodCategories = @json($foodCategories ?? []);

    // Load Food Categories based on Main Category
    function loadFoodCategories(mainCategoryId, selectedFoodCategoryId) {
        var foodSelect = document.getElementById('food_category_id');
        foodSelect.innerHTML = '<option value="">Select Food Category</option>';

        if (!mainCategoryId) {
            return;
        }

        var filtered = allFoodCategories.filter(function(c) {
            return c.main_food_category_id == mainCategoryId;
        });

        if (filtered.length === 0) {
            foodSelect.innerHTML = '<option value="">No categories available</option>';
            return;
        }

        filtered.forEach(function(category) {
            var option = document.createElement('option');
            option.value = category.id;
            option.textContent = category.name + ' - ' + (category.ar_name || '');
            foodSelect.appendChild(option);
        });

        // Auto-select if only one category
        if (filtered.length === 1) {
            foodSelect.value = filtered[0].id;
        } else if (selectedFoodCategoryId) {
            // Check if selected exists in new list
            var exists = filtered.some(function(c) {
                return c.id == selectedFoodCategoryId;
            });
            if (exists) {
                foodSelect.value = selectedFoodCategoryId;
            }
        }
    }

    // Update fraction display when amount changes
    function updateFractionDisplay(input) {
        var doseItem = input.closest('.dose-item');
        var fractionDisplay = doseItem.querySelector('.dose-fraction-display');
        var value = parseFloat(input.value);

        if (!isNaN(value) && value > 0) {
            fractionDisplay.textContent = decimalToFraction(value);
        } else {
            fractionDisplay.textContent = '0';
        }
    }

function decimalToFraction(decimal) {
    if (decimal === 0) return '0';
    if (Number.isInteger(decimal)) return decimal.toString();

    var sign = decimal < 0 ? '-' : '';
    var absDecimal = Math.abs(decimal);
    var whole = Math.floor(absDecimal);
    var fractional = absDecimal - whole;

    if (fractional === 0) return sign + whole.toString();

    // Common fractions mapping with tolerance
    var commonFractions = [
        { value: 1/2, display: '1/2' },
        { value: 1/3, display: '1/3' },
        { value: 2/3, display: '2/3' },
        { value: 1/4, display: '1/4' },
        { value: 3/4, display: '3/4' },
        { value: 1/5, display: '1/5' },
        { value: 2/5, display: '2/5' },
        { value: 3/5, display: '3/5' },
        { value: 4/5, display: '4/5' },
        { value: 1/6, display: '1/6' },
        { value: 5/6, display: '5/6' },
        { value: 1/8, display: '1/8' },
        { value: 3/8, display: '3/8' },
        { value: 5/8, display: '5/8' },
        { value: 7/8, display: '7/8' },
        { value: 1/10, display: '1/10' },
        { value: 3/10, display: '3/10' },
        { value: 7/10, display: '7/10' },
        { value: 9/10, display: '9/10' }
    ];

    var tolerance = 0.01;
    var matched = false;
    var fractionDisplay = '';

    // Check against common fractions
    for (var i = 0; i < commonFractions.length; i++) {
        if (Math.abs(fractional - commonFractions[i].value) < tolerance) {
            fractionDisplay = commonFractions[i].display;
            matched = true;
            break;
        }
    }

    // If no common fraction found, use the GCD method with 2 decimal precision
    if (!matched) {
        // Round to 2 decimal places for the fractional part
        var roundedFractional = Math.round(fractional * 100);
        var numerator = roundedFractional;
        var denominator = 100;

        // Reduce the fraction
        var gcd = function(a, b) {
            a = Math.abs(a);
            b = Math.abs(b);
            while (b !== 0) {
                var temp = b;
                b = a % b;
                a = temp;
            }
            return a;
        };

        var divisor = gcd(Math.abs(numerator), denominator);
        numerator /= divisor;
        denominator /= divisor;

        if (denominator === 1) {
            fractionDisplay = '';
        } else {
            fractionDisplay = numerator + '/' + denominator;
        }
    }

    // Combine whole and fraction
    if (whole === 0) {
        return sign + (fractionDisplay || '0');
    } else if (fractionDisplay) {
        return sign + whole + ' ' + fractionDisplay;
    } else {
        return sign + whole.toString();
    }
}

    // Dose Management
    function addDose() {
        var container = document.getElementById('doses-container');
        var template = document.getElementById('dose-template');
        var noDosesMsg = document.getElementById('no-doses-message');

        if (noDosesMsg) noDosesMsg.style.display = 'none';

        var newDose = template.content.cloneNode(true);
        var doseItem = newDose.querySelector('.dose-item');

        // Update name attributes with current counter
        doseItem.querySelector('select').name = 'foodDoses[' + doseCounter + '][dose_form_id]';
        var amountInput = doseItem.querySelector('input[type="text"]');
        amountInput.name = 'foodDoses[' + doseCounter + '][amount]';

        // Add event listener for fraction display
        amountInput.addEventListener('input', function() {
            updateFractionDisplay(this);
        });

        container.appendChild(doseItem);
        doseCounter++;
    }

    function removeDose(button) {
        var doseItem = button.closest('.dose-item');
        var hiddenId = doseItem.querySelector('input[name$="[id]"]');

        if (hiddenId) {
            // This is an existing dose - mark for deletion
            var deleteInput = document.createElement('input');
            deleteInput.type = 'hidden';
            deleteInput.name = hiddenId.name.replace('[id]', '[_delete]');
            deleteInput.value = '1';
            doseItem.appendChild(deleteInput);

            // Disable all inputs in this dose item so they don't get validated
            doseItem.querySelectorAll('select, input').forEach(function(input) {
                input.disabled = true;
            });

            doseItem.style.display = 'none';
        } else {
            // This is a new dose - remove completely
            doseItem.remove();
        }

        var container = document.getElementById('doses-container');
        var noDosesMsg = document.getElementById('no-doses-message');

        var visibleDoses = container.querySelectorAll('.dose-item:not([style*="display: none"])');
        if (visibleDoses.length === 0 && noDosesMsg) {
            noDosesMsg.style.display = 'block';
        }
    }

    // Event listeners
    document.getElementById('main_food_category_id').addEventListener('change', function() {
        var mainCategoryId = this.value;
        var foodSelect = document.getElementById('food_category_id');
        var selectedFoodId = foodSelect.value;

        if (mainCategoryId) {
            loadFoodCategories(mainCategoryId, selectedFoodId);
        }
    });

    // Initialize fraction displays for existing doses
    document.addEventListener('DOMContentLoaded', function() {
        // Load food categories
        var mainCategorySelect = document.getElementById('main_food_category_id');
        var selectedMainCategory = mainCategorySelect.value;
        var selectedFoodCategory = @json(old('food_category_id', $food->food_category_id ?? null));

        if (selectedMainCategory) {
            loadFoodCategories(selectedMainCategory, selectedFoodCategory);
        }

        // Add fraction display to existing dose inputs
        document.querySelectorAll('.dose-amount-input').forEach(function(input) {
            input.addEventListener('input', function() {
                updateFractionDisplay(this);
            });
            updateFractionDisplay(input);
        });
    });

    // Form validation - ensure at least one dose
    document.querySelector('form').addEventListener('submit', function(e) {
        var doses = document.querySelectorAll('.dose-item:not([style*="display: none"])');
        var hasValidDose = false;

        doses.forEach(function(dose) {
            var select = dose.querySelector('select');
            var input = dose.querySelector('.dose-amount-input');
            if (select && select.value && input && parseFloat(input.value) > 0) {
                hasValidDose = true;
            }
        });

        if (!hasValidDose) {
            e.preventDefault();
            alert('Please add at least one valid dose with a dose form and amount.');
            return false;
        }
    });
</script>

<style>
    .dose-item {
        animation: fadeIn 0.3s ease-in-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .dose-item[style*="display: none"] {
        animation: fadeOut 0.3s ease-in-out forwards;
    }

    @keyframes fadeOut {
        from {
            opacity: 1;
            transform: translateX(0);
        }

        to {
            opacity: 0;
            transform: translateX(20px);
        }
    }

    .dose-fraction-display {
        font-family: monospace;
        font-size: 14px;
    }
</style>
@endsection