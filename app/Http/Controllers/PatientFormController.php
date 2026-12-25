<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\FormSubmission;
use App\Models\Visit;
use App\Models\ActivityLevel;
use App\Models\PregnantPeriod;
use App\Models\LactatingPeriod;
use App\Notifications\NewPatientSubmission;
use App\Notifications\VisitNeedsCompletion;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Services\WhatsAppService;

class PatientFormController extends Controller
{


    public function testWhatsApp($patientId, WhatsAppService $whatsapp)
    {
        $patient = Patient::findOrFail($patientId);
        // Convert Egyptian mobile number to international format
        $mobile = preg_replace('/\D/', '', $patient->mobile);

        if (str_starts_with($mobile, '0')) {
            $mobile = '20' . substr($mobile, 1);
        } elseif (!str_starts_with($mobile, '20')) {
            $mobile = '20' . $mobile;
        }

        $whatsapp->sendMessage(
            $mobile,
            'Hello! This is a notification from your nutrition clinic.'
        );

        return response()->json([
            'success' => true
        ]);
    }
    // Show form to send to patients
    public function index()
    {
        $user = Auth::user();

        // Get only this user's patients
        $patients = Patient::where('user_id', $user->id)
            ->orderBy('name')
            ->get();

        // Stats
        $stats = [
            'total_patients' => $patients->count(),
            'forms_sent' => FormSubmission::where('user_id', $user->id)->count(),
            'forms_filled' => FormSubmission::where('user_id', $user->id)
                ->where('status', 'filled')->count(),
            'pending' => FormSubmission::where('user_id', $user->id)
                ->where('status', 'pending')->count(),
        ];

        return view('forms.send', compact('patients', 'stats'));
    }

    // Send form to patient

    public function sendForm( Request $request, WhatsAppService $whatsapp )
    {
        $user = Auth::user();

        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'send_via' => 'required|in:email,sms,whatsapp,both',
        ]);

        // Verify patient belongs to the authenticated user
        $patient = Patient::where('id', $validated['patient_id'])
            ->where('user_id', $user->id)
            ->firstOrFail();

        $sendVia = $validated['send_via'];

        // Validate email when needed
        if (
            in_array($sendVia, ['email', 'both'], true)
            && empty($patient->email)
        ) {
            return back()
                ->withInput()
                ->with('error', "Cannot send the form because {$patient->name} does not have an email address.");
        }

        // Validate mobile when needed
        if (
            in_array($sendVia, ['whatsapp', 'both'], true)
            && empty($patient->mobile)
        ) {
            return back()
                ->withInput()
                ->with('error', "Cannot send the form because {$patient->name} does not have a mobile number.");
        }

        // Create the form submission
        $token = Str::random(64);

        $submission = FormSubmission::create([
            'user_id' => $user->id,
            'patient_id' => $patient->id,
            'unique_token' => $token,
            'form_type' => 'visit',
            'sent_at' => now(),
            'expires_at' => now()->addDays(7),
            'status' => 'pending',
        ]);

        $formLink = route('patient.form', ['token' => $token]);

        // Send by email
        if (in_array($sendVia, ['email', 'both'], true)) {
            Mail::send('emails.patient-form', [
                'patient' => $patient,
                'link' => $formLink,
                'user' => $user,
            ], function ($message) use ($patient) {
                $message->to($patient->email)
                    ->subject('Health Assessment Form');
            });
        }

 // Send by WhatsApp
