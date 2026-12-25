<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Race;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */


    public function index(Request $request)
    {
        
        $search = $request->input('search');

        // Only patients for the authenticated user
        $patients = Auth::user()->patients()
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->get();

        // Selected patient (via ?patient_id=...)
        $selectedPatient = null;
        if ($request->has('patient_id')) {
            $selectedPatient = Auth::user()->patients()
                ->with('race')
                ->find($request->input('patient_id'));
        }

        return view('patients.index', compact('patients', 'selectedPatient'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $races = Race::all();
        return view('patients.create', compact('races'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
  
        $validatedData = $request->validate([
            'user_id' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'race_id' => 'required|exists:races,id',
            'mobile' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'sex' => 'required|in:Male,Female',
            'diabetic' => 'boolean',
            'blood_pressure' => 'boolean',
            'hyper_thyroid' => 'boolean',
            'hypo_thyroid' => 'boolean',
            'heart_faliure' => 'boolean',
            'liver_ds' => 'boolean',
            'git_disorders' => 'boolean',
            'pre_sergery' => 'boolean',
            'notes' => 'nullable|string',
            'hepatic_patient' => 'boolean',
            'cardiac_patient' => 'boolean',
            'dialysis_patient' => 'boolean',
            'infection' => 'boolean',
            'drain_wound' => 'boolean',
            'condition' => 'required|in:normal,ckd,akd',

        ]);
        // Map condition to CKD/AKD flags
        $validatedData['ckd'] = null;
        $validatedData['akd'] = null;

        if ($validatedData['condition'] === 'ckd') {
            $validatedData['ckd'] = 1;
        } elseif ($validatedData['condition'] === 'akd') {
            $validatedData['akd'] = 1;
        }

        unset($validatedData['condition']); // not a DB column
        $patient = Patient::create($validatedData);
        return redirect()->route('patients.index')->with('success', 'Patient created successfully.');
    }

    /**
     * Display the specified resource.
     */


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Patient $patient)
    {
        $races = Race::all();
        return view('patients.edit', compact('patient', 'races'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Patient $patient)
    {

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'race_id' => 'required|exists:races,id',
            'mobile' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'sex' => 'required|in:Male,Female',
            'diabetic' => 'boolean',
            'blood_pressure' => 'boolean',
            'hyper_thyroid' => 'boolean',
            'hypo_thyroid' => 'boolean',
            'heart_faliure' => 'boolean',
            'liver_ds' => 'boolean',
            'git_disorders' => 'boolean',
            'pre_sergery' => 'boolean',
            'notes' => 'nullable|string',
            'hepatic_patient' => 'boolean',
            'cardiac_patient' => 'boolean',
            'dialysis_patient' => 'boolean',
            'infection' => 'boolean',
            'drain_wound' => 'boolean',
            'condition' => 'required|in:normal,ckd,akd',
        ]);
        // Map condition to CKD/AKD flags
        $validated['ckd'] = null;
        $validated['akd'] = null;

        if ($validated['condition'] === 'ckd') {
            $validated['ckd'] = 1;
        } elseif ($validated['condition'] === 'akd') {
            $validated['akd'] = 1;
        }

        unset($validated['condition']); // not a DB column
        $patient->update($validated);

        return redirect()->route('patients.index', ['patient_id' => $patient->id])
            ->with('success', 'Patient updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Patient $patient)
    {
        $patient->delete();
        return redirect()->route('patients.index')
            ->with('success', 'Patient deleted successfully!');
    }
}
