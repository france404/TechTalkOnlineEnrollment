<?php

namespace App\Http\Controllers;

use App\Models\EnrollmentRequirement;
use App\Models\Payment;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    /**
     * Securely download an enrollment requirement document.
     */
    public function requirement(EnrollmentRequirement $requirement): StreamedResponse|Response
    {
        $this->authorize('view', $requirement);

        $requirement->loadMissing('uploadedFile');

        return $this->streamStoredFile($requirement->uploadedFile?->disk ?? 'local', $requirement->file_path, $requirement->original_filename);
    }

    /**
     * Securely download a payment proof document.
     */
    public function paymentProof(Payment $payment): StreamedResponse|Response
    {
        $this->authorize('view', $payment);

        $payment->loadMissing('uploadedFile');

        if ($payment->proof_path === null) {
            abort(404, 'No proof of payment was uploaded for this record.');
        }

        return $this->streamStoredFile($payment->uploadedFile?->disk ?? 'local', $payment->proof_path, $payment->proof_original_name ?? 'payment-proof');
    }

    /**
     * Inline preview of a requirement image (used for admin/applicant previews).
     */
    public function requirementPreview(EnrollmentRequirement $requirement): StreamedResponse|Response
    {
        $this->authorize('view', $requirement);

        $requirement->loadMissing('uploadedFile');

        return $this->streamStoredFile($requirement->uploadedFile?->disk ?? 'local', $requirement->file_path, $requirement->original_filename, true);
    }

    /**
     * Inline preview of a payment proof file.
     */
    public function paymentProofPreview(Payment $payment): StreamedResponse|Response
    {
        $this->authorize('view', $payment);

        $payment->loadMissing('uploadedFile');

        if ($payment->proof_path === null) {
            abort(404, 'No proof of payment was uploaded for this record.');
        }

        return $this->streamStoredFile($payment->uploadedFile?->disk ?? 'local', $payment->proof_path, $payment->proof_original_name ?? 'payment-proof', true);
    }

    /**
     * Stream a stored file with explicit content headers.
     */
    private function streamStoredFile(?string $disk, ?string $path, ?string $filename, bool $inline = false): StreamedResponse|Response
    {
        if ($path === null || $filename === null) {
            abort(404, 'The requested file could not be found.');
        }

        $diskName = $disk ?: 'local';

        if (! Storage::disk($diskName)->exists($path)) {
            abort(404, 'The requested file could not be found.');
        }

        $mimeType = Storage::disk($diskName)->mimeType($path) ?: 'application/octet-stream';

        return Storage::disk($diskName)->response($path, $filename, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => ($inline ? 'inline' : 'attachment').'; filename="'.str_replace('"', '', $filename).'"',
        ]);
    }
}
