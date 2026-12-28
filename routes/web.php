<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\DietPlanController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServingPresetController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\SubscriptionPackageController;
use App\Http\Controllers\TheraputicDietController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VisitController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExchangeListItemController;
use App\Http\Controllers\FoodController;
use App\Http\Middleware\HasRoleMiddleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientFormController;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use App\Services\WhoGrowthReferenceService;
use App\Services\WhoGrowthCalculationService;
use App\Services\WhoGrowthAssessmentService;
use Carbon\CarbonImmutable;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard.index');
    }
    return view('welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
    ]);
})->name('home');
Route::get('about', function () {
    return view('about');
})->name('about');
Route::get('contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('contact', [ContactController::class, 'store'])->name('contact.store');
// Public patient form routes
Route::get('/patient/form/{token}', [PatientFormController::class, 'showForm'])->name('patient.form');
Route::post('/patient/form/{token}', [PatientFormController::class, 'submitForm'])->name('patient.form.submit');
Route::get('/test-who-reference', function (WhoGrowthReferenceService $who) {
    return response()->json([
        'boys_bmi' => $who->getParameters(
            'bfa',
            'boys',
            100
        ),

        'girls_height' => $who->getParameters(
            'hfa',
            'girls',
            110
        ),
    ]);
});
Route::get('/test-who-calculation', function (
    WhoGrowthReferenceService $reference,
    WhoGrowthCalculationService $calculation
) {

    $boysBmi = $reference->getParameters(
        'bfa',
        'boys',
        100
    );

    $boysHeight = $reference->getParameters(
        'hfa',
        'boys',
        100
    );

    $boysWeight = $reference->getParameters(
        'wfa',
        'boys',
        100
    );

    return response()->json([

        'BMI_for_age' => $calculation->calculateZScore(
            17.8571,
            $boysBmi,
            true
        ),

        'Height_for_age' => $calculation->calculateZScore(
            140,
            $boysHeight,
            false
        ),

        'Weight_for_age' => $calculation->calculateZScore(
            35,
            $boysWeight,
            true
        ),

    ]);
});



Route::get('/test-who-2006', function (
    WhoGrowthReferenceService $who
) {
    return response()->json([
        'boys_bmi_day_100' => $who->getWho2006Parameters(
            'bfa',
            'boys',
            100
        ),

        'girls_height_day_365' => $who->getWho2006Parameters(
            'hfa',
            'girls',
            365
        ),

        'boys_weight_for_length_75' => $who->getWho2006Parameters(
            'wfl',
            'boys',
            75
        ),

        'girls_weight_for_height_90' => $who->getWho2006Parameters(
            'wfh',
            'girls',
            90
        ),
    ]);
});
Route::get('/test-who-2007-zscore', function (
    WhoGrowthReferenceService $whoReference,
    WhoGrowthCalculationService $whoCalculation
) {
    $hfa = $whoReference->getParameters('hfa', 'boys', 100);
    $wfa = $whoReference->getParameters('wfa', 'boys', 100);
    $bfa = $whoReference->getParameters('bfa', 'boys', 100);

    return response()->json([
        'hfa_low' => $whoCalculation->calculateZScore(100, $hfa, true),
        'hfa_high' => $whoCalculation->calculateZScore(190, $hfa, true),

        'wfa_low' => $whoCalculation->calculateZScore(10, $wfa, true),
        'wfa_high' => $whoCalculation->calculateZScore(100, $wfa, true),

        'bfa_low' => $whoCalculation->calculateZScore(
            10 / (1.4 * 1.4),
            $bfa,
            true
        ),
        'bfa_high' => $whoCalculation->calculateZScore(
            100 / (1.4 * 1.4),
            $bfa,
            true
        ),
    ]);
});


Route::get('/test-who-age-boundaries', function () {

    $calculateAge = function ($dob, $measurementDate) {
        $dob = CarbonImmutable::parse($dob);
        $measurementDate = CarbonImmutable::parse($measurementDate);

        $months = 0;

        while (
            $dob->addMonthsNoOverflow($months + 1)
            ->lte($measurementDate)
        ) {
            $months++;
        }

        return [
            'age_days' => (int) $dob->diffInDays($measurementDate),
            'completed_months' => $months,
        ];
    };

    return response()->json([
        'before_60_months' => $calculateAge(
            '2021-11-23',
            '2026-11-22'
        ),

        'exactly_60_months' => $calculateAge(
            '2021-11-23',
            '2026-11-23'
        ),

        'exactly_61_months' => $calculateAge(
            '2021-11-23',
            '2026-12-23'
        ),

        'exactly_228_months' => $calculateAge(
            '2021-11-23',
            '2040-11-23'
        ),

        'above_228_months' => $calculateAge(
            '2021-11-23',
            '2040-12-23'
        ),
    ]);
});
Route::get('/test-who-assessment-age', function (
    WhoGrowthAssessmentService $whoAssessment
) {
    $tests = [
        '59_months' => ['2021-12-23', '2026-11-23'],
        '60_months' => ['2021-11-23', '2026-11-23'],
        '61_months' => ['2021-11-23', '2026-12-23'],
        '228_months' => ['2007-11-23', '2026-11-23'],
        '229_months' => ['2007-10-23', '2026-11-23'],
    ];

    $results = [];

    foreach ($tests as $name => [$dob, $measurementDate]) {
        $age = $whoAssessment->calculateAge($dob, $measurementDate);

        $results[$name] = [
            ...$age,
            'standard' => $whoAssessment->getReferenceStandard(
                $age['completed_months']
            ),
        ];
    }

    return response()->json($results);
});
Route::get('/test-who-wfa', function (
    WhoGrowthAssessmentService $whoAssessment
) {
    return response()->json([
        'who2006_boys' => $whoAssessment->calculateWeightForAge(
            'Male',
            365,
            12,
            9,
            'who2006'
        ),

        'who2006_girls' => $whoAssessment->calculateWeightForAge(
            'Female',
            365,
            12,
            9,
            'who2006'
        ),

        'who2007_boys' => $whoAssessment->calculateWeightForAge(
            'Male',
            3044,
            100,
            35,
            'who2007'
        ),

        'who2007_girls' => $whoAssessment->calculateWeightForAge(
            'Female',
            3044,
            100,
            35,
            'who2007'
        ),
    ]);
});



Route::get('/test-who-bfa', function (WhoGrowthAssessmentService $whoAssessment) {
    return response()->json([
        'who2006_boys' => $whoAssessment->calculateBmiForAge(
            'Male',
            100,
            3,
            16.5,
            'who2006'
        ),

        'who2006_girls' => $whoAssessment->calculateBmiForAge(
            'Female',
            100,
            3,
            16,
            'who2006'
        ),

        'who2007_boys' => $whoAssessment->calculateBmiForAge(
            'Male',
            3044,
            100,
            17.8571,
            'who2007'
        ),

        'who2007_girls' => $whoAssessment->calculateBmiForAge(
            'Female',
            3044,
            100,
            17.8571,
            'who2007'
        ),
    ]);
});

Route::get('/test-who-wfl-wfh', function (WhoGrowthAssessmentService $whoAssessment) {
    return response()->json([
        'wfl_boys' => $whoAssessment->calculateWeightForLengthHeight(
            'Male',
            75,
            9,
            'wfl'
        ),

        'wfl_girls' => $whoAssessment->calculateWeightForLengthHeight(
            'Female',
            75,
            9,
            'wfl'
        ),

        'wfh_boys' => $whoAssessment->calculateWeightForLengthHeight(
            'Male',
            95,
            14,
            'wfh'
        ),

        'wfh_girls' => $whoAssessment->calculateWeightForLengthHeight(
            'Female',
            95,
            14,
            'wfh'
        ),
    ]);
});

Route::get('/test-who-assessment', function (WhoGrowthAssessmentService $whoAssessment) {
    return response()->json([
        // Child under 2 years
        'under_2_years' => $whoAssessment->calculateAssessment(
            'Male',
            '2025-11-23',
            '2026-11-23',
            75,
            9
        ),

        // Child over 2 years
        'over_2_years' => $whoAssessment->calculateAssessment(
            'Female',
            '2023-11-23',
            '2026-11-23',
            95,
            14
        ),

        // Child in WHO 2007 range
        'school_age' => $whoAssessment->calculateAssessment(
            'Male',
            '2018-07-23',
            '2026-11-23',
            140,
            35
        ),

        // Older child in WHO 2007 range
        'adolescent' => $whoAssessment->calculateAssessment(
            'Female',
            '2010-11-23',
            '2026-11-23',
            155,
            48
        ),
    ]);
});
Route::get('/test-who-chart', function (WhoGrowthReferenceService $service) {
    $rows = $service->getChartReferenceTable(
        'hfa',
        'boys',
        '2006'
    );

    return response()->json([
        'total_rows' => count($rows),
        'first_row' => $rows[0] ?? null,
        'last_row' => end($rows) ?: null,
    ]);
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/storage/logos/{filename}', function ($filename) {

        $path = storage_path('app/public/logos/' . $filename);

        if (!File::exists($path)) {
            abort(404);
        }

        return Response::file($path);
    })->where('filename', '[A-Za-z0-9._-]+');

    Route::get('/force-logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/login');
    });
    // Route::get('/user', [UserController::class, 'show'])->name('users.show');
    // Route::patch('/user', [UserController::class, 'update'])->name('users.update');
    Route::resource('dashboard', DashboardController::class);
    Route::resource('users', UserController::class);
    Route::resource('subscriptions', SubscriptionController::class);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/mark-all-read', function () {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->unreadNotifications()->update(['read_at' => now()]);
        return redirect()->back()->with('success', 'All notifications marked as read.');
    })->name('notifications.mark-all-read');
    Route::get('/notifications/{id}', [NotificationController::class, 'show'])->name('notifications.show');
    Route::post('/notifications/clear', [NotificationController::class, 'clear'])->name('notifications.clear');


    Route::middleware(HasRoleMiddleware::class . ':admin')->group(function () {
        Route::resource('settings', SettingsController::class);

        Route::resource('subscriptionpackages', SubscriptionPackageController::class);
        Route::post('/admin/subscriptions/{id}/mark-paid', [SubscriptionController::class, 'markPaid'])
            ->name('admin.subscriptions.markPaid');
        Route::get('servingPresets/edit', [ServingPresetController::class, 'edit'])
            ->name('servingPresets.edit');
        Route::resource('servingPresets', ServingPresetController::class)->except(['edit']);

        Route::resource('exchangeListItems', ExchangeListItemController::class);
        Route::resource('foods', FoodController::class);
        Route::get('/subscriptions', [SubscriptionController::class, 'index'])->name('subscriptions.index');
    });


    // Routes for users
    Route::middleware('hasRole:user')->group(function () {
        // Activate subscription
        Route::post('/subscriptions/{id}/activate', [SubscriptionController::class, 'activate'])
            ->name('subscriptions.activate');

        // Only users with valid subscription can access patients
        Route::middleware('hasValidSubscription')->group(function () {
            Route::post('/test-whatsapp/{patientId}', [PatientFormController::class, 'testWhatsApp'])->name('testWhatsApp');
            Route::resource('patients', PatientController::class);
            Route::resource('theraputicDiets', TheraputicDietController::class);
            Route::resource('visits', VisitController::class);
            Route::post('/visits/update-target-calories/{visit_id}', [VisitController::class, 'updateTargetCalories'])->name('visits.updateTargetCalories');
            // Custom diet plan routes
            Route::prefix('dietPlans')->group(function () {
                Route::get('create/{visitId}', [DietPlanController::class, 'create'])->name('dietPlans.create');
                Route::post('step1', [DietPlanController::class, 'storeToStep1'])->name('dietPlans.storeToStep1');
                Route::post('step2', [DietPlanController::class, 'storeTheraputicDiet'])->name('dietPlans.storeTherapeuticDiet');
                Route::get('step2/{dietPlan}', [DietPlanController::class, 'step2'])->name('dietPlans.step2');
                Route::post('add-food/{dietPlan}', [DietPlanController::class, 'addFood'])->name('dietPlans.addFood');
                Route::get('remove-food/{dietPlan}/{detail}', [DietPlanController::class, 'removeFood'])->name('dietPlans.removeFood');
                Route::post('complete/{visitId}', [DietPlanController::class, 'complete'])->name('dietPlans.complete');
                Route::post('save-day-selection/{dietPlan}', [DietPlanController::class, 'saveDaySelection'])->name('dietPlans.saveDaySelection');
                Route::put('update-quantity/{dietPlan}/{detail}', [DietPlanController::class, 'updateQuantity'])->name('dietPlans.updateQuantity');
                Route::put('update-preset/{dietPlan}', [DietPlanController::class, 'updatePreset'])->name('dietPlans.updatePreset');
                Route::get('preview/{dietPlanId}/', [DietPlanController::class, 'preview'])->name('dietPlans.preview');
                Route::get('print/{dietPlan}', [DietPlanController::class, 'print'])->name('dietPlans.print');
                Route::post('copy-meal/{dietPlan}', [DietPlanController::class, 'copyMeal'])->name('dietPlans.copyMeal');
                Route::post('save-session', [DietPlanController::class, 'saveSession'])->name('dietPlans.saveSession');
                Route::post('clear-meal-items{dietPlanId}', [DietPlanController::class, 'clearMealItems'])->name('dietPlans.clearMealItems');
                Route::get('edit/{dietPlan}', [DietPlanController::class, 'edit'])->name('dietPlans.edit');
                Route::put('update/{dietPlan}', [DietPlanController::class, 'update'])->name('dietPlans.update');
                Route::delete('destroy/{dietPlan}', [DietPlanController::class, 'destroy'])->name('dietPlans.destroy');
                Route::post('save-as-template/{dietPlan}', [DietPlanController::class, 'saveAsTemplate'])->name('dietPlans.saveAsTemplate');
                Route::get('templates/{visit}', [DietPlanController::class, 'templates'])->name('dietPlans.templates');
                Route::get('template-preview/{visit}/{template}', [DietPlanController::class, 'templatePreview'])->name('dietPlans.templatePreview');
                Route::post('apply-template/{visit}/{template}', [DietPlanController::class, 'applyTemplate'])->name('dietPlans.applyTemplate');
                Route::post('/visits/{visitId}/diet-plans/generate-ai-entries', [DietPlanController::class, 'generateAiEntries'])->name('dietPlans.generateAiEntries');
                Route::post('/visits/{visitId}/diet-plans/generate-ai', [DietPlanController::class, 'generateWithAi'])->name('dietPlans.generateAi');
            });
            Route::get('/forms/send', [PatientFormController::class, 'index'])->name('forms.index');
            Route::post('/forms/send', [PatientFormController::class, 'sendForm'])->name('forms.send');
            Route::get('/forms/sent', [PatientFormController::class, 'sentForms'])->name('forms.sent');
            Route::post('/forms/{id}/resend', [PatientFormController::class, 'resendForm'])->name('forms.resend');
        });
    });
});

require __DIR__ . '/auth.php';
