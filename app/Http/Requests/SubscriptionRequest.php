<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SubscriptionRequest extends FormRequest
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
        return [
            'subscription_package_id' => 'required|exists:subscription_packages,id',
            'duration_months' => 'required|integer|min:1',
            'price' => 'required|numeric|min:1',
            'user_id' => 'required|exists:users,id',
            'payment_details' => 'required|string|max:255',
        ];
    }
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        dd($validator->errors()->toArray()); // dump errors before redirect
    }

}
