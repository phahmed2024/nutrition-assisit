@extends('layout.main')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Create Food</h1>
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
        <form action="{{ route('foods.store') }}" method="POST" class="p-6">
            @csrf

            <!-- Basic Information -->
            <div class="mb-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Basic Information For 100 grams
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Name *</label>
                        <input type="text"
                               name="name"
                               id="name"
                               value="{{ old('name') }}"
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
                               value="{{ old('ar_name') }}"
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
                                    {{ old('main_food_category_id') == $mainCategory->id ? 'selected' : '' }}>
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
                            @if(old('main_food_category_id'))
                                @foreach($foodCategories ?? [] as $category)
                                    @if($category->main_food_category_id == old('main_food_category_id'))
                                        <option value="{{ $category->id }}"
                                            {{ old('food_category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }} - {{ $category->ar_name ?? '' }}
                                        </option>
                                    @endif
                                @endforeach
                            @endif
                        </select>
                        @error('food_category_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Food Nutrition Section -->
            <div id="food-nutrition-section" class="mb-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Nutritional Values</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div>
                        <label for="carbohydrates_g" class="block text-sm font-medium text-gray-700 mb-2">Carbohydrates (g)</label>
                        <input type="number"
                               name="carbohydrates_g"
                               id="carbohydrates_g"
                               value="{{ old('carbohydrates_g', 0) }}"
                               min="0"
                               step="1"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>
                    <div>
                        <label for="protein_g" class="block text-sm font-medium text-gray-700 mb-2">Protein (g)</label>
                        <input type="number"
                               name="protein_g"
                               id="protein_g"
                               value="{{ old('protein_g', 0) }}"
                               min="0"
                               step="1"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="fat_g" class="block text-sm font-medium text-gray-700 mb-2">Fat (g)</label>
                        <input type="number"
                               name="fat_g"
                               id="fat_g"
                               value="{{ old('fat_g', 0) }}"
                               min="0"
                               step="1"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="fiber_g" class="block text-sm font-medium text-gray-700 mb-2">Fiber (g)</label>
                        <input type="number"
                               name="fiber_g"
                               id="fiber_g"
                               value="{{ old('fiber_g', 0) }}"
                               min="0"
                               step="1"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="energy_kcal" class="block text-sm font-medium text-gray-700 mb-2">Energy (kcal)</label>
                        <input type="number"
                               name="energy_kcal"
                               id="energy_kcal"
                               value="{{ old('energy_kcal', 0) }}"
                               min="0"
                               step="1"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="water_g" class="block text-sm font-medium text-gray-700 mb-2">Water (g)</label>
                        <input type="number"
                               name="water_g"
                               id="water_g"
                               value="{{ old('water_g', 0) }}"
                               min="0"
                               step="1"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="sod_mg" class="block text-sm font-medium text-gray-700 mb-2">Sodium (mg)</label>
                        <input type="number"
                               name="sod_mg"
                               id="sod_mg"
                               value="{{ old('sod_mg', 0) }}"
                               min="0"
                               step="1"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="pot_mg" class="block text-sm font-medium text-gray-700 mb-2">Potassium (mg)</label>
                        <input type="number"
                               name="pot_mg"
                               id="pot_mg"
                               value="{{ old('pot_mg', 0) }}"
                               min="0"
                               step="1"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="calc_mg" class="block text-sm font-medium text-gray-700 mb-2">Calcium (mg)</label>
                        <input type="number"
                               name="calc_mg"
                               id="calc_mg"
                               value="{{ old('calc_mg', 0) }}"
                               min="0"
                               step="1"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="phosp_mg" class="block text-sm font-medium text-gray-700 mb-2">Phosphorus (mg)</label>
                        <input type="number"
                               name="phosp_mg"
                               id="phosp_mg"
                               value="{{ old('phosp_mg', 0) }}"
                               min="0"
                               step="1"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="mag_mg" class="block text-sm font-medium text-gray-700 mb-2">Magnesium (mg)</label>
                        <input type="number"
                               name="mag_mg"
                               id="mag_mg"
                               value="{{ old('mag_mg', 0) }}"
                               min="0"
                               step="1"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="iron_mg" class="block text-sm font-medium text-gray-700 mb-2">Iron (mg)</label>
                        <input type="number"
                               name="iron_mg"
                               id="iron_mg"
                               value="{{ old('iron_mg', 0) }}"
                               min="0"
                               step="0.01"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="zinc_mg" class="block text-sm font-medium text-gray-700 mb-2">Zinc (mg)</label>
                        <input type="number"
                               name="zinc_mg"
                               id="zinc_mg"
                               value="{{ old('zinc_mg', 0) }}"
                               min="0"
                               step="0.01"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="cu_mg" class="block text-sm font-medium text-gray-700 mb-2">Copper (mg)</label>
                        <input type="number"
                               name="cu_mg"
                               id="cu_mg"
                               value="{{ old('cu_mg', 0) }}"
                               min="0"
                               step="0.01"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="vit_a_ugRE" class="block text-sm font-medium text-gray-700 mb-2">Vitamin A (µg RE)</label>
                        <input type="number"
                               name="vit_a_ugRE"
                               id="vit_a_ugRE"
                               value="{{ old('vit_a_ugRE', 0) }}"
                               min="0"
                               step="1"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="vit_c_mg" class="block text-sm font-medium text-gray-700 mb-2">Vitamin C (mg)</label>
                        <input type="number"
                               name="vit_c_mg"
                               id="vit_c_mg"
                               value="{{ old('vit_c_mg', 0) }}"
                               min="0"
                               step="0.01"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="thiamin_mg" class="block text-sm font-medium text-gray-700 mb-2">Thiamin (mg)</label>
                        <input type="number"
                               name="thiamin_mg"
                               id="thiamin_mg"
                               value="{{ old('thiamin_mg', 0) }}"
                               min="0"
                               step="0.01"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="riboflavin_mg" class="block text-sm font-medium text-gray-700 mb-2">Riboflavin (mg)</label>
                        <input type="number"
                               name="riboflavin_mg"
                               id="riboflavin_mg"
                               value="{{ old('riboflavin_mg', 0) }}"
                               min="0"
                               step="0.01"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="cholesterol_mg" class="block text-sm font-medium text-gray-700 mb-2">Cholesterol (mg)</label>
                        <input type="number"
                               name="cholesterol_mg"
                               id="cholesterol_mg"
                               value="{{ old('cholesterol_mg', 0) }}"
                               min="0"
                               step="1"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>

                    <div>
                        <label for="ash_g" class="block text-sm font-medium text-gray-700 mb-2">Ash (g)</label>
                        <input type="number"
                               name="ash_g"
                               id="ash_g"
                               value="{{ old('ash_g', 0) }}"
                               min="0"
                               step="0.01"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    </div>
                </div>
            </div>

            <!-- Doses Management -->
            <div class="mb-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Doses Management</h2>
                <p class="text-sm text-gray-600 mb-4">Add at least one dose for this food item.</p>

                <div id="doses-container" class="space-y-3">
                    @if(old('foodDoses'))
                        @foreach(old('foodDoses') as $index => $dose)
                            <div class="dose-item flex items-center gap-4 bg-gray-50 p-3 rounded-lg border border-gray-200">
                                <div class="flex-1">
                                    <select name="foodDoses[{{ $index }}][dose_form_id]" 
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                                        <option value="">Select Dose Form</option>
                                        @foreach($doseForms as $doseForm)
                                            <option value="{{ $doseForm->id }}" {{ $dose['dose_form_id'] == $doseForm->id ? 'selected' : '' }}>
                                                {{ $doseForm->name }} ({{ $doseForm->ar_name }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="flex-1">
                                    <input type="number" 
                                           name="foodDoses[{{ $index }}][amount]" 
                                           value="{{ $dose['amount'] }}"
                                           step="0.25"
                                           placeholder="Amount"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                           required>
                                </div>
                                <button type="button" 
                                        onclick="removeDose(this)" 
                                        class="text-red-600 hover:text-red-800 bg-red-100 hover:bg-red-200 px-3 py-2 rounded-lg transition duration-200">
                                    Remove
                                </button>
                            </div>
                        @endforeach
                    @else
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
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-md transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                    Create Food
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
            <input type="number" 
                   name="foodDoses[__INDEX__][amount]" 
                   step="0.25"
                   placeholder="Amount"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                   required>
        </div>
        <button type="button" 
                onclick="removeDose(this)" 
                class="text-red-600 hover:text-red-800 bg-red-100 hover:bg-red-200 px-3 py-2 rounded-lg transition duration-200">
            Remove
        </button>
    </div>
</template>

<script>
let doseCounter = {{ old('foodDoses') ? count(old('foodDoses')) : 0 }};
const allFoodCategories = @json($foodCategories ?? []);

// Load Food Categories
function loadFoodCategories(mainCategoryId) {
    const foodSelect = document.getElementById('food_category_id');
    foodSelect.innerHTML = '<option value="">Select Food Category</option>';
    
    if (!mainCategoryId) return;
    
    var filtered = allFoodCategories.filter(function(c) {
        return c.main_food_category_id == mainCategoryId;
    });
    
    filtered.forEach(function(category) {
        const option = document.createElement('option');
        option.value = category.id;
        option.textContent = category.name + ' - ' + (category.ar_name || '');
        foodSelect.appendChild(option);
    });
    
    if (filtered.length === 1) {
        foodSelect.value = filtered[0].id;
        foodSelect.dispatchEvent(new Event('change'));
    }
}

// Main Category Change
document.getElementById('main_food_category_id').addEventListener('change', function() {
    const mainCategoryId = this.value;
    const foodSelect = document.getElementById('food_category_id');
    
    if (mainCategoryId) {
        loadFoodCategories(mainCategoryId);
    } else {
        foodSelect.innerHTML = '<option value="">Select Food Category</option>';
    }
    
    updateSubmitButton();
});

// Dose Management
function addDose() {
    const container = document.getElementById('doses-container');
    const template = document.getElementById('dose-template');
    const noDosesMsg = document.getElementById('no-doses-message');
    
    if (noDosesMsg) noDosesMsg.style.display = 'none';
    
    const newDose = template.content.cloneNode(true);
    const doseItem = newDose.querySelector('.dose-item');
    
    // Update name attributes with current counter
    doseItem.querySelector('select').name = 'foodDoses[' + doseCounter + '][dose_form_id]';
    doseItem.querySelector('input[type="number"]').name = 'foodDoses[' + doseCounter + '][amount]';
    
    container.appendChild(doseItem);
    doseCounter++;
    updateSubmitButton();
}

function removeDose(button) {
    const doseItem = button.closest('.dose-item');
    doseItem.remove();
    
    const container = document.getElementById('doses-container');
    const noDosesMsg = document.getElementById('no-doses-message');
    
    if (container.children.length === 0 && noDosesMsg) {
        noDosesMsg.style.display = 'block';
    }
    updateSubmitButton();
}

function updateSubmitButton() {
    const submitBtn = document.getElementById('submitBtn');
    const name = document.getElementById('name').value;
    const mainCat = document.getElementById('main_food_category_id').value;
    const foodCat = document.getElementById('food_category_id').value;
    
    const doses = document.querySelectorAll('.dose-item');
    let hasValidDose = false;
    doses.forEach(function(dose) {
        const select = dose.querySelector('select');
        const input = dose.querySelector('input[type="number"]');
        if (select && select.value && input && parseFloat(input.value) > 0) {
            hasValidDose = true;
        }
    });
    
    submitBtn.disabled = !(name && mainCat && foodCat && hasValidDose);
}

// Event listeners
document.getElementById('name').addEventListener('input', updateSubmitButton);
document.getElementById('food_category_id').addEventListener('change', updateSubmitButton);
document.addEventListener('input', function(e) {
    if (e.target.closest('.dose-item')) {
        updateSubmitButton();
    }
});

// Initial load
document.addEventListener('DOMContentLoaded', function() {
    var oldMainCategory = @json(old('main_food_category_id'));
    if (oldMainCategory) {
        document.getElementById('main_food_category_id').value = oldMainCategory;
        document.getElementById('main_food_category_id').dispatchEvent(new Event('change'));
    }
    updateSubmitButton();
});

// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    const doses = document.querySelectorAll('.dose-item');
    let hasValidDose = false;
    
    doses.forEach(function(dose) {
        const select = dose.querySelector('select');
        const input = dose.querySelector('input[type="number"]');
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

#food-nutrition-section input {
    background-color: #ffffff;
}
</style>
@endsection