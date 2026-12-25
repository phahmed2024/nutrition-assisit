@php
$role = [auth()->user()->role];
$layout = $role == 'admin' ? 'layout.main' : 'layout.inner';

@endphp

@extends($layout)

@section('content')
<div class="max-w-3xl mx-auto p-6 bg-white shadow rounded-lg">
    <h1 class="text-2xl font-bold mb-6">Edit Patient</h1>

    <form method="POST" action="{{ route('patients.update', $patient->id) }}">
        @csrf
        @method('PUT')

        <!-- Name -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Name</label>
            <input type="text" name="name" value="{{ old('name', $patient->name) }}"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                required>
            @error('name')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Date of Birth -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Date of Birth</label>
            <input type="date" name="date_of_birth" id="date_of_birth"
                value="{{ old('date_of_birth', $patient->date_of_birth) }}" min="1900-01-01" max="{{ date('Y-m-d') }}"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                required>
            @error('date_of_birth')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Race -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Race</label>
            <select name="race_id"
                class="mt-1 px-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                required>
                <option value="">Select Race</option>
                @foreach ($races as $race)
                <option value="{{ $race->id }}"
                    {{ old('race_id', $patient->race_id) == $race->id ? 'selected' : '' }}>
                    {{ $race->name }}
                </option>
                @endforeach
            </select>
            @error('race_id')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Mobile -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Mobile</label>
            <input type="text" name="mobile" value="{{ old('mobile', $patient->mobile) }}"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                required>
            @error('mobile')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" name="email" value="{{ old('email', $patient->email) }}" required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            @error('email')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Sex -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Sex</label>
            <select name="sex"
                class="mt-1 px-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                required>
                <option value="">Select Sex</option>
                <option value="Male" {{ old('sex', $patient->sex) == 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ old('sex', $patient->sex) == 'Female' ? 'selected' : '' }}>Female</option>
            </select>
            @error('sex')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Boolean checkboxes -->
        <div class="grid grid-cols-2 gap-4 mb-4">
            @foreach (['diabetic', 'blood_pressure', 'hyper_thyroid', 'hypo_thyroid', 'heart_faliure', 'hepatic_patient', 'git_disorders', 'pre_sergery'] as $field)
            <label class="flex items-center space-x-2">
                <input type="hidden" name="{{ $field }}" value="0">
                <input type="checkbox" name="{{ $field }}" value="1"
                    {{ old($field, $patient->$field) ? 'checked' : '' }}
                    class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
         <span class="capitalize">{{ $field === 'blood_pressure' ? 'Hypertension' : str_replace('_', ' ', $field) }}</span>
            </label>
            @endforeach
        </div>
        <div class="mb-4">
            <label for="condition" class="block mb-1">Condition</label>
            <select name="condition" id="condition" class="w-full border rounded p-2">
                <option value="">Select Condition</option>
                <option value="normal">Normal</option>
                <option value="ckd">CKD</option>
                <option value="akd">AKD</option>
            </select>
        </div>
        <!-- Notes -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Notes</label>
            <textarea name="notes" rows="3"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('notes', $patient->notes) }}</textarea>
            @error('notes')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Submit -->
        <div class="mt-6">
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md shadow hover:bg-indigo-700">
                Update Patient
            </button>
        </div>
    </form>
</div>
@endsection
