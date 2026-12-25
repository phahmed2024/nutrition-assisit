@php
    $role = [auth()->user()->role];
    $layout = $role == 'admin' ? 'layout.main' : 'layout.inner';

@endphp

@extends($layout)

@section('content')
    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="max-w-3xl mx-auto p-6 bg-white shadow-md rounded-lg">
        <h2 class="text-2xl font-semibold mb-6">Patient Registration Form</h2>
        <form action="{{ route('patients.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="text" name="user_id" value="{{ auth()->id() }}" hidden>
            <!-- Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Name</label>
                <input type="text" name="name"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    required>
            </div>

            <!-- Date of Birth -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Date of Birth</label>
                <input type="date" name="date_of_birth" id="date_of_birth" min="1900-01-01" max="{{ date('Y-m-d') }}"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    required>
            </div>
            <!-- Age (calculated, optional display only) -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Age</label>
                {{-- <input type="text" id="age"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    readonly> --}}
                <p id="age" class="mt-1 text-gray-900"></p>
            </div>
            <!-- Race (from Race model) -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Race</label>
                <select name="race_id"
                    class="mt-1 px-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    required select="1">
                    <option value="">Select Race</option>
                    @foreach ($races as $race)
                        {{-- <option value="{{ $race->id }}">{{ $race->name }}</option> --}}
                        <option
                            value="{{ $race->id }}"{{ old('race_id', $patient->race_id ?? 5) == $race->id ? 'selected' : '' }}>
                            {{ $race->name }} </option>
                    @endforeach
                </select>
            </div>

            <!-- Mobile -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Mobile</label>
                <input type="tel" name="mobile"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    required>
            </div>
            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <!-- Sex -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Sex</label>
                <select name="sex"
                    class="mt-1 px-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    required>
                    <option value="">Select</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>

            <!-- Medical Conditions -->
            <div class="grid grid-cols-2 gap-4">
                <label class="flex items-center space-x-2">
                    <input type="hidden" name="diabetic" value="0">
                    <input type="checkbox" name="diabetic" value="1"
                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                    <span>Diabetic</span>
                </label>
                <label class="flex items-center space-x-2">
                    <input type="hidden" name="blood_pressure" value="0">
                    <input type="checkbox" name="blood_pressure" value="1"
                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                    <span>Hypertension</span>
                </label>
                <label class="flex items-center space-x-2">
                    <input type="hidden" name="hyper_thyroid" value="0">
                    <input type="checkbox" name="hyper_thyroid" value="1"
                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                    <span>Hyper Thyroid</span>
                </label>
                <label class="flex items-center space-x-2">
                    <input type="hidden" name="hypo_thyroid" value="0">
                    <input type="checkbox" name="hypo_thyroid" value="1"
                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                    <span>Hypo Thyroid</span>
                </label>
                {{-- <label class="flex items-center space-x-2">
                    <input type="hidden" name="ckd" value="0">
                    <input type="checkbox" name="ckd" value="1"
                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                    <span>CKD</span>
                </label> --}}
                <label for="condition" class="block mb-1">Condition</label>
                <select name="condition" id="condition" class="w-full border rounded p-2">
                    <option value="">Select Condition</option>
                    <option value="normal">Normal</option>
                    <option value="ckd">CKD</option>
                    <option value="akd">AKD</option>
                </select>

                <label class="flex items-center space-x-2">
                    <input type="hidden" name="heart_faliure" value="0">
                    <input type="checkbox" name="heart_faliure" value="1"
                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                    <span>Heart Failure</span>
                </label>
                <label class="flex items-center space-x-2">
                    <input type="hidden" name="hepatic_patient" value="0">
                    <input type="checkbox" name="hepatic_patient" value="1"
                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                    <span>Liver Disease</span>
                </label>
                <label class="flex items-center space-x-2">
                    <input type="hidden" name="git_disorders" value="0">
                    <input type="checkbox" name="git_disorders" value="1"
                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                    <span>GIT Disorders</span>
                </label>
                <label class="flex items-center space-x-2">
                    <input type="hidden" name="pre_sergery" value="0">
                    <input type="checkbox" name="pre_sergery" value="1"
                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                    <span>Pre-Surgery</span>
                </label>

            </div>

            <!-- Notes -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Notes</label>
                <textarea name="notes" rows="4"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
            </div>



            <!-- Submit -->
            <div>
                <button type="submit"
                    class="w-full bg-indigo-600 text-white py-2 px-4 rounded-md shadow hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Save Patient
                </button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('date_of_birth').addEventListener('input', function() {
            const dob = new Date(this.value);
            if (!isNaN(dob)) {
                const today = new Date();
                let age = today.getFullYear() - dob.getFullYear();
                const m = today.getMonth() - dob.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
                    age--;
                }
                console.log('Calculated age:', age);
                document.getElementById('age').innerText = age;
            } else {
                document.getElementById('age').innerText = '';
            }
        });
    </script>
@endsection
