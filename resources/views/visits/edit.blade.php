@php
    $role = [auth()->user()->role];
    $layout = $role == 'admin' ? 'layout.main' : 'layout.inner';

@endphp

@extends($layout)



@section('content')
    @include('visits.partials.growth-chart')
    <div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-6">Edit Visit for {{ $visit->patient->name }}</h1>

        <form method="POST" action="{{ route('visits.update', $visit->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="obesity_status_id" id="obesity-status-id">
            <input type="hidden" name="is_completed" value=1>
            <!-- Height -->
            <div class="mb-4">
                <label for="height_cm" class="block font-semibold mb-1">Height (cm)</label>
                <input type="number" name="height_cm" id="height_cm" value="{{ old('height_cm', $visit->height_cm) }}"
                    class="w-full border rounded p-2">
            </div>

            <!-- Weight -->
            <div class="mb-4">
                <label for="weight_kg" class="block font-semibold mb-1">Weight (kg)</label>
                <input type="number" step="0.1" name="weight_kg" id="weight_kg"
                    value="{{ old('weight_kg', $visit->weight_kg) }}" class="w-full border rounded p-2">
            </div>
            <!-- Target Weight -->
            <div class="mb-4">
                <label for="target_weight" class="block font-semibold mb-1">Target Weight (kg)</label>
                <input type="number" step="0.1" name="target_weight" id="target_weight"
                    value="{{ old('target_weight', $visit->target_weight) }}" class="w-full border rounded p-2">
            </div>

            <!-- BMI -->
            <div class="mb-4">
                <label for="bmi" class="block font-semibold mb-1">BMI (kg/m²)</label>
                <input type="number" readonly name="bmi" id="bmi" value="{{ old('bmi', $visit->bmi) }}"
                    class="w-full border rounded p-2">
            </div>

            <!-- Waist Circumference -->
            <div class="mb-4">
                <label for="waist_circum" class="block font-semibold mb-1">Waist Circumference</label>
                <input type="number" name="waist_circum" id="waist_circum"
                    value="{{ old('waist_circum', $visit->waist_circum) }}" class="w-full border rounded p-2">
            </div>

            <!-- Hip Circumference -->
            <div class="mb-4">
                <label for="hip_circum" class="block font-semibold mb-1">Hip Circumference</label>
                <input type="number" name="hip_circum" id="hip_circum" value="{{ old('hip_circum', $visit->hip_circum) }}"
                    class="w-full border rounded p-2">
            </div>

            <!-- Mid Upper Arm Circumference -->
            <div class="mb-4">
                <label for="mid_upper_circm" class="block font-semibold mb-1">Mid Upper Arm Circumference</label>
                <input type="number" name="mid_upper_circm" id="mid_upper_circm"
                    value="{{ old('mid_upper_circm', $visit->mid_upper_circm) }}" class="w-full border rounded p-2">
            </div>


            <!-- Pregnant Period -->
            <div class="mb-4">
                <label for="pregnant_period_id" class="block font-semibold mb-1">Pregnant Period</label>
                <select name="pregnant_period_id" id="pregnant_period_id" class="w-full border rounded p-2">
                    @foreach ($pregnantPeriods as $period)
                        <option value="{{ $period->id }}"
                            {{ $visit->pregnant_period_id == $period->id ? 'selected' : '' }}>
                            {{ $period->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Lactating Period -->
            <div class="mb-4">
                <label for="lactating_period_id" class="block font-semibold mb-1">Lactating Period</label>
                <select name="lactating_period_id" id="lactating_period_id" class="w-full border rounded p-2">
                    @foreach ($lactatingPeriods as $period)
                        <option value="{{ $period->id }}"
                            {{ $visit->lactating_period_id == $period->id ? 'selected' : '' }}>
                            {{ $period->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Activity Level -->
            <div class="mb-4">
                <label for="activity_level_id" class="block font-semibold mb-1">Activity Level</label>
                <select name="activity_level_id" id="activity_level_id" class="w-full border rounded p-2">
                    @foreach ($activityLevels as $level)
                        <option value="{{ $level->id }}"
                            {{ $visit->activity_level_id == $level->id ? 'selected' : '' }}>
                            {{ $level->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Ascitis Level -->
            <div class="mb-4">
                <label for="ascitis_level_id" class="block font-semibold mb-1">Ascitis Level</label>
                <select name="ascitis_level_id" id="ascitis_level_id" class="w-full border rounded p-2">
                    @foreach ($ascitisLevels as $level)
                        <option value="{{ $level->id }}"
                            {{ $visit->ascitis_level_id == $level->id ? 'selected' : '' }}>
                            {{ $level->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Edema Level -->
            <div class="mb-4">
                <label for="edema_level_id" class="block font-semibold mb-1">Edema Level</label>
                <select name="edema_level_id" id="edema_level_id" class="w-full border rounded p-2">
                    @foreach ($edemaLevels as $level)
                        <option value="{{ $level->id }}" {{ $visit->edema_level_id == $level->id ? 'selected' : '' }}>
                            {{ $level->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            {{-- dry_weight --}}
            <div class="mb-4">
                <label for="dry_weight" class="block font-semibold mb-1">Dry Weight (kg)</label>
                <input type="number" readonly name="dry_weight" id="dry_weight" class="w-full border rounded p-2"
                    value="{{ old('dry_weight', $visit->dry_weight) }}">
            </div>
            {{-- usual_weight --}}
            <div class="mb-4">
                <label for="usual_weight" class="block font-semibold mb-1">Usual Weight (kg)</label>
                <input type="number" name="usual_weight" id="usual_weight" class="w-full border rounded p-2"
                    value="{{ old('usual_weight', $visit->usual_weight) }}">
            </div>
            {{-- ideal_weight --}}
            <div class="mb-4">
                <label for="ideal_weight" class="block font-semibold mb-1">Ideal Weight (kg)</label>
                <input type="number" readonly name="ideal_weight" id="ideal_weight" class="w-full border rounded p-2"
                    value="{{ old('ideal_weight', $visit->ideal_weight) }}">
            </div>
            {{-- adjusted_weight --}}
            <div class="mb-4">
                <label for="adjusted_weight" class="block font-semibold mb-1">Adjusted Weight (kg)</label>
                <input type="number" readonly name="adjusted_weight" id="adjusted_weight"
                    class="w-full border rounded p-2" value="{{ old('adjusted_weight', $visit->adjusted_weight) }}">
            </div>
            <div class="flex flex-col sm:items-center gap-3 sm:flex-row sm:justify-evenly">
                {{-- infection --}}
                <div class="mb-4">
                    <label for="infection" class="block font-semibold mb-1">Infection Disease</label>
                    <input type="checkbox" name="infection" id="infection" value="1"
                        {{ old('infection', $visit->infection) ? 'checked' : '' }} class="mr-2">
                    <span>Yes</span>
                </div>
                {{-- drain wound --}}
                <div class="mb-4">
                    <label for="drain_wound" class="block font-semibold mb-1">Drain Wound</label>
                    <input type="checkbox" name="drain_wound" id="drain_wound" value="1"
                        {{ old('drain_wound', $visit->drain_wound) ? 'checked' : '' }} class="mr-2">
                    <span>Yes</span>
                </div>

            </div>
            <div class="border border-1 p-2">
                <!-- CKD Level (hidden by default) -->
                <div id="ckdLevelBlock" class="hidden flex-row justify-between mt-4">
                    {{-- dialysis patient --}}
                    <div class="mb-4">
                        <label for="dialysis_patient" class="block font-semibold mb-1">Dialysis Patient</label>
                        <input type="checkbox" name="dialysis_patient" id="dialysis_patient" value="1"
                            {{ old('dialysis_patient', $visit->dialysis_patient) ? 'checked' : '' }} class="mr-2">
                        <span>Yes</span>
                    </div>
                    <div class="w-full md:w-1/2">
                        <label for="ckd_level_id" class="block mb-1">CKD Level</label>
                        <select name="ckd_level_id" id="ckd_level_id" class="w-full border rounded p-2">
                            @foreach ($ckdLevels as $level)
                                <option value="{{ $level->id }}"
                                    {{ old('ckd_level_id', $visit->ckd_level_id ?? null) == $level->id ? 'selected' : '' }}>
                                    {{ $level->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>


                </div>
                <!-- Creatinine -->
                <div class="mb-4">
                    <label for="creatinine" class="block font-semibold mb-1">Creatinine</label>
                    <input type="text" name="creatinine" id="creatinine"
                        value="{{ old('creatinine', $visit->creatinine) }}" class="w-full border rounded p-2">
                </div>

                {{-- eGFR Calculation --}}
                <div class="mb-4">
                    <label for="eGFR" class="block font-semibold mb-1">eGFR</label>
                    <input type="text" name="eGFR" id="eGFR" value="{{ old('eGFR', $visit->eGFR) }}"
                        class="w-full border rounded p-2">
                </div>


            </div>
            <!-- fluid needs -->
            <div class="mb-4">
                <label for="fluid_needs" class="block font-semibold mb-1">Fluid Needs</label>
                <input type="text" name="fluid_needs" id="fluid_needs"
                    value="{{ old('fluid_needs', $visit->fluid_needs) }}" class="w-full border rounded p-2">
            </div>
            <!-- Toggle Switch -->
            <div class="flex items-center space-x-3">
                <span class="text-gray-700">Condition-based</span>
                <label for="useHolidaySegar" class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" id="useHolidaySegar" class="sr-only peer">
                    <div class="w-11 h-6 bg-gray-300 rounded-full peer peer-checked:bg-green-600 transition-colors"></div>
                    <div
                        class="absolute left-0.5 top-0.5 w-5 h-5 bg-white rounded-full shadow transform peer-checked:translate-x-5 transition-transform">
                    </div>
                </label>
                <span class="text-gray-700">Holliday–Segar</span>
            </div>
            <!-- Attachment Upload -->
            <div class="form-group">
                <label>Current Attachments</label>
                @if ($visit->attachments->count() > 0)
                    @foreach ($visit->attachments as $attachment)
                        <div class="d-flex align-items-center mb-2 p-2 border rounded">
                            <a href="{{ Storage::url($attachment->filepath) }}" target="_blank" class="mr-3">
                                {{ $attachment->filename }}
                            </a>
                            <div class="form-check">
                                <input type="checkbox" name="remove_attachments[]" value="{{ $attachment->id }}"
                                    class="form-check-input" id="remove_{{ $attachment->id }}">
                                <label class="form-check-label" for="remove_{{ $attachment->id }}">Remove</label>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted">No attachments</p>
                @endif

                <div class="mt-3">
                    <label for="new_attachments">Add New Attachments</label>
                    <input type="file" name="attachments[]" multiple class="form-control"
                        accept=".pdf,.doc,.docx,.jpg,.png">
                    <small class="text-muted">Add more files (you can select multiple)</small>
                </div>
            </div>
            <!-- Notes -->
            <div class="mb-4">
                <label for="notes" class="block font-semibold mb-1">Notes</label>
                <textarea name="notes" id="notes" rows="4" class="w-full border rounded p-2">{{ old('notes', $visit->notes) }}</textarea>
            </div>
            <div class="flex gap-2 justify-between">
                <button type="submit" class="p-2 bg-emerald-600 text-white py-2 rounded hover:bg-red-700">
                    Update Visit
                </button>
                <button class="p-2 bg-red-600 text-white py-2 rounded hover:bg-emerald-700" onclick="">
                    cancel
                </button>
            </div>



            <p class="mt-4">Total Daily Fluid Needs: <span id="fluidNeeds" class="font-semibold text-green-700"></span>
            </p>

        </form>
    </div>
    <script>
         const whoBfaMedian = Number(@json($whoBfaMedian ?? null));

console.log('WHO BFA median:', whoBfaMedian);
console.log('Height:', document.getElementById('height_cm').value);
        const heartFailure = Boolean({{ $patient->heart_failure ?? 0 }});
        const akd = Boolean({{ $patient->akd ?? 0 }});
        const ckd = Boolean({{ $patient->ckd ?? 0 }});
        const age = Number({{ $visit->patient->age ?? 0 }});
         console.log('Patient age:', age);
        const sex = "{{ $visit->patient->sex }}";
        const hepaticPatient = {{ $patient->hepatic_patient ?? 0 }};
        let obesityStatusId = null;
        let ibw = 0
        let adjBW = 0

        function getObesityStatus() {
            const weight = parseFloat(document.getElementById('weight_kg').value);
            const height = parseFloat(document.getElementById('height_cm').value);
            const ascitisLevel = document.getElementById('ascitis_level_id').value;

            const bmi = weight / ((height / 100) * (height / 100)); // height in meters

            if (hepaticPatient === 1) {
                if (ascitisLevel === '1' && bmi < 22) obesityStatusId = 8; // Malnutrition
                else if (ascitisLevel === '2' && bmi < 23) obesityStatusId = 8;
                else if (ascitisLevel === '4' && bmi < 25) obesityStatusId = 8;
                else if (bmi < 18.5) obesityStatusId = 4;
                else if (bmi < 25) obesityStatusId = 1;
                else if (bmi < 30) obesityStatusId = 2;
                else obesityStatusId = 3;
            } else if (age < 18) {
                obesityStatusId = 9; // N/A (Under 18)
            } else if (age >= 65) {
                if (bmi < 22) obesityStatusId = 4; // Underweight
                else if (bmi < 27) obesityStatusId = 1; // Normal weight
                else if (bmi < 30) obesityStatusId = 2; // Overweight
                else obesityStatusId = 3; // Obese
            } else {
                if (bmi < 18.5) obesityStatusId = 4; // Underweight
                else if (bmi < 25) obesityStatusId = 1; // Normal weight
                else if (bmi < 30) obesityStatusId = 2; // Overweight
                else if (bmi < 35) obesityStatusId = 5; // Obese (Class I)
                else if (bmi < 40) obesityStatusId = 6; // Obese (Class II)
                else obesityStatusId = 7; // Obese (Class III)
            }
            console.log("Obesity Status ID:", obesityStatusId, hepaticPatient);
            document.getElementById('obesity-status-id').value = obesityStatusId;
            return obesityStatusId;

        }



        function calculateBMI() {
            const weight = parseFloat(document.getElementById('weight_kg').value);
            const heightCm = parseFloat(document.getElementById('height_cm').value);

            if (weight > 0 && heightCm > 0) {
                const heightM = heightCm / 100;
                const bmi = weight / (heightM * heightM);
                document.getElementById('bmi').value = bmi.toFixed(2);
            } else {
                document.getElementById('bmi').value = '';
            }
        }


        function calcDryWeight() {
            const weight = parseFloat(document.getElementById('weight_kg').value);
            const ascitis = document.getElementById('ascitis_level_id').value;
            const edema = document.getElementById('edema_level_id').value;

            if (isNaN(weight)) {
                document.getElementById('dry_weight').value = '';
                return;
            }

            let adjustment = 0;

            // Ascitis adjustment
            if (ascitis === '2') adjustment += 2.2; // mild
            if (ascitis === '3') adjustment += 6; // moderate
            if (ascitis === '4') adjustment += 14; // severe

            // Edema adjustment
            if (edema === '2') adjustment += 1; // mild
            if (edema === '3') adjustment += 5; // moderate
            if (edema === '4') adjustment += 10; // severe

            // If both ascitis and edema are "NONE" (value "1"), dry weight = weight
            if (ascitis === '1' && edema === '1') {
                document.getElementById('dry_weight').value = weight.toFixed(2);
                return;
            }

            const dryWeight = weight - adjustment;
            document.getElementById('dry_weight').value = dryWeight > 0 ? dryWeight.toFixed(2) : '';
        }

        function calcIdealBodyWeight() {
            const weight = parseFloat(document.getElementById('weight_kg').value);
            const heightCm = parseFloat(document.getElementById('height_cm').value);

            if (!heightCm || heightCm <= 0) {
                ibw = 0;
                document.getElementById('ideal_weight').value = '';
                return ibw;
            }

            const heightM = heightCm / 100;

            if (age < 18) {
                // Pediatric IBW using WHO BMI-for-age median (Z-score 0)
                if (!Number.isFinite(whoBfaMedian) || whoBfaMedian <= 0) {
                    document.getElementById('ideal_weight').value = '';
                    ibw = 0;
                    return ibw;
                }

                ibw = whoBfaMedian * heightM * heightM;
            } else {
                // Adult IBW: Devine formula
                const heightIn = heightCm / 2.54;

                if (sex.toLowerCase() === "male") {
                    ibw = 50 + 2.3 * (heightIn - 60);
                } else {
                    ibw = 45.5 + 2.3 * (heightIn - 60);
                }
            }

            document.getElementById('ideal_weight').value = ibw.toFixed(2);

            const weightInput = document.getElementById('weight_kg');

            if (weight > 1.3 * ibw) {
                weightInput.classList.remove("bg-gray-100");
                weightInput.classList.add("bg-red-200");
            } else {
                weightInput.classList.remove("bg-red-200");
                weightInput.classList.add("bg-gray-100");
            }

            return ibw;
        }

        function calcAdjustedBodyWeight() {
            const weightKg = parseFloat(document.getElementById('weight_kg').value);

            if (!Number.isFinite(weightKg) || weightKg <= 0) {
                adjBW = 0;
                document.getElementById('adjusted_weight').value = '';
                return adjBW;
            }

            if (age < 18) {
                // Do not apply the adult adjusted-weight formula to children.
                adjBW = weightKg;
            } else {
                ibw = calcIdealBodyWeight();

                if (ibw <= 0) {
                    document.getElementById('adjusted_weight').value = '';
                    return 0;
                }

                if (weightKg > (1.3 * ibw)) {
                    adjBW = ibw + 0.4 * (weightKg - ibw);
                } else {
                    adjBW = weightKg;
                }
            }

            document.getElementById('adjusted_weight').value = adjBW.toFixed(2);

            return adjBW;
        }

        function toggleCKDByVisit(hasCKD) {
            const block = document.getElementById('ckdLevelBlock');
            if (hasCKD) {
                block.classList.remove('hidden');
                block.classList.add('flex');
            } else {
                block.classList.add('hidden');
                block.classList.remove('flex');
            }
        }

        function calculateFluidNeeds() {
            const weight = parseFloat(document.getElementById('weight_kg').value) || 0;
            const infection = document.getElementById('infection').checked;
            const drainWound = document.getElementById('drain_wound').checked;
            const dialysis = document.getElementById('dialysis_patient').checked;
            let total = 0;

            if (dialysis) {
                total = 1000;
            } else if (infection || drainWound) {
                console.log("Infection or Drain Wound present, increasing fluid needs");
                total = 35 * weight;
            } else if (heartFailure) {
                console.log("Heart failure present, reducing fluid needs");
                total = 25 * weight;
            } else if (!heartFailure && !akd && !ckd) {
                console.log("No heart failure, AKD, or CKD, using standard fluid needs");
                total = 30 * weight;
            } else {
                console.log("No specific conditions, using default fluid needs");
                total = 1500;
            }

            return total;

        }

        function calculateHolidaySegar() {
            const weightKg = parseFloat(document.getElementById('weight_kg').value) || 0;
            let total = 0;

            if (weightKg <= 0 || isNaN(weightKg)) return 0;

            // Pediatric Holliday–Segar method
            if (age < 18) {
                if (weightKg <= 10) {
                    total = weightKg * 100;
                } else if (weightKg <= 20) {
                    total = (10 * 100) + ((weightKg - 10) * 50);
                } else {
                    total = (10 * 100) + (10 * 50) + ((weightKg - 20) * 20);
                }
            } else {
                // Adult baseline (can be adjusted per clinical context)
                if (weightKg <= 20) {
                    total = (10 * 100) + ((weightKg - 10) * 50);
                } else {
                    total = (10 * 100) + (10 * 50) + ((weightKg - 20) * 20);
                }
                // Optionally cap adult maintenance
                if (total > 2500) total = 2500;
            }

            return total; // ml/day
        }

        function updateFluidNeeds() {

            const useHoliday = document.getElementById('useHolidaySegar').checked;

            let total = useHoliday ?
                calculateHolidaySegar() :
                calculateFluidNeeds();

            document.getElementById('fluid_needs').value = total;
        }

        function calculateEGFR() {
            const eGFRInput = document.getElementById('eGFR');
            // sex: "male" or "female"
            let scr = parseFloat(document.getElementById('creatinine').value);
            let kappa = sex === "Female" ? 0.7 : 0.9;
            let alpha = sex === "Female" ? -0.329 : -0.411;
            let sexFactor = sex === "Female" ? 1.018 : 1.0;

            let ratio = scr / kappa;
            let minPart = Math.min(ratio, 1) ** alpha;
            let maxPart = Math.max(ratio, 1) ** -1.209;

            let egfr = 141 * minPart * maxPart * (0.993 ** age) * sexFactor;

            if (isNaN(egfr) || !isFinite(egfr)) {
                eGFRInput.value = '';
                return;
            }
            eGFRInput.value = egfr.toFixed(2);

        }


        // Run once on page load
        document.addEventListener('DOMContentLoaded', () => {
            calcDryWeight();
            calculateBMI();
            updateFluidNeeds();
            toggleCKDByVisit({{ $visit->patient->ckd ? 'true' : 'false' }});
            calculateEGFR();
            calcIdealBodyWeight();
            calcAdjustedBodyWeight();
            getObesityStatus();

        });

        const weightInput = document.getElementById('weight_kg');
        weightInput.addEventListener('input', calcDryWeight);
        weightInput.addEventListener('input', calculateBMI);
        weightInput.addEventListener('input', updateFluidNeeds);
        weightInput.addEventListener('input', calcIdealBodyWeight);
        weightInput.addEventListener('input', calcAdjustedBodyWeight);
        weightInput.addEventListener('input', getObesityStatus);

        const heightInput = document.getElementById('height_cm');
        heightInput.addEventListener('input', calculateBMI);
        heightInput.addEventListener('input', calcIdealBodyWeight);
        heightInput.addEventListener('input', calcAdjustedBodyWeight);
        heightInput.addEventListener('input', getObesityStatus);

        document.getElementById('ascitis_level_id').addEventListener('change', calcDryWeight);
        document.getElementById('ascitis_level_id').addEventListener('change', getObesityStatus);

        document.getElementById('edema_level_id').addEventListener('change', calcDryWeight);
        document.getElementById('infection').addEventListener('change', updateFluidNeeds);
        document.getElementById('drain_wound').addEventListener('change', updateFluidNeeds);
        document.getElementById('dialysis_patient').addEventListener('change', updateFluidNeeds);
        document.getElementById('useHolidaySegar').addEventListener('change', updateFluidNeeds);
        document.getElementById('creatinine').addEventListener('input', calculateEGFR);
        const value = document.getElementById('creatinine').value.trim();
        if (value !== "") {
            calculateEGFR();
        } else {
            // Optional: clear the eGFR field if creatinine is empty
            document.getElementById('eGFR').value = "";
        }
    </script>
@endsection
