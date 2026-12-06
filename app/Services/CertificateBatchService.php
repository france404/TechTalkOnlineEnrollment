<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\CertificateBatch;
use App\Models\Enrollment;
use App\Models\TrainingBatch;
use App\Models\User;
use App\Notifications\CertificateIssued;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use ZipArchive;

class CertificateBatchService
{
    public function __construct(
        private CertificateGenerator $generator,
        private ActivityLogger $activityLogger,
    ) {}

    public function createFromTrainingBatch(TrainingBatch $trainingBatch, User $admin): CertificateBatch
    {
        if ($trainingBatch->certificateBatch()->exists()) {
            throw new RuntimeException('A certificate batch already exists for this training batch.');
        }

        $enrollments = $trainingBatch->approvedEnrollments()
            ->with('user')
            ->orderBy('id')
            ->get();

        if ($enrollments->isEmpty()) {
            throw new RuntimeException('This training batch has no approved enrollments.');
        }

        return DB::transaction(function () use ($trainingBatch, $admin, $enrollments): CertificateBatch {
            $certificateBatch = CertificateBatch::create([
                'training_batch_id' => $trainingBatch->id,
                'created_by' => $admin->id,
                'status' => CertificateBatch::STATUS_DRAFT,
            ]);

            $sequence = 1;

            foreach ($enrollments as $enrollment) {
                /** @var Enrollment $enrollment */
                Certificate::create([
                    'certificate_batch_id' => $certificateBatch->id,
                    'enrollment_id' => $enrollment->id,
                    'user_id' => $enrollment->user_id,
                    'recipient_name' => $this->defaultRecipientName($enrollment->user),
                    'certificate_number' => $this->certificateNumber($trainingBatch, $sequence),
                    'status' => Certificate::STATUS_PENDING,
                ]);

                $sequence++;
            }

            $this->activityLogger->log(
                $admin,
                'certificate_batch_created',
                "Created certificate batch for {$trainingBatch->name} ({$trainingBatch->code})",
                [
                    'certificate_batch_id' => $certificateBatch->id,
                    'training_batch_id' => $trainingBatch->id,
                    'certificate_count' => $enrollments->count(),
                ],
                $certificateBatch
            );

            return $certificateBatch->load('certificates');
        });
    }

    public function generateAll(CertificateBatch $certificateBatch): int
    {
        $count = 0;

        foreach ($certificateBatch->certificates()->orderBy('id')->get() as $certificate) {
            $this->generator->generate($certificate);
            $count++;
        }

        $certificateBatch->refreshStatusFromCertificates();

        return $count;
    }

    public function ensureGenerated(Certificate $certificate): Certificate
    {
        $fileMissing = ! filled($certificate->file_path)
            || ! Storage::disk('local')->exists($certificate->file_path);

        if (! $certificate->isGenerated() || $fileMissing) {
            $this->generator->generate($certificate);
            $certificate->refresh();
            $certificate->certificateBatch?->refreshStatusFromCertificates();
        }

        return $certificate;
    }

    public function updateRecipientName(Certificate $certificate, string $recipientName): Certificate
    {
        $certificate->forceFill([
            'recipient_name' => mb_strtoupper(trim($recipientName)),
        ])->save();

        $this->generator->generate($certificate);
        $certificate->certificateBatch?->refreshStatusFromCertificates();

        return $certificate->refresh();
    }

    public function sendOne(Certificate $certificate, User $admin): void
    {
        if (! $certificate->isGenerated()) {
            $this->generator->generate($certificate);
            $certificate->refresh();
        }

        $this->releaseAndNotify($certificate);

        $certificate->certificateBatch?->refreshStatusFromCertificates();

        $this->activityLogger->log(
            $admin,
            'certificate_sent',
            "Sent certificate {$certificate->certificate_number} to {$certificate->recipient_name}",
            [
                'certificate_id' => $certificate->id,
                'certificate_batch_id' => $certificate->certificate_batch_id,
                'user_id' => $certificate->user_id,
            ],
            $certificate
        );
    }

    /**
     * @param  list<int>|null  $certificateIds
     */
    public function sendSelected(CertificateBatch $certificateBatch, User $admin, ?array $certificateIds = null): int
    {
        $sent = 0;

        $query = $certificateBatch->certificates()->orderBy('id');

        if ($certificateIds !== null) {
            $query->whereIn('id', $certificateIds);
        }

        $certificates = $query->get();

        foreach ($certificates as $certificate) {
            if (! $certificate->isGenerated()) {
                $this->generator->generate($certificate);
                $certificate->refresh();
            }

            $this->releaseAndNotify($certificate);
            $sent++;
        }

        $certificateBatch->refreshStatusFromCertificates();

        $this->activityLogger->log(
            $admin,
            'certificate_batch_sent',
            "Sent {$sent} certificate(s) for batch {$certificateBatch->trainingBatch?->code}",
            [
                'certificate_batch_id' => $certificateBatch->id,
                'sent_count' => $sent,
                'certificate_ids' => $certificateIds,
            ],
            $certificateBatch
        );

        return $sent;
    }

