@include('components.head')

<body class="bg-gray-100 p-5">
    @dump($groupedData);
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

        $isExchangeList = $template->type === 'exchange_lists';
        $isMacroNutrients = $template->type === 'macro_nutrients';
    @endphp


    <div class="max-w-6xl mx-auto bg-white rounded-xl shadow-lg p-6 md:p-10">

        {{-- ================= HEADER ================= --}}
        <h1 class="text-3xl md:text-4xl fw-bold text-primary mb-3">
            Diet Plan Template
        </h1>

        <div class="text-secondary">
            <p class="mb-1">
                <i class="fas fa-bookmark me-2"></i>
                <strong>Template:</strong>
                {{ $template->title }}
            </p>

            <p class="mb-0">
                <i class="fas fa-calendar-alt me-2"></i>
                <strong>Saved:</strong>
                {{ $template->created_at?->format('d/m/Y') ?? 'N/A' }}
            </p>
        </div>


        {{-- ================= PLAN INFORMATION ================= --}}
        <div class="row g-3 mb-5">

            <div class="col-6 col-md-3">

                <div class="border rounded-lg p-3 bg-light h-100">

                    <div class="text-muted small fw-bold text-uppercase">
                        Therapeutic Diet
                    </div>

                    <div class="fw-bold mt-1">
                        {{ $template->theraputicDiet->name ?? 'N/A' }}
                    </div>

                </div>

            </div>
            <div class="col-6 col-md-3">

                <div class="border rounded-lg p-3 bg-light h-100">

                    <div class="text-muted small fw-bold text-uppercase">
                        Target Calories
                    </div>

                    <div class="fw-bold mt-1">
                        {{ $template->target_cal ?? 'N/A' }}
                    </div>

                </div>

            </div>


            <div class="col-6 col-md-3">

                <div class="border rounded-lg p-3 bg-light h-100">

                    <div class="text-muted small fw-bold text-uppercase">
                        Plan Type
                    </div>

                    <div class="fw-bold mt-1">

                        @if ($isExchangeList)
                            Exchange Lists
                        @elseif ($isMacroNutrients)
                            Macronutrients
                        @else
                            {{ $template->type ?? 'N/A' }}
                        @endif

                    </div>

                </div>

            </div>


            <div class="col-6 col-md-3">

                <div class="border rounded-lg p-3 bg-light h-100">

                    <div class="text-muted small fw-bold text-uppercase">
                        Entry Type
                    </div>

                    <div class="fw-bold mt-1">

                        {{ $template->entry_type === 'all_days'
    ? 'All Days'
    : 'Specific Days' }}

                    </div>

                </div>

            </div>

        </div>


        {{-- ================= EMPTY ================= --}}
        @if (empty($groupedData))

            <div class="text-center py-5">

                <i class="fas fa-utensils fa-3x text-muted mb-3"></i>

                <p class="text-muted mb-0">
                    No foods added to this diet plan.
                </p>

            </div>

        @else


            {{-- ================= DAYS ================= --}}
            @foreach($groupedData as $dayData)
                <div class="mb-4">
                    <h4 class="fw-bold mb-3">
                        {{ $dayData['day_name'] }}
                    </h4>

                    @foreach($dayData['meals'] as $mealData)
                        <div class="mb-4">
                            <h5 class="fw-bold mb-2">
                                {{ $mealData['meal_name'] }}
                            </h5>

                            <div class="table-responsive">
                                <table class="table table-bordered align-middle">
                                    <thead>
                                        <tr>
                                            <th>Item</th>
                                            <th>Arabic Name</th>
                                            <th>Dose Form</th>
                                            <th>Arabic Dose Form</th>
                                            <th>Quantity</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach($mealData['items'] as $item)
                                            <tr>
                                                <td>{{ $item['name'] }}</td>
                                                <td>{{ $item['ar_name'] }}</td>
                                                <td>{{ $item['dose_form'] }}</td>
                                                <td>{{ $item['dose_form_ar_name'] }}</td>
                                                <td>{{ $item['quant'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            @php
                                $mealNote = $template->mealNotes
                                    ->firstWhere('meal_id', $mealData['meal_id']);
                            @endphp

                            @if($mealNote && $mealNote->note)
                                <div class="alert alert-warning py-2">
                                    <strong>Note:</strong>
                                    {{ $mealNote->note }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endforeach

        @endif


        {{-- ================= FOOTER ================= --}}
        <div class="border-top pt-3 mt-5">

            <div class="d-flex justify-content-between align-items-center">

                <small class="text-muted">

                    Generated:
                    {{ now()->format('d/m/Y H:i') }}

                </small>

                <small class="text-muted">

                    {{ config('app.name') }}

                </small>

            </div>

        </div>


        {{-- ================= BUTTONS ================= --}}
        <div class="d-flex justify-content-center align-items-center flex-wrap gap-2 mt-4 print:hidden">

            <button type="button" onclick="window.print()" class="btn btn-primary px-4">
                <i class="fas fa-print me-2"></i>
                Print
            </button>

            <form action="{{ route('dietPlans.applyTemplate', [$visit->id, $template->id]) }}" method="POST"
                class="m-0">
                @csrf

                <button type="submit" class="btn btn-success px-4"
                    onclick="return confirm('Apply this template to the current patient visit?')">
                    <i class="fas fa-check me-1"></i>
                    Apply to This Visit
                </button>
            </form>

            <a href="{{ route('dietPlans.templates', $visit->id) }}" class="btn btn-secondary px-4">
                <i class="fas fa-arrow-left me-2"></i>
                Back
            </a>

        </div>

    </div>

</body>