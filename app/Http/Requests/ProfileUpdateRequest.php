<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'mobile'          => ['nullable', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'tel'             => ['nullable', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'prof_tittle'     => ['nullable', 'string', 'max:255'],
            'clinic_name'     => ['nullable', 'string', 'max:255'],
            'clinic_address'  => ['nullable', 'string', 'max:255'],
            'clinic_contact'  => ['nullable', 'string', 'max:255'],
            'whatsapp'        => ['nullable', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'clinic_slogan'   => ['nullable', 'string', 'max:255'],
         'clinic_logo_path' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif', 'max:2048'],
            'page_bkg_clr'    => ['nullable', 'string', 'max:255'],
            'text_clr'        => ['nullable', 'string', 'max:255'],
            'card_bkg_clr'    => ['nullable', 'string', 'max:255'],
            'hdr_bkg_clr'     => ['nullable', 'string', 'max:255'],
            'hdr_text_clr'    => ['nullable', 'string', 'max:255'],
            'footer_bkg_clr'  => ['nullable', 'string', 'max:255'],
            'footer_text_clr' => ['nullable', 'string', 'max:255'],
        ];
    }
    protected function prepareForValidation()
{
    // dd($this->all());
}

}
