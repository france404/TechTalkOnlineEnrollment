<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class SettingsUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'section' => ['nullable', 'string', 'in:home,about,how-to-enroll,contact,techtalk-branch'],
            'site_tagline' => ['nullable', 'string', 'max:255'],
            'promo_headline' => ['nullable', 'string', 'max:255'],
            'promo_subheadline' => ['nullable', 'string', 'max:255'],
            'promo_training_days' => ['nullable', 'string', 'max:255'],
            'promo_early_bird_label' => ['nullable', 'string', 'max:100'],
            'promo_regular_label' => ['nullable', 'string', 'max:100'],
            'hero_title_line_1' => ['nullable', 'string', 'max:100'],
            'hero_title_line_2' => ['nullable', 'string', 'max:100'],
            'hero_title_line_3' => ['nullable', 'string', 'max:100'],
            'hero_subtitle' => ['nullable', 'string', 'max:255'],
            'hero_description' => ['nullable', 'string', 'max:1000'],
            'about_text' => ['nullable', 'string', 'max:5000'],
            'slots_note' => ['nullable', 'string', 'max:255'],
            'instructor_label' => ['nullable', 'string', 'max:100'],
            'instructor_name' => ['nullable', 'string', 'max:120'],
            'instructor_bio' => ['nullable', 'string', 'max:2000'],
            'instructor_section_label' => ['nullable', 'string', 'max:100'],
            'instructor_headline' => ['nullable', 'string', 'max:120'],
            'instructor_headline_accent' => ['nullable', 'string', 'max:120'],
            'instructor_description' => ['nullable', 'string', 'max:2000'],
            'instructor_points' => ['nullable', 'string', 'max:2000'],
            'instructor_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_instructor_photo' => ['sometimes', 'boolean'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'contact_address' => ['nullable', 'string', 'max:500'],
            'contact_hours' => ['nullable', 'string', 'max:255'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'payment_instructions' => ['nullable', 'string', 'max:5000'],
            'payment_methods' => ['nullable', 'array', 'max:20'],
            'payment_methods.*.name' => ['nullable', 'string', 'max:60'],
            'payment_methods.*.details' => ['nullable', 'string', 'max:255'],
            'show_login_panel' => ['boolean'],
            'sponsors_present' => ['sometimes', 'boolean'],
            'sponsors' => ['nullable', 'array', 'max:24'],
            'sponsors.*.id' => ['nullable', 'integer', 'exists:sponsors,id'],
            'sponsors.*.name' => ['nullable', 'string', 'max:80'],
            'sponsors.*.logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'branches' => ['nullable', 'array', 'max:20'],
            'branches.*.code' => ['nullable', 'string', 'max:10'],
            'branches.*.name' => ['nullable', 'string', 'max:150'],
            'branches.*.bio' => ['nullable', 'string', 'max:255'],
            'branches.*.location' => ['nullable', 'string', 'max:500'],
            'branches.*.mapsQuery' => ['nullable', 'string', 'max:255'],
            'branches.*.landmark' => ['nullable', 'string', 'max:255'],
            'branches.*.lat' => ['nullable', 'numeric', 'between:-90,90'],
            'branches.*.lng' => ['nullable', 'numeric', 'between:-180,180'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'sponsors.max' => 'You can add up to 24 sponsors.',
            'sponsors.*.name.max' => 'The sponsor name must not be longer than 80 characters.',
            'sponsors.*.logo.image' => 'The sponsor logo must be a JPG, PNG, or WEBP image.',
            'sponsors.*.logo.mimes' => 'The sponsor logo must be a JPG, PNG, or WEBP image.',
            'sponsors.*.logo.max' => 'The sponsor logo must not be larger than 2 MB.',
            'instructor_photo.image' => 'The instructor photo must be a JPG, PNG, or WEBP image.',
            'instructor_photo.mimes' => 'The instructor photo must be a JPG, PNG, or WEBP image.',
            'instructor_photo.max' => 'The instructor photo must not be larger than 2 MB.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if (! $this->boolean('sponsors_present')) {
                return;
            }

            $sponsors = $this->input('sponsors', []);

            if (! is_array($sponsors)) {
                return;
            }

            foreach ($sponsors as $index => $row) {
                if (! is_array($row)) {
                    continue;
                }

                $name = trim((string) ($row['name'] ?? ''));
                $hasId = isset($row['id']) && $row['id'] !== '' && $row['id'] !== null;
                $hasLogo = $this->hasFile('sponsors.'.$index.'.logo');

                if (! $hasId && $name === '' && ! $hasLogo) {
                    continue;
                }

                if ($name === '') {
                    $validator->errors()->add('sponsors.'.$index.'.name', 'Enter a name for this sponsor.');
                }

                if (! $hasId && ! $hasLogo) {
                    $validator->errors()->add('sponsors.'.$index.'.logo', 'Choose a logo image for this sponsor.');
                }
            }
        });
    }
}