if (in_array($sendVia, ['whatsapp', 'both'], true)) {

    $mobile = preg_replace('/\D/', '', $patient->mobile);

    // Convert phone number to international format
    if (str_starts_with($mobile, '00')) {
        // International dialing prefix: remove leading 00
        $mobile = substr($mobile, 2);
    } elseif (str_starts_with($mobile, '0')) {
        // Egyptian local number
        $mobile = '20' . substr($mobile, 1);
    } elseif (!str_starts_with($mobile, '20')) {
        // Already international (other country code)
        // Keep as entered
    }

    $whatsapp->sendMessage(
        $mobile,
        "Hello {$patient->name}, please complete your Health Assessment Form using this link:\n{$formLink}"
    );
}

        // SMS integration can be added separately
        if ($sendVia === 'sms') {
            // Integrate your SMS provider here.
        }

        return redirect()
            ->route('forms.sent')
            ->with('success', "Form sent to {$patient->name} successfully!");
    }


    // Show sent forms
    public function sentForms()
    {
        $submissions = FormSubmission::where('user_id', Auth::id())
            ->with('patient')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('forms.sent', compact('submissions'));
    }

    // Show form to patient (public)
    public function showForm($token)
    {
        $submission = FormSubmission::where('unique_token', $token)
            ->where('status', 'pending')
            ->where('expires_at', '>', now())
            ->firstOrFail();

        $patient = $submission->patient;

        // Get dropdown options
        $activityLevels = ActivityLevel::all();
        $pregnantPeriods = PregnantPeriod::all();
        $lactatingPeriods = LactatingPeriod::all();

        return view('patients.form', compact(
            'submission',
            'patient',
            'activityLevels',
            'pregnantPeriods',
            'lactatingPeriods'
        ));
    }

    // Submit form (public)
    public function submitForm(Request $request, $token)
    {
        $submission = FormSubmission::where('unique_token', $token)
            ->where('status', 'pending')
            ->firstOrFail();

        $validated = $request->validate([
            'height_cm' => 'required|integer|min:50|max:300',
            'weight_kg' => 'required|numeric|min:10|max:500',
            'target_weight' => 'nullable|numeric|min:10|max:500',
            'waist_circum' => 'nullable|integer|min:20|max:300',
            'hip_circum' => 'nullable|integer|min:20|max:300',
            'mid_upper_circm' => 'nullable|integer|min:10|max:100',
            'usual_weight' => 'nullable|numeric|min:10|max:500',
            'activity_level_id' => 'required|exists:activity_levels,id',
            'pregnant_period_id' => 'required|exists:pregnant_periods,id',
            'lactating_period_id' => 'required|exists:lactating_periods,id',
        ]);

        // Calculate BMI
        $heightM = $validated['height_cm'] / 100;
        $bmi = round($validated['weight_kg'] / ($heightM * $heightM), 2);

        // Create visit - NOT COMPLETED
        $visit = Visit::create([
            'patient_id' => $submission->patient_id,
            'height_cm' => $validated['height_cm'],
            'weight_kg' => $validated['weight_kg'],
            'target_weight' => $validated['target_weight'] ?? null,
            'waist_circum' => $validated['waist_circum'] ?? null,
            'hip_circum' => $validated['hip_circum'] ?? null,
            'mid_upper_circm' => $validated['mid_upper_circm'] ?? null,
            'usual_weight' => $validated['usual_weight'] ?? null,
            'bmi' => $bmi,
            'activity_level_id' => $validated['activity_level_id'],
            'pregnant_period_id' => $validated['pregnant_period_id'],
            'lactating_period_id' => $validated['lactating_period_id'],
            'ascitis_level_id' => 1, // Default - doctor will update
            'edema_level_id' => 1,   // Default - doctor will update
            'infection' => 0,
            'drain_wound' => 0,
            'dialysis_patient' => 0,
            'fluid_needs' => 0,
            'is_completed' => false // Patient submission - incomplete
        ]);

        // Update submission
        $submission->update([
            'filled_at' => now(),
            'status' => 'filled',
            'form_data' => $validated,
            'visit_id' => $visit->id
        ]);

        // Send notifications to doctor
        $doctor = $submission->user;
        $doctor->notify(new NewPatientSubmission($submission));
        $doctor->notify(new VisitNeedsCompletion($visit));

        return redirect()->route('home')
            ->with('success', 'Form submitted successfully!');
    }

    // Resend form
    public function resendForm($id)
    {
        $submission = FormSubmission::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($submission->status === 'filled') {
            return redirect()->back()->with('error', 'This form has already been filled.');
        }

        $formLink = route('patient.form', ['token' => $submission->unique_token]);
        $patient = $submission->patient;

        // Resend email
        Mail::send('emails.patient-form-reminder', [
            'patient' => $patient,
            'link' => $formLink,
            'user' => Auth::user()
        ], function ($message) use ($patient) {
            $message->to($patient->email)
                ->subject('Reminder: Please complete your health form');
        });

        $submission->update(['sent_at' => now()]);

        return redirect()->back()->with('success', 'Reminder sent successfully!');
    }
}
