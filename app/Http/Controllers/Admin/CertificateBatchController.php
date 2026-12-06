<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\DownloadSelectedCertificatesRequest;
use App\Http\Requests\SendSelectedCertificatesRequest;
use App\Http\Requests\StoreCertificateBatchRequest;
use App\Http\Requests\UpdateCertificateRecipientRequest;
use App\Models\Certificate;
use App\Models\CertificateBatch;
use App\Models\TrainingBatch;
use App\Services\CertificateBatchService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CertificateBatchController extends Controller
{
    public function __construct(private CertificateBatchService $certificateBatchService) {}

    public function index(): View
    {
        $batches = CertificateBatch::query()
            ->with(['trainingBatch.program', 'creator'])
            ->withCount([
                'certificates',
                'certificates as released_certificates_count' => fn ($query) => $query->where('status', Certificate::STATUS_RELEASED),
            ])
            ->latest()
            ->paginate(per_page());

        return view('admin.certificates.index', [
            'batches' => $batches,
        ]);
    }

    public function create(): View
    {
        $availableBatches = TrainingBatch::query()
            ->with('program')
            ->withCount('approvedEnrollments')
            ->whereDoesntHave('certificateBatch')
            ->whereHas('approvedEnrollments')
            ->orderByDesc('start_date')
            ->get();

        return view('admin.certificates.create', [
            'availableBatches' => $availableBatches,
        ]);
    }

    public function store(StoreCertificateBatchRequest $request): RedirectResponse
    {
        $trainingBatch = TrainingBatch::query()->findOrFail($request->validated('training_batch_id'));

        try {
            $certificateBatch = $this->certificateBatchService->createFromTrainingBatch(
                $trainingBatch,
                $request->user()
            );
            $this->certificateBatchService->generateAll($certificateBatch);
        } catch (RuntimeException $exception) {
            return back()->withInput()->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('admin.certificates.show', $certificateBatch)
            ->with('success', 'Certificate batch created and certificates generated.');
    }

    public function show(CertificateBatch $certificateBatch): View
    {
        $certificateBatch->load(['trainingBatch.program', 'creator']);
        $certificateBatch->loadCount([
            'certificates',
            'certificates as released_certificates_count' => fn ($query) => $query->where('status', Certificate::STATUS_RELEASED),
        ]);

        $certificates = $certificateBatch->certificates()
            ->with(['user', 'enrollment'])
            ->orderBy('id')
            ->paginate(per_page())
            ->withQueryString();

        return view('admin.certificates.show', [
            'certificateBatch' => $certificateBatch,
            'certificates' => $certificates,
        ]);
    }

    public function generate(CertificateBatch $certificateBatch): RedirectResponse
    {
        $count = $this->certificateBatchService->generateAll($certificateBatch);

        return back()->with('success', "Generated {$count} certificate image(s).");
    }

    public function updateRecipient(
        UpdateCertificateRecipientRequest $request,
        CertificateBatch $certificateBatch,
        Certificate $certificate
    ): RedirectResponse {
        $this->ensureCertificateBelongsToBatch($certificateBatch, $certificate);

        $this->certificateBatchService->updateRecipientName(
            $certificate,
            $request->validated('recipient_name')
        );

        return back()->with('success', 'Recipient name updated and certificate regenerated.');
    }

    public function sendOne(CertificateBatch $certificateBatch, Certificate $certificate): RedirectResponse
    {
        $this->ensureCertificateBelongsToBatch($certificateBatch, $certificate);

        $this->certificateBatchService->sendOne($certificate, request()->user());

        return back()->with('success', "Certificate sent to {$certificate->user?->email}.");
    }

    public function sendAll(
        SendSelectedCertificatesRequest $request,
        CertificateBatch $certificateBatch
    ): RedirectResponse {
        /** @var list<int> $certificateIds */
        $certificateIds = array_map('intval', $request->validated('certificate_ids'));

        $sent = $this->certificateBatchService->sendSelected(
            $certificateBatch,
            $request->user(),
            $certificateIds
        );

        return back()->with('success', $sent > 0
            ? "Sent {$sent} selected certificate(s) to students."
            : 'No certificates were sent.');
    }

    public function preview(CertificateBatch $certificateBatch, Certificate $certificate): StreamedResponse|Response
    {
        $this->ensureCertificateBelongsToBatch($certificateBatch, $certificate);

        return $this->streamCertificate($certificate, inline: true);
    }

    public function download(CertificateBatch $certificateBatch, Certificate $certificate): StreamedResponse|Response
    {
        $this->ensureCertificateBelongsToBatch($certificateBatch, $certificate);

        return $this->streamCertificate($certificate, inline: false);
    }

    public function downloadSelected(
        DownloadSelectedCertificatesRequest $request,
        CertificateBatch $certificateBatch
    ): BinaryFileResponse|RedirectResponse {
        /** @var list<int> $certificateIds */
        $certificateIds = array_map('intval', $request->validated('certificate_ids'));

        try {
            [$zipPath, $zipFilename] = $this->certificateBatchService->createDownloadZip(
                $certificateBatch,
                $certificateIds
            );
        } catch (RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return response()
            ->download($zipPath, $zipFilename, [
                'Content-Type' => 'application/zip',
            ])
            ->deleteFileAfterSend(true);
    }

    private function streamCertificate(Certificate $certificate, bool $inline): StreamedResponse|Response
    {
        $this->certificateBatchService->ensureGenerated($certificate);
        $certificate->refresh();

        if (! $certificate->file_path || ! Storage::disk('local')->exists($certificate->file_path)) {
            abort(404, 'Certificate file not found.');
        }

        $disposition = $inline ? 'inline' : 'attachment';

        return Storage::disk('local')->response($certificate->file_path, $certificate->downloadFilename(), [
            'Content-Type' => 'image/png',
            'Content-Disposition' => $disposition.'; filename="'.$certificate->downloadFilename().'"',
        ]);
    }

    private function ensureCertificateBelongsToBatch(CertificateBatch $batch, Certificate $certificate): void
    {
        if ((int) $certificate->certificate_batch_id !== (int) $batch->id) {
            abort(404);
        }
    }
}
