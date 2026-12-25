<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diet Plan - {{ $dietPlan->id }}</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        @page {
            margin: 15mm;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            padding: 20px;
        }

        .page-break {
            page-break-after: always;
        }

        .page-break-inside {
            page-break-inside: avoid;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: white !important;
                padding: 0 !important;
            }

            .print-container {
                box-shadow: none !important;
                border-radius: 0 !important;
            }
        }

        .print-container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            padding: 40px;
        }

        .header-title {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .badge-exchange {
            background: linear-gradient(135deg, #8B5CF6, #6D28D9);
        }

        .badge-macro {
            background: linear-gradient(135deg, #F59E0B, #D97706);
        }

        .badge-all-days {
            background: linear-gradient(135deg, #10B981, #059669);
        }

        .info-card {
            transition: all 0.3s ease;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
        }

        .info-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .day-header {
            background: linear-gradient(135deg, #3B82F6, #2563EB);
            border-radius: 8px 8px 0 0;
        }

        .day-header-all {
            background: linear-gradient(135deg, #10B981, #059669);
        }

        .day-header-exchange {
            background: linear-gradient(135deg, #8B5CF6, #7C3AED);
        }

        .day-header-macro {
            background: linear-gradient(135deg, #F59E0B, #D97706);
        }

        .meal-title {
            background: linear-gradient(135deg, #FCD34D, #FBBF24);
            border-radius: 6px 6px 0 0;
        }

        .table-striped-custom tbody tr:nth-of-type(odd) {
            background-color: rgba(0, 0, 0, 0.02);
        }

        .table-striped-custom tbody tr:hover {
            background-color: rgba(59, 130, 246, 0.05);
        }

        .totals-row {
            background: linear-gradient(135deg, #F3F4F6, #E5E7EB);
            font-weight: 700;
        }

        .totals-row td {
            border-top: 2px solid #374151 !important;
        }

        .badge-category {
            font-size: 0.65rem;
            padding: 0.25rem 0.6rem;
            border-radius: 20px;
        }

        .print-btn {
            background: linear-gradient(135deg, #3B82F6, #2563EB);
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
            transition: all 0.3s ease;
        }

        .print-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.5);
        }

        .footer-text {
            background: linear-gradient(135deg, #6B7280, #4B5563);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .badge {
            font-weight: 500;
            padding: 0.35rem 0.75rem;
        }

        @media (max-width: 768px) {
            .print-container {
                padding: 15px;
            }

            .table-responsive-custom {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>
    <div class="print-container">

        <div class="flex justify-between items-start w-full">
            {{-- Left side --}}
            <div class="w-2/3 ">
                <h1 class="display-5 fw-bold header-title mb-0">
                    Diet Plan
                </h1>

                <div class="mt-3">
                    <p class="text-muted mb-1">
                        <i class="fas fa-user me-2 text-primary"></i>
                        <strong>Patient:</strong>
                        {{ $dietPlan->visit->patient->name ?? 'N/A' }}
                    </p>

                    <p class="text-muted mb-0">
                        <i class="fas fa-calendar-alt me-2 text-primary"></i>
                        <strong>Date:</strong>
                        {{ $dietPlan->visit->created_at ? $dietPlan->visit->created_at->format('d/m/Y') : 'N/A' }}
                    </p>
                </div>
            </div>

            {{-- Right side --}}
            <div class="w-1/3 flex justify-end ">
               
                            
                @if ($user->clinic_logo_path && Storage::disk('public')->exists($user->clinic_logo_path))
                <img src="{{ asset('storage/' . ltrim($user->clinic_logo_path, '/')) }}"
                    alt="{{ $user->name }}" class="h-24 rounded-full object-cover">
                @else
                 <div class="bg-light p-3 rounded-3 d-inline-block">
                    <i class="fas fa-utensils fa-3x text-primary"></i>
                </div>
                @endif
            </div>
        </div>


        <!-- Info Grid -->
        <div class="row g-3 mb-4">
            <div class="col-md-3 col-sm-6">
                <div class="info-card p-3 bg-light">
                    <small class="text-muted text-uppercase fw-bold">Therapeutic Diet</small>
                    <div class="fw-bold text-primary mt-1">
                        <i class="fas fa-pills me-1"></i>
                        {{ $dietPlan->theraputicDiet->name ?? 'N/A' }}
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="info-card p-3 bg-light">
                    <small class="text-muted text-uppercase fw-bold">Target Calories</small>
                    <div class="fw-bold text-success mt-1">
                        <i class="fas fa-fire me-1"></i>
                        {{ $dietPlan->visit->target_calories ?? 0 }} kcal
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="info-card p-3 bg-light">
                    <small class="text-muted text-uppercase fw-bold">Plan Type</small>
                    <div class="fw-bold text-info mt-1">
                        <i class="fas fa-layer-group me-1"></i>
                        {{ ucfirst(str_replace('_', ' ', $dietPlan->type ?? 'N/A')) }}
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="info-card p-3 bg-light">
                    <small class="text-muted text-uppercase fw-bold">Entry Type</small>
                    <div class="fw-bold text-warning mt-1">
                        <i class="fas fa-clock me-1"></i>
                        {{ $dietPlan->entry_type === 'all_days' ? 'All Days' : 'Specific Days' }}
                    </div>
                </div>
            </div>
        </div>

        @php
        $meals = [
        1 => 'Breakfast',
        2 => 'Snack 1',
        3 => 'Lunch',
        4 => 'Snack 2',
        5 => 'Dinner',
        ];

        $days = [
        0 => 'All Week Days',
        1 => 'Saturday',
        2 => 'Sunday',
        3 => 'Monday',
        4 => 'Tuesday',
        5 => 'Wednesday',
        6 => 'Thursday',
        7 => 'Friday',
        ];

        $isExchangeList = $dietPlan->type === 'exchange_lists';
        $isMacroNutrients = $dietPlan->type === 'macro_nutrients';

        $groupedData = [];
        foreach ($dietPlan->details as $detail) {
        $dayNo = $detail->day_no ?? 0;
        $mealId = $detail->meal_id ?? 1;

        if (!isset($groupedData[$dayNo])) {
        $groupedData[$dayNo] = [];
        }
        if (!isset($groupedData[$dayNo][$mealId])) {
        $groupedData[$dayNo][$mealId] = [];
        }
        $groupedData[$dayNo][$mealId][] = $detail;
        }

        ksort($groupedData);
        if (isset($groupedData[0])) {
        $allDays = $groupedData[0];
        unset($groupedData[0]);
        $groupedData = [0 => $allDays] + $groupedData;
        }
        @endphp

        @if (empty($groupedData))
        <div class="text-center py-5">
            <i class="fas fa-utensils fa-4x text-muted mb-3"></i>
            <p class="text-muted fs-5">No foods added to this diet plan yet.</p>
        </div>
        @else
        @foreach ($groupedData as $dayNo => $dayMeals)
        <div class="mb-5 page-break-inside">
            <!-- Day Header -->
            <div
                class="day-header {{ $dayNo == 0 ? 'day-header-all' : '' }} {{ $isExchangeList ? 'day-header-exchange' : '' }} {{ $isMacroNutrients ? 'day-header-macro' : '' }} p-3 mb-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <i class="fas fa-calendar-day text-white fs-4"></i>
                        <h4 class="text-white fw-bold mb-0">{{ $days[$dayNo] ?? 'Unknown Day' }}</h4>
                        @if ($dayNo == 0)
                        <span class="badge badge-all-days text-white">
                            <i class="fas fa-infinity me-1"></i> Applies to all days
                        </span>
                        @endif
                        @if ($isExchangeList)
                        <span class="badge bg-white text-purple-600">
                            <i class="fas fa-exchange-alt me-1"></i> Exchange Lists
                        </span>
                        @endif
                    </div>
                    @php
                    $dayTotalCal = 0;
                    foreach ($dayMeals as $mealEntries) {
                    foreach ($mealEntries as $detail) {
                    if ($isExchangeList) {
                    $factor = $detail->quant ?? 0;
                    $dayTotalCal +=
                    ($detail->exchangeListItem->foodCategory->serv_calories ?? 0) * $factor;
                    } else {
                    $dayTotalCal += $detail->food->energy_kcal ?? 0;
                    }
                    }
                    }
                    @endphp
                    <span class="text-white">
                        <i class="fas fa-fire me-1"></i>
                        Total: <strong>{{ number_format($dayTotalCal, 0) }}</strong> kcal
                    </span>
                </div>
            </div>

            @foreach ($meals as $mealId => $mealName)
            @if (isset($dayMeals[$mealId]) && count($dayMeals[$mealId]) > 0)
            <div class="meal-title p-2 px-3 mb-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-utensil-spoon text-white"></i>
                    <span class="text-white fw-bold">{{ $mealName }}</span>
                    @php
                    $mealTotalCal = 0;
                    foreach ($dayMeals[$mealId] as $detail) {
                    if ($isExchangeList) {
                    $factor = $detail->quant ?? 0;
                    $mealTotalCal +=
                    ($detail->exchangeListItem->foodCategory->serv_calories ?? 0) *
                    $factor;
                    } else {
                    $mealTotalCal += $detail->food->energy_kcal ?? 0;
                    }
                    }
                    @endphp
                    <span class="badge bg-white text-dark ms-auto">
                        <i class="fas fa-fire me-1"></i>
                        {{ number_format($mealTotalCal, 0) }} kcal
                    </span>
                </div>
            </div>

            <div class="table-responsive-custom">
                <table class="table table-bordered table-striped-custom mb-3">
                    <thead class="table-secondary">
                        <tr>
                            <th class="text-start" style="width: 30%;">
                                <i class="fas fa-utensils me-1"></i> Food Item
                            </th>
                            @if ($isExchangeList)
                            <th class="text-center" style="width: 12%;">
                                <i class="fas fa-cubes me-1"></i> Servings
                            </th>
                            <th class="text-center" style="width: 12%;">
                                <i class="fas fa-fire me-1"></i> Calories
                            </th>
                            <th class="text-center" style="width: 10%;">
                                <i class="fas fa-bread-slice me-1"></i> Carbs (g)
                            </th>
                            <th class="text-center" style="width: 10%;">
                                <i class="fas fa-drumstick-bite me-1"></i> Protein (g)
                            </th>
                            <th class="text-center" style="width: 10%;">
                                <i class="fas fa-cheese me-1"></i> Fat (g)
                            </th>
                            @else
                            <th class="text-center" style="width: 12%;">
                                <i class="fas fa-weight-scale me-1"></i> Qty (g)
                            </th>
                            <th class="text-center" style="width: 12%;">
                                <i class="fas fa-fire me-1"></i> Calories
                            </th>
                            <th class="text-center" style="width: 10%;">
                                <i class="fas fa-bread-slice me-1"></i> Carbs (g)
                            </th>
                            <th class="text-center" style="width: 10%;">
                                <i class="fas fa-drumstick-bite me-1"></i> Protein (g)
                            </th>
                            <th class="text-center" style="width: 10%;">
                                <i class="fas fa-cheese me-1"></i> Fat (g)
                            </th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $mealTotals = [
                        'quant' => 0,
                        'calories' => 0,
                        'carb' => 0,
                        'protein' => 0,
                        'fat' => 0,
                        ];
                        @endphp

                        @foreach ($dayMeals[$mealId] as $detail)
                        @php
                        if ($isExchangeList) {
                        $factor = $detail->quant ?? 0;
                        $calories =
                        ($detail->exchangeListItem->foodCategory->serv_calories ?? 0) *
                        $factor;
                        $carb =
                        ($detail->exchangeListItem->foodCategory->carb_factor ?? 0) *
                        $factor;
                        $protein =
                        ($detail->exchangeListItem->foodCategory->protein_factor ?? 0) *
                        $factor;
                        $fat =
                        ($detail->exchangeListItem->foodCategory->fat_factor ?? 0) *
                        $factor;
                        } else {
                        $calories = $detail->food->energy_kcal ?? 0;
                        $carb = $detail->food->carbohydrates_g ?? 0;
                        $protein = $detail->food->protein_g ?? 0;
                        $fat = $detail->food->fat_g ?? 0;
                        $factor = $detail->quant ?? 0;
                        }

                        $mealTotals['quant'] += $factor;
                        $mealTotals['calories'] += $calories;
                        $mealTotals['carb'] += $carb;
                        $mealTotals['protein'] += $protein;
                        $mealTotals['fat'] += $fat;
                        @endphp
                        <tr>
                            <td class="text-start">
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    @if ($isExchangeList)
                                    <span
                                        class="fw-medium">{{ $detail->exchangeListItem->name ?? 'N/A' }}</span>
                                    @if ($detail->exchangeListItem->ar_name ?? false)
                                    <span class="text-muted small">-
                                        {{ $detail->exchangeListItem->ar_name }}</span>
                                    @endif
                                    @else
                                    <span
                                        class="fw-medium">{{ $detail->food->name ?? 'N/A' }}</span>
                                    @if ($detail->food->ar_name ?? false)
                                    <span class="text-muted small">-
                                        {{ $detail->food->ar_name }}</span>
                                    @endif
                                    @endif
                                    @if ($detail->day_no == 0)
                                    <span class="badge bg-success text-white badge-category">
                                        <i class="fas fa-infinity me-1"></i> All Days
                                    </span>
                                    @endif
                                    @if ($isExchangeList)
                                    <span
                                        class="badge bg-purple-600 text-white badge-category">
                                        <i class="fas fa-exchange-alt me-1"></i> Exchange
                                    </span>
                                    @endif
                                </div>
                            </td>
                            @if ($isExchangeList)
                            <td class="text-center fw-semibold">{{ $detail->quant }}</td>
                            <td class="text-center">{{ number_format($calories, 0) }}</td>
                            <td class="text-center">{{ number_format($carb, 0) }}</td>
                            <td class="text-center">{{ number_format($protein, 0) }}</td>
                            <td class="text-center">{{ number_format($fat, 0) }}</td>
                            @else
                            <td class="text-center fw-semibold">{{ $detail->quant }}g</td>
                            <td class="text-center">{{ number_format($calories, 0) }}</td>
                            <td class="text-center">{{ number_format($carb, 0) }}</td>
                            <td class="text-center">{{ number_format($protein, 0) }}</td>
                            <td class="text-center">{{ number_format($fat, 0) }}</td>
                            @endif
                        </tr>
                        @endforeach

                        <!-- Meal Totals Row -->
                        <tr class="totals-row">
                            <td class="text-start">
                                <i class="fas fa-calculator me-1"></i>
                                <strong>Meal Total</strong>
                            </td>
                            @if ($isExchangeList)
                            <td class="text-center">
                                <strong>{{ number_format($mealTotals['quant'], 0) }}</strong>
                            </td>
                            <td class="text-center">
                                <strong>{{ number_format($mealTotals['calories'], 0) }}</strong>
                            </td>
                            <td class="text-center">
                                <strong>{{ number_format($mealTotals['carb'], 0) }}</strong>
                            </td>
                            <td class="text-center">
                                <strong>{{ number_format($mealTotals['protein'], 0) }}</strong>
                            </td>
                            <td class="text-center">
                                <strong>{{ number_format($mealTotals['fat'], 0) }}</strong>
                            </td>
                            @else
                            <td class="text-center">
                                <strong>{{ number_format($mealTotals['quant'], 0) }}g</strong>
                            </td>
                            <td class="text-center">
                                <strong>{{ number_format($mealTotals['calories'], 0) }}</strong>
                            </td>
                            <td class="text-center">
                                <strong>{{ number_format($mealTotals['carb'], 0) }}</strong>
                            </td>
                            <td class="text-center">
                                <strong>{{ number_format($mealTotals['protein'], 0) }}</strong>
                            </td>
                            <td class="text-center">
                                <strong>{{ number_format($mealTotals['fat'], 0) }}</strong>
                            </td>
                            @endif
                        </tr>
                    </tbody>
                </table>
            </div>
            @endif
            @endforeach
        </div>
        @endforeach
        @endif

        <!-- Footer -->
        <div class="mt-5 pt-3 ">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="footer-text mb-0">
                        <i class="far fa-clock me-1"></i>
                        Generated on {{ now()->format('d/m/Y H:i:s') }}
                    </p>
                </div>
                <div class="col-md-6 text-end">
                    <p class="footer-text mb-0">
                        <i class="fas fa-copyright me-1"></i>
                        {{ config('app.name') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Print Button -->
        <div class="no-print text-center mt-4">
            <button onclick="window.print()" class="btn btn-primary print-btn">
                <i class="fas fa-print me-2"></i>
                Print / Download PDF
            </button>
            <a href="{{ route('visits.show', $dietPlan->visit_id) }}" class="btn btn-outline-secondary ms-2">
                <i class="fas fa-arrow-left me-2"></i>
                Back
            </a>
        </div>
    </div>

    <!-- Bootstrap JS (optional, for functionality) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>