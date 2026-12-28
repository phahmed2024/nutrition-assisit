<?php
$role = [auth()->user()->role];
$layout = $role == 'admin' ? 'layout.main' : 'layout.inner';
?>
@extends('layout.main')


@section('content')

    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header ">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4>
                                <i class="fas fa-utensils"></i> Macronutrients - Step 2
                            </h4>
                            <div>
                                <span class="badge text-bg-info">
                                    Visit ID: {{ $visitId }}
                                </span>

                                <span class="badge text-bg-warning" id="totalEntriesBadge">
                                    Total Entries: 0
                                </span>

                                <span class="badge text-bg-success" id="sessionStatus">
                                    <i class="fas fa-check-circle"></i>
                                    Session: Auto-Saved
                                </span>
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
                                            <strong>Plan Type:</strong> Macronutrients
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Entry Type:</strong>
                                            {{ $entryType === 'all_days' ? 'All Days' : 'Specific Days' }}
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Therapeutic Diet:</strong> {{ $theraputicDietId ?? 'Not set' }}
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Total Calories:</strong>
                                            <span id="totalCalDisplay">{{ $total_cal ?? 0 }}</span> kcal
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

                        <!-- Macronutrient Targets Progress -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="alert alert-info" id="macroTargetsAlert">
                                    <div class="row" id="macroTargetsSummary">
                                        <div class="col-12">
                                            <strong>Macronutrient Targets Progress:</strong>
                                            <div class="row mt-2" id="macroTargetsDisplay">
                                                @php
                                                    $targets = [
                                                        'carbohydrates' => [
                                                            'label' => 'Carbs',
                                                            'unit' => 'g',
                                                            'target' => $target_carb ?? 0,
                                                            'color' => 'blue',
                                                        ],
                                                        'protein' => [
                                                            'label' => 'Protein',
                                                            'unit' => 'g',
                                                            'target' => $target_protein ?? 0,
                                                            'color' => 'green',
                                                        ],
                                                        'fat' => [
                                                            'label' => 'Fat',
                                                            'unit' => 'g',
                                                            'target' => $target_fat ?? 0,
                                                            'color' => 'yellow',
                                                        ],
                                                        'fiber' => [
                                                            'label' => 'Fiber',
                                                            'unit' => 'g',
                                                            'target' => $calc_fiber ?? 0,
                                                            'color' => 'purple',
                                                        ],
                                                        'calories' => [
                                                            'label' => 'Calories',
                                                            'unit' => 'kcal',
                                                            'target' => $total_cal ?? 0,
                                                            'color' => 'red',
                                                        ],
                                                    ];
                                                @endphp
                                                @foreach ($targets as $key => $target)
                                                    @if ($target['target'] > 0)
                                                        <div class="col-md-2 col-sm-4 mb-2">
                                                            <span class="text-sm text-muted">{{ $target['label'] }}:</span>
                                                            <strong class="text-{{ $target['color'] }}-600"
                                                                id="current-{{ $key }}">0</strong>
                                                            <span class="text-sm text-muted">/
                                                                {{ number_format($target['target'], 0) }}
                                                                {{ $target['unit'] }}</span>
                                                            <div class="w-100 bg-{{ $target['color'] }}-200 rounded-full h-2 mt-1">
                                                                <div id="progress-{{ $key }}"
                                                                    class="bg-{{ $target['color'] }}-600 rounded-full h-2 transition-all duration-500"
                                                                    style="width: 0%"></div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </div>
                                            @if (empty($target_carb) && empty($target_protein) && empty($target_fat))
                                                <div class="text-center text-muted py-2">
                                                    <em>No macronutrient targets configured for this diet plan.</em>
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
                                        <span>Total Used: <span id="usedDisplay">0</span> kcal</span>
                                        <span>Remaining: <span id="remainingDisplay">0</span> kcal</span>
                                    </div>
                                </div>
                            </div>
                        </div>
