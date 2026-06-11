<?php

namespace App\Http\Requests;

use App\Enums\AppointmentType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAppointmentRequest extends FormRequest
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
            'doctor_id' => ['required', 'integer', 'exists:users,id'],
            'clinic_id' => ['nullable', 'integer', 'exists:clinics,id'],
            'requested_date' => ['required', 'date', 'after_or_equal:today'],
            'requested_time' => ['required', 'date_format:H:i'],
            'reason' => ['required_without:reason_for_visit', 'string', 'max:1000'],
            'reason_for_visit' => ['required_without:reason', 'string', 'max:1000'],
            'appointment_type' => ['required', Rule::enum(AppointmentType::class)],
            'patient_notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
