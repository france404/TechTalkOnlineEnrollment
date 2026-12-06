<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DownloadSelectedCertificatesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $certificateBatch = $this->route('certificateBatch');

        return [
            'certificate_ids' => ['required', 'array', 'min:1'],
            'certificate_ids.*' => [
                'integer',
                Rule::exists('certificates', 'id')->where(
                    fn ($query) => $query->where('certificate_batch_id', $certificateBatch->id)
                ),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'certificate_ids.required' => 'Select at least one certificate to download.',
            'certificate_ids.min' => 'Select at least one certificate to download.',
            'certificate_ids.*.exists' => 'One or more selected certificates are invalid for this batch.',
        ];
    }
}
