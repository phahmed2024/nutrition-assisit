@include('components.head')

<body class="bg-gray-100 p-5">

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

        /*
         * Group saved DietPlanDetail records.
         * No calculations are performed here.
         */
        $groupedData = [];

        foreach ($dietPlan->details as $detail) {
            $dayNo = $detail->day_no ?? 0;
            $mealId = $detail->meal_id ?? 1;

            $groupedData[$dayNo][$mealId][] = $detail;
        }

        ksort($groupedData);
    @endphp


    <div class="max-w-6xl mx-auto bg-white rounded-xl shadow-lg p-6 md:p-10">

        {{-- ================= HEADER ================= --}}
        <div class="flex flex-row justify-between items-start gap-3 mb-8 ">

            <div>

                <h1 class="text-3xl md:text-4xl fw-bold text-primary mb-3">
                    Diet Plan
                </h1>

                <div class="text-secondary">

                    <p class="mb-1">
                        <i class="fas fa-user me-2"></i>

                        <strong>Patient:</strong>

                        {{ $dietPlan->visit->patient->name ?? 'N/A' }}
                    </p>

                    <p class="mb-0">
                        <i class="fas fa-calendar-alt me-2"></i>

                        <strong>Date:</strong>

                        {{ $dietPlan->created_at
    ? $dietPlan->created_at->format('d/m/Y')
    : 'N/A' }}
                    </p>

                </div>

            </div>
            <div class="flex items-end  p-3 ">
                <p class="text-center">
                    <strong>Total Calories:</strong>
                    {{ $dietPlan->total_cal ?? 'N/A' }}
                </p>
            </div>


            {{-- Clinic Logo --}}
            <div>

                @if (
                        isset($user) &&
                        $user->clinic_logo_path &&
                        Storage::disk('public')->exists($user->clinic_logo_path)
                    )

                    <img src="{{ asset('storage/' . ltrim($user->clinic_logo_path, '/')) }}" alt="{{ $user->name }}"
                        class="w-24 h-24 rounded-circle object-fit-cover shadow">

                @else

                    <div class="bg-light rounded-circle p-4">
                        <i class="fas fa-utensils fa-2x text-primary"></i>
                    </div>

                @endif

            </div>

        </div>


        {{-- ================= PLAN INFORMATION ================= --}}
        <div class="row g-3 mb-5">

            <div class="col-6 col-md-3">

                <div class="border rounded-lg p-3 bg-light h-100">

                    <div class="text-muted small fw-bold text-uppercase">
                        Therapeutic Diet
                    </div>

                    <div class="fw-bold mt-1">
                        {{ $dietPlan->theraputicDiet->name ?? 'N/A' }}
                    </div>

                </div>

            </div>
            <div class="col-6 col-md-3">

                <div class="border rounded-lg p-3 bg-light h-100">

                    <div class="text-muted small fw-bold text-uppercase">
                        Target Calories
                    </div>

                    <div class="fw-bold mt-1">
                        {{ $dietPlan->target_cal ?? 'N/A' }}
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
                            {{ $dietPlan->type ?? 'N/A' }}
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

                        {{ $dietPlan->entry_type === 'all_days'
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
            @foreach ($groupedData as $dayNo => $dayMeals)

                <div class="mb-5">


                    {{-- DAY HEADER --}}
                    <div class="bg-primary text-white rounded-top p-3">

                        <div class="d-flex align-items-center gap-2">

                            <i class="fas fa-calendar-day"></i>

                            <h4 class="mb-0 fw-bold">
                                {{ $days[$dayNo] ?? 'Unknown Day' }}
                            </h4>

                        </div>

                    </div>


                    {{-- ================= MEALS ================= --}}
                    @foreach ($meals as $mealId => $mealName)

                        @if (!empty($dayMeals[$mealId]))

                            {{-- MEAL HEADER --}}
                            <div class="bg-light border-start border-end p-2 px-3 mt-3">

                                <div class="fw-bold text-dark">

                                    <i class="fas fa-utensils me-2 text-primary"></i>

                                    {{ $mealName }}

                                </div>

                            </div>




                            {{-- ================= TABLE ================= --}}
                            <div class="table-responsive">

                                <table class="table table-bordered table-hover align-middle mb-0">

                                    <thead class="table-dark">

                                        <tr>

                                            <th>
                                                Name
                                            </th>


                                            <th>
                                                Dose Form
                                            </th>



                                            <th class="text-center">
                                                Qty
                                            </th>

                                        </tr>

                                    </thead>


                                    <tbody>

                                        @foreach ($dayMeals[$mealId] as $detail)

                                            @php
                                                /*
                                                 * Resolve the selected dose form.
                                                 *
                                                 * Macronutrients:
                                                 * Food -> foodDoses -> doseForm
                                                 *
                                                 * Exchange Lists:
                                                 * ExchangeListItem -> exchangeListItemDoses -> doseForm
                                                 */

                                                $doseForm = null;

                                                if ($isMacroNutrients) {

                                                    $food = $detail->food;

                                                    if ($food && $detail->dose_form_id) {

                                                        $dose = $food->foodDoses
                                                            ->firstWhere(
                                                                'dose_form_id',
                                                                $detail->dose_form_id
                                                            );

                                                        $doseForm = $dose?->doseForm;
                                                    }

                                                } elseif ($isExchangeList) {

                                                    $item = $detail->exchangeListItem;

                                                    if ($item && $detail->dose_form_id) {

                                                        $dose = $item->exchangeListItemDoses
                                                            ->firstWhere(
                                                                'dose_form_id',
                                                                $detail->dose_form_id
                                                            );

                                                        $doseForm = $dose?->doseForm;
                                                    }
                                                }


                                                /*
                                                 * Food/item name.
                                                 * No calculation.
                                                 */
                                                $itemName = $isMacroNutrients
                                                    ? ($detail->food->name ?? 'N/A')
                                                    : ($detail->exchangeListItem->name ?? 'N/A');


                                                $itemArName = $isMacroNutrients
                                                    ? ($detail->food->ar_name ?? '')
                                                    : ($detail->exchangeListItem->ar_name ?? '');
                                            @endphp


                                            <tr>

                                                {{-- NAME --}}
                                                <td class="fw-semibold">

                                                    {{ $itemName }}- {{ $itemArName ?: '—' }}

                                                </td>



                                                {{-- DOSE FORM --}}
                                                <td class="fw-semibold">

                                                    {{ $doseForm->name ?? '—' }}- {{ $doseForm->ar_name ?? '—' }}

                                                </td>





                                                {{-- SAVED QUANTITY --}}
                                                <td class="text-center fw-bold">

                                                    {{ $detail->quant }}

                                                </td>

                                            </tr>

                                        @endforeach

                                    </tbody>

                                </table>
                                @php
                                    $mealNote = $dietPlan->mealNotes->firstWhere('meal_id', $mealId);
                                @endphp

                                @if ($mealNote && !empty($mealNote->note))
                                    <div class="border-l-4 border-amber-400 bg-amber-50 px-3 py-1.5 rounded-r-md">
                                        <div class="text-sm text-gray-800  break-words leading-5">
                                            <strong class="text-amber-800">
                                                <i class="fas fa-sticky-note mr-1"></i> Note:
                                            </strong>
                                            {{ $mealNote->note }}
                                        </div>
                                    </div>
                                @endif
                            </div>

                        @endif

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

    {{-- Print --}}
    <button type="button"
            onclick="window.print()"
            class="btn btn-primary px-4">
        <i class="fas fa-print me-2"></i>
        Print
    </button>

    {{-- Save as Template --}}
    <form action="{{ route('dietPlans.saveAsTemplate', $dietPlan->id) }}"
          method="POST"
          class="d-flex align-items-center gap-2 m-0">
        @csrf

        <input type="text"
               name="title"
               class="form-control"
               placeholder="Template title"
               maxlength="255"
               required
               style="max-width: 220px;">

        <button type="submit" class="btn btn-success text-nowrap">
            <i class="fas fa-bookmark me-1"></i>
            Save as Template
        </button>
    </form>

    {{-- Back --}}
    <a href="{{ route('visits.show', $dietPlan->visit_id) }}"
       class="btn btn-secondary px-4">
        <i class="fas fa-arrow-left me-2"></i>
        Back
    </a>

</div>

    </div>

</body>