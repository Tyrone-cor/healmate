<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDoctorProfileRequest extends FormRequest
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
            'professional_title' => ['nullable', 'string', 'max:50'],
            'specialty' => ['required', 'string', 'max:255'],
            'prc_license_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('doctor_profiles', 'prc_license_number')->ignore($this->user()?->doctorProfile?->id),
            ],
            'years_of_experience' => ['nullable', 'integer', 'min:0', 'max:80'],
            'biography' => ['nullable', 'string', 'max:5000'],
            'consultation_fee' => ['nullable', 'numeric', 'min:0', 'max:999999'],
            'contact_number' => ['nullable', 'string', 'max:100'],
            'verification_document_path' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
