<?php

namespace App\Http\Controllers;

use App\Http\Requests\VisitRequest;
use App\Models\ActivityLevel;
use App\Models\AscitisLevel;
use App\Models\Attachment;
use App\Models\ckdLevel;
use App\Models\DietPlan;
use App\Models\EdemaLevel;
use App\Models\LactatingPeriod;
use App\Models\ObesityStatus;
use App\Models\Patient;
use App\Models\PregnantPeriod;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Services\WhoGrowthChartService;
use App\Services\WhoGrowthAssessmentService;
use App\Services\WhoGrowthReferenceService;
use Carbon\CarbonImmutable;
use Illuminate\Support\Carbon;

class VisitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        DietPlan::whereDoesntHave('details')->forceDelete();
        $patients = User::find(Auth::id())->patients()->get();
        // Get visits, filter by patient_id if provided
        $visitsQuery = Visit::whereIn('patient_id', $patients->pluck('id'));

        // Check if patient_id is in the request
        if ($request->filled('patient_id')) {
            $visitsQuery->where('patient_id', $request->patient_id);
        } else {
        // Show no visits until a patient is selected
        $visitsQuery->whereRaw('1 = 0');
    }

        $visits = $visitsQuery->get();

        return view('visits.index', compact('visits', 'patients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {

        $patient_id = $request->query('patient_id');

        if (!$patient_id) {
            return redirect()->route('patients.index')->with('error', 'Please select a patient first.');
        }
        $patient = Patient::findOrFail($patient_id);
        // Get the last visit for this patient
        $lastVisit = Visit::where('patient_id', $patient_id)
            ->orderBy('created_at', 'desc')
            ->first();
        $activityLevels = ActivityLevel::all();
        $ascitisLevels = AscitisLevel::all();
        $edemaLevels = EdemaLevel::all();
        $lactatingPeriods = LactatingPeriod::all();
        $ckdLevels = ckdLevel::all();
        $pregnantPeriods = PregnantPeriod::all();

        $attachments = Attachment::all();
        $growthChart = app(WhoGrowthChartService::class)->calculate($patient, $lastVisit, now());
        $whoBfaMedian = null;

        if ($patient->date_of_birth && $patient->sex) {
            $dob = \Carbon\Carbon::parse($patient->date_of_birth)->startOfDay();
            $referenceDate = now()->startOfDay();

            $ageDays = $dob->diffInDays($referenceDate);
            $ageMonths = $ageDays / 30.4375;

            $whoSex = strtolower($patient->sex) === 'male' ? 'boys' : 'girls';

            try {
                $whoReference = app(WhoGrowthReferenceService::class);

                if ($ageMonths < 60) {
                    // WHO 2006: under 5 years
                    $parameters = $whoReference->getWho2006Parameters(
                        'bfa',
                        $whoSex,
                        (float) $ageDays
                    );
                } elseif ($ageMonths <= 228) {
                    // WHO 2007: 5 to 19 years
                    $parameters = $whoReference->getParameters(
                        'bfa',
                        $whoSex,
                        (float) floor($ageMonths)
                    );
                } else {
                    $parameters = [];
                }

                $whoBfaMedian = $parameters['SD0'] ?? null;

            } catch (\RuntimeException $e) {
                Log::warning('Unable to retrieve WHO BMI median for visit form.', [
                    'patient_id' => $patient->id,
                    'reason' => $e->getMessage(),
                ]);
            }
        }
        return view('visits.create', compact('patient', 'whoBfaMedian', 'lastVisit', 'growthChart', 'activityLevels', 'ascitisLevels', 'edemaLevels', 'lactatingPeriods', 'pregnantPeriods', 'attachments', 'ckdLevels'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(
        VisitRequest $request,
        WhoGrowthAssessmentService $whoAssessment
    ) {
        $validated = $request->validated();

        // Remove the file field so it doesn't get mass-assigned
        unset($validated['attachments']);

        try {
            // Get the full patient model
            $patient = Patient::findOrFail($validated['patient_id']);
            if (!$patient->ckd) {
                $validated['ckd_level_id'] = null;
            }

            $visit = new Visit($validated);
            $visit->save();

            $this->saveWhoGrowthAssessment($visit, $whoAssessment);

            $this->updatePediatricObesityStatus($visit);

            // If files uploaded, store them
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $path = $file->store('attachments', 'public');

                    Attachment::create([
                        'filename' => $file->getClientOriginalName(),
                        'filepath' => $path,
                        'visit_id' => $visit->id,
                        'file_size' => $file->getSize(),
                    ]);
                }
            }

            return redirect()->route('visits.show', $visit->id)
                ->with('success', 'Visit created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error creating visit: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */

    public function show(
        Visit $visit,
        WhoGrowthAssessmentService $whoAssessment,
        WhoGrowthReferenceService $whoReference
    ) {
        $visit->dietPlan()
            ->whereDoesntHave('details')
            ->delete();

        $visit->loadMissing('patient');
        $patientVisits = Visit::where('patient_id', $visit->patient_id)
            ->with('whoGrowthAssessment')
            ->orderBy('created_at', 'asc')
            ->get();
        // Determine WHO sex folder
        $whoSex = strtolower($visit->patient->sex) === 'male'
            ? 'boys'
            : 'girls';


        // WHO growth chart reference data
        $sdColumns = [
            'SD3neg',
            'SD2neg',
            'SD1neg',
            'SD0',
            'SD1',
            'SD2',
            'SD3',
        ];

        // Load WHO reference tables
        $whoChartReferences = [
            'hfa2006' => $whoReference->getChartReferenceTable('hfa', $whoSex, '2006'),
            'hfa2007' => $whoReference->getChartReferenceTable('hfa', $whoSex, '2007'),

            'wfa2006' => $whoReference->getChartReferenceTable('wfa', $whoSex, '2006'),
            'wfa2007' => $whoReference->getChartReferenceTable('wfa', $whoSex, '2007'),

            'bfa2006' => $whoReference->getChartReferenceTable('bfa', $whoSex, '2006'),
            'bfa2007' => $whoReference->getChartReferenceTable('bfa', $whoSex, '2007'),

            'wfl2006' => $whoReference->getChartReferenceTable('wfl', $whoSex, '2006'),
            'wfh2006' => $whoReference->getChartReferenceTable('wfh', $whoSex, '2006'),
        ];

        // Build age-based reference curves
        $buildAgeCurves = function (array $rows2006, array $rows2007, int $maxMonths) use ($sdColumns) {
            $curves = array_fill_keys($sdColumns, []);

            // WHO 2006: birth to 60 months
            foreach ($rows2006 as $row) {
                if (!isset($row['Day']) || !is_numeric($row['Day'])) {
                    continue;
                }

                $ageMonths = (float) $row['Day'] / 30.4375;

                if ($ageMonths >= 60) {
                    continue;
                }

                foreach ($sdColumns as $sd) {
                    if (isset($row[$sd]) && is_numeric($row[$sd])) {
                        $curves[$sd][] = [
                            'x' => $ageMonths,
                            'y' => (float) $row[$sd],
                        ];
                    }
                }
            }

            // WHO 2007: 61 months onwards
            foreach ($rows2007 as $row) {
                if (!isset($row['Month']) || !is_numeric($row['Month'])) {
                    continue;
                }

                $ageMonths = (float) $row['Month'];

                if ($ageMonths < 61 || $ageMonths > $maxMonths) {
                    continue;
                }

                foreach ($sdColumns as $sd) {
                    if (isset($row[$sd]) && is_numeric($row[$sd])) {
                        $curves[$sd][] = [
                            'x' => $ageMonths,
                            'y' => (float) $row[$sd],
                        ];
                    }
                }
            }

            return $curves;
        };

        // Build length/height-based reference curves

        $buildAxisCurves = function (array $rows, string $axisColumn, float $minAxis, float $maxAxis) use ($sdColumns) {
            $curves = array_fill_keys($sdColumns, []);

            foreach ($rows as $row) {
                if (
                    !isset($row[$axisColumn]) ||
                    !is_numeric($row[$axisColumn])
                ) {
                    continue;
                }

                $axisValue = (float) $row[$axisColumn];

                // Keep only values within the WHO reference range.
                if ($axisValue < $minAxis || $axisValue > $maxAxis) {
                    continue;
                }

                foreach ($sdColumns as $sd) {
                    if (isset($row[$sd]) && is_numeric($row[$sd])) {
                        $curves[$sd][] = [
                            'x' => $axisValue,
                            'y' => (float) $row[$sd],
                        ];
                    }
                }
            }

            return $curves;
        };


        // Prepare all five WHO chart reference curves
        $whoGrowthReferenceCurves = [
            'hfa' => $buildAgeCurves(
                $whoChartReferences['hfa2006'],
                $whoChartReferences['hfa2007'],
                228
            ),

            'wfa' => $buildAgeCurves(
                $whoChartReferences['wfa2006'],
                $whoChartReferences['wfa2007'],
                120
            ),

            'bfa' => $buildAgeCurves(
                $whoChartReferences['bfa2006'],
                $whoChartReferences['bfa2007'],
                228
            ),

            'wfl' => $buildAxisCurves(
                $whoChartReferences['wfl2006'],
                'Length',
                45,
                110
            ),

            'wfh' => $buildAxisCurves(
                $whoChartReferences['wfh2006'],
                'Height',
                65,
                120
            ),
        ];

        $activityLevel = ActivityLevel::find($visit->activity_level_id);

        // WHO Growth Assessment - load saved assessment
        $whoGrowthAssessment = null;
        $whoGrowthError = null;

        $savedAssessment = $visit->whoGrowthAssessment;

        if ($savedAssessment) {
            $whoGrowthAssessment = [
                'age' => [
                    'days' => $savedAssessment->age_days,
                    'completed_months' => $savedAssessment->completed_months,
                ],

                'reference' => $savedAssessment->reference_standard,

                'bmi' => $savedAssessment->bmi,
                'who_bmi' => $savedAssessment->who_bmi,

                'indicators' => [],
            ];

            $indicatorFields = [
                'hfa' => ['hfa_zscore', 'hfa_flag'],
                'wfa' => ['wfa_zscore', 'wfa_flag'],
                'bfa' => ['bfa_zscore', 'bfa_flag'],
                'wfl' => ['wfl_zscore', 'wfl_flag'],
                'wfh' => ['wfh_zscore', 'wfh_flag'],
            ];

            foreach ($indicatorFields as $indicator => $fields) {
                [$zscoreField, $flagField] = $fields;

                if ($savedAssessment->$zscoreField !== null) {
                    $whoGrowthAssessment['indicators'][$indicator] = [
                        'indicator' => $indicator,
                        'zscore' => (float) $savedAssessment->$zscoreField,
                        'plausibility_flag' => $savedAssessment->$flagField,
                        'reference' => $savedAssessment->reference_standard,
                    ];
                }
            }
        } else {
            $whoGrowthError = 'WHO assessment has not been saved for this visit yet.';
        }
        // Prepare patient data for all five WHO growth charts
        $whoGrowthChartData = [
            'hfa' => [],
            'wfa' => [],
            'bfa' => [],
            'wfl' => [],
            'wfh' => [],
        ];
        $patient = $visit->patient;

        foreach ($patientVisits as $patientVisit) {

            $assessment = $patientVisit->whoGrowthAssessment;

            if (!$assessment) {
                continue;
            }

            $ageMonths = (float) $assessment->age_days / 30.4375;
            $completedMonths = (int) $assessment->completed_months;

            $isUnderTwo = CarbonImmutable::parse($patientVisit->created_at)
                ->startOfDay()
                ->lt(
                    CarbonImmutable::parse($patient->date_of_birth)
                        ->startOfDay()
                        ->addYearsNoOverflow(2)
                );
            $heightCm = $patientVisit->height_cm !== null
                ? (float) $patientVisit->height_cm
                : null;

            $weightKg = $patientVisit->weight_kg !== null
                ? (float) $patientVisit->weight_kg
                : null;

            // WHO 2006 requires length instead of standing height under 2 years.
            // Add 0.7 cm for the WHO calculation and chart only.
            $heightForWho = $heightCm;

            if (
                $heightForWho !== null &&
                $assessment->reference_standard === 'who2006' &&
                $isUnderTwo
            ) {
                $heightForWho += 0.7;
            }

            $date = $patientVisit->created_at->format('Y-m-d');


            // 1. Height-for-Age (HFA)
            if (
                $assessment->hfa_zscore !== null &&
                $heightForWho !== null &&
                $ageMonths >= 0 &&
                $ageMonths <= 228
            ) {
                $whoGrowthChartData['hfa'][] = [
                    'date' => $date,
                    'age_months' => $ageMonths,
                    'height_cm' => $heightForWho,
                ];
            }

            // 2. Weight-for-Age (WFA)
            if (
                $assessment->wfa_zscore !== null &&
                $weightKg !== null &&
                $completedMonths <= 120 &&
                $ageMonths >= 0 &&
                $ageMonths <= 120
            ) {
                $whoGrowthChartData['wfa'][] = [
                    'date' => $date,
                    'age_months' => $ageMonths,
                    'weight_kg' => $weightKg,
                ];
            }

            // 3. BMI-for-Age (BFA)
            if (
                $assessment->bfa_zscore !== null &&
                $assessment->who_bmi !== null &&
                $ageMonths >= 0 &&
                $ageMonths <= 228
            ) {
                $whoGrowthChartData['bfa'][] = [
                    'date' => $date,
                    'age_months' => $ageMonths,
                    'bmi' => (float) $assessment->who_bmi,
                ];
            }

            // 4. Weight-for-Length (WFL): under 2 years
            if (
                $assessment->wfl_zscore !== null &&
                $isUnderTwo &&
                $heightForWho !== null &&
                $heightForWho >= 45 &&
                $heightForWho <= 110 &&
                $weightKg !== null
            ) {
                $whoGrowthChartData['wfl'][] = [
                    'date' => $date,
                    'length_cm' => $heightForWho,
                    'weight_kg' => $weightKg,
                ];
            }

            // 5. Weight-for-Height (WFH): 2–5 years
            if (
                $assessment->wfh_zscore !== null &&
                !$isUnderTwo &&
                $completedMonths >= 24 &&
                $completedMonths <= 60 &&
                $heightCm !== null &&
                $heightCm >= 65 &&
                $heightCm <= 120 &&
                $weightKg !== null
            ) {
                $whoGrowthChartData['wfh'][] = [
                    'date' => $date,
                    'height_cm' => $heightCm,
                    'weight_kg' => $weightKg,
                ];
            }

        }
        return view('visits.show', compact(
            'visit',
            'activityLevel',
            'whoGrowthAssessment',
            'whoGrowthError',
            'whoGrowthChartData',
            'whoGrowthReferenceCurves'
        ));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Visit $visit)
    {
        $patient = Patient::findOrFail($visit->patient_id);

        $activityLevels = ActivityLevel::all();
        $ascitisLevels = AscitisLevel::all();
        $edemaLevels = EdemaLevel::all();
        $lactatingPeriods = LactatingPeriod::all();
        $pregnantPeriods = PregnantPeriod::all();
        $attachments = Attachment::all();
        $ckdLevels = ckdLevel::all();

        $growthChart = app(WhoGrowthChartService::class)
            ->calculate($patient, $visit, $visit->created_at);

        // Calculate age at the visit date
        $birthDate = Carbon::parse($patient->date_of_birth);
        $visitDate = Carbon::parse($visit->created_at);

        $ageDays = $birthDate->diffInDays($visitDate);
        $completedMonths = $birthDate->diffInMonths($visitDate);

        $whoSex = strtolower($patient->sex);
        $whoSex = match ($whoSex) {
            'male', 'm', 'boy', 'boys' => 'boys',
            'female', 'f', 'girl', 'girls' => 'girls',
            default => null,
        };

        $whoGrowthReferenceService = app(WhoGrowthReferenceService::class);

        $whoBfaMedian = null;
        if ($whoSex && $ageDays >= 0 && $ageDays <= 1856) {
            $whoReferenceService = app(WhoGrowthReferenceService::class);

            $parameters = $whoReferenceService->getWho2006Parameters(
                'bfa',
                $whoSex,
                $ageDays
            );

            $whoBfaMedian = $parameters['SD0'] ?? null;
        }
        if ($completedMonths < 60) {
            $parameters = $whoGrowthReferenceService->getWho2006Parameters(
                'bfa',
                $whoSex,
                $ageDays
            );
        } elseif ($completedMonths < 216) {
            $parameters = $whoGrowthReferenceService->getParameters(
                'bfa',
                $whoSex,
                $completedMonths
            );
        } else {
            $parameters = null;
        }

        $whoBfaMedian = $parameters['SD0'] ?? null;

        return view('visits.edit', compact(
            'visit',
            'patient',
            'growthChart',
            'whoBfaMedian',
            'ckdLevels',
            'activityLevels',
            'ascitisLevels',
            'edemaLevels',
            'lactatingPeriods',
            'pregnantPeriods',
            'attachments',
            'whoBfaMedian'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        VisitRequest $request,
        Visit $visit,
        WhoGrowthAssessmentService $whoAssessment
    ) {
        $validated = $request->validated();

        // Remove the file field so it doesn't get mass-assigned
        unset($validated['attachments']);

        try {
            // Check if patient has CKD (using the existing patient from the visit)
            $patient = $visit->patient;
            if (!$patient->ckd) {
                $validated['ckd_level_id'] = null;
            }

            // Update the visit with validated data
            $visit->update($validated);
            $this->saveWhoGrowthAssessment($visit, $whoAssessment);

            // Handle new attachments
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $path = $file->store('attachments', 'public');

                    Attachment::create([
                        'filename' => $file->getClientOriginalName(),
                        'filepath' => $path,
                        'visit_id' => $visit->id,
                        'file_size' => $file->getSize(),
                    ]);
                }
            }

            // Handle removal of specific attachments
            if ($request->has('remove_attachments')) {
                $removeIds = $request->input('remove_attachments');
                if (is_array($removeIds)) {
                    foreach ($removeIds as $attachmentId) {
                        $attachment = Attachment::find($attachmentId);
                        if ($attachment && $attachment->visit_id == $visit->id) {
                            // Delete physical file
                            Storage::disk('public')->delete($attachment->filepath);
                            // Delete database record
                            $attachment->delete();
                        }
                    }
                }
            }

            return redirect()->route('visits.show', $visit->id)
                ->with('success', 'Visit updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error updating visit: ' . $e->getMessage());
        }
    }
    public function updateTargetCalories(Request $request, $visitId)
    {
        try {
            $validated = $request->validate([
                'target_calories' => 'required|numeric|min:0'
            ]);

            // Find the visit
            $visit = Visit::findOrFail($visitId);

            // Update or create the target_calories
            $visit->target_calories = $validated['target_calories'];
            $visit->save();

            return redirect()->back()->with('success', 'Target calories updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Visit $visit)
    {
        $visit->delete();

        return redirect()->route('visits.index')
            ->with('success', 'Visit deleted successfully!');
    }
    public function calcGFR($patient_id, $visit_id)
    {
        // eGFR = 142 × min(Scr/κ,1)^α × max(Scr/κ,1)^-1.200 × 0.9938^Age × (1.012 if female)
        // Scr = serum creatinine in mg/dL
        // κ = 0.7 for females, 0.9 for males
        // α = -0.241 for females, -0.302 for males

        $patient = Patient::findOrFail($patient_id);
        $visit = Visit::findOrFail($visit_id);

        $age = $patient->age;
        $gender = strtolower($patient->gender); // assume 'male' or 'female'
        $creatinine = $visit->creatinine;

        // Set κ and α based on gender
        if ($gender === 'female') {
            $kappa = 0.7;
            $alpha = -0.241;
        } else {
            $kappa = 0.9;
            $alpha = -0.302;
        }

        // Calculate Scr/κ
        $scrRatio = $creatinine / $kappa;

        // Apply min and max parts
        $minPart = pow(min($scrRatio, 1), $alpha);
        $maxPart = pow(max($scrRatio, 1), -1.200);

        // Age factor
        $ageFactor = pow(0.9938, $age);

        // Base formula
        $egfr = 142 * $minPart * $maxPart * $ageFactor;

        // Female adjustment
        if ($gender === 'female') {
            $egfr *= 1.012;
        }

        return round($egfr, 2); // return eGFR rounded to 2 decimals
    }
    private function saveWhoGrowthAssessment(
        Visit $visit,
        WhoGrowthAssessmentService $whoAssessment
    ): void {
        try {
            $visit->loadMissing('patient');

            $patient = $visit->patient;

            if (
                !$patient ||
                !$patient->date_of_birth ||
                !$patient->sex ||
                !$visit->created_at ||
                !is_numeric($visit->height_cm) ||
                $visit->height_cm <= 0 ||
                !is_numeric($visit->weight_kg) ||
                $visit->weight_kg <= 0
            ) {
                $visit->whoGrowthAssessment()->delete();
                return;
            }
            Log::info('WHO assessment saving started', [
                'visit_id' => $visit->id,
                'patient_id' => $patient->id,
                'dob' => $patient->date_of_birth,
                'sex' => $patient->sex,
                'height' => $visit->height_cm,
                'weight' => $visit->weight_kg,
            ]);
            $assessment = $whoAssessment->calculateAssessment(
                $patient->sex,
                $patient->date_of_birth,
                $visit->created_at->format('Y-m-d'),
                (float) $visit->height_cm,
                (float) $visit->weight_kg
            );

            $indicators = $assessment['indicators'];

            $visit->whoGrowthAssessment()->updateOrCreate(
                ['visit_id' => $visit->id],
                [
                    'age_days' => $assessment['age']['days'],
                    'completed_months' => $assessment['age']['completed_months'],
                    'reference_standard' => $assessment['reference'],

                    'bmi' => $assessment['bmi'],
                    'who_bmi' => $assessment['who_bmi'],

                    'hfa_zscore' => $indicators['hfa']['zscore'] ?? null,
                    'hfa_flag' => $indicators['hfa']['plausibility_flag'] ?? null,

                    'wfa_zscore' => $indicators['wfa']['zscore'] ?? null,
                    'wfa_flag' => $indicators['wfa']['plausibility_flag'] ?? null,

                    'bfa_zscore' => $indicators['bfa']['zscore'] ?? null,
                    'bfa_flag' => $indicators['bfa']['plausibility_flag'] ?? null,

                    'wfl_zscore' => $indicators['wfl']['zscore'] ?? null,
                    'wfl_flag' => $indicators['wfl']['plausibility_flag'] ?? null,

                    'wfh_zscore' => $indicators['wfh']['zscore'] ?? null,
                    'wfh_flag' => $indicators['wfh']['plausibility_flag'] ?? null,
                ]
            );
        } catch (\InvalidArgumentException $e) {
            $visit->whoGrowthAssessment()->delete();

            Log::info('WHO assessment skipped: patient is outside the reference range.', [
                'visit_id' => $visit->id,
                'reason' => $e->getMessage(),
            ]);
        } catch (\Throwable $e) {
            report($e);

            $visit->whoGrowthAssessment()->delete();
        }
    }
    private function updatePediatricObesityStatus(Visit $visit): void
    {
        $visit->loadMissing(['patient', 'whoGrowthAssessment']);

        $patient = $visit->patient;
        $assessment = $visit->whoGrowthAssessment;

        if (!$patient || !$assessment) {
            return;
        }

        // Do not override adult or hepatic classifications.
        if (
            $patient->hepatic_patient ||
            $patient->heart_failure ||
            $patient->akd ||
            $patient->ckd
        ) {
            return;
        }

        $months = (int) $assessment->completed_months;
        $zScore = $assessment->bfa_zscore;

        // Pediatric classification only: under 18 years.
        if ($months >= 216 || !is_numeric($zScore)) {
            return;
        }

        $z = (float) $zScore;

        if ($months < 60) {
            // WHO 2006: birth to under 5 years.
            if ($z > 3) {
                $statusId = 3; // Obese
            } elseif ($z > 2) {
                $statusId = 2; // Overweight
            } elseif ($z > 1) {
                $statusId = 10; // Possible risk of overweight
            } elseif ($z < -3) {
                $statusId = 8; // Malnutrition
            } elseif ($z < -2) {
                $statusId = 4; // Underweight
            } else {
                $statusId = 1; // Normal weight
            }
        } else {
            // WHO 2007: 5 to under 18 years.
            if ($z > 3) {
                $statusId = 11; // Severe obesity
            } elseif ($z > 2) {
                $statusId = 3; // Obese
            } elseif ($z > 1) {
                $statusId = 2; // Overweight
            } elseif ($z < -3) {
                $statusId = 8; // Malnutrition
            } elseif ($z < -2) {
                $statusId = 4; // Underweight
            } else {
                $statusId = 1; // Normal weight
            }
        }

        $visit->obesity_status_id = $statusId;
        $visit->save();
    }
}
