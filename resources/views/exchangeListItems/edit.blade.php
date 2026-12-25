
@extends('layout.main')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Edit Exchange List Item</h1>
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

        @php
            // Resolve the effective main category id (Others = 8 when food_category_id is 0)
            $effectiveFoodCategoryId = old('food_category_id', $item->food_category_id);
            if ($effectiveFoodCategoryId == 0) {
                $mainCategoryId = 8;
            } else {
                $mainCategoryId = old('main_food_category_id', $item->foodCategory->main_food_category_id ?? null);
            }
            $isOthers = $mainCategoryId == 8;
            $selectedMainCategory = $mainFoodCategories->firstWhere('id', $mainCategoryId);
        @endphp

        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <form action="{{ route('exchangeListItems.update', $item->id) }}" method="POST" class="p-6">
                @csrf
                @method('PUT')

                <!-- Basic Information -->
                <div class="mb-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Basic Information</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block font-medium text-gray-700 mb-2">Name *</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $item->name) }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                placeholder="Enter item name" required>
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="ar_name" class="block text-sm font-medium text-gray-700 mb-2">Arabic Name</label>
                            <input type="text" name="ar_name" id="ar_name" value="{{ old('ar_name', $item->ar_name) }}"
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
                                        {{ $mainCategoryId == $mainCategory->id ? 'selected' : '' }}>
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
                                @if ($effectiveFoodCategoryId == 0)
                                    <option value="0" selected>Others - أخرى</option>
                                @elseif($mainCategoryId)
                                    @foreach ($foodCategories ?? [] as $category)
                                        @if ($category->main_food_category_id == $mainCategoryId)
                                            <option value="{{ $category->id }}"
                                                {{ $effectiveFoodCategoryId == $category->id ? 'selected' : '' }}>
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

                <!-- Serving Counts Section (hidden only when main category = 8 / Others) -->
                <div id="serving-counts-section" class="mb-6 {{ $isOthers ? '' : 'hidden' }}">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Serving Counts</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach ([
            'starch_serv_count' => 'Starch Servings',
            'veg_serv_count' => 'Vegetable Servings',
            'fruits_serv_count' => 'Fruits Servings',
            'legumes_serv_count' => 'Legumes Servings',
            'meat_serv_count' => 'Meat Servings',
            'milk_serv_count' => 'Milk Servings',
            'fat_serv_count' => 'Fat Servings',
        ] as $field => $label)
                            <div>
                                <label for="{{ $field }}"
                                    class="block text-sm font-medium text-gray-700 mb-2">{{ $label }}</label>
                                <input type="number" name="{{ $field }}" id="{{ $field }}"
                                    value="{{ old($field, $item->{$field} ?? 0) }}" min="0" max="99.9"
                                    step=any
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                    {{ $isOthers ? '' : 'disabled' }}>
                                @error($field)
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Doses Management -->
                <div class="mb-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Doses Management</h2>
                    <p class="text-sm text-gray-600 mb-4">Add at least one dose for this exchange list item.</p>

                    <div id="doses-container" class="space-y-3">
                        @php
                            $doseIndex = 0;
                            $hasDoses = false;
                            // Build the source list: old input takes precedence
                            $doseSource = old('exchangeListItemDoses');
                            if ($doseSource === null) {
                                $doseSource = $item->exchangeListItemDoses
                                    ->map(function ($d) {
                                        return [
                                            'id' => $d->id,
                                            'dose_form_id' => $d->dose_form_id,
                                            'amount' => $d->amount,
                                        ];
                                    })
                                    ->toArray();
                            }
                        @endphp

                        @foreach ($doseSource as $index => $dose)
                            @php
                                // Skip rows the user already marked for deletion (old input)
                                if (!empty($dose['_delete'])) {
                                    $doseIndex = max($doseIndex, (int) $index + 1);
                                    continue;
                                }
                                $hasDoses = true;
                                $rowIndex = $index; // preserve the index so _delete keys match
                            @endphp
                            <div class="dose-item flex items-center gap-4 bg-gray-50 p-3 rounded-lg border border-gray-200">
                                @if (!empty($dose['id']))
                                    <input type="hidden" name="exchangeListItemDoses[{{ $rowIndex }}][id]"
                                        value="{{ $dose['id'] }}">
                                @endif
                                <div class="flex-1">
                                    <select name="exchangeListItemDoses[{{ $rowIndex }}][dose_form_id]"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                                        <option value="">Select Dose Form</option>
                                        @foreach ($doseForms as $doseForm)
                                            <option value="{{ $doseForm->id }}"
                                                {{ ($dose['dose_form_id'] ?? null) == $doseForm->id ? 'selected' : '' }}>
                                                {{ $doseForm->name }} ({{ $doseForm->ar_name }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="flex-1">
                                    <input type="number" name="exchangeListItemDoses[{{ $rowIndex }}][amount]"
                                        value="{{ $dose['amount'] ?? '' }}" step="0.01" min="0.01"
                                        placeholder="Amount (e.g. 0.5, 1, 1.5)"
                                        class="dose-amount-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                        required>
                                </div>
                                <div class="flex-1">
                                    <span class="text-sm font-medium text-gray-700">Fraction:</span>
                                    <span class="dose-fraction-display text-sm text-blue-600 font-semibold ml-2">
                                        {{ \App\Helpers\NumberHelper::decimalToFraction($dose['amount'] ?? 0) }}
                                    </span>
                                </div>
                                <button type="button" onclick="removeDose(this)"
                                    class="text-red-600 hover:text-red-800 bg-red-100 hover:bg-red-200 px-3 py-2 rounded-lg transition duration-200">
                                    Remove
                                </button>
                            </div>
                            @php $doseIndex = max($doseIndex, $rowIndex + 1); @endphp
                        @endforeach

                        <div id="no-doses-message"
                            class="text-center py-8 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300"
                            style="{{ $hasDoses ? 'display:none' : '' }}">
                            <p class="text-gray-500">No doses added yet. Click "Add Dose" below to get started.</p>
                        </div>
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
                        Update Item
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
                        <option value="{{ $doseForm->id }}">{{ $doseForm->name }} ({{ $doseForm->ar_name }})</option>
                    @endforeach
                </select>
            </div>
            <div class="flex-1">
                <input type="number" name="exchangeListItemDoses[__INDEX__][amount]" step="0.01" min="0.01"
                    placeholder="Amount (e.g. 0.5, 1, 1.5)"
                    class="dose-amount-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                    required>
            </div>
            <div class="flex-1">
                <span class="text-sm font-medium text-gray-700">Fraction:</span>
                <span class="dose-fraction-display text-sm text-blue-600 font-semibold ml-2">0</span>
            </div>
            <button type="button" onclick="removeDose(this)"
                class="text-red-600 hover:text-red-800 bg-red-100 hover:bg-red-200 px-3 py-2 rounded-lg transition duration-200">
                Remove
            </button>
        </div>
    </template>

    <script>
        function decimalToFraction(decimal) {
            if (decimal === 0 || decimal === '0') return '0';
            if (Number.isInteger(decimal)) return decimal.toString();
            var precision = 1000;
            var numerator = Math.round(decimal * precision);
            var denominator = precision;
            var gcd = function(a, b) {
                a = Math.abs(a);
                b = Math.abs(b);
                while (b !== 0) {
                    var t = b;
                    b = a % b;
                    a = t;
                }
                return a;
            };
            var divisor = gcd(Math.abs(numerator), denominator);
            numerator /= divisor;
            denominator /= divisor;
            if (denominator === 1) return numerator.toString();
            if (numerator > denominator) {
                var whole = Math.floor(numerator / denominator);
                var remainder = numerator % denominator;
                if (remainder === 0) return whole.toString();
                return whole + ' ' + remainder + '/' + denominator;
            }
            return numerator + '/' + denominator;
        }

        var doseCounter = {{ $doseIndex ?? 0 }};
        var allFoodCategories = @json($foodCategories ?? []);
        var itemFoodCategoryId = @json($effectiveFoodCategoryId);
        var itemMainCategoryId = @json($mainCategoryId);

        function updateFractionDisplay(input) {
            var doseItem = input.closest('.dose-item');
            var fractionDisplay = doseItem.querySelector('.dose-fraction-display');
            var value = parseFloat(input.value);
            fractionDisplay.textContent = (!isNaN(value) && value > 0) ? decimalToFraction(value) : '0';
        }

        // Load food categories for a main category, optionally pre-selecting one
        function loadFoodCategories(mainCategoryId, selectedFoodCategoryId) {
            var foodSelect = document.getElementById('food_category_id');
            foodSelect.innerHTML = '<option value="">Select Food Category</option>';

            if (!mainCategoryId) return;

            if (mainCategoryId == '8') {
                foodSelect.innerHTML = '<option value="0" selected>Others - أخرى</option>';
                foodSelect.value = '0';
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

            // Prefer explicit selection if it exists in the new list
            var target = selectedFoodCategoryId;
            if (target && filtered.some(function(c) {
                    return c.id == target;
                })) {
                foodSelect.value = target;
            } else if (filtered.length === 1) {
                foodSelect.value = filtered[0].id;
            }
        }

        // Main category change: mirror create blade behaviour
        document.getElementById('main_food_category_id').addEventListener('change', function() {
            var servingSection = document.getElementById('serving-counts-section');
            var mainCategoryId = this.value;
            var foodSelect = document.getElementById('food_category_id');

            if (mainCategoryId == '8') {
                // Others → SHOW serving counts, keep inputs enabled
                servingSection.classList.remove('hidden');
                document.querySelectorAll('#serving-counts-section input').forEach(function(input) {
                    input.disabled = false;
                });
                // Force food category to Others
                foodSelect.innerHTML = '<option value="0" selected>Others - أخرى</option>';
                foodSelect.value = '0';
            } else if (mainCategoryId) {
                // Regular category → HIDE serving counts, disable & zero the inputs
                servingSection.classList.add('hidden');
                document.querySelectorAll('#serving-counts-section input').forEach(function(input) {
                    input.disabled = true;
                    input.value = 0;
                });
                loadFoodCategories(mainCategoryId, foodSelect.value);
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

        // Dose management
        function addDose() {
            var container = document.getElementById('doses-container');
            var template = document.getElementById('dose-template');
            var noDosesMsg = document.getElementById('no-doses-message');
            if (noDosesMsg) noDosesMsg.style.display = 'none';

            var newDose = template.content.cloneNode(true);
            var doseItem = newDose.querySelector('.dose-item');
            doseItem.querySelector('select').name = 'exchangeListItemDoses[' + doseCounter + '][dose_form_id]';
            var amountInput = doseItem.querySelector('input[type="number"]');
            amountInput.name = 'exchangeListItemDoses[' + doseCounter + '][amount]';
            amountInput.addEventListener('input', function() {
                updateFractionDisplay(this);
            });

            container.insertBefore(doseItem, noDosesMsg);
            doseCounter++;
            updateSubmitButton();
        }

        function removeDose(button) {
            var doseItem = button.closest('.dose-item');
            var hiddenId = doseItem.querySelector('input[name$="[id]"]');

            if (hiddenId) {
                // Existing DB row: mark for deletion, hide inputs so they don't submit stale data
                var idxMatch = hiddenId.name.match(/\[(\d+)\]\[id\]/);
                var idx = idxMatch ? idxMatch[1] : null;

                var deleteInput = document.createElement('input');
                deleteInput.type = 'hidden';
                deleteInput.name = 'exchangeListItemDoses[' + idx + '][_delete]';
                deleteInput.value = '1';

                // Disable the row's inputs so they don't submit
                doseItem.querySelectorAll('select, input').forEach(function(el) {
                    if (el !== hiddenId) el.disabled = true;
                });
                doseItem.appendChild(deleteInput);
                doseItem.style.display = 'none';
            } else {
                doseItem.remove();
            }

            var container = document.getElementById('doses-container');
            var visible = container.querySelectorAll('.dose-item:not([style*="display: none"])');
            var noDosesMsg = document.getElementById('no-doses-message');
            if (visible.length === 0 && noDosesMsg) noDosesMsg.style.display = 'block';

            updateSubmitButton();
        }

        function updateSubmitButton() {
            var submitBtn = document.getElementById('submitBtn');
            var name = document.getElementById('name').value.trim();
            var mainCat = document.getElementById('main_food_category_id').value;
            var foodCat = document.getElementById('food_category_id').value;

            var doses = document.querySelectorAll('.dose-item:not([style*="display: none"])');
            var hasValidDose = false;
            doses.forEach(function(dose) {
                var select = dose.querySelector('select');
                var input = dose.querySelector('.dose-amount-input');
                if (select && select.value && input && parseFloat(input.value) > 0) hasValidDose = true;
            });

            submitBtn.disabled = !(name && mainCat && foodCat !== '' && hasValidDose);
        }

        // Wire up existing events
        document.getElementById('name').addEventListener('input', updateSubmitButton);
        document.getElementById('food_category_id').addEventListener('change', updateSubmitButton);
        document.addEventListener('input', function(e) {
            if (e.target.closest('.dose-item')) updateSubmitButton();
        });

        // Initialise on load
        document.addEventListener('DOMContentLoaded', function() {
            var mainCategorySelect = document.getElementById('main_food_category_id');
            var foodSelect = document.getElementById('food_category_id');

            // Restore selects from server-rendered state
            if (itemMainCategoryId) {
                mainCategorySelect.value = itemMainCategoryId;
            }
            loadFoodCategories(itemMainCategoryId, itemFoodCategoryId);
            // Preserve the previously chosen food category
            if (itemFoodCategoryId != null) {
                // If value 0 (Others), the option already exists; else loadFoodCategories handled it
                if (itemFoodCategoryId == 0) foodSelect.value = '0';
            }

            // Hide/shown serving section must match current main category
            var servingSection = document.getElementById('serving-counts-section');
            if (itemMainCategoryId == 8) {
                servingSection.classList.remove('hidden');
                document.querySelectorAll('#serving-counts-section input').forEach(function(i) {
                    i.disabled = false;
                });
            } else if (itemMainCategoryId) {
                servingSection.classList.add('hidden');
                document.querySelectorAll('#serving-counts-section input').forEach(function(i) {
                    i.disabled = true;
                });
            }

            document.querySelectorAll('.dose-amount-input').forEach(function(input) {
                input.addEventListener('input', function() {
                    updateFractionDisplay(this);
                });
                updateFractionDisplay(input);
            });

            updateSubmitButton();
        });

        // Submit-time validation
        document.querySelector('form').addEventListener('submit', function(e) {
            var doses = document.querySelectorAll('.dose-item:not([style*="display: none"])');
            var hasValidDose = false;
            doses.forEach(function(dose) {
                var select = dose.querySelector('select');
                var input = dose.querySelector('.dose-amount-input');
                if (select && select.value && input && parseFloat(input.value) > 0) hasValidDose = true;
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

        .dose-fraction-display {
            font-family: monospace;
            font-size: 14px;
        }
    </style>
@endsection
