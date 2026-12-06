<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CertificateController extends Controller
{
    public function index(Request $request): View
    {
        $certificates = Certificate::query()
            ->where('user_id', $request->user()->id)
            ->where('status', Certificate::STATUS_RELEASED)
            ->with([
                'enrollment.program',
                'certificateBatch.trainingBatch',
            ])
            ->latest('released_at')
            ->get();

        return view('applicant.certificates', [
            'certificates' => $certificates,
        ]);
    }

    public function show(Request $request, Certificate $certificate): StreamedResponse|Response
    {
        $this->authorizeOwner($request, $certificate);

        return $this->stream($certificate, inline: true);
    }

    public function download(Request $request, Certificate $certificate): StreamedResponse|Response
    {
        $this->authorizeOwner($request, $certificate);

        return $this->stream($certificate, inline: false);
    }

    private function authorizeOwner(Request $request, Certificate $certificate): void
    {
        if ((int) $certificate->user_id !== (int) $request->user()->id || ! $certificate->isReleased()) {
            abort(404);
        }
    }

    private function stream(Certificate $certificate, bool $inline): StreamedResponse|Response
    {
        if (! $certificate->file_path || ! Storage::disk('local')->exists($certificate->file_path)) {
            abort(404, 'Certificate file not found.');
        }

        $disposition = $inline ? 'inline' : 'attachment';

        return Storage::disk('local')->response($certificate->file_path, $certificate->downloadFilename(), [
            'Content-Type' => 'image/png',
            'Content-Disposition' => $disposition.'; filename="'.$certificate->downloadFilename().'"',
        ]);
    }
}
