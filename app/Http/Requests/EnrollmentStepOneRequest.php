<?php

namespace App\Http\Requests;

use App\Models\ApplicantProfile;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EnrollmentStepOneRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && ($user->isApplicant() || $user->isAdmin());
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $maxAge = now()->subYears(15)->year;

        return [
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'suffix' => ['nullable', 'string', 'max:20'],
            'date_of_birth' => ['required', 'date', 'before:today', "before_or_equal:{$maxAge}-12-31"],
            'gender' => ['required', 'in:male,female,other,prefer_not_to_say'],
            'civil_status' => ['required', 'in:single,married,annulled,separated,widowed'],
            'complete_address' => ['required', 'string', 'max:500'],
            'region' => ['required', 'string', Rule::in(array_keys(ApplicantProfile::REGIONS))],
            'contact_number' => ['required', 'string', 'max:30', 'regex:/^(\+?\d[\d\s\-()]{6,}\d)$/'],
            'email' => ['required', 'email'],
            'emergency_contact_person' => ['required', 'string', 'max:150'],
            'emergency_contact_number' => ['required', 'string', 'max:30', 'regex:/^(\+?\d[\d\s\-()]{6,}\d)$/'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'date_of_birth.before_or_equal' => 'Applicants must be at least 15 years old.',
            'contact_number.regex' => 'Please enter a valid contact number.',
            'emergency_contact_number.regex' => 'Please enter a valid emergency contact number.',
        ];
    }
}
