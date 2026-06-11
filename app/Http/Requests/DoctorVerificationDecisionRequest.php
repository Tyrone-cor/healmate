<?php

namespace App\Http\Requests;

use App\Enums\DoctorVerificationStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DoctorVerificationDecisionRequest extends FormRequest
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
            'status' => ['required', Rule::in([
                DoctorVerificationStatus::Verified->value,
                DoctorVerificationStatus::Rejected->value,
            ])],
            'remarks' => ['nullable', 'required_if:status,'.DoctorVerificationStatus::Rejected->value, 'string', 'max:2000'],
        ];
    }
}
