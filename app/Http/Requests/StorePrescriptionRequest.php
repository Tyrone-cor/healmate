<?php

namespace App\Http\Requests;

use App\Enums\MealInstruction;
use App\Enums\MedicineRoute;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePrescriptionRequest extends FormRequest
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
            'appointment_id' => ['sometimes', 'integer', 'exists:appointments,id'],
            'diagnosis' => ['nullable', 'string', 'max:5000'],
            'general_instructions' => ['nullable', 'string', 'max:5000'],
            'follow_up_date' => ['nullable', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.medicine_name' => ['required', 'string', 'max:255'],
            'items.*.medicine_strength' => ['nullable', 'string', 'max:100'],
            'items.*.dosage_amount' => ['required', 'string', 'max:255'],
            'items.*.frequency_type' => ['required', 'string', 'max:100'],
            'items.*.times_per_day' => ['nullable', 'integer', 'min:1', 'max:12'],
            'items.*.specific_times' => ['required', 'array', 'min:1'],
            'items.*.specific_times.*' => ['required', 'date_format:H:i'],
            'items.*.start_date' => ['required', 'date'],
            'items.*.end_date' => ['required', 'date'],
            'items.*.duration_days' => ['nullable', 'integer', 'min:1', 'max:365'],
            'items.*.meal_instruction' => ['nullable', Rule::enum(MealInstruction::class)],
            'items.*.route' => ['nullable', Rule::enum(MedicineRoute::class)],
            'items.*.special_instructions' => ['nullable', 'string', 'max:5000'],
            'items.*.possible_side_effects_note' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
