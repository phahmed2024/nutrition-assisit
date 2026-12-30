@php
    $role = [auth()->user()->role];
    $layout = $role == 'admin' ? 'layout.main' : 'layout.inner';
@endphp

@extends($layout)

@section('content')
    <div class="max-w-7xl mx-auto p-6 bg-white shadow rounded-lg">
        <h2 class="text-xl font-semibold mb-4">Create Diet Plan - Step 1</h2>

        <form method="POST" action="{{ route('dietPlans.storeTherapeuticDiet') }}" id="step1Form">
            @csrf
            <input type="hidden" name="visit_id" value="{{ $visit->id }}">

            <!-- Therapeutic Diet -->
            <div class="mb-4">
                <label for="theraputic_diet_id" class="block text-sm font-medium text-gray-700">Therapeutic Diet</label>
                <select id="theraputic_diet_id" name="theraputic_diet_id"
                    class="mt-1 px-2 block w-full border-gray-300 rounded-md shadow-sm" required>
                    <option value="">-- Select Diet --</option>
                    @foreach ($theraputicDiets as $diet)
                        <option value="{{ $diet->id }}" data-carb="{{ $diet->carb_percentage }}"
                            data-protein="{{ $diet->protein_percentage }}" data-fat="{{ $diet->fat_percentage }}">
                            {{ $diet->name }} - {{ $diet->carb_percentage }}% Carb / {{ $diet->protein_percentage }}%
                            Protein / {{ $diet->fat_percentage }}% Fat
                        </option>
                    @endforeach
                </select>
            </div>
            <!-- Target Display -->
            <div class="p-2 bg-blue-50 rounded mb-4">
                <div class="grid grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs text-gray-600">Target Calories</label>
                        <div class="text-xl font-bold text-blue-700">{{ $visit->target_calories ?? '0' }} kcal</div>
                        <input type="hidden" name="target_calories" id="target_calories_input"
                            value="{{ $visit->target_calories ?? 0 }}">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-600">Target Carb</label>
                        <div class="text-xl font-bold text-green-700" id="target_carb_display">0 g</div>
                        <input type="hidden" name="target_carb" id="target_carb_input" value="0">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-600">Target Protein</label>
                        <div class="text-xl font-bold text-green-700" id="target_protein_display">0 g</div>
                        <input type="hidden" name="target_protein" id="target_protein_input" value="0">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-600">Target Fat</label>
                        <div class="text-xl font-bold text-green-700" id="target_fat_display">0 g</div>
                        <input type="hidden" name="target_fat" id="target_fat_input" value="0">
                    </div>
                </div>
            </div>

            <div id="servingUnits"
                class="{{ $dietPlanType == 'macro_nutrients' ? 'hidden' : '' }} p-4 border rounded-md bg-gray-50">
                <!-- Total Calories -->
                <div class="mb-4">
                    <label for="serving_preset_id" class="block text-sm font-medium text-gray-700">Total Calories
                        (Preset)</label>
                    <select id="serving_preset_id" name="serving_preset_id"
                        class="mt-1 px-2 block w-full border-gray-300 rounded-md shadow-sm" disabled>
                        <option value="">-- Select Diet First --</option>
                        @foreach ($theraputicDiets as $diet)
                            @foreach ($diet->servingPresets as $preset)
                                <option value="{{ $preset->id }}" data-diet="{{ $diet->id }}"
                                    data-cal="{{ $preset->total_cal }}" class="preset-option" style="display: none;">
                                    {{ $preset->total_cal }} kcal
                                </option>
                            @endforeach
                        @endforeach
                    </select>
                </div>

                <!-- Grand Totals -->
                <div class="p-2 border rounded-md bg-green-50 mt-6">
                    {{-- <h3 class="text-lg font-semibold mb-2">Grand Totals from Preset</h3> --}}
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
                                <td class="border px-2 py-1 font-bold" id="calc_calories">0</td>
                                <td class="border px-2 py-1 font-bold">
                                    <span id="calc_carb">0</span> / <span id="target_carb">0</span>
                                    <input type="hidden" name="total_cal" id="total_cal_input" value="0">
                                </td>
                                <td class="border px-2 py-1 font-bold">
                                    <span id="calc_protein">0</span> / <span id="target_protein">0</span>
                                </td>
                                <td class="border px-2 py-1 font-bold">
                                    <span id="calc_fat">0</span> / <span id="target_fat">0</span>
                                </td>
                                <td class="border px-2 py-1 font-bold" name="calc_fiber" id="calc_fiber">0</td>
                                <input type="hidden" name="calc_fiber" id="calc_fiber_input" value="0">
                            </tr>
                        </tbody>
                    </table>
                </div>


                <!-- Serving Units Table -->
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-300 text-sm">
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
                                    'starch' => [
                                        'carb' => 15,
                                        'protein' => 3,
                                        'fat' => 0,
                                        'fiber' => 1.75,
                                        'cal' => 80,
                                    ],
                                    'fruits' => [
                                        'carb' => 15,
                                        'protein' => 0,
                                        'fat' => 0,
                                        'fiber' => 2,
                                        'cal' => 60,
                                    ],
                                    'vegetables' => [
                                        'carb' => 5,
                                        'protein' => 2,
                                        'fat' => 0,
                                        'fiber' => 2,
                                        'cal' => 25,
                                    ],
                                    'whole_milk' => [
                                        'carb' => 12,
                                        'protein' => 8,
                                        'fat' => 8,
                                        'fiber' => 0,
                                        'cal' => 150,
                                    ],
                                    'low_fat_dairy' => [
                                        'carb' => 12,
                                        'protein' => 8,
                                        'fat' => 5,
                                        'fiber' => 0,
                                        'cal' => 120,
                                    ],
                                    'skimmed_dairy' => [
                                        'carb' => 12,
                                        'protein' => 8,
                                        'fat' => 0,
                                        'fiber' => 0,
                                        'cal' => 90,
                                    ],
                                    'high_fat_meat' => [
                                        'carb' => 0,
                                        'protein' => 7,
                                        'fat' => 5,
                                        'fiber' => 0,
                                        'cal' => 100,
                                    ],
                                    'medium_fat_meat' => [
                                        'carb' => 0,
                                        'protein' => 7,
                                        'fat' => 3,
                                        'fiber' => 0,
                                        'cal' => 75,
                                    ],
                                    'lean_meat' => [
                                        'carb' => 0,
                                        'protein' => 7,
                                        'fat' => 2,
                                        'fiber' => 0,
                                        'cal' => 45,
                                    ],
                                    'sfa' => ['carb' => 0, 'protein' => 0, 'fat' => 5, 'fiber' => 0, 'cal' => 45],
                                    'mufa' => ['carb' => 0, 'protein' => 0, 'fat' => 5, 'fiber' => 0, 'cal' => 45],
                                    'pufa' => ['carb' => 5, 'protein' => 0, 'fat' => 5, 'fiber' => 0, 'cal' => 45],
                                    'legumes' => [
                                        'carb' => 15,
                                        'protein' => 9,
                                        'fat' => 1,
                                        'fiber' => 8,
                                        'cal' => 100,
                                    ],
                                    'other' => [
                                        'carb' => 15,
                                        'protein' => 0,
                                        'fat' => 0,
                                        'fiber' => 0,
                                        'cal' => 60,
                                    ],
                                ];
                            @endphp
                            @php
                                $displayCategories = $foodCategories;

                                if ($dietPlanType == 'exchange_list_items') {
                                    $displayCategories = $foodCategories->filter(function ($category) {
                                        return strtoupper(trim($category->name)) === 'OTHER' &&
                                            strtoupper(trim($category->MainFoodCategory->name ?? '')) === 'OTHERS';
                                    });
                                }
                            @endphp

                            @foreach ($displayCategories as $index => $category)
                                {{-- @foreach ($foodCategories as $index => $category) --}}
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
                                <tr>
                                    <td class="border px-2 py-1 font-semibold">
                                        {{ $category->name }} - {{ $category->ar_name }}
                                        <input type="hidden" name="categories[{{ $category->id }}][food_category_id]"
                                            value="{{ $category->id }}">
                                        <input type="hidden" class="category-slug" value="{{ $slug }}">
                                        <input type="hidden" class="mult-carb" value="{{ $mult['carb'] }}">
                                        <input type="hidden" class="mult-protein" value="{{ $mult['protein'] }}">
                                        <input type="hidden" class="mult-fat" value="{{ $mult['fat'] }}">
                                        <input type="hidden" class="mult-fiber" value="{{ $mult['fiber'] }}">
                                        <input type="hidden" class="mult-cal" value="{{ $mult['cal'] }}">
                                    </td>
                                    <td class="border px-2 py-1">
                                        <input type="number" min="0" max="20" step="any"
                                            value="0" name="categories[{{ $category->id }}][serving_units]"
                                            class="serving-input w-20 border-gray-300 rounded-md shadow-sm"
                                            data-index="{{ $index }}" data-category-id="{{ $category->id }}"
                                            disabled>
                                    </td>
                                    <td class="border px-2 py-1 text-center">
                                        <span class="text-gray-500 text-xs">{{ $mult['carb'] }}</span>
                                        <span id="carb-{{ $index }}"
                                            class="block font-bold text-blue-600">0</span>
                                    </td>
                                    <td class="border px-2 py-1 text-center">
                                        <span class="text-gray-500 text-xs">{{ $mult['protein'] }}</span>
                                        <span id="protein-{{ $index }}"
                                            class="block font-bold text-blue-600">0</span>
                                    </td>
                                    <td class="border px-2 py-1 text-center">
                                        <span class="text-gray-500 text-xs">{{ $mult['fat'] }}</span>
                                        <span id="fat-{{ $index }}" class="block font-bold text-blue-600">0</span>
                                    </td>
                                    <td class="border px-2 py-1 text-center">
                                        <span class="text-gray-500 text-xs">{{ $mult['fiber'] }}</span>
                                        <span id="fiber-{{ $index }}"
                                            class="block font-bold text-blue-600">0</span>
                                    </td>
                                    <td class="border px-2 py-1 text-center">
                                        <span class="text-gray-500 text-xs">{{ $mult['cal'] }}</span>
                                        <span id="calories-{{ $index }}"
                                            class="block font-bold text-red-600">0</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div id="preset_alarm" class="mt-4 text-red-600 font-bold hidden"></div>
            </div>
            <div class="mt-4 flex justify-between">
                <a href="{{ route('visits.show', $visit->id) }}"
                    class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                    Cancel
                </a>
                <button type="submit" id="submitBtn" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
                    disabled>
                    Next: Add Foods →
                </button>
            </div>
        </form>
    </div>


    <script>
        // Preset details data from PHP (no AJAX!)
        const presetDetailsData = @json($presetDetailsArray);
        const visitTargetCal = `{{ $visit->target_calories ?? 0 }}`;
        var dietPlanType = '{{ $dietPlanType }}';
        let recalcTimeout = null;
        let isRecalculating = false;

        // Debounced version of recalcPreset
        function debouncedRecalc() {
            if (recalcTimeout) {
                clearTimeout(recalcTimeout);
            }
            recalcTimeout = setTimeout(function() {
                recalcPreset();
                recalcTimeout = null;
            }, 50);
        }

        // Diet selection change
        document.getElementById('theraputic_diet_id').addEventListener('change', function() {
            const dietId = this.value;
            const presetSelect = document.getElementById('serving_preset_id');
            const presetOptions = document.querySelectorAll('.preset-option');
            const selectedDiet = this.options[this.selectedIndex];

            if (dietId) {
                // Show/hide preset options based on selected diet
                presetOptions.forEach(opt => {
                    if (opt.dataset.diet == dietId) {
                        opt.style.display = 'block';
                    } else {
                        opt.style.display = 'none';
                    }
                });
                presetSelect.disabled = false;
                presetSelect.value = '';

                // Update target display based on visit target calories and selected diet percentages
                if (visitTargetCal > 0) {
                    const carbPct = parseFloat(selectedDiet.dataset.carb);
                    const proteinPct = parseFloat(selectedDiet.dataset.protein);
                    const fatPct = parseFloat(selectedDiet.dataset.fat);

                    const targetCarbValue = ((visitTargetCal * carbPct / 100) / 4).toFixed(0);
                    const targetProteinValue = ((visitTargetCal * proteinPct / 100) / 4).toFixed(0);
                    const targetFatValue = ((visitTargetCal * fatPct / 100) / 9).toFixed(0);

                    const targetCarbDisplay = document.getElementById('target_carb_display');
                    const targetProteinDisplay = document.getElementById('target_protein_display');
                    const targetFatDisplay = document.getElementById('target_fat_display');
                    const targetCarb = document.getElementById('target_carb');
                    const targetProtein = document.getElementById('target_protein');
                    const targetFat = document.getElementById('target_fat');
                    const targetCarbInput = document.getElementById('target_carb_input');
                    const targetProteinInput = document.getElementById('target_protein_input');
                    const targetFatInput = document.getElementById('target_fat_input');

                    if (targetCarbDisplay) targetCarbDisplay.textContent = targetCarbValue + ' g';
                    if (targetProteinDisplay) targetProteinDisplay.textContent = targetProteinValue + ' g';
                    if (targetFatDisplay) targetFatDisplay.textContent = targetFatValue + ' g';
                    if (targetCarb) targetCarb.textContent = targetCarbValue;
                    if (targetProtein) targetProtein.textContent = targetProteinValue;
                    if (targetFat) targetFat.textContent = targetFatValue;
                    if (targetCarbInput) targetCarbInput.value = targetCarbValue;
                    if (targetProteinInput) targetProteinInput.value = targetProteinValue;
                    if (targetFatInput) targetFatInput.value = targetFatValue;
                }

                // Reset serving inputs only if visible
                const servingUnits = document.getElementById('servingUnits');
                if (!servingUnits.classList.contains('hidden')) {
                    document.querySelectorAll('.serving-input').forEach(input => {
                        input.value = 0;
                        input.disabled = false;
                    });
                }
            } else {
                presetSelect.disabled = true;
                presetSelect.value = '';
            }

            debouncedRecalc();
        });

        // Calorie selection change - load preset details from PHP data
        document.getElementById('serving_preset_id').addEventListener('change', function() {
            const presetId = this.value;
            const selectedPreset = this.options[this.selectedIndex];
            const dietSelect = document.getElementById('theraputic_diet_id');
            const selectedDiet = dietSelect.options[dietSelect.selectedIndex];

            if (presetId && presetDetailsData[presetId]) {
                // Display preset info
                const presetCal = parseFloat(selectedPreset.dataset.cal);
                const calcCalories = document.getElementById('calc_calories');
                if (calcCalories) calcCalories.textContent = presetCal + ' kcal';

                if (selectedDiet && selectedDiet.value && visitTargetCal > 0) {
                    const carbPct = parseFloat(selectedDiet.dataset.carb);
                    const proteinPct = parseFloat(selectedDiet.dataset.protein);
                    const fatPct = parseFloat(selectedDiet.dataset.fat);

                    const presetCarbValue = ((presetCal * carbPct / 100) / 4).toFixed(0);
                    const presetProteinValue = ((presetCal * proteinPct / 100) / 4).toFixed(0);
                    const presetFatValue = ((presetCal * fatPct / 100) / 9).toFixed(0);

                    const targetCarb = document.getElementById('target_carb');
                    const targetProtein = document.getElementById('target_protein');
                    const targetFat = document.getElementById('target_fat');

                    if (targetCarb) targetCarb.textContent = presetCarbValue + ' g';
                    if (targetProtein) targetProtein.textContent = presetProteinValue + ' g';
                    if (targetFat) targetFat.textContent = presetFatValue + ' g';
                }

                // Enable all inputs first
                document.querySelectorAll('.serving-input').forEach(input => {
                    input.disabled = false;
                });

                // Set serving units from the preset data
                document.querySelectorAll('.serving-input').forEach(input => {
                    const categoryId = input.dataset.categoryId;
                    if (presetDetailsData[presetId] && presetDetailsData[presetId][categoryId]) {
                        input.value = presetDetailsData[presetId][categoryId];
                    } else {
                        input.value = 0;
                    }
                });

                debouncedRecalc();
            } else if (presetId) {
                const calcCalories = document.getElementById('calc_calories');
                if (calcCalories) calcCalories.textContent = selectedPreset.dataset.cal + ' kcal';

                // No preset details found, set all to 0
                document.querySelectorAll('.serving-input').forEach(input => {
                    input.value = 0;
                    input.disabled = false;
                });
                debouncedRecalc();
            }
        });

        function recalcPreset() {
            // Prevent recursive calls
            if (isRecalculating) {
                return;
            }
            isRecalculating = true;

            try {
                const submitBtn = document.getElementById('submitBtn');
                const alarm = document.getElementById('preset_alarm');

                if (!submitBtn) {
                    isRecalculating = false;
                    return;
                }

                // Handle macro_nutrients case FIRST
                if (dietPlanType === 'macro_nutrients') {
                    const dietSelect = document.getElementById('theraputic_diet_id');

                    // For macro_nutrients, we just need a diet selected
                    if (dietSelect && dietSelect.value) {
                        submitBtn.disabled = false;
                        if (alarm) {
                            alarm.classList.add('hidden');
                        }
                    } else {
                        submitBtn.disabled = true;
                        if (alarm) {
                            alarm.classList.remove('hidden');
                            alarm.innerHTML = '⚠️ Please select a therapeutic diet first.';
                        }
                    }
                    isRecalculating = false;
                    return; // Exit early for macro_nutrients
                }

                // For exchange_list_items, do full validation
                let totalCalories = 0,
                    totalCarb = 0,
                    totalProtein = 0,
                    totalFat = 0,
                    totalFiber = 0;

                document.querySelectorAll('.serving-input').forEach(input => {
                    const units = parseFloat(input.value) || 0;
                    const idx = input.dataset.index;
                    const row = input.closest('tr');

                    if (!row) return;

                    const carbPerUnit = parseFloat(row.querySelector('.mult-carb')?.value) || 0;
                    const proteinPerUnit = parseFloat(row.querySelector('.mult-protein')?.value) || 0;
                    const fatPerUnit = parseFloat(row.querySelector('.mult-fat')?.value) || 0;
                    const fiberPerUnit = parseFloat(row.querySelector('.mult-fiber')?.value) || 0;
                    const calPerUnit = parseFloat(row.querySelector('.mult-cal')?.value) || 0;

                    const carb = units * carbPerUnit;
                    const protein = units * proteinPerUnit;
                    const fat = units * fatPerUnit;
                    const fiber = units * fiberPerUnit;
                    const calories = units * calPerUnit;

                    const carbElement = document.getElementById(`carb-${idx}`);
                    const proteinElement = document.getElementById(`protein-${idx}`);
                    const fatElement = document.getElementById(`fat-${idx}`);
                    const fiberElement = document.getElementById(`fiber-${idx}`);
                    const caloriesElement = document.getElementById(`calories-${idx}`);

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

                const calcCalories = document.getElementById('calc_calories');
                const calcCarb = document.getElementById('calc_carb');
                const calcProtein = document.getElementById('calc_protein');
                const calcFat = document.getElementById('calc_fat');
                const calcFiber = document.getElementById('calc_fiber');
                const calcFiberInput = document.getElementById('calc_fiber_input');

                if (calcCalories) calcCalories.textContent = totalCalories.toFixed(0);
                if (calcCarb) calcCarb.textContent = totalCarb.toFixed(0);
                if (calcProtein) calcProtein.textContent = totalProtein.toFixed(0);
                if (calcFat) calcFat.textContent = totalFat.toFixed(0);
                if (calcFiber) calcFiber.textContent = totalFiber.toFixed(0);
                if (calcFiberInput) calcFiberInput.value = totalFiber.toFixed(0);

                // Get targets
                const targetCarbElement = document.getElementById('target_carb');
                const targetProteinElement = document.getElementById('target_protein');
                const targetFatElement = document.getElementById('target_fat');

                const targetCarbVal = parseFloat(targetCarbElement?.textContent) || 0;
                const targetProteinVal = parseFloat(targetProteinElement?.textContent) || 0;
                const targetFatVal = parseFloat(targetFatElement?.textContent) || 0;

                const totalCalInput = document.getElementById('total_cal_input');
                const presetSelect = document.getElementById('serving_preset_id');

                // Set total_cal to the preset calories (not visit target)
                if (presetSelect) {
                    const selectedPreset = presetSelect.options[presetSelect.selectedIndex];
                    if (selectedPreset && selectedPreset.value && totalCalInput) {
                        totalCalInput.value = selectedPreset.dataset.cal;
                    }
                }

                // Validate against VISIT targets
                const calorieDiff = Math.abs(totalCalories - visitTargetCal);
                const carbDiff = Math.abs(totalCarb - targetCarbVal);
                const proteinDiff = Math.abs(totalProtein - targetProteinVal);
                const fatDiff = Math.abs(totalFat - targetFatVal);
                const calorieTolerance = 100;
                const macroTolerance = 5;

                // if (visitTargetCal > 0) {
                //     if (calorieDiff <= calorieTolerance && carbDiff <= macroTolerance &&
                //         proteinDiff <= macroTolerance && fatDiff <= macroTolerance) {
                //         submitBtn.disabled = false;
                //         if (alarm) alarm.classList.add('hidden');
                //     } else {
                //         submitBtn.disabled = true;
                //         if (alarm) {
                //             alarm.classList.remove('hidden');
                //             const calorieStatus = totalCalories > visitTargetCal ?
                //                 `🔺 +${(totalCalories - visitTargetCal).toFixed(0)}` :
                //                 `🔻 -${(visitTargetCal - totalCalories).toFixed(0)}`;
                //             const carbStatus = totalCarb > targetCarbVal ?
                //                 `🔺 +${(totalCarb - targetCarbVal).toFixed(0)}` :
                //                 `🔻 -${(targetCarbVal - totalCarb).toFixed(0)}`;
                //             const proteinStatus = totalProtein > targetProteinVal ?
                //                 `🔺 +${(totalProtein - targetProteinVal).toFixed(0)}` :
                //                 `🔻 -${(targetProteinVal - totalProtein).toFixed(0)}`;
                //             const fatStatus = totalFat > targetFatVal ?
                //                 `🔺 +${(totalFat - targetFatVal).toFixed(0)}` :
                //                 `🔻 -${(targetFatVal - totalFat).toFixed(0)}`;

                //             alarm.innerHTML = `⚠️ Totals do not match the patient's target requirements.<br>
            //                 📊 Calories: ${totalCalories.toFixed(0)} / ${visitTargetCal} kcal (tolerance: ±${calorieTolerance}) ${calorieStatus}<br>
            //                 🍚 Carbs: ${totalCarb.toFixed(0)} / ${targetCarbVal} g (tolerance: ±${macroTolerance}) ${carbStatus}<br>
            //                 🍖 Protein: ${totalProtein.toFixed(0)} / ${targetProteinVal} g (tolerance: ±${macroTolerance}) ${proteinStatus}<br>
            //                 🧈 Fat: ${totalFat.toFixed(0)} / ${targetFatVal} g (tolerance: ±${macroTolerance}) ${fatStatus}`;
                //         }
                //     }
                if (visitTargetCal > 0) {
                    const targetsMatched =
                        calorieDiff <= calorieTolerance &&
                        carbDiff <= macroTolerance &&
                        proteinDiff <= macroTolerance &&
                        fatDiff <= macroTolerance;

                    // Always allow proceeding once a valid preset is selected
                    submitBtn.disabled = false;

                    if (targetsMatched) {
                        if (alarm) {
                            alarm.classList.add('hidden');
                        }
                    } else {
                        if (alarm) {
                            alarm.classList.remove('hidden');

                            const calorieStatus = totalCalories > visitTargetCal ?
                                `🔺 +${(totalCalories - visitTargetCal).toFixed(0)}` :
                                `🔻 -${(visitTargetCal - totalCalories).toFixed(0)}`;

                            const carbStatus = totalCarb > targetCarbVal ?
                                `🔺 +${(totalCarb - targetCarbVal).toFixed(0)}` :
                                `🔻 -${(targetCarbVal - totalCarb).toFixed(0)}`;

                            const proteinStatus = totalProtein > targetProteinVal ?
                                `🔺 +${(totalProtein - targetProteinVal).toFixed(0)}` :
                                `🔻 -${(targetProteinVal - totalProtein).toFixed(0)}`;

                            const fatStatus = totalFat > targetFatVal ?
                                `🔺 +${(totalFat - targetFatVal).toFixed(0)}` :
                                `🔻 -${(targetFatVal - totalFat).toFixed(0)}`;

                            alarm.innerHTML = `⚠️ Totals do not match the patient's target requirements.<br>
                📊 Calories: ${totalCalories.toFixed(0)} / ${visitTargetCal} kcal (tolerance: ±${calorieTolerance}) ${calorieStatus}<br>
                🍚 Carbs: ${totalCarb.toFixed(0)} / ${targetCarbVal} g (tolerance: ±${macroTolerance}) ${carbStatus}<br>
                🍖 Protein: ${totalProtein.toFixed(0)} / ${targetProteinVal} g (tolerance: ±${macroTolerance}) ${proteinStatus}<br>
                🧈 Fat: ${totalFat.toFixed(0)} / ${targetFatVal} g (tolerance: ±${macroTolerance}) ${fatStatus}`;
                        }
                    }

                } else {
                    // No visit target set, just check if preset is selected
                    if (presetSelect) {
                        const selectedPreset = presetSelect.options[presetSelect.selectedIndex];
                        if (selectedPreset && selectedPreset.value) {
                            submitBtn.disabled = false;
                            if (alarm) alarm.classList.add('hidden');
                        } else {
                            submitBtn.disabled = true;
                            if (alarm) {
                                alarm.classList.remove('hidden');
                                alarm.innerHTML = '⚠️ Please select a valid preset.';
                            }
                        }
                    }
                }
            } catch (error) {
                console.error('Error in recalcPreset:', error);
            } finally {
                isRecalculating = false;
            }
        }

        // Add event listeners to serving inputs with debouncing
        document.querySelectorAll('.serving-input').forEach(input => {
            input.addEventListener('input', function(e) {
                debouncedRecalc();
            });
        });

        // Initialize after DOM is ready
        document.addEventListener('DOMContentLoaded', function() {
            const dietSelect = document.getElementById('theraputic_diet_id');
            const submitBtn = document.getElementById('submitBtn');
            const form = document.getElementById('step1Form');

            // For macro_nutrients, handle it immediately
            if (dietPlanType === 'macro_nutrients') {
                // Enable submit if diet is selected
                if (dietSelect && dietSelect.value && submitBtn) {
                    submitBtn.disabled = false;
                }

                // Listen for diet changes
                if (dietSelect) {
                    dietSelect.addEventListener('change', function() {
                        if (this.value && submitBtn) {
                            submitBtn.disabled = false;
                            const alarm = document.getElementById('preset_alarm');
                            if (alarm) alarm.classList.add('hidden');
                        } else if (submitBtn) {
                            submitBtn.disabled = true;
                        }
                    });
                }

                // Prevent form validation for hidden fields
                if (form) {
                    form.addEventListener('submit', function(e) {
                        const submitBtn = document.getElementById('submitBtn');
                        if (submitBtn && submitBtn.disabled) {
                            e.preventDefault();
                            alert('Please select a therapeutic diet first.');
                            return false;
                        }
                        // Allow submission for macro_nutrients
                        return true;
                    });
                }
            } else {
                // For exchange_list_items, normal initialization
                setTimeout(function() {
                    recalcPreset();
                }, 100);

                // If diet is pre-selected, trigger change
                if (dietSelect && dietSelect.value) {
                    setTimeout(function() {
                        dietSelect.dispatchEvent(new Event('change'));
                    }, 50);
                }

                // Form validation for exchange_list_items
                if (form) {
                    form.addEventListener('submit', function(e) {
                        const submitBtn = document.getElementById('submitBtn');
                        if (submitBtn && submitBtn.disabled) {
                            e.preventDefault();
                            alert('Please fix the validation errors before proceeding.');
                            return false;
                        }
                        return true;
                    });
                }
            }

            // Initial calculation for exchange_list_items
            if (dietPlanType !== 'macro_nutrients') {
                setTimeout(function() {
                    recalcPreset();
                }, 100);
            }
        });
    </script>
@endsection
