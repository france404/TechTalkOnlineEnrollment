<?php

namespace App\Http\Requests;

use App\Models\Testimonial;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreTestimonialRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();

        if ($user === null || ! Testimonial::userCanSubmit($user)) {
            return false;
        }

        $existing = Testimonial::query()->where('user_id', $user->id)->first();

        if ($existing !== null) {
            return $user->can('update', $existing);
        }

        return $user->can('create', Testimonial::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'between:'.Testimonial::MIN_RATING.','.Testimonial::MAX_RATING],
            'quote' => ['required', 'string', 'min:10', 'max:400'],
            'role_title' => ['nullable', 'string', 'max:80'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'rating.required' => 'Please rate the training from 1 to 5.',
            'rating.integer' => 'Choose a rating from 1 (lowest) to 5 (highest).',
            'rating.between' => 'Choose a rating from 1 (lowest) to 5 (highest).',
            'quote.required' => 'Please write a short testimonial about the training.',
            'quote.min' => 'Your testimonial must be at least 10 characters.',
            'quote.max' => 'Your testimonial must not be longer than 400 characters.',
            'role_title.max' => 'Your role or title must not be longer than 80 characters.',
        ];
    }

    /**
     * Trim free-text fields before validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'quote' => trim((string) $this->input('quote')),
            'role_title' => trim((string) $this->input('role_title')),
        ]);
    }
}
