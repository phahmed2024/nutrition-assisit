@extends('layout.main')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Create Exchange List Item</h1>
            <a href="{{ route('exchangeListItems.index') }}"
                class="bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition duration-200">
                Back to List
            </a>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded" role="alert">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded" role="alert">
                <p>{{ session('success') }}</p>
            </div>
        @endif

        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <form action="{{ route('exchangeListItems.store') }}" method="POST" class="p-6">
                @csrf

                <!-- Basic Information -->
                <div class="mb-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Basic Information</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Name *</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                placeholder="Enter item name" required>
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="ar_name" class="block text-sm font-medium text-gray-700 mb-2">Arabic Name</label>
                            <input type="text" name="ar_name" id="ar_name" value="{{ old('ar_name') }}"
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
                            <label for="main_food_category_id" class="block text-sm font-medium text-gray-700 mb-2">Main
                                Food Category *</label>
                            <select name="main_food_category_id" id="main_food_category_id"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                required>
                                <option value="">Select Main Category</option>
                                @foreach ($mainFoodCategories ?? [] as $mainCategory)
                                    <option value="{{ $mainCategory->id }}"
                                        data-starch="{{ $mainCategory->starch_serv_count ?? 0 }}"
                                        data-veg="{{ $mainCategory->veg_serv_count ?? 0 }}"
                                        data-fruits="{{ $mainCategory->fruits_serv_count ?? 0 }}"
                                        data-legumes="{{ $mainCategory->legumes_serv_count ?? 0 }}"
                                        data-meat="{{ $mainCategory->meat_serv_count ?? 0 }}"
                                        data-milk="{{ $mainCategory->milk_serv_count ?? 0 }}"
                                        data-fat="{{ $mainCategory->fat_serv_count ?? 0 }}"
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
                            <label for="food_category_id" class="block text-sm font-medium text-gray-700 mb-2">Food Category
                                *</label>
                            <select name="food_category_id" id="food_category_id"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                required>
                                <option value="">Select Food Category</option>
                                @if (old('main_food_category_id'))
                                    @foreach ($foodCategories ?? [] as $category)
                                        @if ($category->main_food_category_id == old('main_food_category_id'))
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

                <!-- Serving Counts Section -->
                @php
                    $isOthers = old('main_food_category_id') == 8;
                @endphp
                <div id="serving-counts-section" class="mb-6 {{ $isOthers ? '' : 'hidden' }}">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Serving Counts</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @php
                            $selectedMainCategory = $mainFoodCategories->firstWhere('id', old('main_food_category_id'));
                        @endphp

                        <div>
                            <label for="starch_serv_count" class="block text-sm font-medium text-gray-700 mb-2">Starch
                                Servings</label>
                            <input type="number" name="starch_serv_count" id="starch_serv_count"
                                value="{{ old('starch_serv_count', $selectedMainCategory->starch_serv_count ?? 0) }}"
                                min="0" step=any
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                {{ $isOthers ? '' : 'disabled' }}>
                        </div>

                        <div>
                            <label for="veg_serv_count" class="block text-sm font-medium text-gray-700 mb-2">Vegetable
                                Servings</label>
                            <input type="number" name="veg_serv_count" id="veg_serv_count"
                                value="{{ old('veg_serv_count', $selectedMainCategory->veg_serv_count ?? 0) }}"
                                min="0" step=any
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                {{ $selectedMainCategory && $selectedMainCategory->id != 8 ? '' : 'disabled' }}>
                        </div>

                        <div>
                            <label for="fruits_serv_count" class="block text-sm font-medium text-gray-700 mb-2">Fruits
                                Servings</label>
                            <input type="number" name="fruits_serv_count" id="fruits_serv_count"
                                value="{{ old('fruits_serv_count', $selectedMainCategory->fruits_serv_count ?? 0) }}"
                                min="0" step=any
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                {{ $selectedMainCategory && $selectedMainCategory->id != 8 ? '' : 'disabled' }}>
                        </div>

                        <div>
                            <label for="legumes_serv_count" class="block text-sm font-medium text-gray-700 mb-2">Legumes
                                Servings</label>
                            <input type="number" name="legumes_serv_count" id="legumes_serv_count"
                                value="{{ old('legumes_serv_count', $selectedMainCategory->legumes_serv_count ?? 0) }}"
                                min="0" step=any
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                {{ $selectedMainCategory && $selectedMainCategory->id != 8 ? '' : 'disabled' }}>
                        </div>

                        <div>
                            <label for="meat_serv_count" class="block text-sm font-medium text-gray-700 mb-2">Meat
                                Servings</label>
                            <input type="number" name="meat_serv_count" id="meat_serv_count"
                                value="{{ old('meat_serv_count', $selectedMainCategory->meat_serv_count ?? 0) }}"
                                min="0" step=any
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                {{ $selectedMainCategory && $selectedMainCategory->id != 8 ? '' : 'disabled' }}>
                        </div>

                        <div>
                            <label for="milk_serv_count" class="block text-sm font-medium text-gray-700 mb-2">Milk
                                Servings</label>
                            <input type="number" name="milk_serv_count" id="milk_serv_count"
                                value="{{ old('milk_serv_count', $selectedMainCategory->milk_serv_count ?? 0) }}"
                                min="0" step=any
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                {{ $selectedMainCategory && $selectedMainCategory->id != 8 ? '' : 'disabled' }}>
                        </div>

                        <div>
                            <label for="fat_serv_count" class="block text-sm font-medium text-gray-700 mb-2">Fat
                                Servings</label>
                            <input type="number" name="fat_serv_count" id="fat_serv_count"
                                value="{{ old('fat_serv_count', $selectedMainCategory->fat_serv_count ?? 0) }}"
                                min="0" step=any
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                {{ $selectedMainCategory && $selectedMainCategory->id != 8 ? '' : 'disabled' }}>
                        </div>
                    </div>
                </div>

                <!-- Doses Management -->
                <div class="mb-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Doses Management</h2>
                    <p class="text-sm text-gray-600 mb-4">Add at least one dose for this exchange list item.</p>

                    <div id="doses-container" class="space-y-3">
                        @if (old('exchangeListItemDoses'))
                            @foreach (old('exchangeListItemDoses') as $index => $dose)
                                <div
                                    class="dose-item flex items-center gap-4 bg-gray-50 p-3 rounded-lg border border-gray-200">
                                    <div class="flex-1">
                                        <select name="exchangeListItemDoses[{{ $index }}][dose_form_id]"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                                            <option value="">Select Dose Form</option>
                                            @foreach ($doseForms as $doseForm)
                                                <option value="{{ $doseForm->id }}"
                                                    {{ $dose['dose_form_id'] == $doseForm->id ? 'selected' : '' }}>
                                                    {{ $doseForm->name }} ({{ $doseForm->ar_name }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="flex-1">
                                        <input type="number" name="exchangeListItemDoses[{{ $index }}][amount]"
                                            value="{{ $dose['amount'] }}" step="any" placeholder="Amount"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                            required>
                                    </div>
                                    <button type="button" onclick="removeDose(this)"
                                        class="text-red-600 hover:text-red-800 bg-red-100 hover:bg-red-200 px-3 py-2 rounded-lg transition duration-200">
                                        Remove
                                    </button>
                                </div>
                            @endforeach
                        @else
                            <div id="no-doses-message"
                                class="text-center py-8 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
                                <p class="text-gray-500">No doses added yet. Click "Add Dose" below to get started.</p>
                            </div>
                        @endif
                    </div>

                    <button type="button" onclick="addDose()"
                        class="mt-4 text-blue-600 hover:text-blue-800 bg-blue-100 hover:bg-blue-200 px-4 py-2 rounded-lg transition duration-200">
                        + Add Dose
                    </button>
                </div>

                <!-- Submit Buttons -->
                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                    <a href="{{ route('exchangeListItems.index') }}"
                        class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition duration-200">
                        Cancel
                    </a>
                    <button type="submit" id="submitBtn"
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-md transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                        disabled>
                        Create Item
                    </button>
                </div>
            </form>
        </div>
    </div>

    <template id="dose-template">
        <div class="dose-item flex items-center gap-4 bg-gray-50 p-3 rounded-lg border border-gray-200">
            <div class="flex-1">
                <select name="exchangeListItemDoses[__INDEX__][dose_form_id]"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    <option value="">Select Dose Form</option>
                    @foreach ($doseForms as $doseForm)
                        <option value="{{ $doseForm->id }}">
                            {{ $doseForm->name }} ({{ $doseForm->ar_name }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex-1">
                <input type="number" name="exchangeListItemDoses[__INDEX__][amount]" step="any"
                    placeholder="Amount"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                    required>
            </div>
            <button type="button" onclick="removeDose(this)"
                class="text-red-600 hover:text-red-800 bg-red-100 hover:bg-red-200 px-3 py-2 rounded-lg transition duration-200">
                Remove
            </button>
        </div>
    </template>

    <script>
        let doseCounter = {{ old('exchangeListItemDoses') ? count(old('exchangeListItemDoses')) : 0 }};
        const allFoodCategories = @json($foodCategories ?? []);

        // Show/Hide Serving Counts based on Main Category
        document.getElementById('main_food_category_id').addEventListener('change', function() {
            const servingSection = document.getElementById('serving-counts-section');
            const mainCategoryId = this.value;
            const foodSelect = document.getElementById('food_category_id');

            // If main category is NOT 8 (Others), show serving section
            if (mainCategoryId == '8') {
                // Others → SHOW serving counts, enable inputs
                servingSection.classList.remove('hidden');
                document.querySelectorAll('#serving-counts-section input').forEach(function(input) {
                    input.disabled = false;
                });

                // Force food_category_id = 0 (Others)
                foodSelect.innerHTML = '<option value="0" selected>Others - أخرى</option>';
                foodSelect.value = '0';
            } else if (mainCategoryId) {
                // Regular category → HIDE serving counts, disable & zero inputs
                servingSection.classList.add('hidden');
                document.querySelectorAll('#serving-counts-section input').forEach(function(input) {
                    input.disabled = true;
                    input.value = 0;
                });

                loadFoodCategories(mainCategoryId);
            } else {
                // Nothing selected
                servingSection.classList.add('hidden');
                document.querySelectorAll('#serving-counts-section input').forEach(function(input) {
                    input.disabled = true;
                });
                foodSelect.innerHTML = '<option value="">Select Food Category</option>';
            }

            updateSubmitButton();
        });

        // Load Food Categories with Auto-select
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

        // Dose Management
        function addDose() {
            const container = document.getElementById('doses-container');
            const template = document.getElementById('dose-template');
            const noDosesMsg = document.getElementById('no-doses-message');

            if (noDosesMsg) noDosesMsg.style.display = 'none';

            const newDose = template.content.cloneNode(true);
            const doseItem = newDose.querySelector('.dose-item');

            doseItem.querySelector('select').name = 'exchangeListItemDoses[' + doseCounter + '][dose_form_id]';
            doseItem.querySelector('input[type="number"]').name = 'exchangeListItemDoses[' + doseCounter + '][amount]';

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

        #serving-counts-section input:disabled {
            background-color: #f3f4f6;
            cursor: not-allowed;
        }
    </style>
@endsection
