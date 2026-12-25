@php
    $role = [auth()->user()->role];
    $layout = $role == 'admin' ? 'layout.main' : 'layout.inner';

@endphp
@extends($layout)

@section('content')
    <div class="max-w-6xl mx-auto p-6 bg-white shadow rounded-lg">
        <h2 class="text-xl font-semibold mb-4">Create Serving Preset</h2>

        <form method="POST" action="{{ route('servingPresets.store') }}" class="space-y-6" id="presetForm">
            @csrf

            <!-- Therapeutic Diet Selection -->
            <div>
                <label for="theraputic_diet_id" class="block text-sm font-medium text-gray-700">Therapeutic Diet</label>
                <select name="theraputic_diet_id" id="theraputic_diet_id"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    @foreach ($theraputicDiets as $diet)
                        <option value="{{ $diet->id }}" data-carb="{{ $diet->carb_percentage }}"
                            data-protein="{{ $diet->protein_percentage }}" data-fat="{{ $diet->fat_percentage }}">
                            {{ $diet->name }}- {{ $diet->carb_percentage }}% Carb / {{ $diet->protein_percentage }}%
                            Protein /
                            {{ $diet->fat_percentage }}% Fat
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Total Calories -->
            <div>
                <label for="total_cal" class="block text-sm font-medium text-gray-700">Total Calories</label>
                <input type="number" min="1000" step="100" max="4000" name="total_cal" id="total_cal"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required value="00">
            </div>

            <!-- Loop through all food categories -->
            <div class="space-y-8">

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

                {{-- <table class="w-full border-collapse border border-gray-300 text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border px-2 py-1 text-left">Category</th>
                            <th class="border px-2 py-1 text-left">Serving Units</th>
                            <th class="border px-2 py-1 text-left">Carb (g)</th>
                            <th class="border px-2 py-1 text-left">Protein (g)</th>
                            <th class="border px-2 py-1 text-left">Fat (g)</th>
                            <th class="border px-2 py-1 text-left">Fiber (g)</th>
                            <th class="border px-2 py-1 text-left">Calories</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($foodCategories as $category)
                            @php
                                $slug = strtolower(str_replace([' ', '-'], '_', $category->name));
                            @endphp
                            <tr>
                                <td class="border px-2 py-1 font-semibold">
                                    {{ $category->name }} - {{ $category->ar_name }}
                                    <input type="hidden" name="details[{{ $loop->index }}][food_category_id]"
                                        value="{{ $category->id }}">
                                </td>
                                <td class="border px-2 py-1">
                                    <input type="number" min="0" max="20" step="any"
                                        name="details[{{ $loop->index }}][serving_units]"
                                        class="serving-input w-20 border-gray-300 rounded-md shadow-sm"
                                        data-index="{{ $loop->index }}" data-type="{{ $slug }}" value="0"
                                        required>
                                </td>
                                <td class="border px-2 py-1 text-blue-600 font-bold" id="carb-{{ $loop->index }}">0</td>
                                <td class="border px-2 py-1 text-blue-600 font-bold" id="protein-{{ $loop->index }}">0
                                </td>
                                <td class="border px-2 py-1 text-blue-600 font-bold" id="fat-{{ $loop->index }}">0</td>
                                <td class="border px-2 py-1 text-blue-600 font-bold" id="fiber-{{ $loop->index }}">0</td>
                                <td class="border px-2 py-1 text-red-600 font-bold" id="calories-{{ $loop->index }}">0
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table> --}}
                <table class="w-full border-collapse border border-gray-300 text-sm">
    <thead class="bg-gray-100">
       <tr>
            <th class="border px-2 py-1 text-left">Category</th>
            <th class="border px-2 py-1 text-left">Serving Units</th>
            <th class="border px-2 py-1 text-left">Carb (g)<br><span class="text-xs font-normal text-gray-500">Per unit</span></th>
            <th class="border px-2 py-1 text-left">Protein (g)<br><span class="text-xs font-normal text-gray-500">Per unit</span></th>
            <th class="border px-2 py-1 text-left">Fat (g)<br><span class="text-xs font-normal text-gray-500">Per unit</span></th>
            <th class="border px-2 py-1 text-left">Fiber (g)<br><span class="text-xs font-normal text-gray-500">Per unit</span></th>
            <th class="border px-2 py-1 text-left">Calories<br><span class="text-xs font-normal text-gray-500">Per unit</span></th>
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
        @endphp

        @foreach ($foodCategories as $category)
            @php
                $slug = strtolower(str_replace([' ', '-'], '_', $category->name));
                $mult = $multipliers[$slug] ?? ['carb' => 0, 'protein' => 0, 'fat' => 0, 'fiber' => 0, 'cal' => 0];
            @endphp
            <tr>
                <td class="border px-2 py-1 font-semibold">
                    {{ $category->name }} - {{ $category->ar_name }}
                    <input type="hidden" name="details[{{ $loop->index }}][food_category_id]" value="{{ $category->id }}">
                    <input type="hidden" class="mult-carb" value="{{ $mult['carb'] }}">
                    <input type="hidden" class="mult-protein" value="{{ $mult['protein'] }}">
                    <input type="hidden" class="mult-fat" value="{{ $mult['fat'] }}">
                    <input type="hidden" class="mult-fiber" value="{{ $mult['fiber'] }}">
                    <input type="hidden" class="mult-cal" value="{{ $mult['cal'] }}">
                </td>
                <td class="border px-2 py-1">
                    <input type="number" min="0" max="20" step="any" value="0"
                        name="details[{{ $loop->index }}][serving_units]"
                        class="serving-input w-20 border-gray-300 rounded-md shadow-sm"
                        data-index="{{ $loop->index }}" data-type="{{ $slug }}" required>
                </td>
                <td class="border px-2 py-1 text-center">
                    <span class="text-gray-500 text-xs">{{ $mult['carb'] }}</span>
                    <span id="carb-{{ $loop->index }}" class="block font-bold text-blue-600">0</span>
                </td>
                <td class="border px-2 py-1 text-center">
                    <span class="text-gray-500 text-xs">{{ $mult['protein'] }}</span>
                    <span id="protein-{{ $loop->index }}" class="block font-bold text-blue-600">0</span>
                </td>
                <td class="border px-2 py-1 text-center">
                    <span class="text-gray-500 text-xs">{{ $mult['fat'] }}</span>
                    <span id="fat-{{ $loop->index }}" class="block font-bold text-blue-600">0</span>
                </td>
                <td class="border px-2 py-1 text-center">
                    <span class="text-gray-500 text-xs">{{ $mult['fiber'] }}</span>
                    <span id="fiber-{{ $loop->index }}" class="block font-bold text-blue-600">0</span>
                </td>
                <td class="border px-2 py-1 text-center">
                    <span class="text-gray-500 text-xs">{{ $mult['cal'] }}</span>
                    <span id="calories-{{ $loop->index }}" class="block font-bold text-red-600">0</span>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

            </div>

            <!-- Alarm Text -->
            <div id="alarm" class="mt-4 text-red-600 font-bold hidden"></div>

            <!-- Submit Button -->
            <div>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Save Preset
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
            const form = document.getElementById('presetForm');


            form.addEventListener('submit', function(e) {

                const presetCalories = parseFloat(totalCalInput.value) || 0;
                const calcCaloriesEl = document.getElementById('calc_calories');
                const calcCalories = parseFloat(calcCaloriesEl.textContent) || 0;

                if (calcCalories > presetCalories) {
                    e.preventDefault(); // stop form submission
                    alarmBox.textContent =
                        "⚠️ Cannot save: total calculated calories exceed preset calories.";
                    alarmBox.classList.remove('hidden');
                    alarmBox.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });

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

                    document.getElementById('calories-' + idx).textContent = calories.toFixed(0);
                    document.getElementById('carb-' + idx).textContent = carb.toFixed(1);
                    document.getElementById('protein-' + idx).textContent = protein.toFixed(1);
                    document.getElementById('fat-' + idx).textContent = fat.toFixed(1);
                    document.getElementById('fiber-' + idx).textContent = fiber.toFixed(1);

                    totalCalories += calories;
                    totalCarb += carb;
                    totalProtein += protein;
                    totalFat += fat;
                    totalFiber += fiber;

                });


                const presetCalories = parseFloat(totalCalInput.value) || 0;
                const carbPct = parseFloat(dietSelect.selectedOptions[0].dataset.carb) || 0;
                const proteinPct = parseFloat(dietSelect.selectedOptions[0].dataset.protein) || 0;
                const fatPct = parseFloat(dietSelect.selectedOptions[0].dataset.fat) || 0;

                const carbGrams = ((presetCalories * carbPct / 100) / 4).toFixed(0) || 0;
                const proteinGrams = ((presetCalories * proteinPct / 100) / 4).toFixed(0) || 0;
                const fatGrams = ((presetCalories * fatPct / 100) / 9).toFixed(0) || 0;



                document.getElementById('calc_calories').textContent = totalCalories.toFixed(0);
                document.getElementById('calc_carb').textContent = totalCarb.toFixed(0) + " from ";
                document.getElementById('from_carb').textContent = carbGrams;
                document.getElementById('calc_protein').textContent = totalProtein.toFixed(0) + " from ";
                document.getElementById('from_protein').textContent = proteinGrams;
                document.getElementById('calc_fat').textContent = totalFat.toFixed(0) + " from ";
                document.getElementById('from_fat').textContent = fatGrams;
                document.getElementById('calc_fiber').textContent = totalFiber.toFixed(0);

                if (totalCarb > carbGrams) {
                    document.getElementById('calc_carb').classList.add("text-red-600")
                } else {
                    document.getElementById('calc_carb').classList.remove("text-red-600")
                };
                // Protein
                if (totalProtein > proteinGrams) {
                    document.getElementById('calc_protein').classList.add("text-red-600");
                } else {
                    document.getElementById('calc_protein').classList.remove("text-red-600");
                }
                // Fat
                if (totalFat > fatGrams) {
                    document.getElementById('calc_fat').classList.add("text-red-600");
                } else {
                    document.getElementById('calc_fat').classList.remove("text-red-600");
                }

                let alarm = "";
                if (presetCalories > 0 && totalCalories > presetCalories) {
                    alarm += "⚠️ Total category calories exceed preset calories.\n";
                }
                if (presetCalories > 0) {
                    if ((totalCarb * 4) > (presetCalories * carbPct / 100)) {
                        alarm += "⚠️ Carbs exceed allowed percentage.\n";
                    }
                    if ((totalProtein * 4) > (presetCalories * proteinPct / 100)) {
                        alarm += "⚠️ Protein exceeds allowed percentage.\n";
                    }
                    if ((totalFat * 9) > (presetCalories * fatPct / 100)) {
                        alarm += "⚠️ Fat exceeds allowed percentage.\n";
                    }
                }

                if (alarm) {
                    console.log("Alarm triggered:", alarm);
                    alarmBox.textContent = alarm;
                    alarmBox.classList.remove('hidden');
                } else {
                    alarmBox.textContent = "";
                    alarmBox.classList.add('hidden');
                }
            }

            // Attach event listeners
            inputs.forEach(input => input.addEventListener('input', recalc));
            totalCalInput.addEventListener('input', recalc);
            dietSelect.addEventListener('change', recalc);

            // Run once on page load
            recalc();
        });
    </script>
@endsection
