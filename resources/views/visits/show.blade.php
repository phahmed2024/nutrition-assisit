@php
    $role = [auth()->user()->role];
    $layout = $role == 'admin' ? 'layout.main' : 'layout.inner';
@endphp

@extends($layout)

@section('content')

    <div class="min-h-screen w-full min-w-0 bg-gray-100 dark:bg-gray-900 p-2 sm:p-4 lg:p-6 overflow-x-hidden">
        <div class="w-full max-w-none min-w-0 bg-white dark:bg-gray-800 shadow-lg rounded-lg p-3 sm:p-5 lg:p-6">
            <!-- ACTION BUTTONS -->
            <div class="flex flex-col md:flex-row md:justify-between mt-6">
                <div class=" flex flex-wrap gap-4 md:mt-0 bg-gray-50 p-4 rounded">
                    <a href="{{ route('visits.edit', $visit->id) }}"
                        class="inline-flex items-center justify-center p-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition duration-200 min-w-[120px]">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Edit Visit
                    </a>

                    <a href="{{ route('visits.destroy', $visit->id) }}"
                        onclick="event.preventDefault(); if(confirm('Are you sure you want to delete this visit? This action cannot be undone.')) { document.getElementById('delete-form-{{ $visit->id }}').submit(); }"
                        class="inline-flex items-center justify-center p-2 bg-red-600 text-white rounded hover:bg-red-700 transition duration-200 min-w-[120px]">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Delete Visit
                    </a>

                    <form id="delete-form-{{ $visit->id }}" action="{{ route('visits.destroy', $visit->id) }}"
                        method="POST">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
                <div class="mt-4 md:mt-0">
                    <a href="{{ route('visits.index', ['patient_id' => $visit->patient_id]) }}"
                        class="inline-block px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 w-full md:w-auto text-center">
                        Back to Visits
                    </a>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-4 w-full min-w-0 mb-6">

                {{-- Visit heading and completion status --}}
                <div class="flex flex-wrap items-center justify-between sm:justify-start gap-x-3 gap-y-2 min-w-0">
                    <h1 class="text-xl sm:text-2xl font-bold text-green-700 dark:text-green-400">
                        Visit Details
                    </h1>

                    <span class="font-bold text-blue-700 dark:text-blue-300 text-sm sm:text-base" id="is_completed">
                        {{ $visit->is_completed ? 'Completed' : 'Not Completed' }}
                    </span>
                </div>

                {{-- Visit summary --}}
                <div class="flex flex-col gap-2 w-full sm:w-auto min-w-0">

                    <div class="font-bold text-sm sm:text-base break-words">
                        <span class="text-red-700 dark:text-red-300">Obesity Status:</span>
                        <span class="ml-1 text-blue-700 dark:text-blue-300" id="obesity-status"></span>
                        <input type="hidden" name="obesity_status_id" id="obesity-status-id">
                    </div>

                    <div class="font-bold text-sm sm:text-base break-words">
                        <span class="text-blue-700 dark:text-blue-200">Fluid Needs:</span>
                        <span class="ml-1 text-red-700 dark:text-red-300" id="fluid-needs">
                            {{ $visit->fluid_needs }}
                        </span>
                        <span class="text-green-600"> ml/Day</span>
                    </div>

                    <div class="font-bold text-sm sm:text-base break-words">
                        <span class="text-blue-700 dark:text-blue-200">Last Target Calories:</span>
                        <span class="ml-1 text-red-700 dark:text-red-300" id="last-target-calories">
                            {{ $visit->target_calories }}
                        </span>
                        <span> kcal/Day</span>
                    </div>

                </div>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 sm:gap-5 w-full min-w-0">
                <!-- LEFT COLUMN - Patient Details -->
                <div class="w-full min-w-0 space-y-2">
                    <div class="flex flex-wrap items-start gap-x-2 gap-y-1 w-full min-w-0 mb-3">
                        <span class="font-semibold w-28 sm:w-36 shrink-0 text-sm sm:text-base">
                            Patient Name:
                        </span>

                        <span class="font-bold flex-1 min-w-0 text-sm sm:text-base text-center break-words">
                            {{ $visit->patient->name }}
                        </span>
                    </div>
                    <div class="flex flex-wrap">
                        <span class="font-semibold w-28 sm:w-36 shrink-0 text-sm sm:text-base ">Visit Date:</span>
                        <span
                            class="font-bold flex-1 min-w-0 text-sm sm:text-base text-center break-words">{{ $visit->created_at->format('Y-m-d') }}</span>
                    </div>
                    <div class="flex">
                        <span class="font-semibold w-28 sm:w-36 shrink-0 text-sm sm:text-base">Sex</span>
                        <span id="sex" class="font-bold flex-1 min-w-0 text-sm sm:text-base text-center break-words                </div>
                        <div class=" flex">
                            <span class="font-semibold w-28 sm:w-36 shrink-0 text-sm sm:text-base">Age:</span>
                            <span id="age"
                                class="font-bold flex-1 min-w-0 text-sm sm:text-base text-center break-words">{{ $visit->patient->age }}</span>
                    </div>
                    <div class="flex">
                        <span class="font-semibold w-28 sm:w-36 shrink-0 text-sm sm:text-base">Height (cm):</span>
                        <span id="height_cm"
                            class="font-bold flex-1 min-w-0 text-sm sm:text-base text-center break-words">{{ $visit->height_cm }}</span>
                    </div>
                    <div class="flex">
                        <span class="font-semibold w-28 sm:w-36 shrink-0 text-sm sm:text-base">Weight (kg):</span>
                        <span id="weight_kg"
                            class="font-bold flex-1 min-w-0 text-sm sm:text-base text-center break-words">{{ $visit->weight_kg }}</span>
                    </div>
                    <div class="flex">
                        <span class="font-semibold w-28 sm:w-36 shrink-0 text-sm sm:text-base">Dry Weight:</span>
                        <span
                            class="font-bold flex-1 min-w-0 text-sm sm:text-base text-center break-words">{{ $visit->dry_weight }}</span>
                    </div>
                    <div class="flex">
                        <span class="font-semibold w-28 sm:w-36 shrink-0 text-sm sm:text-base">Usual Weight:</span>
                        <span
                            class="font-bold flex-1 min-w-0 text-sm sm:text-base text-center break-words">{{ $visit->usual_weight }}</span>
                    </div>
                    <div class="flex">
                        <span class="font-semibold w-28 sm:w-36 shrink-0 text-sm sm:text-base">Target Weight (kg):</span>
                        <span id="target_weight"
                            class="font-bold flex-1 min-w-0 text-sm sm:text-base text-center break-words">{{ $visit->target_weight }}</span>
                    </div>

                    <div class="flex">
                        <span class="font-semibold w-28 sm:w-36 shrink-0 text-sm sm:text-base">Ideal Weight:</span>
                        <span
                            class="font-bold flex-1 min-w-0 text-sm sm:text-base text-center break-words">{{ $visit->ideal_weight }}</span>
                    </div>
                    <div class="flex">
                        <span class="font-semibold w-28 sm:w-36 shrink-0 text-sm sm:text-base">Adjusted Weight:</span>
                        <span
                            class="font-bold flex-1 min-w-0 text-sm sm:text-base text-center break-words">{{ $visit->adjusted_weight }}</span>
                    </div>
                    <div class="flex">
                        <span class="font-semibold w-28 sm:w-36 shrink-0 text-sm sm:text-base">BMI (kg/m²):</span>
                        <span
                            class="font-bold flex-1 min-w-0 text-sm sm:text-base text-center break-words">{{ $visit->bmi }}</span>
                    </div>
                    <div class="flex">
                        <span class="font-semibold w-28 sm:w-36 shrink-0 text-sm sm:text-base">Waist Circumference:</span>
                        <span
                            class="font-bold flex-1 min-w-0 text-sm sm:text-base text-center break-words">{{ $visit->waist_circum }}</span>
                    </div>
                    <div class="flex">
                        <span class="font-semibold w-28 sm:w-36 shrink-0 text-sm sm:text-base">Hip Circumference:</span>
                        <span
                            class="font-bold flex-1 min-w-0 text-sm sm:text-base text-center break-words">{{ $visit->hip_circum }}</span>
                    </div>
                    <div class="flex">
                        <span class="font-semibold w-28 sm:w-36 shrink-0 text-sm sm:text-base">Mid Upper Arm
                            Circumference:</span>
                        <span
                            class="font-bold flex-1 min-w-0 text-sm sm:text-base text-center break-words">{{ $visit->mid_upper_circm }}</span>
                    </div>
                    <div class="flex">
                        <span class="font-semibold w-28 sm:w-36 shrink-0 text-sm sm:text-base">Activity Level:</span>
                        <span
                            class="font-bold flex-1 min-w-0 text-sm sm:text-base text-center break-words">{{ $activityLevel ? $activityLevel->name : 'Not specified' }}</span>
                    </div>
                    <div class="flex">
                        <span class="font-semibold w-28 sm:w-36 shrink-0 text-sm sm:text-base">Hepatic Patient:</span>
                        <span
                            class="font-bold flex-1 min-w-0 text-sm sm:text-base text-center break-words">{{ $visit->patient->hepatic_patient ? 'Yes' : 'No' }}</span>
                    </div>
                    <div class="flex">
                        <span class="font-semibold w-28 sm:w-36 shrink-0 text-sm sm:text-base">Drain Wound:</span>
                        <span
                            class="font-bold flex-1 min-w-0 text-sm sm:text-base text-center break-words">{{ $visit->drain_wound ? 'Yes' : 'No' }}</span>
                    </div>
                    <div class="flex">
                        <span class="font-semibold w-28 sm:w-36 shrink-0 text-sm sm:text-base">Infection Disease:</span>
                        <span
                            class="font-bold flex-1 min-w-0 text-sm sm:text-base text-center break-words">{{ $visit->infection ? 'Yes' : 'No' }}</span>
                    </div>
                    <div class="flex">
                        <span class="font-semibold w-28 sm:w-36 shrink-0 text-sm sm:text-base">Condition:</span>
                        <span class="font-bold flex-1 text-center items-center">
                            @if ($visit->patient->ckd)
                                CKD
                            @elseif ($visit->patient->akd)
                                AKD
                            @else
                                Normal
                            @endif
                        </span>
                    </div>
                    <div class="flex">
                        <span class="font-semibold w-28 sm:w-36 shrink-0 text-sm sm:text-base">Dialysis Patient:</span>
                        <span
                            class="font-bold flex-1 text-center items-center">{{ $visit->dialysis_patient ? 'Yes' : 'No' }}</span>
                    </div>
                    <div class="flex flex-col space-y-2">
                        <div class="flex items-center">
                            <span class="font-semibold w-28 sm:w-36 shrink-0 text-sm sm:text-base">Attachments:</span>
                            @if ($visit->attachments->count() > 0)
                                <span class="text-gray-600 flex-1">{{ $visit->attachments->count() }} file(s)</span>
                            @else
                                <span class="text-gray-500 flex-1">No attachments</span>
                            @endif
                        </div>

                        @if ($visit->attachments->count() > 0)
                            <div class="ml-40">
                                @foreach ($visit->attachments as $attachment)
                                    <div class="flex items-center space-x-2 mb-1">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13">
                                            </path>
                                        </svg>
                                        <a href="{{ Storage::disk('public')->url($attachment->filepath) }}" target="_blank"
                                            class="text-blue-600 hover:underline flex-1">
                                            {{ $attachment->filename }}
                                        </a>
                                        @if ($attachment->file_size)
                                            <span class="text-xs text-gray-400">
                                                {{ number_format($attachment->file_size / 1024, 2) }} KB
                                            </span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div class="flex col-span-2">
                        <span class="font-semibold w-28 sm:w-36 shrink-0 text-sm sm:text-base">Notes:</span>
                        <span class="font-bold flex-1 text-center border border-gray-300 p-2">{{ $visit->notes }}</span>
                    </div>
                </div>

                <!-- RIGHT COLUMN - Calorie Calculator -->
                <div class="min-w-0 w-full p-2 bg-white shadow rounded-lg">
                    <h2 class="text-2xl font-bold mb-4 text-gray-800">Daily Caloric Needs Calculator</h2>

                    <!-- Method selection -->
                    <div class="space-y-3">
                        <label class="flex items-center space-x-3">
                            <input type="radio" name="method" value="ideal" class="form-radio text-green-600">
                            <span class="text-gray-700">Ideal-Adjusted Method</span>
                        </label>
                        <label class="flex items-center space-x-3">
                            <input type="radio" name="method" value="mifflin" class="form-radio text-green-600">
                            <span class="text-gray-700">Mifflin-St Jeor</span>
                        </label>
                        <label class="flex items-center space-x-3">
                            <input type="radio" name="method" value="harris" class="form-radio text-green-600">
                            <span class="text-gray-700">Harris-Benedict</span>
                        </label>
                        <label class="flex items-center space-x-3">
                            <input type="radio" name="method" value="who" class="form-radio text-green-600">
                            <span class="text-gray-700">WHO/FAO</span>
                        </label>
                        <label class="flex items-center space-x-3">
                            <input type="radio" name="method" value="katch" class="form-radio text-green-600">
                            <span class="text-gray-700">Katch-McArdle</span>
                        </label>
                        <label class="flex items-center space-x-3">
                            <input type="radio" name="method" value="simple" class="form-radio text-green-600">
                            <span class="text-gray-700">Simplified Rule</span>
                        </label>
                        <div id="simpleOptions" class="hidden">
                            <label class="block text-gray-700 font-semibold">Select Factor</label>
                            <select id="factorSelect" class="border rounded p-2 w-24">
                                <option value="25">25</option>
                                <option value="28">28</option>
                                <option value="30">30</option>
                                <option value="35">35</option>
                            </select>
                            <label class="block text-gray-700 font-semibold">Select Weight Type</label>
                            <select id="weightSelect" class="border rounded p-2 w-48">
                                <option value="actual">Actual Weight</option>
                                <option value="adjusted">Adjusted Weight</option>
                                <option value="ideal">Ideal Body Weight</option>
                            </select>
                        </div>
                    </div>

                    <!-- Calculate button -->
                    <div class="mt-6">
                        <button id="calculateBtn" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                            Calculate
                        </button>
                    </div>

                    <!-- Result -->
                    <div class="mt-4 flex flex-col gap-1">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Calories Needed:</label>
                            <div class="flex items-center space-x-2">
                                <input type="text" id="calorieResult" readonly
                                    class="w-full border rounded p-2 bg-gray-100 text-gray-800" value="">
                                <span class="font-bold">kcal/day</span>
                            </div>
                        </div>

                        <!-- ONLY ONE FORM FOR UPDATING CALORIES -->
                        <form action="{{ route('visits.updateTargetCalories', $visit->id) }}" method="POST">
                            @csrf
                            <div class="flex flex-col sm:flex-row items-center space-x-2">
                                <label class="block text-gray-700 font-semibold whitespace-nowrap">Target Calories:</label>
                                <div>
                                    <button type="button" id="decreaseBtn"
                                        class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">-</button>
                                    <input type="number" id="targetCalorie" name="target_calories"
                                        class="w-20 text-center border rounded p-2 bg-gray-100 text-gray-800" value="">
                                    <button type="button" id="increaseBtn"
                                        class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600">+</button>
                                </div>
                            </div>
                            <button type="submit"
                                class="w-full bg-emerald-600 text-white py-2 rounded hover:bg-emerald-700">
                                Save Target Calories
                            </button>
                        </form>
                        <!-- END OF CALORIES FORM -->
                    </div>
                </div>
                <!-- END OF RIGHT COLUMN -->
            </div>
            <!-- END OF GRID -->
            @if ($whoGrowthAssessment && $whoGrowthAssessment['age']['completed_months'] < 216)
                <!-- WHO GROWTH ASSESSMENT -->
                <div class="mt-8 border-t pt-6">
                    <h2 class="text-2xl font-bold mb-4 text-green-700">
                        WHO Growth Assessment
                    </h2>

                    @if ($whoGrowthAssessment)
                        <div class="mb-4 grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div class="bg-gray-50 p-3 rounded">
                                <span class="font-semibold">Age:</span>
                                {{ $whoGrowthAssessment['age']['completed_months'] }} months
                                ({{ $whoGrowthAssessment['age']['days'] }} days)
                            </div>

                            <div class="bg-gray-50 p-3 rounded">
                                <span class="font-semibold">Reference:</span>
                                {{ strtoupper($whoGrowthAssessment['reference']) }}
                            </div>

                            <div class="bg-gray-50 p-3 rounded">
                                <span class="font-semibold">WHO BMI:</span>
                                {{ $whoGrowthAssessment['who_bmi'] }}
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full border rounded-lg">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 border text-left">Indicator</th>
                                        <th class="px-4 py-2 border text-center">Z-score</th>
                                        <th class="px-4 py-2 border text-center">Plausibility Flag</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $indicatorNames = [
                                            'hfa' => 'Height-for-Age (HAZ)',
                                            'wfa' => 'Weight-for-Age (WAZ)',
                                            'bfa' => 'BMI-for-Age (BAZ)',
                                            'wfl' => 'Weight-for-Length (WLZ)',
                                            'wfh' => 'Weight-for-Height (WHZ)',
                                        ];
                                    @endphp

                                    @foreach ($whoGrowthAssessment['indicators'] as $key => $indicator)
                                        <tr>
                                            <td class="px-4 py-2 border">
                                                {{ $indicatorNames[$key] ?? strtoupper($key) }}
                                            </td>

                                            <td class="px-4 py-2 border text-center font-semibold">
                                                {{ number_format($indicator['zscore'], 2) }}
                                            </td>

                                            <td class="px-4 py-2 border text-center">
                                                @if ($indicator['plausibility_flag'] == 0)
                                                    <span class="text-green-600 font-semibold">
                                                        0 - Within limits
                                                    </span>
                                                @else
                                                    <span class="text-red-600 font-semibold">
                                                        1 - Outside limits
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="card mt-4">
                                <div class="card-header">
                                    <button class="btn btn-primary" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#whoGrowthCharts" aria-expanded="false" aria-controls="whoGrowthCharts">
                                        <i class="fas fa-chart-line me-2"></i>
                                        Show Growth Charts
                                    </button>
                                </div>

                                <div class="collapse" id="whoGrowthCharts">
                                    <div class="card-body">

                                        <div class="card mb-3">
                                            <div class="card-header">
                                                <h5 class="mb-0">Height-for-Age (HAZ)</h5>
                                                <small class="text-muted">WHO Growth Standards</small>
                                            </div>

                                            <div class="card-body">
                                                <div class="relative w-full min-w-0" style="height: 350px;">
                                                    <canvas id="whoHfaChart"></canvas>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Weight-for-Age -->
                                        <div class="card mb-3">
                                            <div class="card-header">
                                                <h5 class="mb-0">Weight-for-Age (WAZ)</h5>
                                                <small class="text-muted">WHO Growth Standards</small>
                                            </div>
                                            <div class="card-body">
                                                <div class="relative w-full min-w-0" style="height: 350px;">
                                                    <canvas id="whoWfaChart"></canvas>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- BMI-for-Age -->
                                        <div class="card mb-3">
                                            <div class="card-header">
                                                <h5 class="mb-0">BMI-for-Age (BAZ)</h5>
                                                <small class="text-muted">WHO Growth Standards</small>
                                            </div>
                                            <div class="card-body">
                                                <div class="relative w-full min-w-0" style="height: 350px;">
                                                    <canvas id="whoBfaChart"></canvas>
                                                </div>
                                            </div>
                                        </div>
                                        @if ($whoGrowthAssessment['reference'] === 'who2006' && $whoGrowthAssessment['age']['completed_months'] < 24)
                                            <!-- Weight-for-Length -->
                                            <div class="card mb-3">
                                                <div class="card-header">
                                                    <h5 class="mb-0">Weight-for-Length (WFL)</h5>
                                                    <small class="text-muted">WHO Growth Standards — Under 2 Years</small>
                                                </div>
                                                <div class="card-body">
                                                    <div class="relative w-full min-w-0" style="height: 350px;">
                                                        <canvas id="whoWflChart"></canvas>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        @if (
                                                $whoGrowthAssessment['reference'] === 'who2006' &&
                                                $whoGrowthAssessment['age']['completed_months'] >= 24 &&
                                                $whoGrowthAssessment['age']['completed_months'] <= 60
                                            )
                                            <!-- Weight-for-Height -->
                                            <div class="card mb-3">
                                                <div class="card-header">
                                                    <h5 class="mb-0">Weight-for-Height (WFH)</h5>
                                                    <small class="text-muted">WHO Growth Standards — 2 to 5 Years</small>
                                                </div>
                                                <div class="card-body">
                                                    <div class="relative w-full min-w-0" style="height: 350px;">
                                                        <canvas id="whoWfhChart"></canvas>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                            </div>
                        </div>

                        <p class="text-sm text-gray-500 mt-3">
                            A plausibility flag identifies measurements outside WHO
                            plausibility limits. It is not a diagnosis.
                        </p>
                    @else
                        <p class="text-red-600">
                            {{ $whoGrowthError ?? 'WHO assessment is unavailable.' }}
                        </p>
                    @endif
                </div>
                <!-- END WHO GROWTH ASSESSMENT -->
            @endif
            <!-- DIET PLANS SECTION - COMPLETELY OUTSIDE ANY FORM -->
            <div class=" border-t p-2 sm:p-4 lg:p-6 mt-6">
                @php
                    $dietPlans = $visit->dietPlan()->with('theraputicDiet')->orderBy('created_at', 'desc')->get();
                @endphp

                @if ($dietPlans->count() > 0)
                    <h2 class="text-2xl font-bold mb-4 text-gray-800">Diet Plans</h2>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border rounded-lg">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-2 border">Date</th>
                                    <th class="px-4 py-2 border">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($dietPlans as $plan)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-2 border text-center">
                                            {{ $plan->created_at ? $plan->created_at->format('Y-m-d') : 'N/A' }}
                                        </td>
                                        <td class="px-4 py-2 border text-center">
                                            <div class="flex gap-2 justify-center">
                                                <a href="{{ route('dietPlans.edit', $plan->id) }}"
                                                    class="px-3 py-1 bg-yellow-600 text-white rounded hover:bg-yellow-700 text-sm">
                                                    Edit
                                                </a>
                                                <!-- <a href="{{ route('dietPlans.print', $plan->id) }}"
                                                                                                                        class="px-3 py-1 bg-black text-white rounded hover:bg-yellow-700 text-sm">
                                                                                                                        Print
                                                                                                                    </a> -->
                                                <a href="{{ route('dietPlans.preview', $plan->id) }}"
                                                    class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
                                                    Preview
                                                </a>

                                                <!-- STANDALONE DELETE FORM - NOT INSIDE ANY FORM -->
                                                <form method="POST" action="{{ route('dietPlans.destroy', $plan->id) }}"
                                                    onsubmit="return confirm('Delete this diet plan?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 text-sm">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                                <div
                                    class="flex flex-col sm:flex-row items-center justify-center gap-3 text-center p-2 bg-gray-50 rounded-lg">
                                    <p class="text-gray-500">No diet plan created yet</p>

                                    <a href="{{ route('dietPlans.create', $visit->id) }}"
                                        class="inline-block px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                                        Create Diet Plan
                                    </a>
                                    <a href="{{ route('dietPlans.templates', $visit->id) }}"
                                          class="btn btn-outline-success"> <i class="fas fa-bookmark me-1"></i>
                                          Use Saved Template                   
                                    </a>
                                </div>  
                @endif
                </div>
                <!-- END DIET PLANS SECTION -->


                <!-- END ACTION BUTTONS -->

            </div>
        </div>

        <script>
            // Values from Blade
            const weightKg = parseFloat(document.getElementById('weight_kg').textContent) || 70;
            const heightCm = parseFloat(document.getElementById('height_cm').textContent) || 170;
            const bmi = parseFloat("{{ $visit->bmi ?? '' }}");
            const age = parseInt("{{ $visit->patient->age ?? '' }}");
            // WHO BMI-for-Age data for this visit
            const whoBfaZScore = @json(data_get($whoGrowthAssessment, 'indicators.bfa.zscore'));
            const whoCompletedMonths = @json(data_get($whoGrowthAssessment, 'age.completed_months'));
            const hepaticPatient = parseInt("{{ $visit->patient->hepatic_patient ?? '' }}");
            const ascitisLevel = "{{ $visit->ascitis_level_id ?? '' }}";
            const activityLevel = parseInt("{{ $visit->activity_level_id ?? '' }}");
            const sex = "{{ $visit->patient->sex }}";
            const ibw = parseFloat("{{ $visit->ideal_weight ?? '' }}") || 0; // Fix: parseFloat
            const adjBW = parseFloat("{{ $visit->adjusted_weight ?? '' }}") || 0; // Fix: parseFloat
            const weightInput = document.getElementById('weight_kg');
            let obesityStatusId = null;

            // Fix: Check if ibw is valid before comparison
            if (ibw > 0 && weightKg > 1.3 * ibw) {
                if (weightInput) {
                    weightInput.classList.remove("bg-gray-100");
                    weightInput.classList.add("bg-red-200");
                }
            } else if (weightInput) {
                weightInput.classList.remove("bg-red-200");
                weightInput.classList.add("bg-gray-100");
            }

            document.addEventListener('DOMContentLoaded', () => {
                const targetCalorieEl = document.getElementById('targetCalorie');
                const targetCalories = @json($visit->target_calories);

                if (targetCalorieEl && targetCalories !== null && targetCalories !== '') {
                    targetCalorieEl.value = parseInt(targetCalories, 10);
                }
            });

            const obesityStatusMap = {
                1: "Normal weight",
                2: "Overweight",
                3: "Obese",
                4: "Underweight",
                5: "Obese (Class I)",
                6: "Obese (Class II)",
                7: "Obese (Class III)",
                8: "Malnutrition",
                9: "N/A (Under 18)",
                10: "Possible risk of overweight",
                11: "Severe obesity"
            };

            function getObesityStatus() {

                if (isNaN(weightKg) || isNaN(heightCm) || heightCm <= 0) {
                    return null;
                }

                const calculatedBmi = weightKg / Math.pow(heightCm / 100, 2);

                // Children and adolescents: WHO BMI-for-Age classification
                if (whoCompletedMonths !== null &&
                    whoCompletedMonths !== undefined &&
                    whoCompletedMonths < 216) {

                    if (whoBfaZScore === null ||
                        whoBfaZScore === undefined ||
                        !Number.isFinite(Number(whoBfaZScore))) {
                        return null;
                    }

                    const z = Number(whoBfaZScore);

                    // WHO 2006: birth to 5 years
                    if (whoCompletedMonths <= 60) {

                        if (z > 3) {
                            obesityStatusId = 3; // Obese
                        } else if (z > 2) {
                            obesityStatusId = 2; // Overweight
                        } else if (z > 1) {
                            obesityStatusId = 10; // Possible risk of overweight
                        } else if (z < -3) {
                            obesityStatusId = 8; // Malnutrition
                        } else if (z < -2) {
                            obesityStatusId = 4; // Underweight
                        } else {
                            obesityStatusId = 1; // Normal weight
                        }

                    }

                    // WHO 2007: 5 to under 19 years
                    else {

                        if (z > 3) {
                            obesityStatusId = 11; // Severe obesity
                        } else if (z > 2) {
                            obesityStatusId = 3; // Obese
                        } else if (z > 1) {
                            obesityStatusId = 2; // Overweight
                        } else if (z < -3) {
                            obesityStatusId = 8; // Severe thinness / malnutrition
                        } else if (z < -2) {
                            obesityStatusId = 4; // Thinness / underweight
                        } else {
                            obesityStatusId = 1; // Normal weight
                        }
                    }

                    return obesityStatusId;
                }
                // Adults: retain your existing classification
                if (hepaticPatient === 1) {
                    if (ascitisLevel === '1' && calculatedBmi < 22) obesityStatusId = 8;
                    else if (ascitisLevel === '2' && calculatedBmi < 23) obesityStatusId = 8;
                    else if (ascitisLevel === '4' && calculatedBmi < 25) obesityStatusId = 8;
                    else if (calculatedBmi < 18.5) obesityStatusId = 4;
                    else if (calculatedBmi < 25) obesityStatusId = 1;
                    else if (calculatedBmi < 30) obesityStatusId = 2;
                    else obesityStatusId = 3;

                } else if (age >= 65) {

                    if (calculatedBmi < 22) obesityStatusId = 4;
                    else if (calculatedBmi < 27) obesityStatusId = 1;
                    else if (calculatedBmi < 30) obesityStatusId = 2;
                    else obesityStatusId = 3;

                } else {

                    if (calculatedBmi < 18.5) obesityStatusId = 4;
                    else if (calculatedBmi < 25) obesityStatusId = 1;
                    else if (calculatedBmi < 30) obesityStatusId = 2;
                    else if (calculatedBmi < 35) obesityStatusId = 5;
                    else if (calculatedBmi < 40) obesityStatusId = 6;
                    else obesityStatusId = 7;
                }

                return obesityStatusId;
            }
            // Fix: Properly handle the return value
            const statusId = getObesityStatus();
            const statusName = obesityStatusMap[statusId] || 'N/A';

            // Fix: Check if bmi is defined and elements exist
            const obesityStatusEl = document.getElementById('obesity-status');
            const obesityStatusIdEl = document.getElementById('obesity-status-id');

            if (obesityStatusEl && obesityStatusIdEl) {
                if (!isNaN(bmi) && bmi > 0 && statusId !== null) {
                    obesityStatusEl.textContent = statusName;
                    obesityStatusIdEl.value = statusId;
                } else {
                    obesityStatusEl.textContent = 'N/A';
                    obesityStatusIdEl.value = '';
                }
            }

            // Fix: Get elements with null checks
            const calorieInput = document.getElementById('calorieResult');
            const targetCalorieInput = document.getElementById('targetCalorie');
            const decreaseBtn = document.getElementById('decreaseBtn');
            const increaseBtn = document.getElementById('increaseBtn');

            // Fix: Proper event listener for decrease button
            if (decreaseBtn && targetCalorieInput) {
                decreaseBtn.addEventListener('click', () => {
                    let current = parseInt(targetCalorieInput.value) || 0;
                    targetCalorieInput.value = current - 100;
                });
            }

            // Fix: Proper event listener for increase button (was incorrectly structured)
            if (increaseBtn && targetCalorieInput) {
                increaseBtn.addEventListener('click', () => {
                    let current = parseInt(targetCalorieInput.value) || 0;
                    targetCalorieInput.value = current + 100;
                });
            }

            // Fix: Remove duplicate/incorrect code that was inside the event listener
            // The following block was incorrectly placed and has been removed:
            // if (!isNaN(bmi)) {
            //     document.getElementById('obesity-status').textContent = getObesityStatus().statusName;
            //     document.getElementById('obesity-status-id').value = getObesityStatus().obesityStatusId;
            // } else {
            //     document.getElementById('obesity-status').textContent = 'N/A';
            // }

            function calcIdealAdjustedCalories(adjBW) {
                let factor = 25;
                return (adjBW * factor).toFixed(0);
            }

            function calcMifflinCalories(weightKg, heightCm, age, sex, activityLevel) {
                let activityFactor;
                switch (activityLevel) {
                    case 1:
                        activityFactor = 1.2;
                        break;
                    case 2:
                        activityFactor = 1.375;
                        break;
                    case 3:
                        activityFactor = 1.55;
                        break;
                    case 4:
                        activityFactor = 1.725;
                        break;
                    case 5:
                        activityFactor = 1.9;
                        break;
                    default:
                        activityFactor = 1.2;
                }
                let bmr = sex === "male" ?
                    (10 * weightKg) + (6.25 * heightCm) - (5 * age) + 5 :
                    (10 * weightKg) + (6.25 * heightCm) - (5 * age) - 161;
                return (bmr * activityFactor).toFixed(0);
            }

            function calcHarrisCalories(weightKg, heightCm, age, sex, activityLevel) {
                let activityFactor;
                switch (activityLevel) {
                    case 1:
                        activityFactor = 1.2;
                        break;
                    case 2:
                        activityFactor = 1.375;
                        break;
                    case 3:
                        activityFactor = 1.55;
                        break;
                    case 4:
                        activityFactor = 1.725;
                        break;
                    case 5:
                        activityFactor = 1.9;
                        break;
                    default:
                        activityFactor = 1.2;
                }
                let bmr = sex === "male" ?
                    66.5 + (13.75 * weightKg) + (5.003 * heightCm) - (6.755 * age) :
                    655.1 + (9.563 * weightKg) + (1.850 * heightCm) - (4.676 * age);
                return (bmr * activityFactor).toFixed(0);
            }

            function calcWHOCalories(weightKg, heightCm, age, sex) {
                let result;
                if (age >= 18 && age <= 30) {
                    result = sex === "male" ?
                        (15.3 * weightKg + 679) :
                        (14.7 * weightKg + 496);
                } else if (age > 30 && age <= 60) {
                    result = sex === "male" ?
                        (11.6 * weightKg + 879) :
                        (8.7 * weightKg + 829);
                } else {
                    result = sex === "male" ?
                        (13.5 * weightKg + 487) :
                        (10.5 * weightKg + 596);
                }
                return result.toFixed(0);
            }

            // Fix: Check if radio buttons exist before adding listeners
            const methodRadios = document.querySelectorAll('input[name="method"]');
            if (methodRadios.length > 0) {
                methodRadios.forEach(radio => {
                    radio.addEventListener('change', () => {
                        const simpleOptions = document.getElementById('simpleOptions');
                        if (simpleOptions) {
                            if (radio.value === "simple") {
                                simpleOptions.classList.remove('hidden');
                            } else {
                                simpleOptions.classList.add('hidden');
                            }
                        }
                    });
                });
            }

            // Fix: Check if calculate button exists
            const calculateBtn = document.getElementById('calculateBtn');
            if (calculateBtn) {
                calculateBtn.addEventListener('click', () => {
                    const selectedMethod = document.querySelector('input[name="method"]:checked');
                    if (!selectedMethod) {
                        alert("Please select a method first");
                        return;
                    }

                    let result = 0;
                    const simpleOptions = document.getElementById('simpleOptions');

                    switch (selectedMethod.value) {
                        case "ideal":
                            if (simpleOptions) simpleOptions.classList.add('hidden');
                            result = calcIdealAdjustedCalories(adjBW);
                            break;
                        case "mifflin":
                            if (simpleOptions) simpleOptions.classList.add('hidden');
                            result = calcMifflinCalories(weightKg, heightCm, age, sex, activityLevel);
                            break;
                        case "harris":
                            if (simpleOptions) simpleOptions.classList.add('hidden');
                            result = calcHarrisCalories(weightKg, heightCm, age, sex, activityLevel);
                            break;
                        case "who":
                            if (simpleOptions) simpleOptions.classList.add('hidden');
                            result = calcWHOCalories(weightKg, heightCm, age, sex);
                            break;
                        case "katch":
                            if (simpleOptions) simpleOptions.classList.add('hidden');
                            const leanMass = weightKg * 0.8;
                            result = (370 + (21.6 * leanMass)).toFixed(0);
                            break;
                        case "simple":
                            if (simpleOptions) simpleOptions.classList.remove('hidden');
                            const factor = parseInt(document.getElementById('factorSelect').value);
                            const weightType = document.getElementById('weightSelect').value;
                            let chosenWeight = weightKg;
                            if (weightType === "adjusted") chosenWeight = adjBW;
                            if (weightType === "ideal") chosenWeight = ibw;
                            result = (chosenWeight * factor).toFixed(0);
                            break;
                    }

                    if (calorieInput) calorieInput.value = result;
                    if (targetCalorieInput) targetCalorieInput.value = result;
                });
            }

            const whoGrowthCharts = document.getElementById('whoGrowthCharts');

            if (whoGrowthCharts) {
                whoGrowthCharts.addEventListener('shown.bs.collapse', function() {

                    const referenceData = @json($whoGrowthReferenceCurves);
                    const patientData = @json($whoGrowthChartData);

                    const sdLabels = {
                        SD3neg: '-3 SD',
                        SD2neg: '-2 SD',
                        SD1neg: '-1 SD',
                        SD0: 'Median',
                        SD1: '+1 SD',
                        SD2: '+2 SD',
                        SD3: '+3 SD'
                    };

                    const chartConfigs = [{
                            id: 'whoHfaChart',
                            key: 'hfa',
                            title: 'WHO Height-for-Age (0–19 Years)',
                            xLabel: 'Age (Months)',
                            yLabel: 'Height (cm)',
                            patientLabel: 'Patient Height',
                            patientX: 'age_months',
                            patientY: 'height_cm',
                            unit: 'cm',
                            maxX: 228
                        },
                        {
                            id: 'whoWfaChart',
                            key: 'wfa',
                            title: 'WHO Weight-for-Age (0–10 Years)',
                            xLabel: 'Age (Months)',
                            yLabel: 'Weight (kg)',
                            patientLabel: 'Patient Weight',
                            patientX: 'age_months',
                            patientY: 'weight_kg',
                            unit: 'kg',
                            maxX: 120
                        },
                        {
                            id: 'whoBfaChart',
                            key: 'bfa',
                            title: 'WHO BMI-for-Age (0–19 Years)',
                            xLabel: 'Age (Months)',
                            yLabel: 'BMI (kg/m²)',
                            patientLabel: 'Patient BMI',
                            patientX: 'age_months',
                            patientY: 'bmi',
                            unit: 'kg/m²',
                            maxX: 228
                        },
                        {
                            id: 'whoWflChart',
                            key: 'wfl',
                            title: 'WHO Weight-for-Length (0–2 Years)',
                            xLabel: 'Length (cm)',
                            yLabel: 'Weight (kg)',
                            patientLabel: 'Patient Weight',
                            patientX: 'length_cm',
                            patientY: 'weight_kg',
                            unit: 'kg',
                            minX: 45,
                            maxX: 110
                        },
                        {
                            id: 'whoWfhChart',
                            key: 'wfh',
                            title: 'WHO Weight-for-Height (2–5 Years)',
                            xLabel: 'Height (cm)',
                            yLabel: 'Weight (kg)',
                            patientLabel: 'Patient Weight',
                            patientX: 'height_cm',
                            patientY: 'weight_kg',
                            unit: 'kg',
                            minX: 65,
                            maxX: 120
                        }
                    ];

                    chartConfigs.forEach(function(config) {

                        const canvas = document.getElementById(config.id);

                        if (!canvas) {
                            return;
                        }

                        const referenceCurves = referenceData[config.key] || {};
                        const patientPoints = patientData[config.key] || [];

                        const datasets = Object.keys(sdLabels).map(function(key) {
                            return {
                                label: sdLabels[key],
                                data: referenceCurves[key] || [],
                                parsing: false,
                                showLine: true,
                                pointRadius: 0,
                                borderWidth: key === 'SD0' ? 3 : 1.5,
                                tension: 0
                            };
                        });

                        datasets.push({
                            label: config.patientLabel,
                            data: patientPoints.map(function(point) {
                                return {
                                    x: point[config.patientX],
                                    y: point[config.patientY],
                                    date: point.date
                                };
                            }),
                            parsing: false,
                            showLine: false,
                            borderWidth: 0,
                            pointRadius: 5,
                            pointHoverRadius: 7
                        });

                        const existingChart = Chart.getChart(canvas);

                        if (existingChart) {
                            existingChart.destroy();
                        }

                        const xScale = {
                            type: 'linear',
                            title: {
                                display: true,
                                text: config.xLabel
                            }
                        };

                        if (config.minX !== undefined) {
                            xScale.min = config.minX;
                        } else {
                            xScale.min = 0;
                        }

                        if (config.maxX !== undefined) {
                            xScale.max = config.maxX;
                        }

                        new Chart(canvas, {
                            type: 'scatter',
                            data: {
                                datasets: datasets
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                interaction: {
                                    mode: 'nearest',
                                    intersect: false
                                },
                                plugins: {
                                    title: {
                                        display: true,
                                        text: config.title
                                    },
                                    tooltip: {
                                        callbacks: {
                                            title: function(context) {
                                                return 'Visit: ' + (context[0].raw.date ??
                                                    'Unknown date');
                                            },
                                            label: function(context) {
                                                const x = context.parsed.x.toFixed(1);
                                                const y = context.parsed.y.toFixed(1);

                                                return [
                                                    config.xLabel + ': ' + x,
                                                    config.yLabel + ': ' + y
                                                ];
                                            }
                                        }
                                    }
                                },
                                scales: {
                                    x: xScale,
                                    y: {
                                        title: {
                                            display: true,
                                            text: config.yLabel
                                        }
                                    }
                                }
                            }
                        });

                    });

                });
            }
        </script>
@endsection
