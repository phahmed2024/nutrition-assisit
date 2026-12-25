@php
$role = [auth()->user()->role];
$layout = $role == 'admin' ? 'layout.main' : 'layout.inner';

@endphp
@extends($layout)


@section('content')
<div class="max-w-6xl mx-auto p-6 bg-white shadow rounded-lg">
    <h2 class="text-xl font-semibold mb-4">Update Serving Preset</h2>

    <form method="POST" action="{{ route('servingPresets.update', ['servingPreset' => '__PRESET_ID__']) }}"
        id="updateForm">
        @csrf
        @method('PUT')
        <!-- hidden field to hold preset id -->
        <input type="hidden" name="serving_preset_id" id="serving_preset_id" value="">
        <!-- Therapeutic Diet -->
        <div class="mb-4">
            <label for="theraputic_diet_id" class="block text-sm font-medium text-gray-700">Therapeutic Diet</label>
            <select id="theraputic_diet_id" name="theraputic_diet_id"
                class=" p-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                <option value="">-- Select Diet --</option>
                @foreach ($theraputicDiets as $diet)
                <option value="{{ $diet->id }}" data-carb="{{ $diet->carb_percentage }}"
                    data-protein="{{ $diet->protein_percentage }}" data-fat="{{ $diet->fat_percentage }}"
                    {{ request('diet_id') == $diet->id ? 'selected' : '' }}>
                    {{ $diet->name }}- {{ $diet->carb_percentage }}% Carb / {{ $diet->protein_percentage }}%
                    Protein /
                    {{ $diet->fat_percentage }}% Fat
                </option>
                @endforeach
            </select>
        </div>

        <input type="hidden" name="total_cal" id="total_cal_value">
        <!-- Total Calories -->
        <div class="mb-4">
            <label for="total_cal" class="block text-sm font-medium text-gray-700">Total Calories</label>
            <select id="total_cal" class=" p-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                <option value="">-- Select Calories --</option>
                @foreach ($theraputicDiets as $diet)
                @foreach ($diet->servingPresets as $preset)
                <option value="{{ $preset->id }}" data-diet="{{ $diet->id }}"
                    data-calories="{{ $preset->total_cal }}"
                    {{ request('preset_id') == $preset->id ? 'selected' : '' }}>
                    {{ $preset->total_cal }}
                </option>
                @endforeach
                @endforeach
            </select>
        </div>
        <a href="{{ route('servingPresets.create') }}"
            class="inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Create New Preset
        </a>

        <!-- Grand Totals -->
        <div class="p-4 border rounded-md bg-green-50 mt-6">
            <h3 class="text-lg font-semibold mb-2">Grand Totals</h3>
            <table class="w-full border-collapse border border-gray-300 text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-2 py-1 text-left">Calories</th>
                        <th class="border px-2 py-1 text-left">Carb (g)</th>
                        <th class="border px-2 py-1 text-left">Protein (g)</th>
                        <th class="border px-2 py-1 text-left">Fat (g)</th>
                        <th class="border px-2 py-1 text-left">Fiber (g)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="border px-2 py-1 text-green-700 font-bold" id="calc_calories">0</td>
                        <td class="border px-2 py-1 text-green-700 font-bold">
                            <span class="text-blue-600" id="calc_carb">0</span>
                            <span class="text-blue-600" id="from_carb"></span>
                        </td>
                        <td class="border px-2 py-1 text-green-700 font-bold">
                            <span class="text-blue-600" id="calc_protein">0</span>
                            <span class="text-blue-600" id="from_protein"></span>
                        </td>
                        <td class="border px-2 py-1 text-green-700 font-bold">
                            <span class="text-blue-600" id="calc_fat">0</span>
                            <span class="text-blue-600" id="from_fat"></span>
                        </td>
                        <td class="border px-2 py-1 text-green-700 font-bold" id="calc_fiber">0</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Per-Category Table -->
        <table class="w-full border-collapse border border-gray-300 text-sm mt-6">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-2 py-1 text-left">Category</th>
                    <th class="border px-2 py-1 text-left">Serving Units</th>
                    <th class="border px-2 py-1 text-left">Carb (g)<br><span
                            class="text-xs font-normal text-gray-500">Per unit</span></th>
                    <th class="border px-2 py-1 text-left">Protein (g)<br><span
                            class="text-xs font-normal text-gray-500">Per unit</span></th>
                    <th class="border px-2 py-1 text-left">Fat (g)<br><span
                            class="text-xs font-normal text-gray-500">Per unit</span></th>
                    <th class="border px-2 py-1 text-left">Fiber (g)<br><span
                            class="text-xs font-normal text-gray-500">Per unit</span></th>
                    <th class="border px-2 py-1 text-left">Calories<br><span
                            class="text-xs font-normal text-gray-500">Per unit</span></th>
                </tr>
            </thead>
            <tbody>
                @php
                $multipliers = [
                'starch' => ['carb' => 15, 'protein' => 3, 'fat' => 0, 'fiber' => 1.75, 'cal' => 80],
                'fruits' => ['carb' => 15, 'protein' => 0, 'fat' => 0, 'fiber' => 1.5, 'cal' => 60],
                'vegetables' => ['carb' => 5, 'protein' => 2, 'fat' => 0, 'fiber' => 1.5, 'cal' => 25],
                'whole_milk' => ['carb' => 12, 'protein' => 8, 'fat' => 8, 'fiber' => 0, 'cal' => 150],
                'low_fat_dairy' => ['carb' => 12, 'protein' => 8, 'fat' => 5, 'fiber' => 0, 'cal' => 120],
                'skimmed_dairy' => ['carb' => 12, 'protein' => 8, 'fat' => 0, 'fiber' => 0, 'cal' => 90],
                'high_fat_meat' => ['carb' => 0, 'protein' => 7, 'fat' => 8, 'fiber' => 0, 'cal' => 100],
                'medium_fat_meat' => ['carb' => 0, 'protein' => 7, 'fat' => 5, 'fiber' => 0, 'cal' => 75],
                'lean_meat' => ['carb' => 0, 'protein' => 7, 'fat' => 2, 'fiber' => 0, 'cal' => 45],
                'sfa' => ['carb' => 0, 'protein' => 0, 'fat' => 5, 'fiber' => 0, 'cal' => 45],
                'mufa' => ['carb' => 0, 'protein' => 0, 'fat' => 5, 'fiber' => 0, 'cal' => 45],
                'pufa' => ['carb' => 0, 'protein' => 0, 'fat' => 5, 'fiber' => 0, 'cal' => 45],
                'legumes' => ['carb' => 15, 'protein' => 7, 'fat' => 1, 'fiber' => 3, 'cal' => 100],
                'other' => ['carb' => 15, 'protein' => 0, 'fat' => 0, 'fiber' => 0, 'cal' => 60],
                ];
                $foodCategories = App\Models\FoodCategory::all();
                @endphp

                @foreach ($foodCategories as $index => $category)
                @php
                $slug = strtolower(str_replace([' ', '-'], '_', $category->name));
                $mult = $multipliers[$slug] ?? [
                'carb' => 0,
                'protein' => 0,
                'fat' => 0,
                'fiber' => 0,
                'cal' => 0,
                ];
                @endphp
                <tr data-slug="{{ $slug }}">
                    <td class="border px-2 py-1 font-semibold">
                        {{ $category->name }} - {{ $category->ar_name }}
                        <input type="hidden" name="categories[{{ $category->id }}][food_category_id]"
                            value="{{ $category->id }}">
                    </td>
                    <td class="border px-2 py-1">
                        <input type="number" min="0" max="20" step="any"
                            name="categories[{{ $category->id }}][serving_units]" value="0"
                            class="serving-input w-20 border-gray-300 rounded-md shadow-sm"
                            data-index="{{ $index }}" data-type="{{ $slug }}"
                            data-category-id="{{ $category->id }}" required>
                    </td>
                    <td class="border px-2 py-1 text-center">
                        <span class="text-gray-500 text-xs block">{{ $mult['carb'] }}</span>
                        <span id="carb-{{ $index }}" class="font-bold text-blue-600">0</span>
                    </td>
                    <td class="border px-2 py-1 text-center">
                        <span class="text-gray-500 text-xs block">{{ $mult['protein'] }}</span>
                        <span id="protein-{{ $index }}" class="font-bold text-blue-600">0</span>
                    </td>
                    <td class="border px-2 py-1 text-center">
                        <span class="text-gray-500 text-xs block">{{ $mult['fat'] }}</span>
                        <span id="fat-{{ $index }}" class="font-bold text-blue-600">0</span>
                    </td>
                    <td class="border px-2 py-1 text-center">
                        <span class="text-gray-500 text-xs block">{{ $mult['fiber'] }}</span>
                        <span id="fiber-{{ $index }}" class="font-bold text-blue-600">0</span>
                    </td>
                    <td class="border px-2 py-1 text-center">
                        <span class="text-gray-500 text-xs block">{{ $mult['cal'] }}</span>
                        <span id="calories-{{ $index }}" class="font-bold text-red-600">0</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Alarm Text -->
        <div id="alarm" class="mt-4 text-red-600 font-bold hidden"></div>


        <!-- Submit -->
        <div class="mt-4">
            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                Update Preset
            </button>
        </div>
    </form>