    public function sendAll(CertificateBatch $certificateBatch, User $admin): int
    {
        return $this->sendSelected($certificateBatch, $admin);
    }

    /**
     * Build a temporary ZIP with one folder of selected certificate PNGs named by recipient.
     *
     * @param  list<int>  $certificateIds
     * @return array{0: string, 1: string} Absolute zip path and download filename.
     */
    public function createDownloadZip(CertificateBatch $certificateBatch, array $certificateIds): array
    {
        $certificateBatch->loadMissing('trainingBatch');

        $certificates = $certificateBatch->certificates()
            ->whereIn('id', $certificateIds)
            ->orderBy('id')
            ->get();

        if ($certificates->isEmpty()) {
            throw new RuntimeException('No certificates were selected for download.');
        }

        $folderName = $this->downloadFolderName($certificateBatch);
        $zipFilename = $folderName.'.zip';
        $zipPath = tempnam(sys_get_temp_dir(), 'cert-zip-');

        if ($zipPath === false) {
            throw new RuntimeException('Unable to create a temporary ZIP file.');
        }

        // ZipArchive requires a .zip extension on some platforms.
        $zipPathWithExt = $zipPath.'.zip';
        rename($zipPath, $zipPathWithExt);
        $zipPath = $zipPathWithExt;

        $zip = new ZipArchive;

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Unable to open the ZIP archive for writing.');
        }

        $usedNames = [];

        try {
            foreach ($certificates as $certificate) {
                $this->ensureGenerated($certificate);
                $certificate->refresh();

                if (! $certificate->file_path || ! Storage::disk('local')->exists($certificate->file_path)) {
                    throw new RuntimeException("Certificate file missing for {$certificate->recipient_name}.");
                }

                $entryName = $folderName.'/'.$this->uniqueDownloadFilename($certificate, $usedNames);
                $contents = Storage::disk('local')->get($certificate->file_path);

                if ($contents === null || $contents === '') {
                    throw new RuntimeException("Certificate file missing for {$certificate->recipient_name}.");
                }

                if (! $zip->addFromString($entryName, $contents)) {
                    throw new RuntimeException("Unable to add {$certificate->recipient_name} to the ZIP.");
                }
            }
        } finally {
            $zip->close();
        }

        return [$zipPath, $zipFilename];
    }

    public function downloadFolderName(CertificateBatch $certificateBatch): string
    {
        $code = Str::upper(Str::slug((string) $certificateBatch->trainingBatch?->code, ''));

        return 'Certificates_'.($code !== '' ? $code : 'Batch_'.$certificateBatch->id);
    }

    public function defaultRecipientName(?User $user): string
    {
        if ($user === null) {
            return '';
        }

        $middle = trim((string) $user->middle_name);
        $middleInitial = $middle !== ''
            ? mb_strtoupper(mb_substr($middle, 0, 1)).'. '
            : '';

        $name = trim(sprintf(
            '%s %s%s',
            $user->first_name,
            $middleInitial,
            $user->last_name
        ));

        if (filled($user->suffix)) {
            $name .= ' '.$user->suffix;
        }

        return mb_strtoupper(preg_replace('/\s+/', ' ', $name) ?? $name);
    }

    private function certificateNumber(TrainingBatch $trainingBatch, int $sequence): string
    {
        $code = Str::upper(Str::slug($trainingBatch->code, ''));

        return sprintf('TT-CERT-%s-%03d', $code !== '' ? $code : 'BATCH', $sequence);
    }

    /**
     * @param  array<string, true>  $usedNames
     */
    private function uniqueDownloadFilename(Certificate $certificate, array &$usedNames): string
    {
        $filename = $certificate->downloadFilename();
        $base = pathinfo($filename, PATHINFO_FILENAME);
        $extension = pathinfo($filename, PATHINFO_EXTENSION) ?: 'png';
        $candidate = $filename;
        $suffix = 2;

        while (isset($usedNames[$candidate])) {
            $candidate = $base.'_'.$suffix.'.'.$extension;
            $suffix++;
        }

        $usedNames[$candidate] = true;

        return $candidate;
    }

    private function releaseAndNotify(Certificate $certificate): void
    {
        $certificate->forceFill([
            'status' => Certificate::STATUS_RELEASED,
            'released_at' => $certificate->released_at ?? now(),
            'sent_at' => now(),
        ])->save();

        $certificate->loadMissing(['user', 'enrollment.program', 'certificateBatch.trainingBatch']);

        $certificate->user?->notify(new CertificateIssued($certificate));
    }
}
