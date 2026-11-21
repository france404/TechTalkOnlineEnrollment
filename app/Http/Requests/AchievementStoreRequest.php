<?php

namespace App\Http\Requests;

use App\Models\Achievement;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Validator;

class AchievementStoreRequest extends FormRequest
{
    public const MAX_IMAGES = 10;

    public const DEFAULT_ALT_TEXT = 'TechTalk achievement';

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
            'title' => ['nullable', 'string', 'max:200'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'image.required' => 'Please choose a slide image to upload.',
            'image.max' => 'The image must not be larger than 5 MB.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if (Achievement::query()->count() >= self::MAX_IMAGES) {
                $validator->errors()->add(
                    'image',
                    'The achievements carousel is limited to '.self::MAX_IMAGES.' images. Remove a slide first.'
                );

                return;
            }

            $file = $this->file('image');

            if (! $file instanceof UploadedFile || ! $file->isValid()) {
                return;
            }

            $this->backfillMissingContentHashes();

            $hash = Achievement::hashUploadedFile($file->getRealPath());

            if (Achievement::query()->where('content_hash', $hash)->exists()) {
                $validator->errors()->add(
                    'image',
                    'This picture is already in the carousel. Please upload a different image.'
                );
            }
        });
    }

    /**
     * Attributes for create, excluding the image upload.
     *
     * @return array<string, mixed>
     */
    public function achievementAttributes(): array
    {
        $title = trim((string) $this->string('title')->value());

        return [
            'title' => $title !== '' ? $title : self::DEFAULT_ALT_TEXT,
            'caption' => null,
            'is_active' => true,
        ];
    }

    /**
     * SHA-256 of the validated upload, used when persisting the slide.
     */
    public function contentHash(): string
    {
        /** @var UploadedFile $file */
        $file = $this->file('image');

        return Achievement::hashUploadedFile($file->getRealPath());
    }

    /**
     * Ensure existing slides have hashes so duplicate checks cover seeded/legacy files.
     */
    private function backfillMissingContentHashes(): void
    {
        Achievement::query()
            ->whereNull('content_hash')
            ->orderBy('id')
            ->each(fn (Achievement $achievement) => $achievement->refreshContentHash());
    }
}
