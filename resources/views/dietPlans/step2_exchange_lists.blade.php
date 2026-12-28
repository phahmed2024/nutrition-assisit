<?php
$role = [auth()->user()->role];
$layout = $role == 'admin' ? 'layout.main' : 'layout.inner';
?>

@extends('layout.main')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4>
                                <i class="fas fa-exchange-alt"></i> Exchange Lists - Step 2
                            </h4>
                            <div>
                                <span class="badge bg-info">Visit ID: {{ $visitId }}</span>
                                <span class="badge bg-warning" id="totalEntriesBadge">Total Entries: 0</span>
                                <span class="badge bg-success" id="sessionStatus">Session: Auto-Saved</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Plan Summary -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="alert alert-secondary">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <strong>Plan Type:</strong> Exchange Lists
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Entry Type:</strong>
                                            {{ $entryType === 'all_days' ? 'All Days' : 'Specific Days' }}
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Theraputic Diet:</strong> {{ $theraputicDietId ?? 'Not set' }}
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Total Calories:</strong>
                                            <span id="totalCalDisplay">{{ $total_cal ?? 0 }}</span> kcal
                                            <input type="hidden" id="totalCal" value="{{ $total_cal ?? 0 }}">
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Target Calories:</strong>
                                            <span id="targetCalDisplay">{{ $visit->target_calories ?? 0 }}</span> kcal
                                            <input type="hidden" id="targetCal" value="{{ $visit->target_calories ?? 0 }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>



                        <!-- Serving Counts Progress -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="alert alert-info" id="servingCountsAlert">
                                    <div class="row" id="servingCountsSummary">
                                        <div class="col-12">
                                            <strong>Serving Counts Progress:</strong>
                                            <div class="row mt-2" id="servingCountsDisplay">
                                                @foreach ($servingCounts ?? [] as $categoryId => $servings)
                                                    @if ($servings > 0)
                                                        @php
                                                            $category = $foodCategories->firstWhere('id', $categoryId);
                                                            $total = $servings;
                                                        @endphp
                                                        <div class="col-md-2 col-sm-4 mb-2">
                                                            <span
                                                                class="text-sm text-muted">{{ $category->name ?? 'Category ' . $categoryId }}:</span>
                                                            <strong class="text-primary"
                                                                id="current-servings-{{ $categoryId }}">0</strong>
                                                            <span class="text-sm text-muted">/
                                                                {{ number_format($servings, 1) }}</span>
                                                            <div class="w-100 bg-blue-200 rounded-full h-2 mt-1">
                                                                <div id="serving-progress-{{ $categoryId }}"
                                                                    class="bg-info rounded-full h-2 transition-all duration-500"
                                                                    style="width: 0%"></div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </div>
                                            @if (empty(array_filter($servingCounts ?? [])))
                                                <div class="text-center text-muted py-2">
                                                    <em>No serving counts configured for this diet plan.</em>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Daily Summary -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="alert alert-success" id="dailySummary">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                                        <span><strong id="dayNameDisplay">All Days</strong></span>
                                        <span>Total Used: <span id="usedDisplay">0</span></span>
                                        <span>Remaining: <span id="remainingDisplay">0</span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- AI Assistant Card (Exchange Lists) -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="card border-primary">
                                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0"><i class="fas fa-robot"></i> AI Diet Plan Assistant</h5>
                                        <small>Populates entries into Step 2 for your review</small>
                                    </div>
                                    <div class="card-body">
                                        <div class="row g-2 align-items-end">
                                            <div class="col-md-8">
                                                <label for="aiInstructionsInput" class="form-label mb-1">
                                                    Specialist Instructions / Preferences (optional)
                                                </label>
                                                <input type="text"
                                                    id="aiInstructionsInput"
                                                    class="form-control"
                                                    placeholder="e.g., High protein lunch, avoid dairy at dinner, distribute evenly across meals...">
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="checkbox" id="aiReplaceEntries" checked>
                                                    <label class="form-check-label" for="aiReplaceEntries">
                                                        Replace current
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-2 d-grid">
                                                <button type="button" class="btn btn-primary" id="generateAiBtn">
                                                    <i class="fas fa-magic"></i> Generate with AI
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Two Column Layout -->
                        <div class="row">

                        <!-- Two Column Layout -->
                        <div class="row">
                            <!-- Left Column: Add Entry Form -->
                            <div class="col-md-6">
                                <div class="card card-primary">
                                    <div class="card-header">
                                        <h5><i class="fas fa-plus-circle"></i> Add New Item</h5>
                                    </div>
                                    <div class="card-body">
                                        <form id="addEntryForm">
                                            <div class="row">
                                                <!-- Main Category -->
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label>Main Category <span class="text-danger">*</span></label>
                                                        <select class="form-control" id="mainCategorySelect" required>
                                                            <option value="all" selected>ALL</option>

                                                            @foreach ($exchangeListItemsByMainCategory as $mainCatId => $data)
                                                                <option value="{{ $mainCatId }}">
                                                                    {{ $data['main_category']->name ?? 'Category ' . $mainCatId }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Food Category -->
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label>Food Category <span class="text-danger">*</span></label>
                                                        <select class="form-control" id="foodCategorySelect" required>
                                                            <option value="all" selected>ALL</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Exchange List Item -->
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label>Item <span class="text-danger">*</span></label>
                                                        <select class="form-control" id="exchangeListItemSelect" required>
                                                            <option value="">Select Food Category First</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Dose Form -->
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Dose Form <span class="text-danger">*</span></label>
                                                        <select class="form-control" id="doseFormSelect" required disabled>
                                                            <option value="">Select Item First</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label>Qty <span class="text-danger">*</span></label>
                                                        <input type="number" class="form-control" id="quantInput"
                                                            value="1" min=".25" step="0.25" required>
                                                        <small class="text-muted">Dose units</small>
                                                    </div>
                                                </div>

                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label>Meal <span class="text-danger">*</span></label>
                                                        <select class="form-control" id="mealSelect" required>
                                                            <option value="">Select Meal</option>
                                                            @php $meals = App\Models\Meal::all(); @endphp
                                                            @foreach ($meals as $meal)
                                                                <option value="{{ $meal->id }}">{{ $meal->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                @if ($entryType === 'specific_days')
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>Day <span class="text-danger">*</span></label>
                                                            <select class="form-control" id="daySelect">
                                                                @foreach ($dayNames as $dayNo => $dayName)
                                                                    <option value="{{ $dayNo }}">
                                                                        {{ $dayName }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>

                                            <!-- Nutritional Preview -->
                                            <div class="row mt-2">
                                                <div class="col-12">
                                                    <div class="alert alert-secondary">
                                                        <strong>Nutritional Preview:</strong>
                                                        <span id="nutritionPreview">Select an item to see nutritional
                                                            values</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row mt-2">
                                                <div class="col-12">
                                                    <button type="submit" class="btn btn-success" id="addEntryBtn">
                                                        <i class="fas fa-plus"></i> Add Entry
                                                    </button>
                                                    <button type="reset" class="btn btn-secondary">
                                                        <i class="fas fa-undo"></i> Reset
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column: Meal Tables -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5><i class="fas fa-utensils"></i> Added Foods by Meal</h5>
                                    </div>
                                    <div class="card-body">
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
                                                                <div class="d-flex flex-wrap gap-2"
                                                                    id="daySelectorContainer">
                                                                    @foreach ($dayNames as $dayNo => $dayName)
                                                                        <button type="button"
                                                                            class="day-selector-btn btn btn-outline-primary"
                                                                            data-day="{{ $dayNo }}"
                                                                            id="day-btn-{{ $dayNo }}">
                                                                            {{ $dayName }}
                                                                            <span class="badge bg-light ml-1"
                                                                                id="day-badge-{{ $dayNo }}">0</span>
                                                                        </button>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <span class="text-blue-800 font-semibold">
                                                    Showing foods for: <span
                                                        id="currentDayDisplay">{{ $dayNames[1] ?? 'Day 1' }}</span>
                                                </span>
                                                <button type="button" onclick="window.showAllDays()"
                                                    class="ml-2 text-sm text-blue-600 hover:text-blue-800 underline">
                                                    View All Days
                                                </button>
                                            @else
                                                <span class="text-green-800 font-semibold">Showing foods for: All Week
                                                    Days</span>
                                            @endif
                                        </div>

                                        <!-- All Days View (hidden by default) -->
                                        <div id="allDaysView" class="hidden">
                                            <div class="bg-gray-50 p-3 rounded mb-3">
                                                <h6 class="font-bold text-gray-700"><i class="fas fa-calendar-week"></i>
                                                    All Days Summary</h6>
                                                <div id="allDaysSummary" class="mt-2">
                                                    <!-- Dynamically populated -->
                                                </div>
                                            </div>

                                            <!-- Day-wise Meal Tables -->
                                            <div id="allDaysContainer">
                                                <!-- Dynamically populated -->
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
                                                    <button type="button" onclick="window.clearCurrentDay()"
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
                                                        <table
                                                            class="w-full border-collapse border border-gray-300 text-sm">
                                                            <thead class="bg-gray-100 sticky top-0">
                                                                <tr>
                                                                    <th class="border px-2 py-1 text-left">Food</th>
                                                                    <th class="border px-2 py-1 text-left">Category</th>
                                                                    <th class="border px-2 py-1 text-left">Dose</th>
                                                                    <th class="border px-2 py-1 text-center">Qty</th>
                                                                    <th class="border px-2 py-1 text-center">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="meal-body-{{ $mealId }}">
                                                                <tr>
                                                                    <td colspan="4"
                                                                        class="text-center text-muted py-2">No foods added
                                                                        for this meal</td>
                                                                </tr>
                                                            </tbody>
                                                            <tfoot class="bg-gray-50 font-bold">
                                                                <tr>
                                                                    <td class="border px-2 py-1">Total</td>
                                                                    <td class="border px-2 py-1"></td>
                                                                    <td class="border px-2 py-1"></td>
                                                                    <td class="border px-2 py-1 text-center"
                                                                        id="meal-total-quant-{{ $mealId }}">0</td>
                                                                    <td class="border px-2 py-1"></td>
                                                                </tr>
                                                            </tfoot>
                                                        </table>
                                                        <div class="mt-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                                            <label for="meal-note-{{ $mealId }}"
                                                                class="block text-sm font-semibold text-gray-700 mb-2">
                                                                {{ $mealName }} Notes
                                                            </label>

                                                            <textarea id="meal-note-{{ $mealId }}" rows="3" maxlength="5000"
                                                                placeholder="Enter instructions or notes for {{ $mealName }}..."
                                                                class="w-full border border-gray-300 rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ $mealNotes[$mealId] ?? '' }}</textarea>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>


                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <a href="{{ route('dietPlans.storeTherapeuticDiet', ['visit_id' => $visitId]) }}"
                                            class="btn btn-secondary">
                                            <i class="fas fa-arrow-left"></i> Back to Step 1
                                        </a>
                                        <div>
                                            <button class="btn btn-success" id="completeBtn" type="button"
                                                data-visit-id="{{ $visitId }}">
                                                <i class="fas fa-check-circle"></i> Complete Diet Plan
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>
    @section('scripts')
        <script>
            (function() {
                'use strict';

                // ===================== CONFIGURATION =====================
                const visitId = '{{ $visitId }}';
                const entryType = '{{ $entryType }}';
                const theraputicDietId = @json($theraputicDietId ?? 0);
                const dayNames = @json($dayNames);
                const servingCounts = @json($servingCounts);
                const exchangeListItemsByMainCategory = @json($exchangeListItemsByMainCategory);
                const foodCategories = @json($foodCategories);

                const totalServings = Object.values(servingCounts).reduce((a, b) => a + Number(b), 0);

                const sessionKey = 'dietPlan_v2_' + visitId;

                // Get the day selector buttons
                const daySelectorBtns = document.querySelectorAll('.day-selector-btn');

                // Set initial current day
                let currentDay = 0; // 0 = All Days
                let currentMeal = 1;

                // If specific_days, set initial day to 1 (first day)
                if (entryType === 'specific_days') {
                    currentDay = 1; // Start with Day 1
                }

                // ===================== DOM HELPERS =====================
                function getEl(id) {
                    return document.getElementById(id);
                }

                // ===================== SESSION MANAGEMENT =====================
                function getEntries() {
                    try {
                        const data = JSON.parse(sessionStorage.getItem(sessionKey) || '{}');
                        return data.entries || [];
                    } catch (e) {
                        return [];
                    }
                }

                function saveEntries(entries) {
                    const data = {
                        entries: entries
                    };
                    sessionStorage.setItem(sessionKey, JSON.stringify(data));
                    updateUI();
                    autoSaveToServer(entries);
                }

                function autoSaveToServer(entries) {
                    const formData = new FormData();
                    formData.append('_token', '{{ csrf_token() }}');
                    formData.append('visit_id', visitId);
                    formData.append('entries', JSON.stringify(entries));

                    fetch('{{ route('dietPlans.saveSession') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: formData
                    }).catch(() => {});
                }

                // ===================== HELPERS =====================
                function getItemData(itemId) {
                    for (const mainCatId in exchangeListItemsByMainCategory) {
                        const mainData = exchangeListItemsByMainCategory[mainCatId];
                        if (mainData.food_categories) {
                            for (const foodCatId in mainData.food_categories) {
                                const items = mainData.food_categories[foodCatId].items || [];
                                const found = items.find(item => item.id == itemId);
                                if (found) return found;
                            }
                        }
                    }
                    return null;
                }

                function getDoseData(itemId, doseFormId) {
                    const item = getItemData(itemId);
                    if (item && item.exchange_list_item_doses) {
                        return item.exchange_list_item_doses.find(d => d.dose_form_id == doseFormId);
                    }
                    return null;
                }

                // ===================== SERVING CONVERSION =====================
                // quant = number of selected dose units.
                // dose.amount = exchange servings represented by ONE dose unit.
                function getEntryServings(entry) {
                    const dose = getDoseData(entry.item_id, entry.dose_form_id);
                    const quantity = parseFloat(entry.quant) || 0;
                    const doseAmount = parseFloat(dose?.amount);
                    return quantity / (Number.isFinite(doseAmount) ? doseAmount : 1);
                }

                function getMainCategoryIdForItem(itemId) {
                    // Prefer the actual main category ID if included in the item data.
                    const item = getItemData(itemId);

                    if (item && item.main_category_id) {
                        return parseInt(item.main_category_id);
                    }

                    // Otherwise identify it from the existing grouped data.
                    for (const mainCatId in exchangeListItemsByMainCategory) {
                        const mainData = exchangeListItemsByMainCategory[mainCatId];

                        for (const foodCatId in (mainData.food_categories || {})) {
                            const items = mainData.food_categories[foodCatId].items || [];

                            if (items.some(i => i.id == itemId)) {
                                return parseInt(mainCatId);
                            }
                        }
                    }

                    return null;
                }
                // ===================== UI RENDERING =====================
                function renderMealTables() {
                    const entries = getEntries();

                    let filteredEntries = entries;
                    if (entryType === 'specific_days' && currentDay > 0) {
                        // Filter by selected day
                        filteredEntries = entries.filter(e => e.day_no == currentDay);
                    }

                    [1, 2, 3, 4, 5].forEach(mealId => {
                        const tbody = getEl('meal-body-' + mealId);
                        const mealEntries = filteredEntries.filter(e => e.meal_id == mealId);

                        if (!tbody) return;

                        if (mealEntries.length === 0) {
                            tbody.innerHTML =
                                '<tr><td colspan="4" class="text-center text-muted py-2">No foods added for this meal</td></tr>';
                            const totalEl = getEl('meal-total-quant-' + mealId);
                            if (totalEl) totalEl.textContent = '0';
                            return;
                        }

                        let html = '';
                        let totalQuant = 0;

                        // Group by item + dose
                        const grouped = {};
                        mealEntries.forEach((entry, index) => {
                            const key = entry.item_id + '_' + entry.dose_form_id;
                            if (!grouped[key]) {
                                grouped[key] = {
                                    entry: entry,
                                    indices: [index],
                                    totalQuant: parseFloat(entry.quant) || 0
                                };
                            } else {
                                grouped[key].indices.push(index);
                                grouped[key].totalQuant += parseFloat(entry.quant) || 0;
                            }
                        });

                        for (const key in grouped) {
                            const group = grouped[key];
                            const entry = group.entry;
                            const item = getItemData(entry.item_id);
                            const dose = getDoseData(entry.item_id, entry.dose_form_id);

                            if (!item) continue;

                            totalQuant += group.totalQuant;
                            const isGrouped = group.indices.length > 1;
                            // Get category name
                            let categoryName = 'Unknown Category';
                            if (item.food_category_id) {
                                const category = foodCategories.find(c => c.id == parseInt(item.food_category_id));
                                if (category) {
                                    categoryName = category.name + (category.ar_name ? ' - ' + category.ar_name :
                                        '');
                                }
                            }
                            const doseDisplay = dose ? `${dose.dose_form.name} - ${dose.dose_form.ar_name}` : 'N/A';
                            const totalServingsDisplay = group.indices.reduce((sum, idx) => sum + getEntryServings(
                                mealEntries[idx]), 0).toFixed(2);
                            const totalDisplay = group.totalQuant.toFixed(2);

                            html += '<tr data-entry-key="' + key + '" data-indices="' + group.indices.join(',') +
                                '">';

                            html += '<td class="border px-2 py-1">' + item.name;
                            // Category column
                            html += '<td class="border px-2 py-1 text-xs text-gray-500">' + categoryName + '</td>';
                            if (isGrouped) html += '<span class="text-xs text-muted ml-1">(x' + group.indices
                                .length + ')</span>';
                            html += '</td>';
                            html += '<td class="border px-2 py-1 text-sm">' + doseDisplay + '</td>';
                            html += '<td class="border px-2 py-1 text-center font-semibold">' + totalDisplay +
                                '</td>';
                            html += '<td class="border px-2 py-1 text-center">';
                            if (isGrouped) {
                                html +=
                                    '<button type="button" class="btn btn-sm btn-warning delete-group" data-indices="' +
                                    group.indices.join(',') + '">';
                                html += '<i class="fas fa-trash-alt"></i> ' + group.indices.length;
                                html += '</button>';
                            } else {
                                html +=
                                    '<button type="button" class="btn btn-sm btn-danger delete-entry" data-index="' +
                                    group.indices[0] + '">';
                                html += '<i class="fas fa-trash"></i>';
                                html += '</button>';
                            }
                            html += '</td></tr>';
                        }

                        tbody.innerHTML = html;

                        const totalEl = getEl('meal-total-quant-' + mealId);
                        if (totalEl) {
                            const mealServings = mealEntries.reduce((sum, entry) => sum + getEntryServings(entry),
                                0);
                            totalEl.textContent = totalQuant.toFixed(2);
                        }
                    });
                }

                function updateServingProgress() {
                    const entries = getEntries();

                    let filteredEntries = entries;
                    if (entryType === 'specific_days' && currentDay > 0) {
                        filteredEntries = entries.filter(e => e.day_no == currentDay);
                    }

                    const usedByCategory = {};
                    filteredEntries.forEach(entry => {
                        const item = getItemData(entry.item_id);
                        if (item && item.food_category_id) {
                            const catId = item.food_category_id;
                            if (!usedByCategory[catId]) usedByCategory[catId] = 0;
                            usedByCategory[catId] += getEntryServings(entry);
                        }
                    });

                    const alertDiv = getEl('servingCountsAlert');

                    for (const categoryId in servingCounts) {
                        const total = servingCounts[categoryId] || 0;
                        const used = usedByCategory[categoryId] || 0;
                        const remaining = total - used;
                        const percentage = total > 0 ? (used / total) * 100 : 0;
                        const category = foodCategories.find(c => c.id == parseInt(categoryId));

                        const currentEl = getEl('current-servings-' + categoryId);
                        const progressBar = getEl('serving-progress-' + categoryId);

                        if (currentEl) currentEl.textContent = used.toFixed(1);

                        if (progressBar) {
                            progressBar.style.width = Math.min(percentage, 100) + '%';
                            if (remaining < 0) {
                                progressBar.className = 'bg-danger rounded-full h-2 transition-all duration-500';
                                if (alertDiv) alertDiv.className = 'alert alert-danger';
                            } else if (remaining === 0) {
                                progressBar.className = 'bg-warning rounded-full h-2 transition-all duration-500';
                                if (alertDiv) alertDiv.className = 'alert alert-warning';
                            } else if (remaining <= Math.round(total * 0.2) && total > 0) {
                                progressBar.className = 'bg-warning rounded-full h-2 transition-all duration-500';
                                if (alertDiv) alertDiv.className = 'alert alert-warning';
                            } else {
                                progressBar.className = 'bg-info rounded-full h-2 transition-all duration-500';
                                if (alertDiv) alertDiv.className = 'alert alert-info';
                            }
                        }
                    }
                }

                function updateSummary() {
                    const entries = getEntries();
                    let filtered = entries;

                    if (entryType === 'specific_days' && currentDay > 0) {
                        filtered = entries.filter(e => e.day_no == currentDay);
                    }

                    let used = 0;
                    filtered.forEach(entry => {
                        used += getEntryServings(entry);
                    });

                    const remaining = totalServings - used;
                    console.log('Total Servings:', totalServings, 'Used:', used, 'Remaining:', remaining);

                    // Get day name display
                    let dayName = 'All Days';
                    if (entryType === 'specific_days' && currentDay > 0) {
                        dayName = dayNames[currentDay] || 'Day ' + currentDay;
                    }

                    const dayNameDisplay = getEl('dayNameDisplay');
                    const usedDisplay = getEl('usedDisplay');
                    const remainingDisplay = getEl('remainingDisplay');
                    const totalEntriesBadge = getEl('totalEntriesBadge');
                    const dailySummary = getEl('dailySummary');

                    if (dayNameDisplay) dayNameDisplay.textContent = dayName;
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

                function updateUI() {
                    renderMealTables();
                    updateServingProgress();
                    updateSummary();
                    updateDayBadges();
                }

                // ===================== DAY SELECTOR =====================
                function updateDayBadges() {
                    const entries = getEntries();

                    daySelectorBtns.forEach(btn => {
                        const dayNo = parseInt(btn.dataset.day);
                        const dayEntries = entries.filter(e => e.day_no == dayNo);
                        const badge = getEl('day-badge-' + dayNo);
                        if (badge) {
                            badge.textContent = dayEntries.length;
                        }
                    });
                }

                function switchDay(dayNo) {
                    currentDay = dayNo;

                    // Update day selector buttons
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

                    // Update current day display
                    const display = getEl('currentDayDisplay');
                    if (display) {
                        display.textContent = dayNames[dayNo] || 'Day ' + dayNo;
                    }

                    // Update the day select dropdown to match
                    const daySelect = getEl('daySelect');
                    if (daySelect) {
                        daySelect.value = dayNo;
                    }

                    updateUI();
                }

                // Day selector button click handler
                daySelectorBtns.forEach(btn => {
                    btn.addEventListener('click', function() {
                        const dayNo = parseInt(this.dataset.day);
                        // ✅ Check if "View All Days" is currently shown
                        const allDaysView = getEl('allDaysView');
                        const regularView = getEl('regularView');
                        const backToDayBtn = getEl('backToDayBtn');

                        // If "View All Days" is visible, close it and switch to the selected day
                        if (allDaysView && !allDaysView.classList.contains('hidden')) {
                            // Hide all days view, show regular view
                            if (regularView) regularView.classList.remove('hidden');
                            if (allDaysView) allDaysView.classList.add('hidden');
                            if (backToDayBtn) backToDayBtn.classList.add('hidden');
                        }
                        switchDay(dayNo);
                    });
                });

                // Day select dropdown change handler
                const daySelect = getEl('daySelect');
                if (daySelect) {
                    daySelect.addEventListener('change', function() {
                        const dayNo = parseInt(this.value);
                        switchDay(dayNo);
                    });
                }

                // ===================== SHOW ALL DAYS =====================
                window.showAllDays = function() {
                    currentDay = 0;

                    // Reset day selector buttons
                    daySelectorBtns.forEach(btn => {
                        btn.classList.remove('btn-primary', 'text-white', 'active');
                        btn.classList.add('btn-outline-primary');
                        btn.style.backgroundColor = '';
                        btn.style.color = '';
                        btn.style.borderColor = '';
                    });

                    const display = getEl('currentDayDisplay');
                    if (display) {
                        display.textContent = 'All Days';
                    }

                    const daySelect = getEl('daySelect');
                    if (daySelect) {
                        daySelect.value = '';
                    }

                    // Hide regular view, show all days view
                    const regularView = getEl('regularView');
                    const allDaysView = getEl('allDaysView');
                    if (regularView) regularView.classList.add('hidden');
                    if (allDaysView) allDaysView.classList.remove('hidden');

                    renderAllDaysView();
                    updateUI();
                };


                function renderAllDaysView() {
                    const entries = getEntries();
                    const container = getEl('allDaysContainer');
                    const summary = getEl('allDaysSummary');

                    if (!container) return;

                    if (entries.length === 0) {
                        container.innerHTML =
                            '<div class="text-center text-muted py-4">No entries found for any day.</div>';
                        if (summary) summary.innerHTML = '';
                        return;
                    }

                    // ✅ Filter out unassigned entries (day_no == 0)
                    const filteredEntries = entries.filter(e => e.day_no > 0);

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
                        if (!entriesByDay[dayNo]) {
                            entriesByDay[dayNo] = [];
                        }
                        entriesByDay[dayNo].push(entry);
                    });

                    // Build summary
                    let summaryHtml = '<div class="row">';
                    for (const dayNo in entriesByDay) {
                        const dayEntries = entriesByDay[dayNo];
                        const dayName = dayNo == 0 ? 'Unassigned' : (dayNames[dayNo] || 'Day ' + dayNo);
                        const totalQuant = dayEntries.reduce((sum, e) => sum + getEntryServings(e), 0);
                        summaryHtml += `
            <div class="col-md-3 col-sm-6 mb-2">
                <div class="bg-white p-2 rounded border">
                    <strong>${dayName}</strong>
                    <span class="badge bg-primary float-right">${dayEntries.length} items</span>
                    <br>
                    <small class="text-muted">Servings: ${totalQuant.toFixed(2)}</small>
                </div>
            </div>`;

                    }
                    summaryHtml += '</div>';
                    if (summary) summary.innerHTML = summaryHtml;

                    // Build day-wise meal tables
                    let html = '';

                    // Sort days
                    const sortedDays = Object.keys(entriesByDay).sort((a, b) => parseInt(a) - parseInt(b));

                    sortedDays.forEach(dayNo => {
                        const dayEntries = entriesByDay[dayNo];
                        const dayName = dayNo == 0 ? 'Unassigned' : (dayNames[dayNo] || 'Day ' + dayNo);

                        html += `<div class="day-group mb-4 border rounded p-3 bg-white">`;
                        html +=
                            `<h6 class="font-bold text-blue-700 border-b pb-2 mb-2"><i class="fas fa-calendar-day"></i> ${dayName}</h6>`;

                        // Group by meal
                        const meals = {
                            1: 'Breakfast',
                            2: 'Snack 1',
                            3: 'Lunch',
                            4: 'Snack 2',
                            5: 'Dinner'
                        };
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
                <th class="border px-2 py-1 text-left">Category</th>
                <th class="border px-2 py-1 text-left">Dose</th>
                <th class="border px-2 py-1 text-center">Qty</th>
            </tr></thead><tbody>`;

                            mealEntries.forEach(entry => {
                                const item = getItemData(entry.item_id);
                                const dose = getDoseData(entry.item_id, entry.dose_form_id);
                                if (!item) return;

                                mealTotal += getEntryServings(entry);
                                const doseDisplay = dose ?
                                    `${dose.dose_form.name+' - '+dose.dose_form.ar_name} ` :
                                    'N/A';
                                html += `<tr>
                    <td class="border px-2 py-1">${item.name+' -'+item.ar_name}</td>
                    <td class="border px-2 py-1 text-xs text-gray-500">${item.food_category_id ? (foodCategories.find(c => c.id == parseInt(item.food_category_id))?.name || 'Unknown') : 'Unknown'}</td>
                    <td class="border px-2 py-1">${doseDisplay}</td>
                    <td class="border px-2 py-1 text-center">${(entry.quant || 0).toFixed(2)} </td>
                </tr>`;
                            });

                            html += `</tbody><tfoot class="bg-gray-50 font-bold">
                <tr><td class="border px-2 py-1">Total Servings</td>
                <td class="border px-2 py-1"></td>
                <td class="border px-2 py-1"></td>
                <td class="border px-2 py-1 text-center">${mealTotal.toFixed(2)}</td></tr>
            </tfoot></table>`;
                            html += `</div>`;
                            dayTotal += mealTotal;
                        }

                        html +=
                            `<div class="text-right font-bold text-blue-600 mt-2">Day Total: ${dayTotal.toFixed(2)} servings</div>`;
                        html += `</div>`;
                    });

                    container.innerHTML = html;
                }

                // ===================== BACK TO SINGLE DAY VIEW =====================
                window.backToDayView = function(dayNo) {
                    // Hide all days view, show regular view
                    const regularView = getEl('regularView');
                    const allDaysView = getEl('allDaysView');
                    if (regularView) regularView.classList.remove('hidden');
                    if (allDaysView) allDaysView.classList.add('hidden');

                    // Switch to the selected day
                    if (dayNo) {
                        switchDay(dayNo);
                    } else {
                        // Default to Day 1
                        switchDay(1);
                    }
                };
                // ===================== MEAL TABS =====================
                document.querySelectorAll('.meal-tab').forEach(tab => {
                    tab.addEventListener('click', function() {
                        const mealId = this.dataset.meal;

                        document.querySelectorAll('.meal-tab').forEach(t => {
                            t.className =
                                'meal-tab px-3 py-1 mr-2 text-blue-600 border-b-2 border-transparent';
                        });
                        this.className = 'meal-tab px-3 py-1 mr-2 text-blue-600 border-b-2 border-blue-600';

                        document.querySelectorAll('.meal-table').forEach(table => {
                            table.classList.add('hidden');
                        });
                        const targetTable = getEl('meal-' + mealId);
                        if (targetTable) targetTable.classList.remove('hidden');
                    });
                });

                // ===================== FORM HANDLING =====================
                const mainCategorySelect = getEl('mainCategorySelect');
                const foodCategorySelect = getEl('foodCategorySelect');
                const exchangeListItemSelect = getEl('exchangeListItemSelect');
                // ===================== SEARCHABLE ITEM SELECT =====================

                let itemTomSelect = null;

                if (exchangeListItemSelect && typeof TomSelect !== 'undefined') {

                    itemTomSelect = new TomSelect(exchangeListItemSelect, {
                        create: false,
                        maxOptions: null,
                        searchField: ['text'],
                        placeholder: 'Type food name in English or Arabic...',
                        allowEmptyOption: true,
                        closeAfterSelect: true,
                        render: {
                            no_results: function(data, escape) {
                                return '<div class="no-results">No matching food found</div>';
                            }
                        }
                    });
                }
                const doseFormSelect = getEl('doseFormSelect');
                const quantInput = getEl('quantInput');
                const mealSelect = getEl('mealSelect');
                const nutritionPreview = getEl('nutritionPreview');

                function updateNutritionPreview() {
                    const itemId = exchangeListItemSelect?.value;
                    const quantity = parseFloat(quantInput?.value) || 1;
                    const selectedDose = doseFormSelect?.options[doseFormSelect.selectedIndex];
                    const doseAmount = parseFloat(selectedDose?.dataset?.amount) || 1;

                    if (!itemId || !nutritionPreview) {
                        if (nutritionPreview) nutritionPreview.innerHTML = 'Select an item to see nutritional values';
                        return;
                    }

                    const item = getItemData(itemId);
                    if (!item) {
                        if (nutritionPreview) nutritionPreview.innerHTML = 'Item not found';
                        return;
                    }

                    const totalServings = quantity / doseAmount;
                    const doseName = selectedDose?.text || 'Unknown';
                    // const calories = (item.carb_g * 4 + item.protein_g * 4 + item.fat_g * 9) * servings;

                    nutritionPreview.innerHTML = '<strong>' + item.name + '</strong><br>' +
                        quantity + ' ' + doseName + ' serving/unit = <strong>' + totalServings.toFixed(2) +
                        ' exchange serving(s)</strong><br>';
                    // 'Cal: ' + calories.toFixed(0) + ' kcal';
                }

                // ===================== EXCHANGE LIST ITEM CHANGE =====================
                if (exchangeListItemSelect) {
                    exchangeListItemSelect.addEventListener('change', function() {
                        const itemId = this.value;

                        if (doseFormSelect) {
                            doseFormSelect.innerHTML = '<option value="">Select Dose</option>';
                            doseFormSelect.disabled = true;
                        }

                        if (itemId) {
                            const item = getItemData(itemId);
                            if (item && item.exchange_list_item_doses && doseFormSelect) {
                                const doses = item.exchange_list_item_doses;
                                if (doses.length > 0) {
                                    doses.forEach(dose => {
                                        const doseName = dose.dose_form ?
                                            `${dose.dose_form.name} - ${dose.dose_form.ar_name}` :
                                            'Unknown';
                                        const option = document.createElement('option');
                                        option.value = dose.dose_form_id;
                                        option.dataset.amount = dose.amount;
                                        option.textContent = doseName;
                                        doseFormSelect.appendChild(option);
                                    });
                                    doseFormSelect.disabled = false;
                                }
                            }
                        }
                        updateNutritionPreview();
                    });
                }

                // ===================== ALL CATEGORY FILTERING =====================

                function refreshFoodCategoriesAndItems() {

                    const selectedMain = mainCategorySelect.value || 'all';
                    const selectedFood = foodCategorySelect.value || 'all';

                    const allFoodCategories = {};
                    const allItems = {};

                    // Collect categories and items according to Main Category.
                    for (const mainCatId in exchangeListItemsByMainCategory) {

                        // Apply Main Category filter.
                        if (selectedMain !== 'all' && mainCatId != selectedMain) {
                            continue;
                        }

                        const mainData = exchangeListItemsByMainCategory[mainCatId];
                        const categories = mainData.food_categories || {};

                        for (const foodCatId in categories) {

                            const categoryData = categories[foodCatId];
                            const category = categoryData.food_category;

                            // Collect available food categories.
                            if (category) {
                                allFoodCategories[foodCatId] = category;
                            }

                            // Apply Food Category filter.
                            if (selectedFood !== 'all' && foodCatId != selectedFood) {
                                continue;
                            }

                            // Collect matching items.
                            (categoryData.items || []).forEach(item => {
                                allItems[item.id] = item;
                            });
                        }
                    }

                    // Populate Food Category dropdown.
                    foodCategorySelect.innerHTML = '';

                    foodCategorySelect.add(new Option('ALL', 'all'));

                    Object.entries(allFoodCategories).forEach(([id, category]) => {
                        foodCategorySelect.add(
                            new Option(category.name, id)
                        );
                    });

                    // Preserve selected food category if it remains available.
                    if (
                        selectedFood !== 'all' &&
                        allFoodCategories[selectedFood]
                    ) {
                        foodCategorySelect.value = selectedFood;
                    } else {
                        foodCategorySelect.value = 'all';
                    }

                    // Populate Item dropdown.
                  // Populate searchable Item dropdown
const itemOptions = Object.values(allItems).map(item => ({
    value: String(item.id),
    text: item.name + ' (' + (item.ar_name || '') + ')'
}));

if (itemTomSelect) {

    itemTomSelect.clear(true);
    itemTomSelect.clearOptions();

    itemTomSelect.addOptions(itemOptions);
    itemTomSelect.refreshOptions(false);

    if (itemOptions.length > 0) {
        itemTomSelect.enable();
    } else {
        itemTomSelect.disable();
    }

} else {

    exchangeListItemSelect.innerHTML =
        '<option value="">Select Item</option>';

    itemOptions.forEach(item => {
        exchangeListItemSelect.add(
            new Option(item.text, item.value)
        );
    });

    exchangeListItemSelect.disabled = itemOptions.length === 0;
}

                    // Reset Dose Form.
                    doseFormSelect.innerHTML =
                        '<option value="">Select Dose</option>';

                    doseFormSelect.disabled = true;

                    updateNutritionPreview();
                }

                // Main Category Change
                if (mainCategorySelect) {
                    mainCategorySelect.addEventListener('change', function() {

                        // Whenever Main Category changes, reset Food Category to ALL.
                        foodCategorySelect.value = 'all';

                        refreshFoodCategoriesAndItems();
                    });
                }

                // Food Category Change
                if (foodCategorySelect) {
                    foodCategorySelect.addEventListener('change', function() {

                        refreshFoodCategoriesAndItems();
                    });
                }

                // Initialize with ALL selected.
                if (mainCategorySelect && foodCategorySelect) {

                    mainCategorySelect.value = 'all';
                    foodCategorySelect.value = 'all';

                    refreshFoodCategoriesAndItems();
                }
                if (quantInput) {
                    quantInput.addEventListener('input', updateNutritionPreview);
                }

                // ===================== DOSE FORM CHANGE =====================
                // Recalculate the preview whenever the selected dose changes.
                if (doseFormSelect) {
                    doseFormSelect.addEventListener('change', updateNutritionPreview);
                }

                // ===================== ADD ENTRY =====================
                const addEntryForm = getEl('addEntryForm');
                if (addEntryForm) {
                    addEntryForm.addEventListener('reset', function() {
                        setTimeout(function() {
                            mainCategorySelect.value = 'all';
                            foodCategorySelect.value = 'all';

                            refreshFoodCategoriesAndItems();
                        }, 0);
                    });
                }
                if (addEntryForm) {
                    addEntryForm.addEventListener('submit', function(e) {
                        e.preventDefault();

                        const mainCategoryId = mainCategorySelect?.value;
                        const foodCategoryId = foodCategorySelect?.value;
                        const itemId = exchangeListItemSelect?.value;
                        const doseId = doseFormSelect?.value;
                        const quantity = parseFloat(quantInput?.value) || 1;
                        const mealId = parseInt(mealSelect?.value);
                        const dayNo = entryType === 'specific_days' ? parseInt(daySelect?.value) || 1 : 0;

                        if (!itemId || !doseId || !mealId) {
                            alert('Please select an item, dose form and meal.');
                            return;
                        }
                        if (quantity < 1) {
                            alert('Quantity must be at least 1');
                            return;
                        }

                        const item = getItemData(parseInt(itemId));
                        if (!item) {
                            alert('Item not found');
                            return;
                        }
                        const actualMainCategoryId = getMainCategoryIdForItem(itemId);
                        const actualFoodCategoryId = parseInt(item.food_category_id);

                        if (!actualMainCategoryId || !actualFoodCategoryId) {
                            alert('Could not identify the actual food categories for this item.');
                            return;
                        }
                        const dose = getDoseData(parseInt(itemId), parseInt(doseId));
                        if (!dose) {
                            alert('Dose not found');
                            return;
                        }

                        const doseAmount = parseFloat(dose.amount);
                        if (!Number.isFinite(doseAmount) || doseAmount <= 0) {
                            alert('Selected dose has an invalid serving amount.');
                            return;
                        }
                        const servingEquivalent = parseFloat((quantity / doseAmount).toFixed(2));

                        // Check category servings
                        const entries = getEntries();
                        let usedInCategory = 0;
                        const filteredEntries = entryType === 'specific_days' ? entries.filter(e => e.day_no ==
                            dayNo) : entries;

                        filteredEntries.forEach(entry => {
                            const entryItem = getItemData(entry.item_id);
                            if (entryItem && entryItem.food_category_id == item.food_category_id) {
                                usedInCategory += getEntryServings(entry);
                            }
                        });

                        const totalForCategory = servingCounts[item.food_category_id] || 0;
                        const remainingInCategory = totalForCategory - usedInCategory;

                        if (servingEquivalent > remainingInCategory) {
                            alert('Not enough servings in this category! Available: ' + remainingInCategory.toFixed(
                                1));
                            return;
                        }

                        // Check total servings
                        let totalUsed = 0;
                        filteredEntries.forEach(entry => {
                            totalUsed += getEntryServings(entry);
                        });

                        if (totalUsed + servingEquivalent > totalServings) {
                            alert('Not enough total servings remaining! Available: ' + (totalServings - totalUsed)
                                .toFixed(2));
                            return;
                        }

                        // Create entry with quant as the total amount
                        const newEntry = {
                            id: Date.now() + Math.random(),
                            item_id: parseInt(itemId),
                            dose_form_id: parseInt(doseId),
                            quant: quantity,
                            meal_id: mealId,
                            day_no: dayNo,
                            main_category_id: actualMainCategoryId,
                            food_category_id: actualFoodCategoryId
                        };

                        entries.push(newEntry);
                        saveEntries(entries);

                        // Show success message
                        // Replace alert with Toast
                        Toast.success(
                            `${item.name}: ${quantity} ${dose.dose_form.name} × ${dose.amount} serving/unit = ${servingEquivalent.toFixed(2)} exchange serving(s)`,
                            'Food Added!'
                        );

                        // Reset form
                        if (exchangeListItemSelect) {
                            exchangeListItemSelect.value = '';
                            exchangeListItemSelect.dispatchEvent(new Event('change'));
                        }
                        if (doseFormSelect) {
                            doseFormSelect.value = '';
                            doseFormSelect.dispatchEvent(new Event('change'));
                        }
                        if (quantInput) quantInput.value = 1;
                        if (mealSelect) mealSelect.value = '';
                        if (nutritionPreview) nutritionPreview.textContent =
                            'Select an item to see nutritional values';

                        // Switch to the meal tab
                        const mealTab = document.querySelector('.meal-tab[data-meal="' + mealId + '"]');
                        if (mealTab) mealTab.click();

                        updateUI();
                    });
                }

                // ===================== DELETE ENTRIES =====================
                document.addEventListener('click', function(e) {
                    const deleteBtn = e.target.closest('.delete-entry');
                    if (deleteBtn) {
                        const index = parseInt(deleteBtn.dataset.index);
                        if (confirm('Delete this entry?')) {
                            const entries = getEntries();
                            let filtered = entries;
                            if (entryType === 'specific_days' && currentDay > 0) {
                                filtered = entries.filter(e => e.day_no == currentDay);
                            }
                            if (index >= 0 && index < filtered.length) {
                                const entryToRemove = filtered[index];
                                const actualIndex = entries.findIndex(e => e.id === entryToRemove.id);
                                if (actualIndex !== -1) {
                                    entries.splice(actualIndex, 1);
                                    saveEntries(entries);
                                    updateUI();
                                }
                            }
                        }
                        return;
                    }

                    const deleteGroupBtn = e.target.closest('.delete-group');
                    if (deleteGroupBtn) {
                        const indices = deleteGroupBtn.dataset.indices.split(',').map(Number);
                        if (confirm('Delete all ' + indices.length + ' entries?')) {
                            const entries = getEntries();
                            const sortedIndices = [...indices].sort((a, b) => b - a);
                            let removedCount = 0;
                            sortedIndices.forEach(idx => {
                                let filtered = entries;
                                if (entryType === 'specific_days' && currentDay > 0) {
                                    filtered = entries.filter(e => e.day_no == currentDay);
                                }
                                if (idx >= 0 && idx < filtered.length) {
                                    const entryToRemove = filtered[idx];
                                    const actualIndex = entries.findIndex(e => e.id === entryToRemove.id);
                                    if (actualIndex !== -1) {
                                        entries.splice(actualIndex, 1);
                                        removedCount++;
                                    }
                                }
                            });
                            if (removedCount > 0) {
                                saveEntries(entries);
                                updateUI();
                            }
                        }
                    }
                });

                // ===================== CLEAR CURRENT DAY =====================
                window.clearCurrentDay = function() {
                    const entries = getEntries();
                    let filtered = entries;

                    if (entryType === 'specific_days' && currentDay > 0) {
                        filtered = entries.filter(e => e.day_no != currentDay);
                    } else {
                        filtered = [];
                    }

                    if (confirm('Clear all foods for this day?')) {
                        saveEntries(filtered);
                        updateUI();
                    }
                };

                // ===================== COMPLETE DIET PLAN =====================
                const completeBtn = getEl('completeBtn');
                if (completeBtn) {
                    completeBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        const entries = getEntries();

                        if (entries.length === 0) {
                            alert('Please add at least one entry before completing');
                            return;
                        }

                        let totalUsed = 0;
                        const usedByCategory = {};
                        entries.forEach(entry => {
                            totalUsed += getEntryServings(entry);
                            const item = getItemData(entry.item_id);
                            if (item && item.food_category_id) {
                                const catId = item.food_category_id;
                                if (!usedByCategory[catId]) usedByCategory[catId] = 0;
                                usedByCategory[catId] += getEntryServings(entry);
                            }
                        });

                        let exceededCategories = [];
                        for (const catId in servingCounts) {
                            const total = servingCounts[catId] || 0;
                            const used = usedByCategory[catId] || 0;
                            if (used > total) {
                                const category = foodCategories.find(c => c.id == parseInt(catId));
                                exceededCategories.push((category ? category.name : 'Category') + ' (' + used
                                    .toFixed(2) + '/' + total + ')');
                            }
                        }

                        if (exceededCategories.length > 0) {
                            if (!confirm('⚠️ Warning: The following categories are exceeded:\n' + exceededCategories
                                    .join('\n') + '\n\nContinue anyway?')) {
                                return;
                            }
                        }

                        if (totalUsed < totalServings) {
                            if (!confirm('You have used ' + totalUsed.toFixed(2) + ' out of ' + totalServings +
                                    ' servings. ' + (totalServings - totalUsed).toFixed(2) +
                                    ' servings remaining. Continue anyway?')) {
                                return;
                            }
                        }


                        const submitData = {
                            _token: '{{ csrf_token() }}',
                            visit_id: visitId,
                            theraputic_diet_id: parseInt(theraputicDietId) || 0,
                            type: 'exchange_lists', // Since this is the exchange lists blade
                            entry_type: '{{ $entryType }}',
                            meal_notes: [1, 2, 3, 4, 5].reduce((notes, mealId) => {
                                notes[mealId] = getEl('meal-note-' + mealId)?.value.trim() || '';
                                return notes;
                            }, {}),
                            target_cal: '{{ $visit->target_calories }}' || 0,
                            total_cal: '{{ $total_cal }}' || 0,
                            entries: entries.map(entry => ({
                                item_id: parseInt(entry.item_id),
                                dose_form_id: parseInt(entry.dose_form_id),
                                quant: parseFloat(entry.quant), // number of selected dose units
                                meal_id: parseInt(entry.meal_id),
                                day_no: parseInt(entry.day_no || 0)
                            }))
                        };

                        completeBtn.disabled = true;
                        completeBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
                        console.log('SUBMIT DATA:', submitData);
                        fetch('{{ route('dietPlans.complete', $visitId) }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify(submitData)
                            })
                            .then(async response => {
                                const data = await response.json();

                                console.log('Complete response status:', response.status);
                                console.log('Complete response data:', data);

                                if (!response.ok) {
                                    throw new Error(
                                        data.message ||
                                        JSON.stringify(data.errors || data) ||
                                        'Request failed'
                                    );
                                }

                                return data;
                                console.log('Complete response data:', data);
                            })
                            .then(data => {
                                if (data.success) {
                                    alert('✅ Diet plan completed successfully!');
                                    sessionStorage.removeItem(sessionKey);
                                    setTimeout(() => {
                                        window.location.href =
                                            '{{ route('visits.show', $visitId) }}';
                                    }, 1000);
                                } else {
                                    alert('Error: ' + (data.message || 'Unknown error'));
                                    completeBtn.disabled = false;
                                    completeBtn.innerHTML =
                                        '<i class="fas fa-check-circle"></i> Complete Diet Plan';
                                }
                            })
                            .catch(function() {
                                alert('Error completing diet plan. Please try again.');
                                completeBtn.disabled = false;
                                completeBtn.innerHTML =
                                    '<i class="fas fa-check-circle"></i> Complete Diet Plan';
                            });

                    });
                }

                // ===================== AI GENERATION (EXCHANGE LISTS) =====================
                const generateAiBtn = getEl('generateAiBtn');
                if (generateAiBtn) {
                    generateAiBtn.addEventListener('click', function() {
                        const instructions = getEl('aiInstructionsInput')?.value.trim() || '';
                        const replaceExisting = !!getEl('aiReplaceEntries')?.checked;

                        generateAiBtn.disabled = true;
                        const originalHtml = generateAiBtn.innerHTML;
                        generateAiBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating...';

                        fetch('{{ route('dietPlans.generateAiEntries', $visitId) }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    type: 'exchange_lists',
                                    entry_type: entryType,
                                    theraputic_diet_id: parseInt(theraputicDietId) || null,
                                    instructions: instructions
                                })
                            })
                            .then(async response => {
                                const data = await response.json();
                                if (!response.ok || !data.success) {
                                    throw new Error(data.message || 'AI generation failed');
                                }
                                return data;
                            })
                            .then(data => {
                                const incoming = Array.isArray(data.entries) ? data.entries : [];
                                const current = replaceExisting ? [] : getEntries();
                                saveEntries([...current, ...incoming]);

                                if (data.meal_notes && typeof data.meal_notes === 'object') {
                                    Object.entries(data.meal_notes).forEach(([mealId, noteText]) => {
                                        const noteEl = getEl('meal-note-' + mealId);
                                        if (noteEl && typeof noteText === 'string' && noteText.trim() !== '') {
                                            noteEl.value = noteText.trim();
                                        }
                                    });
                                }

                                Toast.success(
                                    `Added ${incoming.length} AI-suggested item(s). Review before completing.`,
                                    'AI Draft Ready'
                                );
                            })
                            .catch(err => {
                                Toast.error(err.message || 'Could not generate AI entries.');
                            })
                            .finally(() => {
                                generateAiBtn.disabled = false;
                                generateAiBtn.innerHTML = originalHtml;
                            });
                    });
                }

                // ===================== INITIALIZATION =====================
                const existingEntries = getEntries();
                if (existingEntries.length > 0) {
                    const status = getEl('sessionStatus');
                    if (status) {
                        status.textContent = 'Session: Loaded';
                        status.className = 'badge bg-success';
                    }
                }

                // Initialize day selector
                if (entryType === 'specific_days') {
                    // Set initial day to 1
                    switchDay(1);

                    const display = getEl('currentDayDisplay');
                    if (display) {
                        display.textContent = dayNames[1] || 'Day 1';
                    }
                }

                setTimeout(function() {
                    if (mainCategorySelect) {
                        mainCategorySelect.dispatchEvent(new Event('change'));
                    }
                }, 500);

                updateUI();

            })();
            // ===================== TOAST NOTIFICATION SYSTEM =====================
            const Toast = {
                container: null,

                init() {
                    if (!this.container) {
                        this.container = document.createElement('div');
                        this.container.id = 'customToastContainer';
                        this.container.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                z-index: 9999;
                max-width: 350px;
                width: 100%;
                pointer-events: none;
            `;
                        document.body.appendChild(this.container);
                        console.log('Toast container created');
                    }

                    if (!document.getElementById('toastStyles')) {
                        const style = document.createElement('style');
                        style.id = 'toastStyles';
                        style.textContent = `
                @keyframes slideInRight {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
                @keyframes slideOutRight {
                    from { transform: translateX(0); opacity: 1; }
                    to { transform: translateX(100%); opacity: 0; }
                }
                .toast-message {
                    pointer-events: auto;
                    margin-bottom: 10px;
                }
            `;
                        document.head.appendChild(style);
                        console.log('Toast styles added');
                    }
                },

                show(type, message, title = '') {
                    console.log('Toast.show called:', {
                        type,
                        message,
                        title
                    });
                    this.init();

                    const colors = {
                        success: {
                            bg: '#28a745',
                            icon: '✅'
                        },
                        error: {
                            bg: '#dc3545',
                            icon: '❌'
                        },
                        warning: {
                            bg: '#ffc107',
                            icon: '⚠️'
                        },
                        info: {
                            bg: '#17a2b8',
                            icon: 'ℹ️'
                        }
                    };

                    const color = colors[type] || colors.info;

                    const toast = document.createElement('div');
                    toast.className = 'toast-message';
                    toast.style.cssText = `
            background: white;
            border-left: 4px solid ${color.bg};
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            padding: 14px 18px;
            margin-bottom: 10px;
            animation: slideInRight 0.3s ease;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            max-width: 100%;
            pointer-events: auto;
            background-color: white;
        `;

                    toast.innerHTML = `
            <div style="font-size: 20px; flex-shrink: 0; line-height: 1;">${color.icon}</div>
            <div style="flex: 1; min-width: 0;">
                ${title ? `<div style="font-weight: 600; font-size: 14px; color: #333; margin-bottom: 2px;">${title}</div>` : ''}
                <div style="font-size: 13px; color: #555; word-wrap: break-word;">${message}</div>
            </div>
            <button onclick="this.closest('.toast-message').remove()" style="
                background: none;
                border: none;
                font-size: 18px;
                cursor: pointer;
                color: #999;
                padding: 0 4px;
                flex-shrink: 0;
                line-height: 1;
            ">×</button>
        `;

                    this.container.appendChild(toast);
                    console.log('Toast added to container');

                    // Auto remove after 5 seconds
                    setTimeout(() => {
                        if (toast.parentElement) {
                            toast.style.animation = 'slideOutRight 0.3s ease';
                            setTimeout(() => {
                                if (toast.parentElement) {
                                    toast.remove();
                                    console.log('Toast removed');
                                }
                            }, 300);
                        }
                    }, 5000);
                },

                success(message, title = '') {
                    console.log('Toast Success:', message, title);
                    this.show('success', message, title);
                },
                error(message, title = '') {
                    console.log('Toast Error:', message, title);
                    this.show('error', message, title);
                },
                warning(message, title = '') {
                    console.log('Toast Warning:', message, title);
                    this.show('warning', message, title);
                },
                info(message, title = '') {
                    console.log('Toast Info:', message, title);
                    this.show('info', message, title);
                }
            };


            // ===================== DOM HELPERS =====================
            const getEl = (id) => document.getElementById(id);
            const getVal = (id) => getEl(id)?.value || '';
            const setVal = (id, val) => {
                const el = getEl(id);
                if (el) el.value = val;
            };
            const getText = (id) => getEl(id)?.textContent || '';
            const setText = (id, text) => {
                const el = getEl(id);
                if (el) el.textContent = text;
            };
        </script>
    @endsection
