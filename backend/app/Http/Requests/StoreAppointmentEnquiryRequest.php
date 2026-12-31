<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentEnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'patient_name' => ['required', 'string', 'min:2', 'max:120'],
            'mobile_number' => ['required', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'email' => ['nullable', 'email', 'max:160'],
            'doctor_id' => ['nullable', 'exists:doctors,id'],
            'speciality_id' => ['nullable', 'exists:specialities,id'],
            'preferred_date' => ['required', 'date', 'after_or_equal:today'],
            'preferred_time' => ['required', 'string', 'max:60'],
            'message' => ['nullable', 'string', 'max:1500'],
        ];
    }

    public function messages(): array
    {
        return [
            'mobile_number.regex' => 'Please enter a valid mobile number so our hospital desk can verify your enquiry.',
            'preferred_date.after_or_equal' => 'Preferred date cannot be in the past.',
        ];
    }
}