<!-- AI Assistant Card (Macronutrients) -->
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
                            placeholder="e.g., Aim for high protein, balanced carbs, keep within calorie target...">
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
                            <!-- Left Column: Add Entry Form -->
                            <div class="col-md-6">
                                <div class="card card-primary">
                                    <div class="card-header">
                                        <h5><i class="fas fa-plus-circle"></i> Add Food Item</h5>
                                    </div>
                                    <div class="card-body">
                                        <form id="addEntryForm">
                                            <div class="row">
                                                <!-- Main Category -->
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label>Main Category <span class="text-danger">*</span></label>
                                                        <select class="form-control" id="mainCategorySelect" required>
                                                            <option value="all" selected>All</option>
                                                            @foreach ($foodsByMainCategory as $mainCatId => $data)
                                                                <option value="{{ $mainCatId }}">
                                                                    {{ $data['main_category']['name'] ?? 'Category ' . $mainCatId }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>


                                                <!-- Food Item -->

                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label>Food Item <span class="text-danger">*</span></label>

                                                        <input type="text" class="form-control" id="foodSearchInput"
                                                            list="foodSearchOptions" placeholder="Type to search food..."
                                                            autocomplete="off" required disabled>

                                                        <datalist id="foodSearchOptions"></datalist>

                                                        {{-- Keep the original select for existing JavaScript logic --}}
                                                        <select id="foodSelect" class="d-none">
                                                            <option value="">Select Food</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Dose Form -->
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Dose Form <span class="text-danger">*</span></label>
                                                        <select class="form-control" id="doseFormSelect" required disabled>
                                                            <option value="">Select Food First</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label>Qty (Units) <span class="text-danger">*</span></label>
                                                        <input type="number" class="form-control" id="quantInput" value="1"
                                                            min="1" step="1" required>
                                                        <small class="text-muted">Number of selected dose units</small>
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
                                                        <span id="nutritionPreview">Select a food item to see nutritional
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
                                                @php
                                                    $mealNotes = $mealNotes ?? [];
                                                @endphp
                                                @foreach ([1 => 'Breakfast', 2 => 'Snack 1', 3 => 'Lunch', 4 => 'Snack 2', 5 => 'Dinner'] as $mealId => $mealName)
                                                    <div id="meal-{{ $mealId }}"
                                                        class="meal-table {{ $mealId == 1 ? '' : 'hidden' }}">
                                                        <table class="w-full border-collapse border border-gray-300 text-sm">
                                                            <thead class="bg-gray-100 sticky top-0">
                                                                <tr>
                                                                    <th class="border px-2 py-1 text-left">Food</th>
                                                                    <th class="border px-2 py-1 text-left">Category</th>
                                                                    <th class="border px-2 py-1 text-left">Dose</th>
                                                                    <th class="border px-2 py-1 text-center">Qty (Units)
                                                                    </th>
                                                                    <th class="border px-2 py-1 text-center">Cal</th>
                                                                    <th class="border px-2 py-1 text-center">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="meal-body-{{ $mealId }}">
                                                                <tr>
                                                                    <td colspan="6" class="text-center text-muted py-2">No foods
                                                                        added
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
                                                                    <td class="border px-2 py-1 text-center"
                                                                        id="meal-total-cal-{{ $mealId }}">0</td>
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
                                            <button class="btn btn-success" id="completeBtn" data-visit-id="{{ $visitId }}">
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
    </div>
@endsection

@section('scripts')
    <script>
        (function () {
            'use strict';

            // ===================== CONFIGURATION =====================
            const visitId = '{{ $visitId }}';
            const entryType = '{{ $entryType }}';
            const theraputicDietId = @json($theraputicDietId ?? 0);
            const dayNames = @json($dayNames);
            const foodCategories = @json($foodCategories);
            const foodsByMainCategory = @json($foodsByMainCategory);

            console.log('Foods by Main Category:', foodsByMainCategory);

            // Targets
            const targetCarbs = parseFloat('{{ $target_carb ?? 0 }}');
            const targetProtein = parseFloat('{{ $target_protein ?? 0 }}');
            const targetFat = parseFloat('{{ $target_fat ?? 0 }}');
            const targetFiber = parseFloat('{{ $calc_fiber ?? 0 }}');
            const targetCalories = parseFloat('{{ $total_cal ?? 0 }}');

            const sessionKey = 'dietPlan_macro_' + visitId;

            // Get the day selector buttons
            const daySelectorBtns = document.querySelectorAll('.day-selector-btn');

            // Set initial current day
            let currentDay = 0; // 0 = All Days
            let currentMeal = 1;

            if (entryType === 'specific_days') {
                currentDay = 1;
            }

            // ===================== DOM HELPERS =====================
            function getEl(id) {
                return document.getElementById(id);
            }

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
                    }
                },

                show(type, message, title = '') {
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

                    setTimeout(() => {
                        if (toast.parentElement) {
                            toast.style.animation = 'slideOutRight 0.3s ease';
                            setTimeout(() => {
                                if (toast.parentElement) {
                                    toast.remove();
                                }
                            }, 300);
                        }
                    }, 5000);
                },

                success(message, title = '') {
                    this.show('success', message, title);
                },
                error(message, title = '') {
                    this.show('error', message, title);
                },
                warning(message, title = '') {
                    this.show('warning', message, title);
                },
                info(message, title = '') {
                    this.show('info', message, title);
                }
            };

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
                }).catch(() => { });
            }

            // ===================== HELPERS =====================
            // Get foods from one main category or all categories
            function getFoodsForMainCategory(mainCatId = 'all') {

                let foods = [];

                for (const catId in foodsByMainCategory) {

                    if (mainCatId !== 'all' && catId != mainCatId) {
                        continue;
                    }

                    const mainCatData = foodsByMainCategory[catId];

                    if (!mainCatData || !mainCatData.food_categories) {
                        continue;
                    }

                    for (const foodCatId in mainCatData.food_categories) {

                        const foodCatData = mainCatData.food_categories[foodCatId];

                        if (foodCatData && foodCatData.items) {

                            foodCatData.items.forEach(food => {

                                foods.push({
                                    ...food,
                                    main_category_id: food.main_category_id ?? catId
                                });

                            });
                        }
                    }
                }

                return foods;
            }


            // Find a food by ID
            function getFoodData(foodId) {

                const allFoods = getFoodsForMainCategory('all');

                return allFoods.find(food => food.id == foodId) || null;
            }

            function getDoseData(foodId, doseFormId) {
                const food = getFoodData(foodId);
                if (food && food.food_doses) {
                    return food.food_doses.find(d => d.dose_form_id == doseFormId);
                }
                return null;
            }

            function calculateNutritionForQuantity(food, quantity, doseAmount) {
                // food nutrients are per 100g. doseAmount is the fraction of 100g
                // represented by one selected dose unit.
                const factor = quantity * (parseFloat(doseAmount) || 0);
                return {
                    carbohydrates: (parseFloat(food.carbohydrates_g) || 0) * factor,
                    protein: (parseFloat(food.protein_g) || 0) * factor,
                    fat: (parseFloat(food.fat_g) || 0) * factor,
                    ash: (parseFloat(food.ash_g) || 0) * factor,
                    fiber: (parseFloat(food.fiber_g) || 0) * factor,
                    energy_kcal: (parseFloat(food.energy_kcal) || 0) * factor
                };
            }

            // ===================== THREE-LEVEL SELECTION =====================
            const mainCategorySelect = getEl('mainCategorySelect');
            const foodCategorySelect = getEl('foodCategorySelect');
            const foodSelect = getEl('foodSelect');
            const doseFormSelect = getEl('doseFormSelect');
            const quantInput = getEl('quantInput');
            const mealSelect = getEl('mealSelect');
            const nutritionPreview = getEl('nutritionPreview');

            // ===================== NUTRITION PREVIEW =====================
            function updateNutritionPreview() {
                const foodId = foodSelect?.value;
                const quantity = parseFloat(quantInput?.value) || 1;
                const selectedDose = doseFormSelect?.options[doseFormSelect.selectedIndex];
                const doseName = selectedDose?.text || 'No Dose';
                const dose = foodId && doseFormSelect?.value ?
                    getDoseData(foodId, doseFormSelect.value) :
                    null;
                const doseAmount = parseFloat(dose?.amount) || 0;
                const grams = quantity * doseAmount * 100;

                if (!foodId || !nutritionPreview) {
                    if (nutritionPreview) nutritionPreview.innerHTML = 'Select a food item to see nutritional values';
                    return;
                }

                const food = getFoodData(foodId);
                if (!food) {
                    if (nutritionPreview) nutritionPreview.innerHTML = 'Food item not found';
                    return;
                }

                const nutrition = calculateNutritionForQuantity(food, quantity, doseAmount);

                if (!dose) {
                    nutritionPreview.innerHTML = 'Select a dose form to calculate nutritional values';
                    return;
                }

                nutritionPreview.innerHTML = `
                    <strong>${food.name}</strong> (${food.ar_name || ''})<br>
                    Quantity: ${quantity} ${doseName} (${grams.toFixed(2)}g)<br>
                    Energy: ${nutrition.energy_kcal.toFixed(0)} kcal,
                    Carbs: ${nutrition.carbohydrates.toFixed(1)}g,
                    Protein: ${nutrition.protein.toFixed(1)}g,
                    Fat: ${nutrition.fat.toFixed(1)}g,
                    Fiber: ${nutrition.fiber.toFixed(1)}g
                `;
            }

            // ===================== MAIN CATEGORY CHANGE =====================

            // ===================== SEARCHABLE FOOD SELECTION =====================

            const foodSearchInput = getEl('foodSearchInput');
            const foodSearchOptions = getEl('foodSearchOptions');

            const foodSearchMap = new Map();

            function populateFoodSelect(mainCatId = 'all') {

                if (!foodSelect) return;

                foodSelect.innerHTML = '<option value="">Select Food</option>';

                if (foodSearchInput) {
                    foodSearchInput.value = '';
                }

                if (foodSearchOptions) {
                    foodSearchOptions.innerHTML = '';
                }

                foodSearchMap.clear();

                if (doseFormSelect) {
                    doseFormSelect.innerHTML = '<option value="">Select Dose</option>';
                    doseFormSelect.disabled = true;
                }

                const foods = getFoodsForMainCategory(mainCatId);

                foods.forEach(food => {

                    const option = document.createElement('option');

                    option.value = food.id;
                    option.textContent = food.name;

                    foodSelect.appendChild(option);

                    const displayName = food.name +
                        (food.ar_name ? ' (' + food.ar_name + ')' : '');

                    foodSearchMap.set(displayName, String(food.id));

                    if (foodSearchOptions) {
                        const searchOption = document.createElement('option');
                        searchOption.value = displayName;
                        foodSearchOptions.appendChild(searchOption);
                    }
                });

                foodSelect.disabled = foods.length === 0;

                if (foodSearchInput) {
                    foodSearchInput.disabled = foods.length === 0;
                }

                updateNutritionPreview();
            }

            // Main category change
            if (mainCategorySelect) {
                mainCategorySelect.addEventListener('change', function () {
                    populateFoodSelect(this.value);
                });
            }

            // Select a food from the searchable input
            if (foodSearchInput) {
                foodSearchInput.addEventListener('change', function () {

                    const foodId = foodSearchMap.get(this.value);

                    if (!foodId) {
                        foodSelect.value = '';
                        foodSelect.dispatchEvent(new Event('change'));
                        return;
                    }

                    foodSelect.value = foodId;

                    // Trigger the original dose and nutrition logic
                    foodSelect.dispatchEvent(new Event('change'));
                });
            }

            // Load all foods when the page first opens
            populateFoodSelect(mainCategorySelect ? mainCategorySelect.value : 'all');
            // ===================== LEVEL 3: FOOD CHANGE =====================
            if (foodSelect) {
                foodSelect.addEventListener('change', function () {
                    const foodId = this.value;

                    if (doseFormSelect) {
                        doseFormSelect.innerHTML = '<option value="">Select Dose</option>';
                        doseFormSelect.disabled = true;
                    }

                    if (foodId) {
                        const food = getFoodData(foodId);
                        if (food && food.food_doses && food.food_doses.length > 0 && doseFormSelect) {
                            food.food_doses.forEach(dose => {
                                const doseName = dose.dose_form ? dose.dose_form.name : 'Unknown';
                                const option = document.createElement('option');
                                option.value = dose.dose_form_id;
                                option.textContent = doseName;
                                doseFormSelect.appendChild(option);
                            });
                            doseFormSelect.disabled = false;
                        } else {
                            const option = document.createElement('option');
                            option.value = '';
                            option.textContent = 'No doses available';
                            doseFormSelect.appendChild(option);
                        }
                    }

                    updateNutritionPreview();
                });
            }

            // ===================== QUANTITY CHANGE =====================
            if (quantInput) {
                quantInput.addEventListener('input', updateNutritionPreview);
            }

            // ===================== DOSE CHANGE =====================
            if (doseFormSelect) {
                doseFormSelect.addEventListener('change', updateNutritionPreview);
            }

            // ===================== UI RENDERING =====================
            function renderMealTables() {
                const entries = getEntries();

                let filteredEntries = entries;
                if (entryType === 'specific_days' && currentDay > 0) {
                    filteredEntries = entries.filter(e => e.day_no == currentDay);
                }

                [1, 2, 3, 4, 5].forEach(mealId => {
                    const tbody = getEl('meal-body-' + mealId);
                    const mealEntries = filteredEntries.filter(e => e.meal_id == mealId);

                    if (!tbody) return;

                    if (mealEntries.length === 0) {
                        tbody.innerHTML =
                            '<tr><td colspan="6" class="text-center text-muted py-2">No foods added for this meal</td></tr>';
                        const totalQuant = getEl('meal-total-quant-' + mealId);
                        const totalCal = getEl('meal-total-cal-' + mealId);
                        if (totalQuant) totalQuant.textContent = '0';
                        if (totalCal) totalCal.textContent = '0';
                        return;
                    }

                    let html = '';
                    let totalQuant = 0;
                    let totalCal = 0;

                    const grouped = {};
                    mealEntries.forEach((entry, index) => {
                        const key = entry.item_id + '_' + entry.dose_form_id;
                        if (!grouped[key]) {
                            grouped[key] = {
                                entry: entry,
                                indices: [index],
                                totalQuant: entry.quant || 0,
                                totalCal: entry.calories || 0
                            };
                        } else {
                            grouped[key].indices.push(index);
                            grouped[key].totalQuant += entry.quant || 0;
                            grouped[key].totalCal += entry.calories || 0;
                        }
                    });

                    for (const key in grouped) {
                        const group = grouped[key];
                        const entry = group.entry;
                        const food = getFoodData(entry.item_id);
                        const dose = getDoseData(entry.item_id, entry.dose_form_id);

                        if (!food) continue;

                        totalQuant += group.totalQuant;
                        totalCal += group.totalCal;
                        const isGrouped = group.indices.length > 1;

                        let categoryName = 'Unknown Category';
                        if (food.food_category_id) {
                            const category = foodCategories.find(c => c.id == parseInt(food.food_category_id));
                            if (category) {
                                categoryName = category.name + (category.ar_name ? ' - ' + category.ar_name :
                                    '');
                            }
                        }

                        const doseDisplay = dose ? dose.dose_form.name : 'N/A';
                        const totalDisplay = group.totalQuant.toFixed(2);
                        const totalGrams = dose ? group.totalQuant * (parseFloat(dose.amount) || 0) * 100 : 0;

                        html += '<tr data-entry-key="' + key + '" data-indices="' + group.indices.join(',') +
                            '">';
                        html += '<td class="border px-2 py-1">' + food.name + (food.ar_name ? ' (' + food
                            .ar_name + ')' : '');
                        if (isGrouped) html += ' <span class="text-xs text-muted ml-1">(x' + group.indices
                            .length + ')</span>';
                        html += '</td>';
                        html += '<td class="border px-2 py-1 text-xs text-gray-500">' + categoryName + '</td>';
                        html += '<td class="border px-2 py-1 text-sm">' + doseDisplay + '</td>';
                        html += '<td class="border px-2 py-1 text-center font-semibold">' + totalDisplay +
                            ' (' + totalGrams.toFixed(2) + 'g)</td>';
                        html += '<td class="border px-2 py-1 text-center">' + Math.round(group.totalCal) +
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

                    const totalQuantEl = getEl('meal-total-quant-' + mealId);
                    const totalCalEl = getEl('meal-total-cal-' + mealId);
                    if (totalQuantEl) totalQuantEl.textContent = totalQuant.toFixed(2);
                    if (totalCalEl) totalCalEl.textContent = Math.round(totalCal);
                });
            }

            function updateMacroProgress() {
                const entries = getEntries();

                let filteredEntries = entries;
                if (entryType === 'specific_days' && currentDay > 0) {
                    filteredEntries = entries.filter(e => e.day_no == currentDay);
                }

                let totals = {
                    carbohydrates: 0,
                    protein: 0,
                    fat: 0,
                    fiber: 0,
                    calories: 0
                };

                filteredEntries.forEach(entry => {
                    totals.carbohydrates += entry.carbohydrates || 0;
                    totals.protein += entry.protein || 0;
                    totals.fat += entry.fat || 0;
                    totals.fiber += entry.fiber || 0;
                    totals.calories += entry.calories || 0;
                });

                const targets = {
                    carbohydrates: {
                        target: targetCarbs,
                        el: 'current-carbohydrates',
                        progress: 'progress-carbohydrates'
                    },
                    protein: {
                        target: targetProtein,
                        el: 'current-protein',
                        progress: 'progress-protein'
                    },
                    fat: {
                        target: targetFat,
                        el: 'current-fat',
                        progress: 'progress-fat'
                    },
                    fiber: {
                        target: targetFiber,
                        el: 'current-fiber',
                        progress: 'progress-fiber'
                    },
                    calories: {
                        target: targetCalories,
                        el: 'current-calories',
                        progress: 'progress-calories'
                    }
                };

                for (const key in targets) {
                    const t = targets[key];
                    const current = totals[key] || 0;
                    const target = t.target || 0;

                    const el = getEl(t.el);
                    if (el) el.textContent = Math.round(current);

                    const progress = getEl(t.progress);
                    if (progress && target > 0) {
                        const pct = Math.min((current / target) * 100, 100);
                        progress.style.width = pct + '%';
                        progress.className = 'rounded-full h-2 transition-all duration-500 ' +
                            (pct > 100 ? 'bg-red-600' : pct > 80 ? 'bg-yellow-600' : 'bg-blue-600');
                    }
                }

                return totals;
            }

            function updateSummary() {
                const entries = getEntries();
                let filtered = entries;

                if (entryType === 'specific_days' && currentDay > 0) {
                    filtered = entries.filter(e => e.day_no == currentDay);
                }

                let usedCalories = 0;
                filtered.forEach(entry => {
                    usedCalories += entry.calories || 0;
                });

                const remaining = targetCalories - usedCalories;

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
                if (usedDisplay) usedDisplay.textContent = Math.round(usedCalories);
                if (remainingDisplay) {
                    remainingDisplay.textContent = Math.round(remaining);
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
                updateMacroProgress();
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

                const display = getEl('currentDayDisplay');
                if (display) {
                    display.textContent = dayNames[dayNo] || 'Day ' + dayNo;
                }

                const daySelect = getEl('daySelect');
                if (daySelect) {
                    daySelect.value = dayNo;
                }

                updateUI();
            }

            daySelectorBtns.forEach(btn => {
                btn.addEventListener('click', function () {
                    const dayNo = parseInt(this.dataset.day);
                    const allDaysView = getEl('allDaysView');
                    const regularView = getEl('regularView');

                    if (allDaysView && !allDaysView.classList.contains('hidden')) {
                        if (regularView) regularView.classList.remove('hidden');
                        if (allDaysView) allDaysView.classList.add('hidden');
                    }
                    switchDay(dayNo);
                });
            });

            const daySelect = getEl('daySelect');
            if (daySelect) {
                daySelect.addEventListener('change', function () {
                    const dayNo = parseInt(this.value);
                    switchDay(dayNo);
                });
            }

            // ===================== SHOW ALL DAYS =====================
            window.showAllDays = function () {
                currentDay = 0;

                daySelectorBtns.forEach(btn => {
                    btn.classList.remove('btn-primary', 'text-white');
                    btn.classList.add('btn-outline-primary');
                });

                const display = getEl('currentDayDisplay');
                if (display) {
                    display.textContent = 'All Days';
                }

                const daySelect = getEl('daySelect');
                if (daySelect) {
                    daySelect.value = '';
                }

                const regularView = getEl('regularView');
                const allDaysView = getEl('allDaysView');
                if (regularView) regularView.classList.add('hidden');
                if (allDaysView) allDaysView.classList.remove('hidden');

                renderAllDaysView();
                updateUI();
            };

            // ===================== RENDER ALL DAYS VIEW =====================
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

                const filteredEntries = entries.filter(e => e.day_no > 0);

                if (filteredEntries.length === 0) {
                    container.innerHTML =
                        '<div class="text-center text-muted py-4">No entries assigned to specific days.</div>';
                    if (summary) summary.innerHTML = '';
                    return;
                }

                const entriesByDay = {};
                filteredEntries.forEach(entry => {
                    const dayNo = entry.day_no || 0;
                    if (!entriesByDay[dayNo]) {
                        entriesByDay[dayNo] = [];
                    }
                    entriesByDay[dayNo].push(entry);
                });

                let summaryHtml = '<div class="row">';
                for (const dayNo in entriesByDay) {
                    const dayEntries = entriesByDay[dayNo];
                    const dayName = dayNo == 0 ? 'Unassigned' : (dayNames[dayNo] || 'Day ' + dayNo);
                    const totalCal = dayEntries.reduce((sum, e) => sum + (e.calories || 0), 0);
                    summaryHtml += `
                        <div class="col-md-3 col-sm-6 mb-2">
                            <div class="bg-white p-2 rounded border">
                                <strong>${dayName}</strong>
                                <span class="badge badge-primary float-right">${dayEntries.length} items</span>
                                <br>
                                <small class="text-muted">Calories: ${Math.round(totalCal)}</small>
                            </div>
                        </div>
                    `;
                }
                summaryHtml += '</div>';
                if (summary) summary.innerHTML = summaryHtml;

                let html = '';
                const sortedDays = Object.keys(entriesByDay).sort((a, b) => parseInt(a) - parseInt(b));

                sortedDays.forEach(dayNo => {
                    const dayEntries = entriesByDay[dayNo];
                    const dayName = dayNo == 0 ? 'Unassigned' : (dayNames[dayNo] || 'Day ' + dayNo);

                    html += `<div class="day-group mb-4 border rounded p-3 bg-white">`;
                    html +=
                        `<h6 class="font-bold text-blue-700 border-b pb-2 mb-2"><i class="fas fa-calendar-day"></i> ${dayName}</h6>`;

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
                                <th class="border px-2 py-1 text-left">Qty (Units)</th>
                                <th class="border px-2 py-1 text-center">Cal</th>
                            </tr></thead><tbody>`;

                        mealEntries.forEach(entry => {
                            const food = getFoodData(entry.item_id);
                            if (!food) return;

                            mealTotal += entry.calories || 0;
                            html += `<tr>
                                <td class="border px-2 py-1">${food.name}</td>
                                <td class="border px-2 py-1 text-center">${entry.quant}</td>
                                <td class="border px-2 py-1 text-center">${Math.round(entry.calories)}</td>
                            </tr>`;
                        });

                        html += `</tbody><tfoot class="bg-gray-50 font-bold">
                            <tr><td class="border px-2 py-1">Total</td>
                            <td class="border px-2 py-1"></td>
                            <td class="border px-2 py-1 text-center">${Math.round(mealTotal)}</td></tr>
                        </tfoot></table>`;
                        html += `</div>`;
                        dayTotal += mealTotal;
                    }

                    html +=
                        `<div class="text-right font-bold text-blue-600 mt-2">Day Total: ${Math.round(dayTotal)} kcal</div>`;
                    html += `</div>`;
                });

                container.innerHTML = html;
            }

            // ===================== BACK TO SINGLE DAY VIEW =====================
            window.backToDayView = function (dayNo) {
                const regularView = getEl('regularView');
                const allDaysView = getEl('allDaysView');
                if (regularView) regularView.classList.remove('hidden');
                if (allDaysView) allDaysView.classList.add('hidden');

                if (dayNo) {
                    switchDay(dayNo);
                } else {
                    switchDay(1);
                }
            };

            // ===================== MEAL TABS =====================
            document.querySelectorAll('.meal-tab').forEach(tab => {
                tab.addEventListener('click', function () {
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

            // ===================== ADD ENTRY =====================
            const addEntryForm = getEl('addEntryForm');
            if (addEntryForm) {
                addEntryForm.addEventListener('submit', function (e) {
                    e.preventDefault();

                    const mainCategoryId = mainCategorySelect?.value;
                    const foodId = foodSelect?.value;
                    const doseFormId = doseFormSelect?.value;
                    const quantity = parseFloat(quantInput?.value) || 1;
                    const mealId = parseInt(mealSelect?.value);
                    const dayNo = entryType === 'specific_days' ? parseInt(daySelect?.value) || 1 : 0;

                    if (!mainCategoryId || !foodId || !doseFormId || !mealId) {
                        Toast.error('Please fill all required fields');
                        return;
                    }
                    if (quantity < 0.01) {
                        Toast.error('Quantity must be at least 0.01 dose unit');
                        return;
                    }

                    const food = getFoodData(parseInt(foodId));
                    if (!food) {
                        Toast.error('Food item not found');
                        return;
                    }

                    const dose = getDoseData(parseInt(foodId), parseInt(doseFormId));
                    const doseAmount = parseFloat(dose?.amount) || 0;

                    if (!dose || doseAmount <= 0) {
                        Toast.error('Selected dose amount is not available');
                        return;
                    }

                    const nutrition = calculateNutritionForQuantity(food, quantity, doseAmount);

                    const entries = getEntries();

                    let usedCalories = 0;
                    const filteredEntries = entryType === 'specific_days' ? entries.filter(e => e.day_no ==
                        dayNo) :
                        entries;

                    filteredEntries.forEach(entry => {
                        usedCalories += entry.calories || 0;
                    });

                    if (usedCalories + nutrition.energy_kcal > targetCalories) {
                        Toast.error(
                            `Not enough calories remaining! Available: ${Math.round(targetCalories - usedCalories)} kcal`
                        );
                        return;
                    }

                    const newEntry = {
                        id: Date.now() + Math.random(),
                        item_id: parseInt(foodId),
                        dose_form_id: parseInt(doseFormId),
                        quant: quantity,
                        calories: nutrition.energy_kcal,
                        carbohydrates: nutrition.carbohydrates,
                        protein: nutrition.protein,
                        fat: nutrition.fat,
                        fiber: nutrition.fiber,
                        meal_id: mealId,
                        day_no: dayNo,
                        food_category_id: parseInt(food.food_category_id) || null,
                        main_category_id: parseInt(food.main_category_id) || null
                    };

                    entries.push(newEntry);
                    saveEntries(entries);

                    Toast.success(
                        `Added ${food.name}: ${quantity} ${dose.dose_form?.name || 'units'} (${(quantity * doseAmount * 100).toFixed(2)}g) = ${Math.round(nutrition.energy_kcal)} kcal`,
                        '✅ Food Added!'
                    );

                    // Reset form
                    if (foodSearchInput) {
                        foodSearchInput.value = '';
                    }
                    if (foodSelect) {
                        foodSelect.value = '';
                        foodSelect.dispatchEvent(new Event('change'));
                    }
                    if (doseFormSelect) {
                        doseFormSelect.value = '';
                        doseFormSelect.dispatchEvent(new Event('change'));
                    }
                    if (quantInput) quantInput.value = 1;
                    if (mealSelect) mealSelect.value = '';
                    if (nutritionPreview) nutritionPreview.innerHTML =
                        'Select a food item to see nutritional values';

                    const mealTab = document.querySelector('.meal-tab[data-meal="' + mealId + '"]');
                    if (mealTab) mealTab.click();

                    updateUI();
                });
            }

            // ===================== DELETE ENTRIES =====================
            document.addEventListener('click', function (e) {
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
            window.clearCurrentDay = function () {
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
                completeBtn.addEventListener('click', function () {
                    const entries = getEntries();

                    if (entries.length === 0) {
                        Toast.warning('Please add at least one entry before completing');
                        return;
                    }

                    let totalCalories = 0;
                    entries.forEach(entry => {
                        totalCalories += entry.calories || 0;
                    });

                    if (totalCalories < targetCalories * 0.5) {
                        if (!confirm(
                            `You've used only ${Math.round(totalCalories)} of ${Math.round(targetCalories)} target calories. Continue anyway?`
                        )) {
                            return;
                        }
                    }

                    if (totalCalories > targetCalories) {
                        if (!confirm(
                            `⚠️ You've exceeded the target calories by ${Math.round(totalCalories - targetCalories)} kcal. Continue anyway?`
                        )) {
                            return;
                        }
                    }


                    const submitData = {
                        _token: '{{ csrf_token() }}',
                        visit_id: visitId,
                        type: '{{ $dietPlanType }}',
                        entry_type: '{{ $entryType }}',
                        meal_notes: [1, 2, 3, 4, 5].reduce((notes, mealId) => {
                            notes[mealId] = getEl('meal-note-' + mealId)?.value.trim() || '';
                            return notes;
                        }, {}),
                        theraputic_diet_id: parseInt(theraputicDietId) || 0,
                        target_cal: '{{ $visit->target_calories }}',
                        total_cal: totalCalories,
                        entries: entries.map(entry => ({
                            item_id: parseInt(entry.item_id),
                            dose_form_id: parseInt(entry.dose_form_id),
                            quant: parseFloat(entry.quant),
                            calories: parseFloat(entry.calories),
                            carbohydrates: parseFloat(entry.carbohydrates),
                            protein: parseFloat(entry.protein),
                            fat: parseFloat(entry.fat),
                            fiber: parseFloat(entry.fiber),
                            meal_id: parseInt(entry.meal_id),
                            day_no: parseInt(entry.day_no || 0)
                        }))
                    };
                    console.log("submitData", submitData);
                    completeBtn.disabled = true;
                    completeBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';

                    fetch('{{ route('dietPlans.complete', $visitId) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(submitData)
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Toast.success('Diet plan completed successfully!', '✅ Success!');
                                sessionStorage.removeItem(sessionKey);
                                setTimeout(() => {
                                    window.location.href =
                                        '{{ route('visits.show', $visitId) }}';
                                }, 1500);
                            } else {
                                Toast.error('Error: ' + (data.message || 'Unknown error'));
                                completeBtn.disabled = false;
                                completeBtn.innerHTML =
                                    '<i class="fas fa-check-circle"></i> Complete Diet Plan';
                            }
                        })
                        .catch(function () {
                            Toast.error('Error completing diet plan. Please try again.');
                            completeBtn.disabled = false;
                            completeBtn.innerHTML =
                                '<i class="fas fa-check-circle"></i> Complete Diet Plan';
                        });

                });
            }
                     // ===================== AI GENERATION (MACRO NUTRIENTS) =====================
            const generateAiBtn = getEl('generateAiBtn');
            if (generateAiBtn) {
                generateAiBtn.addEventListener('click', function () {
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
                            type: 'macro_nutrients',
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
                    status.className = 'badge text-bg-success';
                }
            }

            if (entryType === 'specific_days') {
                switchDay(1);
                const display = getEl('currentDayDisplay');
                if (display) {
                    display.textContent = dayNames[1] || 'Day 1';
                }
            }

            // Initialize the tow-level selects
            setTimeout(function () {
                if (mainCategorySelect) {
                    mainCategorySelect.dispatchEvent(new Event('change'));
                }
            }, 100);

            updateUI();

        })();
    </script>
@endsection