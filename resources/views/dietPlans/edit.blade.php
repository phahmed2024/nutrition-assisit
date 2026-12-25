@extends('layout.main')

@section('content')
    @php
        $currentTotals = [
            'calories' => 0,
            'carb' => 0,
            'protein' => 0,
            'fat' => 0,
            'fiber' => 0,
        ];
        $selectedDay = 0;

        // Exchange-list target servings are stored in diet_plans.serving_counts
        // as JSON. The controller decodes them, but keep this defensive fallback
        // in case the model is later changed to return the raw JSON string.
        if (($dietPlanType ?? null) === 'exchange_lists') {
            if (is_string($servingCounts ?? null)) {
                $servingCounts = json_decode($servingCounts, true) ?: [];
            } elseif (!is_array($servingCounts ?? null)) {
                $servingCounts = [];
            }
        }
    @endphp

    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Edit Diet Plan - Step 2</h1>
            <span class="text-sm text-gray-500">Plan ID: #{{ $dietPlan->id }}</span>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded" role="alert">
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded" role="alert">
                <p>{{ session('error') }}</p>
            </div>
        @endif

        <!-- Summary -->
        {{-- <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
            <h3 class="font-semibold mb-3">Selected Diet Plan Summary</h3>
            <div class="grid grid-cols-2 md:grid-cols-6 gap-2">
                @if ($dietPlanType == 'macro_nutrients')
                    <div>Target Calories: <strong>{{ number_format($target_cal, 0) }} kcal</strong></div>
                    <div>Total Calories: <strong>{{ number_format($total_cal, 0) }} kcal</strong></div>
                    <div>Target Carb: <strong>{{ number_format($target_carb, 0) }} g</strong></div>
                    <div>Target Protein: <strong>{{ number_format($target_protein, 0) }} g</strong></div>
                    <div>Target Fat: <strong>{{ number_format($target_fat, 0) }} g</strong></div>
                    <div>Target Fiber: <strong>{{ number_format($calc_fiber ?? 0, 0) }} g</strong></div>
                @else
                    <div>Target Total Servings: <strong>{{ number_format(array_sum($servingCounts), 2) }}</strong></div>
                    @foreach ($foodCategories as $category)
                        @if (($servingCounts[$category->id] ?? 0) > 0)
                            <div>{{ $category->name }} - {{ $category->ar_name }}:
                                <strong>{{ number_format((float) ($servingCounts[$category->id] ?? 0), 2) }}</strong>
                            </div>
                        @endif
                    @endforeach
                @endif
            </div>
        </div> --}}

        <!-- Servings Display for Exchange List Items -->
        {{-- @if ($dietPlanType == 'exchange_lists')
            <div class="bg-blue-50 p-4 rounded-lg mb-4">
                <h5 class="font-semibold mb-3">Target Servings</h5>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    @foreach ($servingCounts as $categoryId => $total)
                        @php
                            $category = $foodCategories->firstWhere('id', $categoryId);
                        @endphp
                        @if ($category && $total > 0)
                            <div class="bg-white p-2 rounded shadow-sm">
                                <div class="text-sm text-gray-600">{{ $category->name }} - {{ $category->ar_name }}</div>
                                <div class="flex justify-between items-center">
                                    <span class="font-bold text-blue-600" id="serving-used-{{ $categoryId }}">0</span>
                                    <span class="text-gray-400">/ Target</span>
                                    <span class="font-bold text-gray-800">{{ number_format($total, 2) }}</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                                    <div id="serving-progress-{{ $categoryId }}"
                                        class="bg-blue-600 rounded-full h-2 transition-all duration-500" style="width: 0%">
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif --}}

        <!-- Current Progress -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
            <h4 class="font-semibold mb-3">Current Day's Totals</h4>

            @if ($dietPlanType == 'macro_nutrients')
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                    <div>
                        <span class="text-sm text-gray-500">Carbs:</span>
                        <strong class="text-green-600" id="current-carbs">0</strong>
                        <span class="text-sm text-gray-500">/ {{ number_format($target_carb, 0) }}</span>
                        <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                            <div class="bg-green-600 rounded-full h-2 transition-all duration-500" id="progress-carbs"
                                style="width: 0%"></div>
                        </div>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500">Protein:</span>
                        <strong class="text-purple-600" id="current-protein">0</strong>
                        <span class="text-sm text-gray-500">/ {{ number_format($target_protein, 0) }}</span>
                        <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                            <div class="bg-purple-600 rounded-full h-2 transition-all duration-500" id="progress-protein"
                                style="width: 0%"></div>
                        </div>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500">Fat:</span>
                        <strong class="text-yellow-600" id="current-fat">0</strong>
                        <span class="text-sm text-gray-500">/ {{ number_format($target_fat, 0) }}</span>
                        <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                            <div class="bg-yellow-600 rounded-full h-2 transition-all duration-500" id="progress-fat"
                                style="width: 0%"></div>
                        </div>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500">Fiber:</span>
                        <strong class="text-indigo-600" id="current-fiber">0</strong>
                        <span class="text-sm text-gray-500">/ {{ number_format($calc_fiber ?? 0, 0) }}</span>
                        <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                            <div class="bg-indigo-600 rounded-full h-2 transition-all duration-500" id="progress-fiber"
                                style="width: 0%"></div>
                        </div>
                    </div>
                    <div>
                        <span class="text-sm text-gray-500">Calories:</span>
                        <strong class="text-blue-600" id="current-calories">0</strong>
                        <span class="text-sm text-gray-500">/ {{ number_format($target_cal, 0) }}</span>
                        <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                            <div class="bg-blue-600 rounded-full h-2 transition-all duration-500" id="progress-calories"
                                style="width: 0%"></div>
                        </div>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach ($foodCategories as $category)
                        @if (($servingCounts[$category->id] ?? 0) > 0)
                            {{-- <div>
                                <span class="text-sm text-gray-500">({{ $category->name }} - {{ $category->ar_name }})</span>

                                <span class="text-sm text-gray-500 font-bold">
                                    {{ number_format((float) ($servingCounts[$category->id] ?? 0), 2) }}:</span>
                                     <strong class="text-blue-600" id="current-servings-{{ $category->id }}">0</strong>
                                <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                                    <div id="serving-progress-{{ $category->id }}"
                                        class="bg-blue-600 rounded-full h-2 transition-all duration-500" style="width: 0%">
                                    </div>
                                </div>
                            </div> --}}
                            @php
                                $targetServings = (float) ($servingCounts[$category->id] ?? 0);

                                $formattedTarget = rtrim(rtrim(number_format($targetServings, 2, '.', ','), '0'), '.');
                            @endphp

                            <div
                                class="bg-white border border-gray-200 rounded-xl p-3 shadow-sm hover:shadow-md transition duration-200">

                                <div class="flex items-center justify-between gap-3 mb-3">

                                    {{-- Category Name --}}
                                    <div class="min-w-0">
                                        <div class="text-sm font-bold text-gray-800">
                                            {{ $category->name }}
                                        </div>

                                        <div class="text-xs text-gray-500 mt-0.5" dir="rtl">
                                            {{ $category->ar_name }}
                                        </div>
                                    </div>

                                    {{-- Target Servings --}}
                                    {{-- <div
                                        class="shrink-0 text-center bg-blue-50 border border-blue-100 rounded-lg px-3 py-2">
                                        <div class="text-xs text-blue-600 font-medium">
                                            Target Servings
                                        </div>
                                        <div class="text-lg font-extrabold text-blue-700 leading-tight">
                                            {{ $formattedTarget }}
                                        </div>
                                    </div> --}}
                                </div>

                                {{-- Used Servings --}}
                                <div class="flex items-center justify-between text-xs mb-2">
                                    <span class="text-gray-500 font-medium">
                                        Used Servings
                                    </span>

                                    <span class="font-bold text-gray-800">
                                        <strong id="current-servings-{{ $category->id }}">0</strong>
                                        <span class="text-gray-400 font-normal"> / {{ $formattedTarget }}</span>
                                    </span>
                                </div>

                                {{-- Progress Bar --}}
                                <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden">
                                    <div id="serving-progress-{{ $category->id }}"
                                        class="bg-blue-500 rounded-full h-2.5 transition-all duration-500"
                                        style="width: 0%">
                                    </div>
                                </div>

                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Left Column: Add Food Form -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-lg p-4 sticky top-4">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">Add Food to Meal</h4>

                    @if ($entryType == 'specific_days')
                        <div class="mb-4 p-3 bg-gray-50 rounded">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Select Week Day</label>
                            <select id="day_no" name="day_no"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                @foreach ($dayNames as $dayId => $dayName)
                                    <option value="{{ $dayId }}" {{ $selectedDay == $dayId ? 'selected' : '' }}>
                                        {{ $dayName }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-500 mt-1">Foods added will be specific to the selected day</p>
                        </div>
                    @else
                        <div class="mb-4 p-3 bg-green-50 rounded border border-green-200">
                            <p class="text-sm text-green-700">
                                <span class="font-semibold">All Days Mode:</span>
                                Foods added here will be applied to every day of the week.
                            </p>
                            <input type="hidden" name="day_type" value="all">
                            <input type="hidden" name="day_no" value="0">
                        </div>
                    @endif

                    <form id="addFoodForm" onsubmit="addFoodToSession(event)">
                        @csrf
                        <input type="hidden" id="entry_type" value="{{ $entryType }}">
                        <input type="hidden" id="selected_day_value" value="{{ $selectedDay }}">
                        <input type="hidden" id="diet_plan_type" value="{{ $dietPlanType }}">

                        <!-- <div class="mb-3">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Food Category</label>
                                <select id="food_category_id" name="food_category_id"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                    required>
                                    <option value="">-- Select Category --</option>
                                    @foreach ($foodCategories as $category)
    <option value="{{ $category->id }}">{{ $category->name }} - {{ $category->ar_name }}
                                    </option>
    @endforeach
                                </select>
                            </div> -->
                        @if ($dietPlanType == 'macro_nutrients')
                            {{-- Main Category --}}
                            <div class="mb-3">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Main Category
                                </label>

                                <select id="main_category_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    <option value="all" selected>All</option>

                                    @foreach ($foodsByMainCategory ?? [] as $mainCatId => $data)
                                        <option value="{{ $mainCatId }}">
                                            {{ $data['main_category']['name'] ?? 'Category ' . $mainCatId }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Automatically populated when a food is selected --}}
                            <input type="hidden" id="food_category_id" name="food_category_id">
                        @else
                            {{-- Exchange Lists: preserve the existing Food Category dropdown --}}
                            <div class="mb-3">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Food Category</label>

                                <select id="food_category_id" name="food_category_id"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                    required>
                                    <option value="">-- Select Category --</option>

                                    @foreach ($foodCategories as $category)
                                        <option value="{{ $category->id }}">
                                            {{ $category->name }} - {{ $category->ar_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Food Item</label>
                            <input type="text" id="item_search" name="item_search" list="item_options"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                placeholder="Type to search..." autocomplete="off" disabled>
                            <select id="item_id" name="item_id" class="hidden" required>
                                <option value="">-- Select Item --</option>
                            </select>
                            <datalist id="item_options"></datalist>
                        </div>

                        <!-- Dose Form Selection -->
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Dose Form <span
                                    class="text-danger">*</span></label>
                            <select id="dose_form_id" name="dose_form_id"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                required disabled>
                                <option value="">-- Select Item First --</option>
                            </select>
                            <div id="dose-info-display" class="text-xs text-purple-600 mt-1 hidden"></div>
                        </div>

                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                            <input type="number" id="quant" name="quant" step="0.01" min="0.01"
                                value="1"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                required>
                            <span class="text-xs text-gray-500">
                                @if ($dietPlanType == 'exchange_lists')
                                    (dose units)
                                @else
                                    (grams)
                                @endif
                            </span>
                        </div>

                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Meal Type</label>
                            <select id="meal_id" name="meal_id"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                required>
                                <option value="">-- Select Meal --</option>
                                <option value="1">Breakfast</option>
                                <option value="2">Snack 1</option>
                                <option value="3">Lunch</option>
                                <option value="4">Snack 2</option>
                                <option value="5">Dinner</option>
                            </select>
                        </div>

                        <button type="submit"
                            class="w-full px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg shadow-md transition duration-200">
                            Add to Meal
                        </button>
                    </form>

                    <!-- View All Days Button -->
                    <button type="button" onclick="window.showAllDays()"
                        class="w-full mt-3 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-md transition duration-200">
                        📋 View All Days Summary
                    </button>
                </div>
            </div>

            <!-- Right Column: Meal Tables -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-lg p-4">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">Added Foods by Meal</h4>

                    <!-- Day Indicator -->
                    <div id="dayIndicator" class="mb-3 p-2 bg-blue-100 rounded text-center">
                        @if ($entryType == 'specific_days')
                            <div class="row mb-4">
                                <div class="col-12">
                                    <div class="card card-primary">
                                        <div class="card-header">
                                            <h5><i class="fas fa-calendar-day"></i> Select Day</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="d-flex flex-wrap gap-2" id="daySelectorContainer">
                                                @foreach ($dayNames as $dayNo => $dayName)
                                                    <button type="button"
                                                        class="day-selector-btn btn btn-outline-primary"
                                                        data-day="{{ $dayNo }}" id="day-btn-{{ $dayNo }}">
                                                        {{ $dayName }}
                                                        <span class="badge badge-light ml-1"
                                                            id="day-badge-{{ $dayNo }}">0</span>
                                                    </button>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <span class="text-blue-800 font-semibold">
                                Showing foods for: <span id="currentDayDisplay">{{ $dayNames[1] ?? 'Day 1' }}</span>
                            </span>
                            <button type="button" onclick="window.showAllDays()"
                                class="ml-2 text-sm text-blue-600 hover:text-blue-800 underline">
                                View All Days
                            </button>
                        @else
                            <span class="text-green-800 font-semibold">Showing foods for: All Week Days</span>
                        @endif
                    </div>

                    <!-- All Days View (hidden by default) -->
                    <div id="allDaysView" class="hidden">
                        <div class="bg-gray-50 p-3 rounded mb-3">
                            <h6 class="font-bold text-gray-700"><i class="fas fa-calendar-week"></i> All Days Summary</h6>
                            <div id="allDaysSummary" class="mt-2">
                                <!-- Dynamically populated -->
                            </div>
                        </div>

                        <!-- Day-wise Meal Tables -->
                        <div id="allDaysContainer">
                            <!-- Dynamically populated -->
                        </div>

                        <div class="mt-3 text-center">
                            <button type="button" onclick="window.backToDayView({{ $selectedDay ?? 1 }})"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
                                <i class="fas fa-arrow-left"></i> Back to Day View
                            </button>
                        </div>
                    </div>

                    <!-- Regular View (shown by default) -->
                    <div id="regularView">
                        <!-- Meal Tabs -->
                        <div class="mb-3 border-b flex flex-wrap justify-between items-center">
                            <div class="flex flex-wrap">
                                @foreach ([1 => 'Breakfast', 2 => 'Snack 1', 3 => 'Lunch', 4 => 'Snack 2', 5 => 'Dinner'] as $mealId => $mealName)
                                    <button type="button"
                                        class="meal-tab px-3 py-1 mr-2 text-blue-600 border-b-2 {{ $mealId == 1 ? 'border-blue-600' : 'border-transparent' }}"
                                        data-meal="{{ $mealId }}">
                                        {{ $mealName }}
                                    </button>
                                @endforeach
                            </div>
                            <div>
                                <button type="button" onclick="clearAllFoods()"
                                    class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 text-sm">
                                    @if ($entryType == 'specific_days')
                                        🗑️ Clear Current Day
                                    @else
                                        🗑️ Clear All Days
                                    @endif
                                </button>
                            </div>
                        </div>

                        <!-- Meal Tables Container -->
                        <div id="meals-container" class="max-h-96 overflow-y-auto">
                            @foreach ([1 => 'Breakfast', 2 => 'Snack 1', 3 => 'Lunch', 4 => 'Snack 2', 5 => 'Dinner'] as $mealId => $mealName)
                                <div id="meal-{{ $mealId }}"
                                    class="meal-table {{ $mealId == 1 ? '' : 'hidden' }}">
                                    <table class="w-full border-collapse border border-gray-300 text-sm">
                                        <thead class="bg-gray-100 sticky top-0">
                                            <tr>
                                                <th class="border px-2 py-1">Food</th>
                                                <th class="border px-2 py-1">Dose</th>
                                                <th class="border px-2 py-1">Quant</th>
                                                @if ($dietPlanType == 'macro_nutrients')
                                                    <th class="border px-2 py-1">Cal</th>
                                                    <th class="border px-2 py-1">Carb</th>
                                                    <th class="border px-2 py-1">Protein</th>
                                                    <th class="border px-2 py-1">Fat</th>

                                                    <th class="border px-2 py-1">Fiber</th>
                                                @endif
                                                <th class="border px-2 py-1">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="meal-body-{{ $mealId }}">
                                            <!-- Dynamically populated from session -->
                                        </tbody>
                                        <tfoot class="bg-gray-50 font-bold">
                                            <tr>
                                                <td class="border px-2 py-1">Total</td>
                                                <td class="border px-2 py-1"></td>
                                                <td class="border px-2 py-1"></td>
                                                @if ($dietPlanType == 'macro_nutrients')
                                                    <td class="border px-2 py-1" id="meal-total-cal-{{ $mealId }}">
                                                        0</td>
                                                    <td class="border px-2 py-1"
                                                        id="meal-total-carb-{{ $mealId }}">0</td>
                                                    <td class="border px-2 py-1"
                                                        id="meal-total-protein-{{ $mealId }}">0</td>
                                                    <td class="border px-2 py-1" id="meal-total-fat-{{ $mealId }}">
                                                        0</td>

                                                    <td class="border px-2 py-1"
                                                        id="meal-total-fiber-{{ $mealId }}">0</td>
                                                @endif
                                                <td class="border px-2 py-1"></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                    <div class="mt-4 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <label for="meal-note-{{ $mealId }}"
                                            class="block text-sm font-semibold text-gray-700 mb-2">
                                            {{ $mealName }} Notes
                                        </label>

                                        <textarea id="meal-note-{{ $mealId }}" name="meal_notes[{{ $mealId }}]" form="updateDietPlanForm"
                                            rows="3" maxlength="5000" placeholder="Enter instructions or notes for {{ $mealName }}..."
                                            class="w-full border border-gray-300 rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ $mealNotes[$mealId] ?? '' }}</textarea>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation Buttons -->
        <div class="mt-6 flex justify-between">
            <div>
                <a href="{{ route('visits.show', $visitId) }}"
                    class="px-6 py-2 bg-gray-600 hover:bg-gray-700 text-white font-semibold rounded-lg shadow-md transition duration-200">
                    Cancel
                </a>
            </div>
            <div class="flex space-x-3">
                <form method="POST" action="{{ route('dietPlans.destroy', $dietPlan->id) }}"
                    onsubmit="return confirm('Are you sure you want to delete this diet plan? All associated data will be removed.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg shadow-md transition duration-200">
                        🗑️ Delete Plan
                    </button>
                </form>
                <form id="updateDietPlanForm" method="POST" action="{{ route('dietPlans.update', $dietPlan->id) }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="visit_id" value="{{ $visitId }}">
                    <input type="hidden" name="diet_plan_type" value="{{ $dietPlanType }}">
                    <input type="hidden" name="entry_type" value="{{ $entryType }}">
                    <input type="hidden" name="theraputic_diet_id" value="{{ $theraputicDietId ?? '' }}">
                    <input type="hidden" name="target_carb" value="{{ $target_carb ?? 0 }}">
                    <input type="hidden" name="target_protein" value="{{ $target_protein ?? 0 }}">
                    <input type="hidden" name="target_fat" value="{{ $target_fat ?? 0 }}">
                    <input type="hidden" name="calc_fiber" value="{{ $calc_fiber ?? 0 }}">
                    <input type="hidden" name="total_cal" value="{{ $total_cal ?? 0 }}">
                    <input type="hidden" id="foods_payload" name="foods_payload" value="">
                    <button type="submit"
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-md transition duration-200"
                        onclick="return submitDietPlan(event)">
                        💾 Update Diet Plan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- All Days Modal -->
    <div id="allDaysModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-10 mx-auto p-5 border w-full max-w-6xl shadow-lg rounded-md bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">All Foods by Day and Meal</h3>
                <button onclick="closeAllDaysModal()" class="text-gray-400 hover:text-gray-600">&times;</button>
            </div>

            <div class="overflow-x-auto max-h-96 overflow-y-auto">
                <table class="w-full border-collapse border border-gray-300 text-sm">
                    <thead class="bg-gray-100 sticky top-0">
                        <tr>
                            <th class="border px-2 py-1">Day</th>
                            <th class="border px-2 py-1">Meal</th>
                            <th class="border px-2 py-1">Food</th>
                            <th class="border px-2 py-1">Dose</th>
                            <th class="border px-2 py-1">Quant</th>
                            <th class="border px-2 py-1">Cal</th>
                            <th class="border px-2 py-1">Carb</th>
                            <th class="border px-2 py-1">Protein</th>
                            <th class="border px-2 py-1">Fat</th>
                            @if ($dietPlanType == 'macro_nutrients')
                                <th class="border px-2 py-1">Fiber</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody id="all-days-modal-body">
                        <tr>
                            <td colspan="10" class="text-center text-gray-500 py-4">Loading...</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="flex justify-end mt-4">
                <button onclick="closeAllDaysModal()"
                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Close</button>
            </div>
        </div>
    </div>

    <script>
        // ============================================
        // DATA INITIALIZATION
        // ============================================
        var visitId = `{{ $visitId ?? 0 }}`;
        var dietPlanId = `{{ $dietPlan->id ?? 0 }}`;
        var dietPlanType = '{{ $dietPlanType }}';
        var entryType = '{{ $entryType }}';
        var selectedDay = `{{ $selectedDay ?? 1 }}`;
        var currentDay = parseInt(selectedDay, 10) || 1;
        var dayNames = @json($dayNames);
        var servingCounts = @json($servingCounts);

        // Different data sources based on diet plan type
        var foodsByCategory = @json($exchangeListItemsByMainCategory ?? []);
        var foodsByCategoryMacro = @json($foodsByMainCategory ?? []);

        var allFoods = @json($allFoods ?? []);

        var targetCarbs = '{{ $target_carb ?? 0 }}';
        var targetProtein = '{{ $target_protein ?? 0 }}';
        var targetFat = '{{ $target_fat ?? 0 }}';
        var targetFiber = '{{ $calc_fiber ?? 0 }}';
        var targetCalories = '{{ $total_cal ?? 0 }}';

        var sessionKey = 'edit_dietPlan_' + dietPlanId;
        var sessionFoods = [];
        var usedServings = {};

        // ============================================
        // DOM HELPERS
        // ============================================
        function getEl(id) {
            return document.getElementById(id);
        }

        // ============================================
        // HELPER FUNCTIONS
        // ============================================
        function findSelectedItem(catId, itemId) {
            if (!itemId || itemId === '' || itemId === 'undefined' || itemId === 'null') {
                return null;
            }

            var itemIdInt = parseInt(itemId);
            if (isNaN(itemIdInt)) return null;

            var dataSource = dietPlanType === 'macro_nutrients' ? foodsByCategoryMacro : foodsByCategory;

            if (!dataSource || typeof dataSource !== 'object') return null;

            for (var main in dataSource) {
                if (!dataSource.hasOwnProperty(main)) continue;
                var mainData = dataSource[main];
                if (!mainData || typeof mainData !== 'object') continue;
                var cats = mainData.food_categories;
                if (!cats || typeof cats !== 'object') continue;

                if (cats && cats[catId]) {
                    var items = cats[catId].items;
                    if (!items || !Array.isArray(items)) continue;

                    var found = items.find(function(i) {
                        return i && i.id == itemIdInt;
                    });

                    if (found) return found;
                }
            }

            return null;
        }

        function calculateNutrition(item) {
            if (!item) {
                return {
                    calories: 0,
                    carb: 0,
                    protein: 0,
                    fat: 0,
                    fiber: 0,
                    full_nutrition: {}
                };
            }

            var nutrition = {};

            if (dietPlanType === 'exchange_lists') {
                nutrition = {
                    calories: parseFloat(item.energy_kcal) || 0,
                    carb: parseFloat(item.carbohydrates_g) || 0,
                    protein: parseFloat(item.protein_g) || 0,
                    fat: parseFloat(item.fat_g) || 0,
                    fiber: parseFloat(item.fiber_g) || 0,
                    full_nutrition: {
                        carbohydrates_g: parseFloat(item.carbohydrates_g) || 0,
                        protein_g: parseFloat(item.protein_g) || 0,
                        fat_g: parseFloat(item.fat_g) || 0,
                        ash_g: parseFloat(item.ash_g) || 0,
                        fiber_g: parseFloat(item.fiber_g) || 0,
                        energy_kcal: parseFloat(item.energy_kcal) || 0,
                        water_g: parseFloat(item.water_g) || 0,
                        sod_mg: parseFloat(item.sod_mg) || 0,
                        pot_mg: parseFloat(item.pot_mg) || 0,
                        calc_mg: parseFloat(item.calc_mg) || 0,
                        phosp_mg: parseFloat(item.phosp_mg) || 0,
                        mag_mg: parseFloat(item.mag_mg) || 0,
                        iron_mg: parseFloat(item.iron_mg) || 0,
                        zinc_mg: parseFloat(item.zinc_mg) || 0,
                        cu_mg: parseFloat(item.cu_mg) || 0,
                        vit_a_ugRE: parseFloat(item.vit_a_ugRE) || 0,
                        vit_c_mg: parseFloat(item.vit_c_mg) || 0,
                        thiamin_mg: parseFloat(item.thiamin_mg) || 0,
                        riboflavin_mg: parseFloat(item.riboflavin_mg) || 0,
                        cholesterol_mg: parseFloat(item.cholesterol_mg) || 0,
                    }
                };
            } else {
                nutrition = {
                    calories: parseFloat(item.energy_kcal) || 0,
                    carb: parseFloat(item.carbohydrates_g) || 0,
                    protein: parseFloat(item.protein_g) || 0,
                    fat: parseFloat(item.fat_g) || 0,
                    fiber: parseFloat(item.fiber_g) || 0,
                    full_nutrition: {
                        carbohydrates_g: parseFloat(item.carbohydrates_g) || 0,
                        protein_g: parseFloat(item.protein_g) || 0,
                        fat_g: parseFloat(item.fat_g) || 0,
                        ash_g: parseFloat(item.ash_g) || 0,
                        fiber_g: parseFloat(item.fiber_g) || 0,
                        energy_kcal: parseFloat(item.energy_kcal) || 0,
                        water_g: parseFloat(item.water_g) || 0,
                        sod_mg: parseFloat(item.sod_mg) || 0,
                        pot_mg: parseFloat(item.pot_mg) || 0,
                        calc_mg: parseFloat(item.calc_mg) || 0,
                        phosp_mg: parseFloat(item.phosp_mg) || 0,
                        mag_mg: parseFloat(item.mag_mg) || 0,
                        iron_mg: parseFloat(item.iron_mg) || 0,
                        zinc_mg: parseFloat(item.zinc_mg) || 0,
                        cu_mg: parseFloat(item.cu_mg) || 0,
                        vit_a_ugRE: parseFloat(item.vit_a_ugRE) || 0,
                        vit_c_mg: parseFloat(item.vit_c_mg) || 0,
                        thiamin_mg: parseFloat(item.thiamin_mg) || 0,
                        riboflavin_mg: parseFloat(item.riboflavin_mg) || 0,
                        cholesterol_mg: parseFloat(item.cholesterol_mg) || 0,
                    }
                };
            }

            return nutrition;
            console.log('nutrition:', nutrition);
        }

        function getDoseData(item, doseFormId) {
            if (!item || !doseFormId) return null;
            var doses = item.exchange_list_item_doses || item.food_doses || [];
            return doses.find(function(d) {
                return String(d.dose_form_id) === String(doseFormId) || String(d.id) === String(doseFormId);
            }) || null;
        }

        function getEntryDose(entry, item) {
            if (!entry) return null;
            var dose = getDoseData(item, entry.dose_form_id);
            if (dose) return dose;

            if (entry.doses && entry.doses.length) {
                return entry.doses.find(function(d) {
                    return String(d.dose_form_id) === String(entry.dose_form_id);
                }) || entry.doses[0];
            }
            return null;
        }

        function getDoseAmount(entry, item) {
            var dose = getEntryDose(entry, item);
            if (!dose) return 1;
            var amount = parseFloat(dose.amount);
            return Number.isFinite(amount) ? amount : 1;
        }

        // Exchange-list quant = physical dose units.
        // One physical dose unit represents dose.amount exchange servings.
        function getEntryServings(entry) {
            if (!entry) return 0;
            var quantity = parseFloat(entry.quant) || 0;
            if (dietPlanType !== 'exchange_lists') return quantity;
            var item = findSelectedItem(entry.food_category_id, entry.item_id);
            return quantity / getDoseAmount(entry, item);
        }

        function calculateEntryNutrition(item, quant, doseAmount) {
            var base = calculateNutrition(item);
            var quantity = parseFloat(quant) || 0;
            var factor = dietPlanType === 'exchange_lists' ?
                quantity / (Number.isFinite(parseFloat(doseAmount)) ? parseFloat(doseAmount) : 1) :
                quantity / 100;

            return {
                calories: base.calories * factor,
                carb: base.carb * factor,
                protein: base.protein * factor,
                fat: base.fat * factor,
                fiber: base.fiber * factor,
                full_nutrition: base.full_nutrition
            };
        }

        function formatSelectedDose(entry, item) {
            var dose = getEntryDose(entry, item);
            if (!dose || !dose.dose_form) return '-';
            var quantity = parseFloat(entry.quant) || 0;
            var formName = dose.dose_form.name || 'Unknown';
            var formArName = dose.dose_form.ar_name || '';
            var result = formatAmount(quantity) + ' ' + formName;
            if (formArName) result += ' - ' + formArName;
            if (dietPlanType === 'exchange_lists') {
                result += ' (' + formatAmount(getEntryServings(entry)) + ' serving' + (Math.abs(getEntryServings(entry) -
                    1) < 0.0001 ? '' : 's') + ')';
            }
            return result;
        }

        function formatAmount(amount) {
            var n = parseFloat(amount);

            if (isNaN(n)) return amount;

            var whole = Math.floor(n);
            var decimal = n - whole;

            // Convert decimal to nearest common fraction
            var fractions = [{
                    value: 0.25,
                    text: '1/4'
                },
                {
                    value: 1 / 3,
                    text: '1/3'
                },
                {
                    value: 0.5,
                    text: '1/2'
                },
                {
                    value: 2 / 3,
                    text: '2/3'
                },
                {
                    value: 0.75,
                    text: '3/4'
                }
            ];

            var closest = null;
            var minDiff = Infinity;

            fractions.forEach(function(fraction) {
                var diff = Math.abs(decimal - fraction.value);

                if (diff < minDiff) {
                    minDiff = diff;
                    closest = fraction;
                }
            });

            // Only convert if reasonably close to a known fraction
            if (minDiff <= 0.05) {
                if (whole > 0) {
                    return whole + ' ' + closest.text;
                }

                return closest.text;
            }

            // For values that don't match a common fraction
            if (decimal > 0) {
                return n.toFixed(2).replace(/\.00$/, '');
            }

            return whole.toString();
        }

        function formatDosesForDisplay(doses, quantity) {
            if (!doses || doses.length === 0) return '-';
            var d = doses[0];
            var formName = d.dose_form ? d.dose_form.name : 'Unknown';
            var formArName = d.dose_form ? d.dose_form.ar_name : '';
            var result = formatAmount(quantity) + ' ' + formName;
            if (formArName) result += ' - ' + formArName;
            return result;
        }

        function calculateTotals(foods) {
            var totals = {
                calories: 0,
                carb: 0,
                protein: 0,
                fat: 0,
                fiber: 0
            };
            foods.forEach(function(f) {
                totals.calories += f.calories_per_unit || 0;
                totals.carb += f.carb_per_unit || 0;
                totals.protein += f.protein_per_unit || 0;
                totals.fat += f.fat_per_unit || 0;
                totals.fiber += f.fiber_per_unit || 0;
            });
            return totals;
        }

        // ============================================
        // SESSION MANAGEMENT
        // ============================================
        function loadFromSession() {
            try {
                var dbFoods = @json($foods ?? []);
                sessionFoods = Array.isArray(dbFoods) ? dbFoods.map(function(food) {
                    var item = findSelectedItem(food.food_category_id, food.item_id);
                    if (!item) {
                        food.calories_per_unit = 0;
                        food.carb_per_unit = 0;
                        food.protein_per_unit = 0;
                        food.fat_per_unit = 0;
                        food.fiber_per_unit = 0;
                        food.doses = [];
                        food.dose_formatted = '-';
                        return food;
                    }

                    var rawDoses = item.exchange_list_item_doses || item.food_doses || [];
                    food.doses = rawDoses.map(function(d) {
                        return {
                            id: d.id,
                            dose_form_id: d.dose_form_id,
                            amount: parseFloat(d.amount),
                            dose_form: d.dose_form || null
                        };
                    });

                    // Keep the saved physical quant and saved dose_form_id.
                    food.quant = parseFloat(food.quant) || 0;
                    food.dose_form_id = food.dose_form_id || (food.doses[0] ? food.doses[0].dose_form_id : null);

                    var selectedDose = getEntryDose(food, item);
                    var doseAmount = selectedDose ? parseFloat(selectedDose.amount) : 1;
                    if (!Number.isFinite(doseAmount)) doseAmount = 1;

                    var nutrition = calculateEntryNutrition(item, food.quant, doseAmount);
                    food.calories_per_unit = nutrition.calories;
                    food.carb_per_unit = nutrition.carb;
                    food.protein_per_unit = nutrition.protein;
                    food.fat_per_unit = nutrition.fat;
                    food.fiber_per_unit = nutrition.fiber;
                    food.full_nutrition = nutrition.full_nutrition;
                    food.item_data = item;
                    food.dose_formatted = formatSelectedDose(food, item);

                    return food;
                }) : [];

                // Rebuild exchange usage from the actual saved entries so the selected
                // dose amount is always respected. Normal-food mode does not use this.
                usedServings = {};
                if (dietPlanType === 'exchange_lists') {
                    sessionFoods.forEach(function(entry) {
                        var day = entry.day_no || 0;
                        var cat = entry.food_category_id;
                        var servings = getEntryServings(entry);
                        if (!usedServings[day]) usedServings[day] = {};
                        usedServings[day][cat] = (parseFloat(usedServings[day][cat]) || 0) + servings;
                    });
                } else {
                    var dbUsedServings = @json($usedServings ?? []);
                    usedServings = dbUsedServings && Object.keys(dbUsedServings).length ? dbUsedServings : {};
                }

                var days = entryType === 'specific_days' ? [1, 2, 3, 4, 5, 6, 7] : [0];
                days.forEach(function(day) {
                    if (!usedServings[day]) usedServings[day] = {};
                    for (var cat in servingCounts) {
                        if (servingCounts.hasOwnProperty(cat) && typeof usedServings[day][cat] === 'undefined') {
                            usedServings[day][cat] = 0;
                        }
                    }
                });

                setTimeout(function() {
                    updateUI();
                }, 100);
            } catch (e) {
                console.error('Error in loadFromSession:', e);
                // Keep the server-loaded state intact. An exception must never turn
                // an existing diet plan into an empty submission.
                if (!Array.isArray(sessionFoods)) sessionFoods = [];
                if (!usedServings || typeof usedServings !== 'object') usedServings = {};
            }
        }

        function saveToSession() {
            try {
                var foodsToSave = sessionFoods.map(function(f) {
                    return {
                        id: f.id,
                        item_id: f.item_id,
                        name: f.name,
                        ar_name: f.ar_name || '',
                        food_category_id: f.food_category_id,
                        meal_id: f.meal_id,
                        quant: parseFloat(f.quant) || 0,
                        day_no: f.day_no || 0,
                        dose_form_id: f.dose_form_id || null,
                        doses: f.doses || [],
                        serving_counts: f.serving_counts || {}
                    };
                });

                sessionStorage.setItem(sessionKey + '.foods', JSON.stringify(foodsToSave));
                sessionStorage.setItem(sessionKey + '.used_servings', JSON.stringify(usedServings));
            } catch (e) {
                console.error('Error in saveToSession:', e);
            }
        }

        // ============================================
        // SERVING MANAGEMENT
        // ============================================
        function getUsed(day, cat) {
            var dayKey = day || 0;
            if (!usedServings[dayKey]) usedServings[dayKey] = {};
            if (!usedServings[dayKey][cat]) usedServings[dayKey][cat] = 0;
            return parseFloat(usedServings[dayKey][cat]) || 0;
        }

        function setUsed(day, cat, val) {
            var dayKey = day || 0;
            if (!usedServings[dayKey]) usedServings[dayKey] = {};
            usedServings[dayKey][cat] = Math.max(0, parseFloat(val) || 0);
            saveToSession();
            updateServingDisplay();
        }

        function addUsed(day, cat, amount) {
            var dayKey = day || 0;
            if (!usedServings[dayKey]) usedServings[dayKey] = {};
            var current = parseFloat(usedServings[dayKey][cat]) || 0;
            usedServings[dayKey][cat] = current + parseFloat(amount);
            saveToSession();
            updateServingDisplay();
            return usedServings[dayKey][cat];
        }

        function getCurrentDayKey() {
            if (entryType === 'specific_days') {
                return parseInt(currentDay) || 1;
            }

            return 0;
        }

        function getCurrentDayFoods() {
            var currentDay = getCurrentDayKey();
            // Use sessionFoods directly
            return sessionFoods.filter(function(f) {
                return f.day_no == currentDay || f.day_no == 0;
            });
        }

        function groupFoods(foods) {
            var grouped = {};
            console.log('Grouping foods:', foods);
            foods.forEach(function(food) {
                var key = food.item_id + '|' + food.name + '|' + (food.dose_form_id || '');
                if (!grouped[key]) {
                    grouped[key] = {
                        name: food.name,
                        ar_name: food.ar_name,
                        doses: food.doses || [],
                        dose_form_id: food.dose_form_id || null,
                        dose_formatted: food.dose_formatted || formatSelectedDose(food, food.item_data ||
                            findSelectedItem(food.food_category_id, food.item_id)),
                        quant: 0,
                        calories: 0,
                        carb: 0,
                        protein: 0,
                        fat: 0,
                        fiber: 0,
                        count: 0,
                        ids: []
                    };
                }
                var g = grouped[key];

                g.quant += food.quant || 0;
                g.calories += food.calories_per_unit || 0;
                g.carb += food.carb_per_unit || 0;
                g.protein += food.protein_per_unit || 0;
                g.fat += food.fat_per_unit || 0;
                g.fiber += food.fiber_per_unit || 0;
                g.count++;
                g.ids.push(food.id);

                if (g.count > 1) {
                    g.dose_formatted = g.doses.length > 0 ? formatDosesForDisplay(g.doses.filter(function(d) {
                        return String(d.dose_form_id) === String(food.dose_form_id);
                    }), g.quant) : '-';
                }
            });
            return grouped;
        }

        // ============================================
        // UI UPDATE FUNCTIONS
        // ============================================
        function renderMeals() {
            var foods = getCurrentDayFoods();
            var meals = {
                1: [],
                2: [],
                3: [],
                4: [],
                5: []
            };

            foods.forEach(function(f) {
                if (meals[f.meal_id]) meals[f.meal_id].push(f);
            });
            console.log(foods);
            for (var mealId = 1; mealId <= 5; mealId++) {
                var tbody = document.getElementById('meal-body-' + mealId);
                if (!tbody) continue;

                var grouped = groupFoods(meals[mealId]);
                var totals = {
                    cal: 0,
                    carb: 0,
                    protein: 0,
                    fat: 0,
                    fiber: 0
                };
                var html = '';

                if (Object.keys(grouped).length === 0) {
                    var colSpan = dietPlanType === 'macro_nutrients' ? 9 : 4;
                    html = '<tr><td colspan="' + colSpan +
                        '" class="text-center text-gray-500 py-4">No foods added yet</td></tr>';
                } else {
                    for (var key in grouped) {
                        var f = grouped[key];
                        totals.cal += f.calories || 0;
                        totals.carb += f.carb || 0;
                        totals.protein += f.protein || 0;
                        totals.fat += f.fat || 0;
                        totals.fiber += f.fiber || 0;

                        var badge = f.count > 1 ? ' <span class="text-xs text-gray-400">(x' + f.count + ')</span>' : '';
                        var doseDisplay = f.dose_formatted || '-';

                        html += '<tr>' +
                            '<td class="border px-2 py-1">' + f.name + ' - ' + f.ar_name + badge + '</td>' +
                            '<td class="border px-2 py-1 text-start text-xs text-purple-600">' + doseDisplay + '</td>' +
                            '<td class="border px-2 py-1 text-center">' + Math.round(f.quant * 10) / 10 + '</td>';
                        if (dietPlanType === 'macro_nutrients') {
                            html +=
                                '<td class="border px-2 py-1 text-right">' + Math.round(f.calories || 0) + '</td>' +
                                '<td class="border px-2 py-1 text-right">' + Math.round(f.carb || 0) + '</td>' +
                                '<td class="border px-2 py-1 text-right">' + Math.round(f.protein || 0) + '</td>' +
                                '<td class="border px-2 py-1 text-right">' + Math.round(f.fat || 0) + '</td>' +

                                '<td class="border px-2 py-1 text-right">' + Math.round(f.fiber || 0) + '</td>';
                        }
                        html += '<td class="border px-2 py-1 text-center">' +
                            '<button onclick="removeGrouped(' + JSON.stringify(f.ids) +
                            ')" class="text-red-600 hover:text-red-800">Remove</button>' +
                            '</td></tr>';
                    }
                }
                tbody.innerHTML = html;

                // Meal-total cells exist only in macro_nutrients mode.
                if (dietPlanType === 'macro_nutrients') {
                    var totalCal = document.getElementById('meal-total-cal-' + mealId);
                    var totalCarb = document.getElementById('meal-total-carb-' + mealId);
                    var totalProtein = document.getElementById('meal-total-protein-' + mealId);
                    var totalFat = document.getElementById('meal-total-fat-' + mealId);
                    var totalFiber = document.getElementById('meal-total-fiber-' + mealId);

                    if (totalCal) totalCal.textContent = Math.round(totals.cal || 0);
                    if (totalCarb) totalCarb.textContent = Math.round(totals.carb || 0);
                    if (totalProtein) totalProtein.textContent = Math.round(totals.protein || 0);
                    if (totalFat) totalFat.textContent = Math.round(totals.fat || 0);
                    if (totalFiber) totalFiber.textContent = Math.round(totals.fiber || 0);
                }
            }
            updateTotals();
            if (dietPlanType === 'exchange_lists') {
                updateServingDisplay();
            }
        }

        function updateTotals() {
            var foods = getCurrentDayFoods();
            var totals = {
                cal: 0,
                carb: 0,
                protein: 0,
                fat: 0,
                fiber: 0
            };

            foods.forEach(function(f) {
                totals.cal += f.calories_per_unit || 0;
                totals.carb += f.carb_per_unit || 0;
                totals.protein += f.protein_per_unit || 0;
                totals.fat += f.fat_per_unit || 0;
                totals.fiber += f.fiber_per_unit || 0;
            });

            if (dietPlanType === 'macro_nutrients') {
                var propMap = {
                    'carbs': 'carb',
                    'protein': 'protein',
                    'fat': 'fat',
                    'fiber': 'fiber',
                    'calories': 'cal'
                };

                ['carbs', 'protein', 'fat', 'fiber', 'calories'].forEach(function(type) {
                    var el = document.getElementById('current-' + type);
                    if (el) {
                        var value = totals[propMap[type]] || 0;
                        el.textContent = Math.round(value);
                    }
                });

                updateProgress('progress-carbs', totals.carb, targetCarbs);
                updateProgress('progress-protein', totals.protein, targetProtein);
                updateProgress('progress-fat', totals.fat, targetFat);
                updateProgress('progress-fiber', totals.fiber, targetFiber);
                updateProgress('progress-calories', totals.cal, targetCalories);
            } else {
                updateServingDisplay();
                var currentDay = getCurrentDayKey();

                for (var cat in servingCounts) {
                    if (!servingCounts.hasOwnProperty(cat)) continue;

                    var used = getUsed(currentDay, cat);
                    var available = parseFloat(servingCounts[cat]) || 0;

                    var el = document.getElementById('current-servings-' + cat);
                    if (el) el.textContent = Math.round(used);

                    var bar = document.getElementById('serving-progress-' + cat);
                    if (bar) {
                        var pct = available > 0 ? (used / available) * 100 : 0;
                        bar.style.width = Math.min(100, pct) + '%';
                        bar.className = 'rounded-full h-2 transition-all duration-500 ' +
                            (pct > 100 ? 'bg-red-600' : 'bg-blue-600');
                    }

                    var usedEl = document.getElementById('serving-used-' + cat);
                    if (usedEl) usedEl.textContent = Math.round(used);
                }
            }
        }

        function updateProgress(id, current, target) {
            var el = document.getElementById(id);
            if (el) {
                var pct = target > 0 ? (current / target) * 100 : 0;
                el.style.width = Math.min(100, pct) + '%';
                el.className = 'rounded-full h-2 transition-all duration-500 ' +
                    (pct > 100 ? 'bg-red-600' : pct > 80 ? 'bg-yellow-600' : 'bg-blue-600');
            }
        }

        function updateServingDisplay() {
            var currentDay = getCurrentDayKey();
            for (var cat in servingCounts) {
                if (!servingCounts.hasOwnProperty(cat)) continue;

                var used = getUsed(currentDay, cat);
                var available = parseFloat(servingCounts[cat]) || 0;

                var usedEl = document.getElementById('serving-used-' + cat);
                if (usedEl) usedEl.textContent = Math.round(used * 10) / 10;

                var bar = document.getElementById('serving-progress-' + cat);
                if (bar) {
                    var pct = available > 0 ? (used / available) * 100 : 0;
                    bar.style.width = Math.min(100, pct) + '%';
                    bar.className = 'bg-blue-600 rounded-full h-2 transition-all duration-500 ' +
                        (pct > 100 ? 'bg-red-600' : 'bg-blue-600');
                }

                var currentEl = document.getElementById('current-servings-' + cat);
                if (currentEl) currentEl.textContent = Math.round(used * 10) / 10;
            }
        }

        function updateDoseDisplay() {
            var doseDisplay = document.getElementById('dose-info-display');
            if (!doseDisplay) return;

            var catId = document.getElementById('food_category_id');
            var itemId = document.getElementById('item_id');
            var doseFormSelect = document.getElementById('dose_form_id');
            var qty = document.getElementById('quant');

            if (!catId || !itemId || !doseFormSelect || !qty) {
                doseDisplay.classList.add('hidden');
                return;
            }

            var catIdValue = catId.value;
            var itemIdValue = itemId.value;
            var selectedOption = doseFormSelect.options[doseFormSelect.selectedIndex];
            var qtyValue = parseFloat(qty.value);

            if (!catIdValue || !itemIdValue || !selectedOption || !selectedOption.value) {
                doseDisplay.classList.add('hidden');
                return;
            }

            var item = findSelectedItem(catIdValue, itemIdValue);
            if (!item) {
                doseDisplay.classList.add('hidden');
                return;
            }

            // Get the amount from the selected option's data attribute
            var doseAmount = parseFloat(selectedOption.dataset.amount);
            var totalAmount = qtyValue / doseAmount;

            var formName = selectedOption.textContent.trim() || 'Unknown';
            var doseStr = formatAmount(qtyValue) + ' ' + formName;
            if (dietPlanType === 'exchange_lists') {
                doseStr += ' (' + formatAmount(totalAmount) + ' serving' + (Math.abs(totalAmount - 1) < 0.0001 ? '' : 's') +
                    ')';
            }

            doseDisplay.textContent = 'Selected Dose: ' + doseStr;
            doseDisplay.classList.remove('hidden');

            console.log('Dose display updated:', {
                doseAmount: doseAmount,
                qtyValue: qtyValue,
                totalAmount: totalAmount,
                doseStr: doseStr
            });
        }

        function updateDayIndicator(day) {
            var el = document.getElementById('dayIndicator');
            if (!el) return;
            if (entryType == 'specific_days') {
                var name = dayNames[day] || 'Day ' + day;
                el.innerHTML = '<span class="text-blue-800 font-semibold">Showing foods for: ' + name +
                    '</span> <button onclick="window.showAllDays()" class="ml-2 text-sm text-blue-600 hover:text-blue-800 underline">View All Days</button>';
            } else {
                el.innerHTML = '<span class="text-green-800 font-semibold">Showing foods for: All Week Days</span>';
            }
        }

        // ============================================
        // DAY SELECTOR FUNCTIONS
        // ============================================
        function switchDay(dayNo) {

            dayNo = parseInt(dayNo) || 1;

            // Keep both day variables synchronized.
            currentDay = dayNo;
            selectedDay = dayNo;

            // Update hidden selected day.
            const selectedDayInput = document.getElementById('selected_day_value');

            if (selectedDayInput) {
                selectedDayInput.value = dayNo;
            }

            // Update day dropdown.
            const daySelect = document.getElementById('day_no');

            if (daySelect) {
                daySelect.value = dayNo;
            }

            // Persist the selected day.
            sessionStorage.setItem(sessionKey + '.selected_day', dayNo);

            // Update day selector buttons
            const daySelectorBtns = document.querySelectorAll('.day-selector-btn');
            daySelectorBtns.forEach(btn => {
                const btnDay = parseInt(btn.dataset.day);
                if (btnDay === dayNo) {
                    btn.classList.remove('btn-outline-primary');
                    btn.classList.add('btn-primary', 'text-white');
                } else {
                    btn.classList.remove('btn-primary', 'text-white');
                    btn.classList.add('btn-outline-primary');
                }
            });

            updateDayIndicator(dayNo);
            updateUI();
        }

        function updateDayBadges() {
            const entries = getEntries();
            const daySelectorBtns = document.querySelectorAll('.day-selector-btn');

            daySelectorBtns.forEach(btn => {
                const dayNo = parseInt(btn.dataset.day);
                const dayEntries = entries.filter(e => e.day_no == dayNo);
                const badge = document.getElementById('day-badge-' + dayNo);
                if (badge) {
                    badge.textContent = dayEntries.length;
                }
            });
        }

        // ============================================
        // SHOW ALL DAYS
        // ============================================
        window.showAllDays = function() {
            currentDay = 0;

            const daySelectorBtns = document.querySelectorAll('.day-selector-btn');
            daySelectorBtns.forEach(btn => {
                btn.classList.remove('btn-primary', 'text-white', 'active');
                btn.classList.add('btn-outline-primary');
            });

            const display = document.getElementById('currentDayDisplay');
            if (display) {
                display.textContent = 'All Days';
            }

            const daySelect = document.getElementById('day_no');
            if (daySelect) {
                daySelect.value = '';
            }

            const regularView = document.getElementById('regularView');
            const allDaysView = document.getElementById('allDaysView');
            if (regularView) regularView.classList.add('hidden');
            if (allDaysView) allDaysView.classList.remove('hidden');

            renderAllDaysView();
            updateUI();
        };

        window.backToDayView = function(dayNo) {
            const regularView = document.getElementById('regularView');
            const allDaysView = document.getElementById('allDaysView');
            if (regularView) regularView.classList.remove('hidden');
            if (allDaysView) allDaysView.classList.add('hidden');

            if (dayNo) {
                switchDay(dayNo);
            } else {
                switchDay(1);
            }
        };

        function renderAllDaysView() {
            const container = document.getElementById('allDaysContainer');
            const summary = document.getElementById('allDaysSummary');

            if (!container) return;

            // Use sessionFoods directly
            const entries = sessionFoods || [];
            console.log('=== RENDER ALL DAYS VIEW ===');
            console.log('Entries count:', entries.length);
            console.log('Entries:', entries);

            if (entries.length === 0) {
                container.innerHTML = '<div class="text-center text-muted py-4">No entries found for any day.</div>';
                if (summary) summary.innerHTML = '';
                return;
            }

            // Filter out unassigned entries (day_no == 0) if in specific_days mode
            let filteredEntries = entries;
            if (entryType === 'specific_days') {
                filteredEntries = entries.filter(e => e.day_no > 0);
            }

            if (filteredEntries.length === 0) {
                container.innerHTML =
                    '<div class="text-center text-muted py-4">No entries assigned to specific days.</div>';
                if (summary) summary.innerHTML = '';
                return;
            }

            // Group entries by day
            const entriesByDay = {};
            filteredEntries.forEach(entry => {
                const dayNo = entry.day_no || 0;
                if (!entriesByDay[dayNo]) entriesByDay[dayNo] = [];
                entriesByDay[dayNo].push(entry);
            });

            // Build summary
            let summaryHtml = '<div class="row">';
            for (const dayNo in entriesByDay) {
                const dayEntries = entriesByDay[dayNo];
                const dayName = dayNo == 0 ? 'Unassigned' : (dayNames[dayNo] || 'Day ' + dayNo);
                // Use parseFloat to ensure numeric values
                const totalQuant = dayEntries.reduce((sum, e) => sum + (dietPlanType === 'exchange_lists' ?
                    getEntryServings(e) : (parseFloat(e.quant) || 0)), 0);
                const totalCal = dayEntries.reduce((sum, e) => sum + parseFloat(e.calories_per_unit || 0), 0);
                summaryHtml += `
        <div class="col-md-3 col-sm-6 mb-2">
            <div class="bg-white p-2 rounded border">
                <strong>${dayName}</strong>
                <span class="badge badge-primary float-right">${dayEntries.length} items</span>
                <br>
                <small class="text-muted">Total: ${totalQuant.toFixed(2)} | ${Math.round(totalCal)} kcal</small>
            </div>
        </div>
        `;
            }
            summaryHtml += '</div>';
            if (summary) summary.innerHTML = summaryHtml;

            // Build day-wise meal tables
            let html = '';
            const sortedDays = Object.keys(entriesByDay).sort((a, b) => parseInt(a) - parseInt(b));
            const meals = {
                1: 'Breakfast',
                2: 'Snack 1',
                3: 'Lunch',
                4: 'Snack 2',
                5: 'Dinner'
            };

            sortedDays.forEach(dayNo => {
                const dayEntries = entriesByDay[dayNo];
                const dayName = dayNo == 0 ? 'Unassigned' : (dayNames[dayNo] || 'Day ' + dayNo);

                html += `<div class="day-group mb-4 border rounded p-3 bg-white">`;
                html +=
                    `<h6 class="font-bold text-blue-700 border-b pb-2 mb-2"><i class="fas fa-calendar-day"></i> ${dayName}</h6>`;

                let dayTotal = 0;

                for (const mealId in meals) {
                    const mealEntries = dayEntries.filter(e => e.meal_id == parseInt(mealId));
                    if (mealEntries.length === 0) continue;

                    let mealTotal = 0;
                    html += `<div class="ml-2 mb-3">`;
                    html += `<strong class="text-sm text-gray-600">${meals[mealId]}:</strong>`;
                    html += `<table class="w-full border-collapse border border-gray-300 text-sm mt-1">`;
                    html += `<thead class="bg-gray-100"><tr>
                    <th class="border px-2 py-1 text-left">Food</th>
                    <th class="border px-2 py-1 text-left">Dose</th>
                    <th class="border px-2 py-1 text-center">Quant</th>
                    <th class="border px-2 py-1 text-center">Cal</th>
                </tr></thead><tbody>`;

                    mealEntries.forEach(entry => {
                        const item = findSelectedItem(entry.food_category_id, entry.item_id);
                        if (!item) return;

                        const quant = parseFloat(entry.quant || 0);
                        const servingEquivalent = getEntryServings(entry);
                        mealTotal += dietPlanType === 'exchange_lists' ? servingEquivalent : quant;

                        let doseDisplay = formatSelectedDose(entry, item);

                        const calories = parseFloat(entry.calories_per_unit || 0);

                        html += `<tr>
                        <td class="border px-2 py-1">${item.name}</td>
                        <td class="border px-2 py-1 text-center text-xs text-purple-600">${doseDisplay}</td>
                        <td class="border px-2 py-1 text-center">${quant.toFixed(2)}</td>
                        <td class="border px-2 py-1 text-center">${Math.round(calories)}</td>
                    </tr>`;
                    });

                    html += `</tbody><tfoot class="bg-gray-50 font-bold">
                    <tr><td class="border px-2 py-1">Total</td>
                    <td class="border px-2 py-1"></td>
                    <td class="border px-2 py-1 text-center">${mealTotal.toFixed(2)}</td>
                    <td class="border px-2 py-1 text-center">${Math.round(mealTotal)}</td></tr>
                </tfoot></table>`;
                    html += `</div>`;
                    dayTotal += mealTotal;
                }

                html +=
                    `<div class="text-right font-bold text-blue-600 mt-2">Day Total: ${dayTotal.toFixed(2)}</div>`;
                html += `</div>`;
            });

            container.innerHTML = html;
        }

        function getEntries() {
            // First try to get from sessionFoods (in-memory) - this is the primary source
            if (sessionFoods && sessionFoods.length > 0) {
                console.log('getEntries: Returning from sessionFoods, count:', sessionFoods.length);
                return sessionFoods;
            }

            // If sessionFoods is empty, try to load from sessionStorage
            try {
                // Try the new format first
                const data = JSON.parse(sessionStorage.getItem(sessionKey + '.foods') || 'null');
                if (data && Array.isArray(data) && data.length > 0) {
                    console.log('getEntries: Loaded from sessionStorage (.foods), count:', data.length);
                    sessionFoods = data; // Update sessionFoods
                    return data;
                }
            } catch (e) {
                console.error('Error loading from sessionStorage (.foods):', e);
            }

            // If all else fails, try the old format
            try {
                const data = JSON.parse(sessionStorage.getItem(sessionKey) || '{}');
                if (data.entries && data.entries.length > 0) {
                    console.log('getEntries: Loaded from sessionStorage (old format), count:', data.entries.length);
                    sessionFoods = data.entries; // Update sessionFoods
                    return data.entries;
                }
            } catch (e) {
                console.error('Error loading from sessionStorage (old format):', e);
            }

            console.log('getEntries: No entries found, returning empty array');
            return [];
        }

        function updateUI() {
            renderMeals();
            updateServingDisplay();
            updateDayBadges();
            updateSummary();
        }

        function updateSummary() {
            const entries = getEntries();
            let filtered = entries;

            if (entryType === 'specific_days' && currentDay > 0) {
                filtered = entries.filter(e => e.day_no == currentDay);
            }

            let used = 0;
            filtered.forEach(entry => {
                used += dietPlanType === 'exchange_lists' ? getEntryServings(entry) : (parseFloat(entry.quant) ||
                    0);
            });

            const totalServings = Object.values(servingCounts).reduce((a, b) => a + Number(b), 0);
            const remaining = totalServings - used;

            const usedDisplay = document.getElementById('usedDisplay');
            const remainingDisplay = document.getElementById('remainingDisplay');
            const totalEntriesBadge = document.getElementById('totalEntriesBadge');
            const dailySummary = document.getElementById('dailySummary');

            if (usedDisplay) usedDisplay.textContent = used.toFixed(1);
            if (remainingDisplay) {
                remainingDisplay.textContent = remaining.toFixed(1);
                if (remaining < 0) {
                    remainingDisplay.style.color = 'red';
                    if (dailySummary) dailySummary.className = 'alert alert-danger';
                } else if (remaining === 0) {
                    remainingDisplay.style.color = 'orange';
                    if (dailySummary) dailySummary.className = 'alert alert-warning';
                } else {
                    remainingDisplay.style.color = 'green';
                    if (dailySummary) dailySummary.className = 'alert alert-success';
                }
            }
            if (totalEntriesBadge) {
                totalEntriesBadge.textContent = 'Total Entries: ' + entries.length;
            }
        }

        // ============================================
        // CORE FUNCTIONS - ADD, REMOVE, CLEAR
        // ============================================
        // function addFoodToSession(e) {
        //     e.preventDefault();

        //     var catId = document.getElementById('food_category_id').value;
        //     var itemId = document.getElementById('item_id').value;
        //     var doseFormId = document.getElementById('dose_form_id').value;
        //     var quant = parseFloat(document.getElementById('quant').value);
        //     var mealId = parseInt(document.getElementById('meal_id').value);
        //     var dayNo = entryType == 'specific_days' ? parseInt(document.getElementById('day_no').value) : 0;

        //     if (!catId || !itemId || !doseFormId || !quant || !mealId) {
        //         showNotification('Please fill in all fields', 'error');
        //         return;
        //     }

        //     var selected = findSelectedItem(catId, itemId);
        //     if (!selected) {
        //         showNotification('Food item not found', 'error');
        //         return;
        //     }

        //     var doses = selected.exchange_list_item_doses || selected.food_doses || [];
        //     var selectedDose = doses.find(function(d) {
        //         return d.dose_form_id == doseFormId || d.id == doseFormId;
        //     });

        //     if (!selectedDose) {
        //         showNotification('Selected dose not found', 'error');
        //         return;
        //     }

        //     console.log('Selected dose:', selectedDose);
        //     var doseOption = document.getElementById('dose_form_id')
        //         .options[document.getElementById('dose_form_id').selectedIndex];

        //     var doseAmount = parseFloat(doseOption.dataset.amount);

        //     console.log('Selected dose amount:', doseAmount);


        //     var totalAmount = quant * (Number.isFinite(doseAmount) ? doseAmount : 1);

        //     // ... calculate nutrition ...

        //     // Create dose data WITH amount
        //     var doseData = {
        //         id: selectedDose.id,
        //         dose_form_id: selectedDose.dose_form_id,
        //         amount: doseAmount, // ✅ Store the amount
        //         dose_form: selectedDose.dose_form || null
        //     };

        //     // ... rest of the code ...
        // }
        function addFoodToSession(e) {
            e.preventDefault();

            var catId = document.getElementById('food_category_id').value;
            var itemId = document.getElementById('item_id').value;
            var doseFormId = document.getElementById('dose_form_id').value;
            var quant = parseFloat(document.getElementById('quant').value);
            var mealId = parseInt(document.getElementById('meal_id').value);
            var dayNo = entryType == 'specific_days' ? parseInt(document.getElementById('day_no').value) : 0;

            if (!catId || !itemId || !doseFormId || !quant || !mealId) {
                showNotification('Please fill in all fields', 'error');
                return;
            }

            var selected = findSelectedItem(catId, itemId);
            if (!selected) {
                showNotification('Food item not found', 'error');
                return;
            }

            var doses = selected.exchange_list_item_doses || selected.food_doses || [];
            var selectedDose = doses.find(function(d) {
                return d.dose_form_id == doseFormId || d.id == doseFormId;
            });

            if (!selectedDose) {
                showNotification('Selected dose not found', 'error');
                return;
            }

            console.log('Selected dose:', selectedDose);
            var doseOption = document.getElementById('dose_form_id')
                .options[document.getElementById('dose_form_id').selectedIndex];

            var doseAmount = parseFloat(doseOption.dataset.amount);

            console.log('Selected dose amount:', doseAmount);

            var totalAmount = quant / doseAmount;

            // Calculate nutrition based on quantity
            var nutrition = calculateEntryNutrition(selected, quant, doseAmount);

            // Create dose data WITH amount
            var doseData = {
                id: selectedDose.id,
                dose_form_id: selectedDose.dose_form_id,
                amount: doseAmount, // ✅ Store the amount
                dose_form: selectedDose.dose_form || null
            };

            // Calculate serving counts for exchange_lists
            var servingCountsForItem = {};
            if (dietPlanType === 'exchange_lists') {
                var servingTypes = [
                    'starch_serv_count', 'veg_serv_count', 'fruits_serv_count',
                    'legumes_serv_count', 'meat_serv_count', 'milk_serv_count', 'fat_serv_count'
                ];
                var totalServings = 0;
                servingTypes.forEach(function(type) {
                    var servCount = parseFloat(selected[type]) || 0;
                    if (servCount > 0) {
                        var equivalent = servCount * totalAmount;
                        servingCountsForItem[type] = equivalent;
                        totalServings += equivalent;
                    }
                });

                // Check if adding would exceed available servings
                var currentUsed = getUsed(dayNo, catId);
                var available = parseFloat(servingCounts[catId]) || 0;

                if (currentUsed + totalServings > available) {
                    showNotification(
                        'Warning: Adding this will exceed available servings (' +
                        (currentUsed + totalServings).toFixed(1) + ' / ' + available + ')',
                        'warning'
                    );
                }

                // Update used servings
                addUsed(dayNo, catId, totalServings);
            }

            // Create food entry object
            var foodEntry = {
                id: Date.now() + Math.random(), // Unique ID
                item_id: selected.id,
                name: selected.name,
                ar_name: selected.ar_name || '',
                food_category_id: catId,
                meal_id: mealId,
                quant: quant,
                day_no: dayNo,
                dose_form_id: selectedDose.dose_form_id || selectedDose.id,
                doses: [doseData],
                serving_counts: servingCountsForItem,

                // Calculated nutrition per unit (multiplied by quantity)
                calories_per_unit: nutrition.calories,
                carb_per_unit: nutrition.carb,
                protein_per_unit: nutrition.protein,
                fat_per_unit: nutrition.fat,
                fiber_per_unit: nutrition.fiber,
                full_nutrition: nutrition.full_nutrition,

                // Store item data for reference
                item_data: selected,

                // Format dose for display
                dose_formatted: formatSelectedDose({
                    quant: quant,
                    dose_form_id: doseData.dose_form_id,
                    doses: [doseData]
                }, selected)
            };

            console.log('New food entry:', foodEntry);

            // Add to session foods array
            sessionFoods.push(foodEntry);

            // Save to session storage
            saveToSession();

            // Update UI
            updateUI();

            // Show success notification
            showNotification(
                selected.name + ' added to ' + getMealName(mealId) + ' successfully!',
                'success'
            );

            // Reset form (keep category and meal for faster entry)
            document.getElementById('item_search').value = '';
            document.getElementById('item_id').value = '';
            document.getElementById('dose_form_id').innerHTML = '<option value="">-- Select Dose --</option>';
            document.getElementById('dose_form_id').disabled = true;
            document.getElementById('quant').value = '1';
            var doseDisplay = document.getElementById('dose-info-display');
            if (doseDisplay) doseDisplay.classList.add('hidden');
        }

        // Helper function to get meal name
        function getMealName(mealId) {
            var meals = {
                1: 'Breakfast',
                2: 'Snack 1',
                3: 'Lunch',
                4: 'Snack 2',
                5: 'Dinner'
            };
            return meals[mealId] || 'Meal';
        }

        function removeGrouped(ids) {
            if (!confirm('Remove these foods?')) return;

            var removed = sessionFoods.filter(function(f) {
                return ids.includes(f.id);
            });

            removed.forEach(function(f) {
                if (dietPlanType === 'exchange_lists') {
                    var servingTypes = [
                        'starch_serv_count', 'veg_serv_count', 'fruits_serv_count',
                        'legumes_serv_count', 'meat_serv_count', 'milk_serv_count', 'fat_serv_count'
                    ];
                    var totalServings = 0;
                    var item = findSelectedItem(f.food_category_id, f.item_id);
                    if (item) {
                        var doseAmount = getDoseAmount(f, item);
                        servingTypes.forEach(function(type) {
                            totalServings += (parseFloat(item[type]) || 0) * (parseFloat(f.quant) || 0) /
                                doseAmount;
                        });
                        var used = getUsed(f.day_no, f.food_category_id);
                        setUsed(f.day_no, f.food_category_id, Math.max(0, used - totalServings));
                    }
                }
            });

            sessionFoods = sessionFoods.filter(function(f) {
                return !ids.includes(f.id);
            });
            saveToSession();
            updateUI();
            showNotification('Foods removed', 'success');
        }

        function clearAllFoods() {
            var dayName = entryType == 'all_days' ? 'All Days' : (dayNames[selectedDay] || 'Day ' + selectedDay);
            if (!confirm('Clear all foods for ' + dayName + '?')) return;

            if (entryType == 'all_days') {
                sessionFoods = [];
                usedServings = {};
            } else {
                sessionFoods = sessionFoods.filter(function(f) {
                    return f.day_no != selectedDay;
                });
                if (usedServings[selectedDay]) delete usedServings[selectedDay];
            }
            saveToSession();
            updateUI();
            showNotification('Cleared!', 'warning');
        }

        // ============================================
        // MODAL FUNCTIONS
        // ============================================
        function populateAllDaysModal() {
            var tbody = document.getElementById('all-days-modal-body');
            if (!tbody) return;

            var dayNamesList = ['', 'Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
            var mealNames = ['', 'Breakfast', 'Snack 1', 'Lunch', 'Snack 2', 'Dinner'];

            // Use sessionFoods directly
            var entries = sessionFoods || [];
            console.log('=== POPULATE ALL DAYS MODAL ===');
            console.log('Entries count:', entries.length);

            if (!entries.length) {
                tbody.innerHTML = '<tr><td colspan="10" class="text-center text-gray-500 py-4">No foods added</td></tr>';
                return;
            }

            var grouped = {};
            entries.forEach(function(f) {
                var day = f.day_no == 0 ? 'All Days' : dayNamesList[f.day_no] || 'Day ' + f.day_no;
                if (!grouped[day]) grouped[day] = {};
                if (!grouped[day][f.meal_id]) grouped[day][f.meal_id] = [];
                grouped[day][f.meal_id].push(f);
            });

            var sorted = Object.keys(grouped).sort(function(a, b) {
                if (a == 'All Days') return -1;
                if (b == 'All Days') return 1;
                var order = {
                    Saturday: 1,
                    Sunday: 2,
                    Monday: 3,
                    Tuesday: 4,
                    Wednesday: 5,
                    Thursday: 6,
                    Friday: 7
                };
                return (order[a] || 0) - (order[b] || 0);
            });

            var html = '';
            sorted.forEach(function(day) {
                var meals = grouped[day];
                for (var m = 1; m <= 5; m++) {
                    if (!meals[m] || !meals[m].length) continue;
                    var foodGroups = {};
                    meals[m].forEach(function(f) {
                        var key = f.item_id + '|' + f.name;
                        if (!foodGroups[key]) {
                            foodGroups[key] = {
                                name: f.name,
                                ar_name: f.ar_name,
                                quant: 0,
                                calories: 0,
                                carb: 0,
                                protein: 0,
                                fat: 0,
                                fiber: 0,
                                count: 0,
                                doses: f.doses || [],
                                dose_formatted: f.dose_formatted || '-'
                            };
                        }
                        var g = foodGroups[key];
                        g.quant += parseFloat(f.quant || 0);
                        g.calories += parseFloat(f.calories_per_unit || 0);
                        g.carb += parseFloat(f.carb_per_unit || 0);
                        g.protein += parseFloat(f.protein_per_unit || 0);
                        g.fat += parseFloat(f.fat_per_unit || 0);
                        g.fiber += parseFloat(f.fiber_per_unit || 0);
                        g.count++;
                    });
                    for (var key in foodGroups) {
                        var f = foodGroups[key];
                        var badge = f.count > 1 ? ' <span class="text-xs text-gray-400">(x' + f.count + ')</span>' :
                            '';
                        var doseDisplay = f.dose_formatted || '-';
                        html += '<tr>' +
                            '<td class="border px-2 py-1">' + day + '</td>' +
                            '<td class="border px-2 py-1">' + mealNames[m] + '</td>' +
                            '<td class="border px-2 py-1">' + f.name + ' - ' + f.ar_name + badge + '</td>' +
                            '<td class="border px-2 py-1 text-center text-xs text-purple-600">' + doseDisplay +
                            '</td>' +
                            '<td class="border px-2 py-1 text-center">' + (f.quant || 0).toFixed(2) + '</td>' +
                            '<td class="border px-2 py-1 text-right">' + Math.round(f.calories || 0) + '</td>' +
                            '<td class="border px-2 py-1 text-right">' + Math.round(f.carb || 0) + '</td>' +
                            '<td class="border px-2 py-1 text-right">' + Math.round(f.protein || 0) + '</td>' +
                            '<td class="border px-2 py-1 text-right">' + Math.round(f.fat || 0) + '</td>';
                        if (dietPlanType === 'macro_nutrients') {
                            html += '<td class="border px-2 py-1 text-right">' + Math.round(f.fiber || 0) + '</td>';
                        }
                        html += '</tr>';
                    }
                }
            });

            tbody.innerHTML = html ||
                '<tr><td colspan="10" class="text-center text-gray-500 py-4">No foods added</td></tr>';
        }

        function showAllDaysModal() {
            var modal = document.getElementById('allDaysModal');
            if (modal) {
                modal.classList.remove('hidden');
                populateAllDaysModal();
            }
        }

        function closeAllDaysModal() {
            var modal = document.getElementById('allDaysModal');
            if (modal) {
                modal.classList.add('hidden');
            }
        }

        // ============================================
        // NOTIFICATION
        // ============================================
        function showNotification(msg, type) {
            var colors = {
                success: 'bg-green-500',
                error: 'bg-red-500',
                info: 'bg-blue-500',
                warning: 'bg-yellow-500'
            };
            var el = document.createElement('div');
            el.className = 'fixed top-4 right-4 ' + (colors[type] || 'bg-gray-500') +
                ' text-white px-6 py-3 rounded-lg shadow-lg z-50 transition-all duration-500 transform translate-x-full';
            el.textContent = msg;
            document.body.appendChild(el);
            setTimeout(function() {
                el.classList.remove('translate-x-full');
            }, 100);
            setTimeout(function() {
                el.classList.add('translate-x-full');
                setTimeout(function() {
                    el.remove();
                }, 500);
            }, 3000);
        }

        // ============================================
        // MEAL TABS
        // ============================================
        function setupMealTabs() {
            document.querySelectorAll('.meal-tab').forEach(function(tab) {
                tab.addEventListener('click', function(e) {
                    e.preventDefault();
                    var id = this.dataset.meal;
                    document.querySelectorAll('.meal-tab').forEach(function(t) {
                        t.classList.remove('text-blue-600', 'border-b-2', 'border-blue-600');
                    });
                    this.classList.add('text-blue-600', 'border-b-2', 'border-blue-600');
                    document.querySelectorAll('.meal-table').forEach(function(t) {
                        t.classList.add('hidden');
                    });
                    var el = document.getElementById('meal-' + id);
                    if (el) el.classList.remove('hidden');
                });
            });
        }

        // ============================================
        // SUBMIT DIET PLAN
        // ============================================
        function submitDietPlan(e) {
            if (!confirm('Update this diet plan?')) {
                e.preventDefault();
                return false;
            }
            if (!sessionFoods.length) {
                if (!confirm('No foods have been added yet. Update anyway?')) {
                    e.preventDefault();
                    return false;
                }
            }
            var payloadInput = document.getElementById('foods_payload');
            if (!payloadInput) {
                e.preventDefault();
                alert('Unable to prepare the diet plan data. Please refresh the page and try again.');
                return false;
            }

            // Submit the complete current edit state, including dose_form_id and quant.
            var payloadFoods = sessionFoods.map(function(f) {
                return {
                    id: f.id || null,
                    item_id: f.item_id,
                    name: f.name || '',
                    ar_name: f.ar_name || '',
                    food_category_id: f.food_category_id,
                    meal_id: f.meal_id,
                    day_no: f.day_no || 0,
                    quant: parseFloat(f.quant) || 0,
                    dose_form_id: f.dose_form_id || null,
                    doses: f.doses || [],
                    calories_per_unit: parseFloat(f.calories_per_unit) || 0,
                    carb_per_unit: parseFloat(f.carb_per_unit) || 0,
                    protein_per_unit: parseFloat(f.protein_per_unit) || 0,
                    fat_per_unit: parseFloat(f.fat_per_unit) || 0,
                    fiber_per_unit: parseFloat(f.fiber_per_unit) || 0,
                    dose_info: f.dose_info || f.dose_formatted || ''
                };
            });

            payloadInput.value = JSON.stringify(payloadFoods);
            console.log('Submitting diet plan entries:', payloadFoods);
            return true;
        }

        // ============================================
        // DOM CONTENT LOADED - MAIN INITIALIZATION
        // ============================================
        document.addEventListener('DOMContentLoaded', function() {
            loadFromSession();
            saveToSession();

            var catSelect = document.getElementById('food_category_id');
            var daySelect = document.getElementById('day_no');
            var searchInput = document.getElementById('item_search');
            var itemSelect = document.getElementById('item_id');
            var datalist = document.getElementById('item_options');
            var doseFormSelect = document.getElementById('dose_form_id');
            var quantInput = document.getElementById('quant');
            var selectedDayInput = document.getElementById('selected_day_value');

            // Set initial current day
            if (entryType === 'specific_days') {

                const savedDay = parseInt(
                    sessionStorage.getItem(sessionKey + '.selected_day')
                );

                const initialDay = savedDay >= 1 && savedDay <= 7 ?
                    savedDay :
                    1;

                switchDay(initialDay);
                const display = document.getElementById('currentDayDisplay');
                if (display) display.textContent = dayNames[1] || 'Day 1';
            }

            // Day selector buttons
            const daySelectorBtns = document.querySelectorAll('.day-selector-btn');
            daySelectorBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const dayNo = parseInt(this.dataset.day);
                    const allDaysView = document.getElementById('allDaysView');
                    const regularView = document.getElementById('regularView');

                    if (allDaysView && !allDaysView.classList.contains('hidden')) {
                        if (regularView) regularView.classList.remove('hidden');
                        if (allDaysView) allDaysView.classList.add('hidden');
                    }
                    switchDay(dayNo);
                });
            });

            if (daySelect) {
                daySelect.addEventListener('change', function() {
                    selectedDay = parseInt(this.value);
                    if (selectedDayInput) selectedDayInput.value = selectedDay;
                    switchDay(selectedDay);
                    sessionStorage.setItem(sessionKey + '.selected_day', selectedDay);
                });
            }

            // ============================================
            // LOAD ITEMS
            // ============================================

            function resetItemSelection() {
                if (datalist) datalist.innerHTML = '';
                if (itemSelect) itemSelect.innerHTML = '<option value="">-- Select Item --</option>';

                if (doseFormSelect) {
                    doseFormSelect.innerHTML = '<option value="">-- Select Dose --</option>';
                    doseFormSelect.disabled = true;
                }

                if (searchInput) {
                    searchInput.value = '';
                    searchInput.disabled = true;
                }

                if (itemSelect) itemSelect.value = '';

                var doseDisplay = document.getElementById('dose-info-display');
                if (doseDisplay) doseDisplay.classList.add('hidden');
            }


            // Populate items for Macronutrients according to Main Category
            function populateMacroItems(mainCategoryId = 'all') {
                if (!searchInput || !itemSelect || !datalist || !doseFormSelect) return;

                resetItemSelection();

                var items = [];

                for (var mainId in foodsByCategoryMacro) {
                    if (!foodsByCategoryMacro.hasOwnProperty(mainId)) continue;

                    if (mainCategoryId !== 'all' && String(mainId) !== String(mainCategoryId)) {
                        continue;
                    }

                    var mainData = foodsByCategoryMacro[mainId];
                    var categories = mainData.food_categories || {};

                    for (var catId in categories) {
                        if (!categories.hasOwnProperty(catId)) continue;

                        var categoryItems = categories[catId].items || [];

                        categoryItems.forEach(function(item) {
                            if (item) {
                                item.food_category_id = item.food_category_id || catId;
                                items.push(item);
                            }
                        });
                    }
                }

                items.forEach(function(item) {
                    var displayName = item.name + ' - ' + (item.ar_name || '');
                    var categoryId = item.food_category_id;

                    var opt = document.createElement('option');
                    opt.value = displayName;
                    opt.dataset.id = item.id;
                    opt.dataset.categoryId = categoryId;
                    datalist.appendChild(opt);

                    var selOpt = document.createElement('option');
                    selOpt.value = item.id;
                    selOpt.textContent = displayName;
                    selOpt.dataset.categoryId = categoryId;
                    itemSelect.appendChild(selOpt);
                });

                searchInput.disabled = items.length === 0;
                searchInput.placeholder = items.length ?
                    'Type to search...' :
                    '-- No items available --';
            }


            // Main Category change - Macronutrients only
            var mainCategorySelect = document.getElementById('main_category_id');

            if (dietPlanType === 'macro_nutrients' && mainCategorySelect) {
                mainCategorySelect.addEventListener('change', function() {
                    populateMacroItems(this.value);
                });

                // Initially show all Macronutrients items
                populateMacroItems(mainCategorySelect.value || 'all');
            }


            // Food Category change - Exchange Lists only (existing behavior)
            if (dietPlanType === 'exchange_lists' && catSelect) {
                catSelect.addEventListener('change', function() {
                    var catId = this.value;

                    if (!searchInput || !itemSelect || !datalist || !doseFormSelect) return;

                    var items = [];
                    var dataSource = foodsByCategory;

                    for (var main in dataSource) {
                        var cats = dataSource[main].food_categories;

                        if (cats && cats[catId]) {
                            items = cats[catId].items || [];
                            break;
                        }
                    }

                    resetItemSelection();

                    if (catId && items.length) {
                        items.forEach(function(item) {
                            var displayName = item.name + ' - ' + (item.ar_name || '');

                            var opt = document.createElement('option');
                            opt.value = displayName;
                            opt.dataset.id = item.id;
                            datalist.appendChild(opt);

                            var selOpt = document.createElement('option');
                            selOpt.value = item.id;
                            selOpt.textContent = displayName;
                            itemSelect.appendChild(selOpt);
                        });

                        searchInput.disabled = false;
                        searchInput.placeholder = 'Type to search...';
                    } else {
                        searchInput.disabled = true;
                        searchInput.placeholder = '-- Select category first --';
                    }
                });
            }


            // Item selection - load doses
            // if (itemSelect) {
            //     itemSelect.addEventListener('change', function() {
            //         var itemId = this.value;
            //         var selectedOption = this.options[this.selectedIndex];

            //         var catId = dietPlanType === 'macro_nutrients'
            //             ? (selectedOption ? selectedOption.dataset.categoryId : '')
            //             : document.getElementById('food_category_id').value;

            //         // Keep the hidden food_category_id updated for Macronutrients
            //         if (dietPlanType === 'macro_nutrients') {
            //             var hiddenCategory = document.getElementById('food_category_id');
            //             if (hiddenCategory) hiddenCategory.value = catId || '';
            //         }

            //         if (!doseFormSelect) return;

            //         doseFormSelect.innerHTML = '<option value="">-- Select Dose --</option>';
            //         doseFormSelect.disabled = true;

            //         if (itemId && catId) {
            //             var item = findSelectedItem(catId, itemId);

            //             if (item) {
            //                 var doses = item.exchange_list_item_doses || item.food_doses || [];

            //                 if (doses.length > 0) {
            //                     doses.forEach(function(d) {
            //                         var option = document.createElement('option');
            //                         option.value = d.dose_form_id || d.id;

            //                         var formName = d.dose_form ? d.dose_form.name : 'Unknown';
            //                         var formArName = d.dose_form ? d.dose_form.ar_name : '';
            //                         var amount = parseFloat(d.amount);

            //                         option.textContent = formName + (formArName ? ' - ' + formArName : '');
            //                         option.dataset.amount = amount;
            //                         option.dataset.doseFormId = d.dose_form_id || d.id;

            //                         doseFormSelect.appendChild(option);
            //                     });

            //                     doseFormSelect.disabled = false;
            //                 }
            //             }
            //         }

            //         updateDoseDisplay();
            //     });
            // }
            // Item selection - load doses
            if (itemSelect) {
                itemSelect.addEventListener('change', function() {
                    var itemId = this.value;
                    var selectedOption = this.options[this.selectedIndex];

                    var catId = dietPlanType === 'macro_nutrients' ?
                        (selectedOption ? selectedOption.dataset.categoryId : '') :
                        (catSelect ? catSelect.value : '');

                    if (dietPlanType === 'macro_nutrients') {
                        var hiddenCategory = document.getElementById('food_category_id');
                        if (hiddenCategory) {
                            hiddenCategory.value = catId || '';
                        }
                    }

                    if (!doseFormSelect) return;

                    // Always clear the previous item's doses first
                    doseFormSelect.innerHTML = '<option value="">-- Select Dose --</option>';
                    doseFormSelect.value = '';
                    doseFormSelect.disabled = true;

                    if (!itemId) {
                        updateDoseDisplay();
                        return;
                    }

                    var item = null;

                    if (dietPlanType === 'macro_nutrients') {
                        // Find the selected food by ID across all main categories
                        for (var mainId in foodsByCategoryMacro) {
                            var categories = foodsByCategoryMacro[mainId].food_categories || {};

                            for (var categoryId in categories) {
                                var categoryItems = categories[categoryId].items || [];

                                item = categoryItems.find(function(food) {
                                    return food && String(food.id) === String(itemId);
                                });

                                if (item) break;
                            }

                            if (item) break;
                        }
                    } else {
                        // Preserve the original Exchange Lists lookup
                        item = findSelectedItem(catId, itemId);
                    }

                    if (item) {
                        var doses;

                        if (dietPlanType === 'macro_nutrients') {
                            doses = item.food_doses && item.food_doses.length ?
                                item.food_doses :
                                (item.exchange_list_item_doses || []);
                        } else {
                            doses = item.exchange_list_item_doses && item.exchange_list_item_doses.length ?
                                item.exchange_list_item_doses :
                                (item.food_doses || []);
                        }

                        if (doses.length > 0) {
                            doses.forEach(function(d) {
                                var option = document.createElement('option');

                                option.value = d.dose_form_id || d.id;

                                var formName = d.dose_form ? d.dose_form.name : 'Unknown';
                                var formArName = d.dose_form ? d.dose_form.ar_name : '';
                                var amount = parseFloat(d.amount);

                                option.textContent = formName + (formArName ? ' - ' + formArName :
                                    '');
                                option.dataset.amount = amount;
                                option.dataset.doseFormId = d.dose_form_id || d.id;

                                doseFormSelect.appendChild(option);
                            });

                            doseFormSelect.disabled = false;
                        } else {
                            var noDoseOption = document.createElement('option');
                            noDoseOption.value = '';
                            noDoseOption.textContent = 'No doses available for this item';
                            doseFormSelect.appendChild(noDoseOption);
                        }
                    }

                    updateDoseDisplay();
                });
            }
            if (doseFormSelect) {
                doseFormSelect.addEventListener('change', updateDoseDisplay);
            }

            if (searchInput) {
                searchInput.addEventListener('change', function() {
                    var val = this.value;
                    if (!itemSelect || !datalist) return;
                    var found = Array.from(datalist.options).find(function(opt) {
                        return opt.value === val;
                    });
                    itemSelect.value = found ? found.dataset.id : '';
                    if (!found) this.value = '';
                    var event = new Event('change');
                    itemSelect.dispatchEvent(event);
                    updateDoseDisplay();
                });
            }

            if (quantInput) {
                quantInput.addEventListener('input', updateDoseDisplay);
            }

            var storedDay = sessionStorage.getItem(sessionKey + '.selected_day');
            if (storedDay && daySelect) {
                daySelect.value = storedDay;
                selectedDay = parseInt(storedDay);
                switchDay(selectedDay);
            }

            setupMealTabs();
            updateUI();

            window.onclick = function(e) {
                var modal = document.getElementById('allDaysModal');
                if (e.target == modal && modal) {
                    closeAllDaysModal();
                }
            };

            if (dietPlanType === 'exchange_lists') {
                setTimeout(function() {
                    updateServingDisplay();
                }, 300);
            }
        });
    </script>
@endsection