</div>



<script>
    document.addEventListener('DOMContentLoaded', function() {
        const inputs = document.querySelectorAll('.serving-input');
        const totalCalInput = document.getElementById('total_cal');
        const dietSelect = document.getElementById('theraputic_diet_id');
        const alarmBox = document.getElementById('alarm');
        const form = document.getElementById('updateForm');
        const presetsServingUnits = @json($presetsServingUnits);

        // Function to enable/disable serving inputs
        function setInputsDisabled(disabled) {
            inputs.forEach(input => {
                input.disabled = disabled;
                if (disabled) {
                    input.classList.add('bg-gray-100', 'cursor-not-allowed');
                } else {
                    input.classList.remove('bg-gray-100', 'cursor-not-allowed');
                }
            });
        }

        // Function to reset all inputs to zero
        function resetAllInputs() {
            inputs.forEach(input => {
                input.value = 0;
                const categoryId = input.dataset.categoryId;
                input.name = `details[new_${categoryId}][serving_units]`;
                const hiddenInput = input.closest('tr').querySelector('input[type="hidden"]');
                if (hiddenInput) {
                    hiddenInput.name = `details[new_${categoryId}][food_category_id]`;
                    hiddenInput.value = categoryId;
                }
            });
        }

        // Helper function to get selected preset calories
        function getSelectedPresetCalories() {
            const selectedOption = totalCalSelect.options[totalCalSelect.selectedIndex];
            if (selectedOption && selectedOption.value) {
                // Get the calorie value from the option text
                const calorieText = selectedOption.textContent;
                return parseFloat(calorieText) || 0;
            }
            return 0;
        }
        // Update form inputs based on selected preset
        function updatePresetData(presetId) {
            const presetData = presetsServingUnits[presetId];

            inputs.forEach(input => {
                const categoryId = input.dataset.categoryId;
                const detailData = presetData ? presetData[categoryId] : null;

                if (detailData) {
                    input.value = detailData.serving_units;
                    input.name = `details[${detailData.detail_id}][serving_units]`;
                    const hiddenInput = input.closest('tr').querySelector('input[type="hidden"]');
                    if (hiddenInput) {
                        hiddenInput.name = `details[${detailData.detail_id}][food_category_id]`;
                        hiddenInput.value = categoryId;
                    }
                } else {
                    input.value = 0;
                    input.name = `details[new_${categoryId}][serving_units]`;
                    const hiddenInput = input.closest('tr').querySelector('input[type="hidden"]');
                    if (hiddenInput) {
                        hiddenInput.name = `details[new_${categoryId}][food_category_id]`;
                        hiddenInput.value = categoryId;
                    }
                }
            });
            recalc();
        }

        // multipliers by category slug
        const multipliers = {
            starch: {
                carb: 15,
                protein: 3,
                fat: 0,
                fiber: 1.75,
                calFactor: 80
            },
            fruits: {
                carb: 15,
                protein: 0,
                fat: 0,
                fiber: 1.5,
                calFactor: 60
            },
            vegetables: {
                carb: 5,
                protein: 2,
                fat: 0,
                fiber: 1.5,
                calFactor: 25
            },

            whole_milk: {
                carb: 12,
                protein: 8,
                fat: 8,
                fiber: 0,
                calFactor: 150
            },
            low_fat_dairy: {
                carb: 12,
                protein: 8,
                fat: 5,
                fiber: 0,
                calFactor: 120
            },
            skimmed_dairy: {
                carb: 12,
                protein: 8,
                fat: 0,
                fiber: 0,
                calFactor: 90
            },

            high_fat_meat: {
                carb: 0,
                protein: 7,
                fat: 8,
                fiber: 0,
                calFactor: 100
            },
            medium_fat_meat: {
                carb: 0,
                protein: 7,
                fat: 5,
                fiber: 0,
                calFactor: 75
            },
            lean_meat: {
                carb: 0,
                protein: 7,
                fat: 2,
                fiber: 0,
                calFactor: 45
            },

            sfa: {
                carb: 0,
                protein: 0,
                fat: 5,
                fiber: 0,
                calFactor: 45
            },
            mufa: {
                carb: 0,
                protein: 0,
                fat: 5,
                fiber: 0,
                calFactor: 45
            },
            pufa: {
                carb: 0,
                protein: 0,
                fat: 5,
                fiber: 0,
                calFactor: 45
            },

            legumes: {
                carb: 15,
                protein: 7,
                fat: 1,
                fiber: 3,
                calFactor: 100
            },
            other: {
                carb: 15,
                protein: 0,
                fat: 0,
                fiber: 0,
                calFactor: 60
            }
        };

        // Calculate totals
        function recalc() {
            let totalCalories = 0,
                totalCarb = 0,
                totalProtein = 0,
                totalFat = 0,
                totalFiber = 0;

            inputs.forEach(input => {
                const units = parseFloat(input.value) || 0;
                const idx = input.dataset.index;
                const type = input.dataset.type.toLowerCase().replace(/[\s-]+/g, '_');
                const m = multipliers[type] || {
                    carb: 0,
                    protein: 0,
                    fat: 0,
                    fiber: 0,
                    calFactor: 0
                };

                const carb = units * m.carb;
                const protein = units * m.protein;
                const fat = units * m.fat;
                const fiber = units * m.fiber;
                const calories = units * m.calFactor;

                const carbElement = document.getElementById('carb-' + idx);
                const proteinElement = document.getElementById('protein-' + idx);
                const fatElement = document.getElementById('fat-' + idx);
                const fiberElement = document.getElementById('fiber-' + idx);
                const caloriesElement = document.getElementById('calories-' + idx);

                if (carbElement) carbElement.textContent = carb.toFixed(1);
                if (proteinElement) proteinElement.textContent = protein.toFixed(1);
                if (fatElement) fatElement.textContent = fat.toFixed(1);
                if (fiberElement) fiberElement.textContent = fiber.toFixed(1);
                if (caloriesElement) caloriesElement.textContent = calories.toFixed(0);

                totalCarb += carb;
                totalProtein += protein;
                totalFat += fat;
                totalFiber += fiber;
                totalCalories += calories;
            });
            const selectedOption = totalCalInput.options[totalCalInput.selectedIndex];
            let presetCalories = 0;

            if (selectedOption && selectedOption.value) {
                const calorieText = selectedOption.textContent;
                presetCalories = parseFloat(calorieText) || 0;
            }

            const selectedDiet = dietSelect.options[dietSelect.selectedIndex];
            const carbPct = parseFloat(selectedDiet?.dataset?.carb) || 0;
            const proteinPct = parseFloat(selectedDiet?.dataset?.protein) || 0;
            const fatPct = parseFloat(selectedDiet?.dataset?.fat) || 0;

            const carbGrams = presetCalories > 0 ? ((presetCalories * carbPct / 100) / 4).toFixed(0) : 0;
            const proteinGrams = presetCalories > 0 ? ((presetCalories * proteinPct / 100) / 4).toFixed(0) : 0;
            const fatGrams = presetCalories > 0 ? ((presetCalories * fatPct / 100) / 9).toFixed(0) : 0;

            const calcCaloriesElement = document.getElementById('calc_calories');
            calcCaloriesElement.textContent = totalCalories.toFixed(0);

            // FIX: Force color update based on comparison
            // Remove both classes first
            calcCaloriesElement.classList.remove('text-red-600', 'text-green-700');
            document.getElementById('calc_carb').classList.remove('text-red-600', 'text-green-700');
            document.getElementById('calc_protein').classList.remove('text-red-600', 'text-green-700');
            document.getElementById('calc_fat').classList.remove('text-red-600', 'text-green-700');

            // Add the appropriate class
            if (totalCalories > presetCalories) {
                calcCaloriesElement.classList.add('text-red-600');

            } else {
                calcCaloriesElement.classList.add('text-green-700');

            }

            if (totalCarb > carbGrams) {
                document.getElementById('calc_carb').classList.add('text-red-600');

            } else {
                document.getElementById('calc_carb').classList.add('text-green-700');

            }

            if (totalProtein > proteinGrams) {
                document.getElementById('calc_protein').classList.add('text-red-600');

            } else {
                document.getElementById('calc_protein').classList.add('text-green-700');
            }

            if (totalFat > fatGrams) {
                document.getElementById('calc_fat').classList.add('text-red-600');

            } else {
                document.getElementById('calc_fat').classList.add('text-green-700');

            }

            document.getElementById('calc_carb').textContent = totalCarb.toFixed(0) + " from ";
            document.getElementById('from_carb').textContent = carbGrams;
            document.getElementById('calc_protein').textContent = totalProtein.toFixed(0) + " from ";
            document.getElementById('from_protein').textContent = proteinGrams;
            document.getElementById('calc_fat').textContent = totalFat.toFixed(0) + " from ";
            document.getElementById('from_fat').textContent = fatGrams;
            document.getElementById('calc_fiber').textContent = totalFiber.toFixed(0);

            // Alarm messages
            let alarm = "";
            if (presetCalories > 0 && totalCalories > presetCalories) {
                alarm += "⚠️ Total calories exceed preset.\n";
            }
            if (presetCalories > 0) {
                if ((totalCarb * 4) > (presetCalories * carbPct / 100)) alarm +=
                    "⚠️ Carbs exceed allowed percentage.\n";
                if ((totalProtein * 4) > (presetCalories * proteinPct / 100)) alarm +=
                    "⚠️ Protein exceeds allowed percentage.\n";
                if ((totalFat * 9) > (presetCalories * fatPct / 100)) alarm +=
                    "⚠️ Fat exceeds allowed percentage.\n";
            }

            if (alarm) {
                alarmBox.textContent = alarm;
                alarmBox.classList.remove('hidden');
            } else {
                alarmBox.textContent = "";
                alarmBox.classList.add('hidden');
            }
        }

        // Diet change - filter calorie options
        // Diet change - filter calorie options
        dietSelect.addEventListener('change', function() {
            const dietId = this.value;
            const calSelect = document.getElementById('total_cal');

            // Clear selected preset
            calSelect.value = '';

            // Clear hidden values
            document.getElementById('serving_preset_id').value = '';
            document.getElementById('total_cal_value').value = '';

            let hasPresets = false;

            [...calSelect.options].forEach(opt => {
                // Always keep the placeholder visible
                if (opt.value === '') {
                    opt.hidden = false;
                    return;
                }

                // Show only presets belonging to the selected diet
                if (opt.dataset.diet === dietId) {
                    opt.hidden = false;
                    hasPresets = true;
                } else {
                    opt.hidden = true;
                }
            });

            // Reset serving inputs
            resetAllInputs();

            // Disable inputs if there are no presets
            setInputsDisabled(!hasPresets);

            recalc();
        });

        // Total calories change - update preset data
        totalCalInput.addEventListener('change', function() {
            let presetId = this.value;

            const selectedOption = this.options[this.selectedIndex];

            const calories = selectedOption ?
                selectedOption.dataset.calories || 0 :
                0;

            // Send preset ID
            document.getElementById('serving_preset_id').value = presetId;

            // Send actual calorie value
            document.getElementById('total_cal_value').value = calories;

            if (presetId) {
                form.action = "{{ url('servingPresets') }}/" + presetId;
                updatePresetData(presetId);
            } else {
                inputs.forEach(input => input.value = 0);
                recalc();
            }
        });

        // Input event listeners - ONLY for serving units
        inputs.forEach(inp => inp.addEventListener('input', recalc));

        // Initialize on page load - disable inputs initially if no preset selected
        const initialPresetId = totalCalInput.value;
        if (!initialPresetId) {
            setInputsDisabled(true);
        } else {
            setInputsDisabled(false);
        };

        // Initialize on page load
        if (dietSelect.options.length > 1 && !dietSelect.value) {
            dietSelect.selectedIndex = 1;
            dietSelect.dispatchEvent(new Event('change'));
        }

        // Load preset from URL if exists
        const urlParams = new URLSearchParams(window.location.search);
        const presetId = urlParams.get('preset_id');
        if (presetId && totalCalInput.querySelector(`option[value="${presetId}"]`)) {
            totalCalInput.value = presetId;
            totalCalInput.dispatchEvent(new Event('change'));
        }

        // Submit validation
        form.addEventListener('submit', function(e) {

            const calcCalories = parseFloat(document.getElementById('calc_calories').textContent) || 0;

            const selectedOption = totalCalInput.options[totalCalInput.selectedIndex];
            let presetCalories = 0;

            if (selectedOption && selectedOption.value) {
                const calorieText = selectedOption.textContent;
                presetCalories = parseFloat(calorieText) || 0;
            }

            if (calcCalories > presetCalories) {
                e.preventDefault();
                alarmBox.textContent =
                    "⚠️ Cannot save: total calculated calories exceed preset calories.";
                alarmBox.classList.remove('hidden');
                alarmBox.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });

        // Initial calculation
        recalc();
    });
    document.querySelectorAll('tr[data-slug]').forEach(row => {
    console.log('Category slug:', row.dataset.slug);
});
</script>
@endsection