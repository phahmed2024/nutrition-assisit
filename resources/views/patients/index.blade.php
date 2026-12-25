@php
    $role = [auth()->user()->role];
    $layout = $role == 'admin' ? 'layout.main' : 'layout.inner';

@endphp

@extends($layout)
@section('title', 'Patients')
@section('content')
    <div class="max-w-6xl mx-auto p-6 flex flex-col gap-3">
        <h1 class="text-2xl font-bold mb-6">Patients</h1>
        <a href="{{ route('patients.create') }}"
            class="inline-block text-center font-bold max-w-48 bg-background dark:text-white px-4 py-2 rounded-md shadow ">
            Add New Patient
        </a>
        <!-- Search -->
        <form method="GET" action="{{ route('patients.index') }}" class="mb-4">
            <input type="text" name="search" placeholder="Search by name..." value="{{ request('search') }}"
                class="w-full md:w-1/2 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </form>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Patients List -->
            <div class="bg-white shadow rounded-lg p-4">
                <h2 class="text-lg font-semibold mb-3">All Patients</h2>
                <ul class="divide-y divide-gray-200">
                    @foreach ($patients as $patient)
                        <li class="py-2">
                            <a href="{{ route('patients.index', ['patient_id' => $patient->id]) }}"
                                class="text-indigo-600 hover:underline">
                                {{ $patient->name }}
                            </a>

                        </li>
                    @endforeach
                </ul>

            </div>

            <!-- Patient Details -->
            @isset($selectedPatient)
                <input type="text" hidden name="patient_id" value="{{ $selectedPatient->id }}">
                <div class="md:col-span-2 bg-white shadow rounded-lg p-6">
                    <h2 class="text-xl font-semibold mb-4">Patient Details</h2>
                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-2">
                        <div class="flex items-center gap-2">
                            <p class="font-extrabold text-gray-700">Name:</p>
                            <span class="text-gray-900">{{ $selectedPatient->name }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <dt class="font-extrabold text-gray-700">Date of Birth:</dt>
                            <dd class="text-gray-900">{{ $selectedPatient->date_of_birth }}</dd>
                        </div>
                        <div class="flex items-center gap-2">
                            <dt class=" font-extrabold text-gray-700">Age:</dt>
                            <dd class="text-gray-900">{{ $selectedPatient->age }}</dd>
                        </div>
                        <div class="flex items-center gap-2">
                            <dt class="font-extrabold text-gray-700">Mobile:</dt>
                            <dd class="text-gray-900">{{ $selectedPatient->mobile }}</dd>
                        </div>
                        <div class="flex items-center gap-2">
                            <dt class="font-extrabold text-gray-700">E-mail:</dt>
                            <dd class="text-gray-900">{{ $selectedPatient->email }}</dd>
                        </div>
                        <div class="flex items-center gap-2">
                            <dt class="font-extrabold text-gray-700">Sex:</dt>
                            <dd class="text-gray-900">{{ $selectedPatient->sex }}</dd>
                        </div>

                        @if ($selectedPatient->heart_failure)
                            <div>
                                <p class="font-extrabold text-gray-700">Heart Failure</p>
                                <span
                                    class="text-gray-900 bg-red-300 p-1 border rounded-xl font-extrabold">{{ $selectedPatient->heart_failure ? 'Yes' : 'No' }}</span>
                            </div>
                        @endif


                        @if ($selectedPatient->ckd)
                            <div class="flex items-center gap-2">
                                <p class="font-extrabold text-gray-700">Chronic Kidney Disease</p>
                                <span
                                    class="text-gray-900 bg-red-300 p-1 border rounded-xl font-extrabold">{{ $selectedPatient->ckd ? 'Yes' : 'No' }}</span>
                            </div>
                        @endif


                        @if ($selectedPatient->akd)
                            <div>
                                <p class="font-extrabold text-gray-700">Acute Kidney Disease</p>
                                <span
                                    class="text-gray-900 bg-red-300 p-1 border rounded-xl font-extrabold">{{ $selectedPatient->akd ? 'Yes' : 'No' }}</span>
                            </div>
                        @endif
                        <div class="flex items-center gap-2">
                            <dt class="font-extrabold text-gray-700">Notes:</dt>
                            <dd class="text-red-900 border-2 p-2">{{ $selectedPatient->notes }}</dd>
                        </div>
                    </dl>

                    <div class="mt-4 flex justify-between gap-2 text-sm whitespace-nowrap">
                        <a href="{{ route('patients.edit', $selectedPatient->id) }}"
                            class="inline-block bg-indigo-600 text-white px-2 py-1 rounded-md shadow hover:bg-indigo-700">
                            Edit Patient
                        </a>

                        <a href="{{ route('forms.send') }}"
                            class="inline-block bg-yellow-600 text-white px-2 py-1 rounded-md shadow hover:bg-yellow-700">
                            send Form
                        </a>


                        <a href="{{ route('visits.create', ['patient_id' => $selectedPatient->id]) }}"
                            class="inline-block bg-green-600 text-white px-2 py-1 rounded-md shadow hover:bg-green-700">
                            Add Visit
                        </a>
                    </div>
                </div>
            @endisset
        </div>
    </div>

@endsection
