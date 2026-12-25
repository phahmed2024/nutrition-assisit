@php
$role = [auth()->user()->role];
$layout = $role == 'admin' ? 'layout.main' : 'layout.inner';

@endphp

@extends($layout)
@section('title', 'Visits')
@section('content')
<div class="max-w-7xl mx-auto bg-white p-3 sm:p-5 md:p-6 rounded-lg shadow">
    <h1 class="text-xl sm:text-2xl font-bold mb-5">All Visits</h1>

    <div class="mb-6 flex flex-col sm:flex-row sm:items-end gap-4">
        <div class="w-full min-w-0">
            <label for="patient_id" class="block font-semibold mb-2">
                Select Patient
            </label>

            <select id="patient_id" name="patient_id"
                class="w-full border rounded-lg p-2 text-sm sm:text-base
           focus:ring-2 focus:ring-blue-500 focus:outline-none"
                onchange="filterVisits(this.value)">

                <option value="">-- Choose a patient --</option>

                @foreach ($patients as $patient)
                <option value="{{ $patient->id }}" {{ request('patient_id') == $patient->id ? 'selected' : '' }}>
                    {{ $patient->name }}
                </option>
                @endforeach
            </select>
        </div>

        <form id="newVisitForm" action="{{ route('visits.create') }}" method="GET" class="w-full sm:w-auto">

            <input type="hidden" name="patient_id" id="hidden_patient_id">

            <button type="submit" id="newVisitButton"
                class="hidden w-full sm:w-auto whitespace-nowrap
                       border border-green-600 px-5 py-3 rounded-lg
                       text-green-600 font-semibold hover:bg-green-50">
                + New Visit
            </button>
        </form>
    </div>

    <!-- Visits table -->
    <div id="visits-table" class="w-full">
        <div class="overflow-x-auto rounded-lg border border-gray-300">
            <table class="w-full min-w-[900px] border-collapse text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border p-2 text-center whitespace-nowrap">Date</th>
                        <th class="border p-2 text-center whitespace-nowrap">Weight (kg)</th>
                        <th class="border p-2 text-center whitespace-nowrap">T Weight (kg)</th>
                        <th class="border p-2 text-center whitespace-nowrap">BMI (kg/m²)</th>
                        <th class="border p-2 text-center whitespace-nowrap">Waist (cm)</th>
                        <th class="border p-2 text-center whitespace-nowrap">Hip (cm)</th>
                        <th class="border p-2 text-center">Notes</th>
                        <th class="border p-2 text-center whitespace-nowrap">W Plan</th>
                        <th class="border p-2 text-center">Action</th>
                        <th class="border p-2 text-center whitespace-nowrap">Completed</th>
                    </tr>
                </thead>

                <tbody>
                    @if (request()->filled('patient_id'))

                    @forelse ($visits as $visit)
                    <tr data-patient="{{ $visit->patient_id }}" class="hover:bg-gray-50">

                        <td class="border p-2 text-center whitespace-nowrap">
                            {{ $visit->created_at->format('Y-m-d') }}
                        </td>

                        <td class="border p-2 text-center">{{ $visit->weight_kg }}</td>
                        <td class="border p-2 text-center">{{ $visit->target_weight }}</td>
                        <td class="border p-2 text-center">{{ $visit->bmi }}</td>
                        <td class="border p-2 text-center">{{ $visit->waist_circum }}</td>
                        <td class="border p-2 text-center">{{ $visit->hip_circum }}</td>

                        <td class="border p-2 text-center">
                            {{ Str::limit($visit->notes, 30) }}
                        </td>

                        <td class="border p-2 text-center whitespace-nowrap">
                            @if ($visit->dietPlan)
                            <a href="{{ route('dietPlans.preview', $visit->dietPlan->id) }}"
                                class="text-blue-600 hover:text-blue-800 hover:underline font-semibold whitespace-nowrap">
                                <i class="fas fa-eye mr-1"></i> View Diet Plan
                            </a>
                            @elseif (empty($visit->target_calories))
                            <span class="text-red-600 font-semibold">
                                Please add Target Calories first!!!
                            </span>
                            @else
                            <a href="{{ route('dietPlans.create', $visit->id) }}"
                                class="text-blue-600 hover:underline font-semibold">
                                Create
                            </a>
                            OR
                             <a href="{{ route('dietPlans.templates', $visit->id) }}"
                                          class="text-blue-400 hover:underline font-semibold"> 
                                          Use Saved Template                   
                                    </a>
                            @endif
                        </td>

                        <td class="border p-2 text-center">
                            <a href="{{ route('visits.show', $visit->id) }}"
                                class="text-blue-600 hover:underline font-semibold">
                                View
                            </a>
                        </td>

                        <td class="border p-2 text-center whitespace-nowrap">
                            @if ($visit->is_completed)
                            <span class="text-green-600 font-semibold">Yes</span>
                            @else
                            <span class="text-red-600 font-semibold">No</span>
                            @endif
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="10" class="border p-6 text-center text-gray-500">
                            No visits found for this patient.
                        </td>
                    </tr>
                    @endforelse

                    @else
                    <tr>
                        <td colspan="10" class="border p-6 text-center text-gray-500">
                            Please select a patient to view visits.
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <p class="text-xs text-gray-500 mt-2 sm:hidden">
            Swipe left or right to view all visit details.
        </p>
    </div>
</div>



<script>
    // function filterVisits(patientId) {
    //     const rows = document.querySelectorAll('#visits-table tbody tr');
    //     const hiddenInput = document.getElementById('hidden_patient_id');
    //     const button = document.getElementById('newVisitButton');
    //     rows.forEach(row => {
    //         if (!patientId) {
    //             row.style.display = 'none';
    //         } else if (row.dataset.patient === patientId) {
    //             row.style.display = '';
    //         } else {
    //             row.style.display = 'none';
    //         }
    //     });

    //     // toggle New Visit button

    //     if (patientId) {
    //         hiddenInput.value = patientId;
    //         button.classList.remove('hidden');
    //     } else {
    //         button.classList.add('hidden');
    //     }
    // }

    function filterVisits(patientId) {
        const url = new URL(window.location.href);

        if (patientId) {
            url.searchParams.set('patient_id', patientId);
        } else {
            url.searchParams.delete('patient_id');
        }

        window.location.href = url.toString();
    }
</script>
@endsection