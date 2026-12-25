<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class VisitRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'height_cm' => 'required|numeric|min:0',
            'weight_kg' => 'required|numeric|min:0',
            'target_weight' => 'nullable|numeric|min:0',
            'waist_circum' => 'nullable|numeric|min:0',
            'hip_circum' => 'nullable|numeric|min:0',
            'mid_upper_circm' => 'nullable|numeric|min:0',
            'skinfold_thick' => 'nullable|numeric|min:0',
            'fat_mass' => 'nullable|numeric|min:0',
            'muscle_mass' => 'nullable|numeric|min:0',
            'attachments.*' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
             'attachments' => 'nullable|array|max:5', // Max 5 files
            'pregnant_period_id' => 'nullable|exists:pregnant_periods,id',
            'lactating_period_id' => 'nullable|exists:lactating_periods,id',
            'activity_level_id' => 'nullable|exists:activity_levels,id',
            'ascitis_level_id' => 'nullable|exists:ascitis_levels,id',
            'edema_level_id' => 'nullable|exists:edema_levels,id',
            'creatinine' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:255',
            'bmi' => 'required|numeric|min:1',
            'dry_weight' => 'nullable|numeric|min:0',
            'usual_weight' => 'nullable|numeric|min:0',
            'adjusted_weight' => 'nullable|numeric|min:0',
            'ideal_weight' => 'nullable|numeric|min:0',
            'ckd_level_id' => 'nullable|exists:ckd_levels,id',
            'dialysis_patient' => 'nullable|boolean',
            'infection' => 'nullable|boolean',
            'drain_wound' => 'nullable|boolean',
            'fluid_needs' => 'nullable|numeric|min:0',
            'eGFR' => 'nullable|numeric|min:0',
            'obesity_status_id' => 'nullable|exists:obesity_statuses,id',
            'is_completed' => 'nullable|boolean',
        ];

        // Require patient_id only on create
        if ($this->isMethod('POST')) {
            $rules['patient_id'] = [
                'required',
                Rule::exists('patients', 'id')->where('user_id', Auth::id()),
            ];
        }

        return $rules;
    }

    // protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    // {
    //     dump($validator->errors()->toArray()); // dump errors before redirect
    // }
}
