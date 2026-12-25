@php
    $role = [auth()->user()->role];
    $layout = $role == 'admin' ? 'layout.main' : 'layout.inner';

@endphp
@extends($layout)

@section('content')
    <!-- @include('visits.partials.growth-chart') -->
    <div class="min-h-screen flex items-center justify-center bg-gray-100 dark:bg-gray-900 p-6">
        <div class="w-full max-w-4xl bg-white dark:bg-gray-800 shadow-lg rounded-lg p-6">
            <h1 class="text-2xl font-bold text-green-700 dark:text-green-400 mb-6">Add New Visit</h1>

            <form method="POST" action="{{ route('visits.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <!-- Patient -->
                <div>
                    <h1 class="text-2xl font-bold mb-6">{{ $patient->name }}</h1>
                    <input type="hidden" name="patient_id" value="{{ $patient->id }}">
                    <input type="hidden" name="is_completed" value=1>
                </div>
                <div>
                    <span>Obesity Status: </span>
                    <span class="bg-red-200 rounded-lg p-2 text-lg font-bold" id="obesity-status"></span>
                    <input type="hidden" name="obesity_status_id" id="obesity-status-id">
                </div>

                <!-- Anthropometric data -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="height_cm" class="block mb-1">Height (cm)</label>
                        <input type="number" name="height_cm" id="height_cm" class="w-full border rounded p-2" required
                            value="{{ old('height_cm', $lastVisit ? $lastVisit->height_cm : '') }}">
                    </div>
                    <div>
                        <label for="weight_kg" class="block mb-1">Weight (kg)</label>
                        <input type="number" step="0.1" name="weight_kg" id="weight_kg"
                            class="w-full border rounded p-2" required
                            value="{{ old('weight_kg', $lastVisit ? $lastVisit->weight_kg : '') }}">
                    </div>
                    <div>
                        <label for="target_weight" class="block mb-1">Target Weight (kg)</label>
                        <input type="number" step="0.1" name="target_weight" id="target_weight"
                            class="w-full border rounded p-2"
                            value="{{ old('target_weight', $lastVisit ? $lastVisit->target_weight : '') }}">
                    </div>
                    <div>
                        <label for="bmi" class="block mb-1">BMI (kg/m²)</label>
                        <input type="number" readonly name="bmi" id="bmi" class="w-full border rounded p-2"
                            required>
                    </div>
                    <div>
                        <label for="waist_circum" class="block mb-1">Waist Circumference (cm)</label>
                        <input type="number" name="waist_circum" id="waist_circum" class="w-full border rounded p-2"
                            value="{{ old('waist_circum', $lastVisit ? $lastVisit->waist_circum : '') }}">
                    </div>
                    <div>
                        <label for="hip_circum" class="block mb-1">Hip Circumference (cm)</label>
                        <input type="number" name="hip_circum" id="hip_circum" class="w-full border rounded p-2"
                            value="{{ old('hip_circum', $lastVisit ? $lastVisit->hip_circum : '') }}">
                    </div>
                </div>

                <!-- Other measurements -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="mid_upper_circm" class="block mb-1">Mid Upper Arm Circumference (cm)</label>
                        <input type="number" name="mid_upper_circm" id="mid_upper_circm" class="w-full border rounded p-2"
                            value="{{ old('mid_upper_circm', $lastVisit ? $lastVisit->mid_upper_circm : '') }}">
                    </div>
                    <div>
                        <label for="skinfold_thick" class="block mb-1">Skinfold Thickness (mm)</label>
                        <input type="number" name="skinfold_thick" id="skinfold_thick" class="w-full border rounded p-2"
                            value="{{ old('skinfold_thick', $lastVisit ? $lastVisit->skinfold_thick : '') }}">
                    </div>
                    <div>
                        <label for="fat_mass" class="block mb-1">Fat Mass (kg)</label>
                        <input type="number" name="fat_mass" id="fat_mass" class="w-full border rounded p-2"
                            value="{{ old('fat_mass', $lastVisit ? $lastVisit->fat_mass : '') }}">
                    </div>
                    <div>
                        <label for="muscle_mass" class="block mb-1">Muscle Mass (kg)</label>
                        <input type="number" name="muscle_mass" id="muscle_mass" class="w-full border rounded p-2"
                            value="{{ old('muscle_mass', $lastVisit ? $lastVisit->muscle_mass : '') }}">
                    </div>
                </div>

                <!-- Activity Level -->
                <div>
                    <label for="activity_level_id" class="block mb-1">Activity Level</label>
                    <select name="activity_level_id" id="activity_level_id" class="w-full border rounded p-2">
                        @foreach ($activityLevels as $level)
                            <option value="{{ $level->id }}"
                                {{ old('activity_level_id', $lastVisit?->activity_level_id) == $level->id ? 'selected' : '' }}>
                                {{ $level->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Ascitis Level -->
                <div>
                    <label for="ascitis_level_id" class="block mb-1">Ascitis Level</label>
                    <select name="ascitis_level_id" id="ascitis_level_id" class="w-full border rounded p-2">
                        @foreach ($ascitisLevels as $level)
                            <option value="{{ $level->id }}"
                                {{ old('ascitis_level_id', $lastVisit?->ascitis_level_id) == $level->id ? 'selected' : '' }}>
                                {{ $level->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Edema Level -->
                <div>
                    <label for="edema_level_id" class="block mb-1">Edema Level</label>
                    <select name="edema_level_id" id="edema_level_id" class="w-full border rounded p-2">
                        @foreach ($edemaLevels as $level)
                            <option value="{{ $level->id }}"
                                {{ old('edema_level_id', $lastVisit?->edema_level_id) == $level->id ? 'selected' : '' }}>
                                {{ $level->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- dry_weight --}}
                <div>
                    <label for="dry_weight" class="block mb-1">Dry Weight (kg)</label>
                    <input type="number" readonly required name="dry_weight" id="dry_weight"
                        class="w-full border rounded p-2">
                </div>
                {{-- usual weight --}}
                <div>
                    <label for="usual_weight" class="block mb-1">Usual Weight (kg)</label>
                    <input type="number" required name="usual_weight" id="usual_weight"
                        class="w-full border rounded p-2"
                        value="{{ old('usual_weight', $lastVisit ? $lastVisit->usual_weight : '') }}">
                </div>
                {{-- ideal weight --}}
                <div>
                    <label for="ideal_weight" class="block mb-1">Ideal Weight (kg)</label>
                    <input type="number" readonly required name="ideal_weight" id="ideal_weight"
                        class="w-full border rounded p-2">
                </div>
                {{-- adjusted weight --}}
                <div>
                    <label for="adjusted_weight" class="block mb-1">Adjusted Weight (kg)</label>
                    <input type="number" readonly required name="adjusted_weight" id="adjusted_weight"
                        class="w-full border rounded p-2">
                </div>

                <!-- Lactating Period -->
                <div>
                    <label for="lactating_period_id" class="block mb-1">Lactating Period</label>
                    <select name="lactating_period_id" id="lactating_period_id" class="w-full border rounded p-2">
                        @foreach ($lactatingPeriods as $period)
                            <option value="{{ $period->id }}"
                                {{ old('lactating_period_id', $lastVisit?->lactating_period_id) == $period->id ? 'selected' : '' }}>
                                {{ $period->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Pregnant Period -->
                <div>
                    <label for="pregnant_period_id" class="block mb-1">Pregnant Period</label>
                    <select name="pregnant_period_id" id="pregnant_period_id" class="w-full border rounded p-2">
                        @foreach ($pregnantPeriods as $period)
                            <option value="{{ $period->id }}"
                                {{ old('pregnant_period_id', $lastVisit?->pregnant_period_id) == $period->id ? 'selected' : '' }}>
                                {{ $period->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- hepatic patient --}}
                <label class="flex items-center space-x-2">
                    <input type="hidden" name="hepatic_patient" value="0">
                    <input type="checkbox" id="hepatic_patient" name="hepatic_patient" value="1"
                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                        {{ old('hepatic_patient', $patient->hepatic_patient ? 1 : 0) ? 'checked' : '' }}>
                    <span>Hepatic Patient</span>
                </label>

                {{-- infection --}}
                <label class="flex items-center space-x-2">
                    <input type="hidden" name="infection" value="0">
                    <input type="checkbox" id="infection" name="infection" value="1"
                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                        {{ old('infection', $lastVisit ? $lastVisit->infection : 0) ? 'checked' : '' }}>
                    <span>Infection Disease</span>
                </label>

                {{-- drain wound --}}
                <label class="flex items-center space-x-2">
                    <input type="hidden" name="drain_wound" value="0">
                    <input type="checkbox" id="drain_wound" name="drain_wound" value="1"
                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                        {{ old('drain_wound', $lastVisit ? $lastVisit->drain_wound : 0) ? 'checked' : '' }}>
                    <span>Drain Wound</span>
                </label>

                <div class="flex flex-col sm:items-center gap-3 sm:flex-row border border-1 p-2">
                    <!-- CKD Level (hidden by default) -->
                    <div id="ckdLevelBlock"
                        class="w-full hidden flex-col sm:items-center gap-3 sm:flex-row sm:justify-evenly">
                        {{-- dialysis patient --}}
                        <label class="flex items-center space-x-2">
                            <input type="hidden" name="dialysis_patient" value="0">
                            <input type="checkbox" id="dialysis_patient" name="dialysis_patient" value="1"
                                class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                {{ old('dialysis_patient', $lastVisit ? $lastVisit->dialysis_patient : 0) ? 'checked' : '' }}>
                            <span>Dialysis Patient</span>
                        </label>
                        <div class="flex flex-col sm:items-center gap-3 sm:flex-row sm:justify-evenly sm:w-full ml-4">
                            <label for="ckd_level_id" class="block mb-1 whitespace-nowrap">CKD Level</label>
                            <select name="ckd_level_id" id="ckd_level_id" class="w-full border rounded p-2">
                                <option value="">Select Stage</option>
                                @foreach ($ckdLevels as $level)
                                    <option value="{{ $level->id }}"
                                        {{ old('ckd_level_id', $lastVisit?->ckd_level_id) == $level->id ? 'selected' : '' }}>
                                        {{ $level->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Creatinine -->
                    <div class="ml-4 flex flex-col items-start gap-2 sm:flex-row sm:items-center">
                        <label for="creatinine" class="block mb-1">Creatinine</label>
                        <input type="number" step="0.1" name="creatinine" id="creatinine"
                            class="w-full border rounded p-2"
                            value="{{ old('creatinine', $lastVisit ? $lastVisit->creatinine : '') }}">
                    </div>
                    {{-- eGFR Calculation --}}
                    <div class="ml-4 flex flex-col items-start gap-2 sm:flex-row sm:items-center">
                        <label for="eGFR" class="block mb-1">eGFR</label>
                        <input type="number" readonly name="eGFR" id="eGFR" class="w-full border rounded p-2">
                    </div>
                </div>

                <!-- fluid needs -->
                <div class="ml-4">
                    <label for="fluid_needs" class="block mb-1">Min.Fluid Needs(ml/Day)</label>
                    <input type="number" step="0.1" name="fluid_needs" id="fluid_needs" readonly required
                        class="w-full border rounded p-2">
                </div>

                <!-- Toggle Switch -->
                <div class="flex items-center space-x-3">
                    <span class="text-gray-700">Condition-based</span>
                    <label for="useHolidaySegar" class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" id="useHolidaySegar" class="sr-only peer"
                            {{ old('useHolidaySegar') ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-300 rounded-full peer peer-checked:bg-green-600 transition-colors">
                        </div>
                        <div
                            class="absolute left-0.5 top-0.5 w-5 h-5 bg-white rounded-full shadow transform peer-checked:translate-x-5 transition-transform">
                        </div>
                    </label>
                    <span class="text-gray-700">Holliday–Segar</span>
                </div>

                <!-- Attachment Upload -->

                <div class="form-group">
                    <label for="attachment">Attachments</label>
                    <input type="file" id="attachment" name="attachments[]" multiple class="form-control"
                        accept=".pdf,.doc,.docx,.jpg,.png">
                    <small class="text-muted">You can select multiple files (PDF, DOC, DOCX, JPG, PNG)</small>
                </div>

                <!-- Notes -->
                <div>
                    <label for="notes" class="block mb-1">Notes</label>
                    <textarea name="notes" id="notes" class="w-full border rounded p-2">{{ old('notes', $lastVisit ? $lastVisit->notes : '') }}</textarea>
                </div>

                <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded hover:bg-emerald-700">
                    Next
                </button>
            </form>
        </div>
    </div>

    <script>
        const whoBfaMedian = Number(@json($whoBfaMedian ?? null));
        const heartFailure = Boolean({{ $patient->heart_failure ?? 0 }});
        const akd = Boolean({{ $patient->akd ?? 0 }});
        const ckd = Boolean({{ $patient->ckd ?? 0 }});
        const age = Number({{ $patient->age ?? 0 }});
        const sex = "{{ $patient->sex }}";

        let ibw = 0
        let adjBW = 0
        let obesityStatusId = null;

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

        ibw = calcIdealBodyWeight();
        adjBW = calcAdjustedBodyWeight();
        document.getElementById('ideal_weight').value = ibw.toFixed(2);
        document.getElementById('adjusted_weight').value = adjBW.toFixed(2);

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
            // sex: "male" or "female"
            let scr = parseFloat(document.getElementById('creatinine').value);

            let kappa = sex === "Female" ? 0.7 : 0.9;
            let alpha = sex === "Female" ? -0.329 : -0.411;
            let sexFactor = sex === "Female" ? 1.018 : 1.0;

            let ratio = scr / kappa;
            let minPart = Math.min(ratio, 1) ** alpha;
            let maxPart = Math.max(ratio, 1) ** -1.209;

            let egfr = 141 * minPart * maxPart * (0.993 ** age) * sexFactor;

            document.getElementById('eGFR').value = egfr.toFixed(2);
        }
        const obesityStatusMap = {
            1: "Normal weight",
            2: "Overweight",
            3: "Obese",
            4: "Underweight",
            5: "Obese (Class I)",
            6: "Obese (Class II)",
            7: "Obese (Class III)",
            8: "Malnutrition",
            9: "N/A (Under 18)"
        };

        function getObesityStatus() {
            const weight = parseFloat(document.getElementById('weight_kg').value);
            const height = parseFloat(document.getElementById('height_cm').value);
            const ascitisLevel = document.getElementById('ascitis_level_id').value;
            // const hepaticPatient = parseInt(document.getElementById('hepatic_patient').value);
            const hepaticPatient = document.getElementById('hepatic_patient').checked ? 1 : 0;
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

            return {
                obesityStatusId,
                bmi
            };
        }
        const result = getObesityStatus();
        const statusId = result.obesityStatusId;
        const bmi = result.bmi;
        const statusName = obesityStatusMap[statusId]; // Convert ID → Name

        if (!isNaN(bmi)) {
            document.getElementById('obesity-status').textContent = statusName;
            document.getElementById('obesity-status-id').value = statusId;
        } else {
            document.getElementById('obesity-status').textContent = 'N/A';
        }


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
        document.getElementById('hepatic_patient').addEventListener('change', getObesityStatus);
        document.getElementById('edema_level_id').addEventListener('change', calcDryWeight);
        document.getElementById('infection').addEventListener('change', updateFluidNeeds);
        document.getElementById('drain_wound').addEventListener('change', updateFluidNeeds);
        document.getElementById('dialysis_patient').addEventListener('change', updateFluidNeeds);
        document.getElementById('useHolidaySegar').addEventListener('change', updateFluidNeeds);
        document.getElementById('creatinine').addEventListener('input', function() {
            const value = document.getElementById('creatinine').value.trim();
            if (value !== "") {
                calculateEGFR();
            } else {
                // Optional: clear the eGFR field if creatinine is empty
                document.getElementById('eGFR').value = "";
            }
        });

        // IMPORTANT: Update your JavaScript functions to use old values if they exist

        // When DOM loads, check if there are old values and trigger calculations
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Initialize CKD visibility ONCE — from old input, falling back to saved patient
            const ckdOld = @json(old('ckd_level_id', $patient->ckd ? 1 : 0));
            toggleCKDByVisit(Number(ckdOld) > 0);

            // 2. If the form was reloaded with old values, run calculators once
            const oldHeight = document.getElementById('height_cm').value;
            const oldWeight = document.getElementById('weight_kg').value;

            if (oldHeight || oldWeight) {
                calculateBMI();
                calcDryWeight();
                calcIdealBodyWeight();
                calcAdjustedBodyWeight();
                getObesityStatus();
                updateFluidNeeds();
            }
        });
    </script>
@endsection
