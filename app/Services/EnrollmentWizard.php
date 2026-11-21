<?php

namespace App\Services;

use App\Models\TrainingBatch;
use App\Models\TrainingProgram;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class EnrollmentWizard
{
    public const SESSION_KEY = 'enrollment_wizard';

    /**
     * @var array<int, string>
     */
    public const STEPS = [
        1 => 'Personal Information',
        2 => 'Training Information',
        3 => 'Document Requirements',
        4 => 'Payment Information',
        5 => 'Review & Submit',
    ];

    /**
     * @var list<string>
     */
    private const DOCUMENT_TYPES = ['picture_2x2', 'valid_id', 'supporting_document'];

    public function hasStep(int $step): bool
    {
        return array_key_exists($step, self::STEPS);
    }

    /**
     * @return array<string, mixed>
     */
    public function data(Request $request): array
    {
        /** @var array<string, mixed> $data */
        $data = $request->session()->get(self::SESSION_KEY, []);

        return $data;
    }

    public function forget(Request $request): void
    {
        $request->session()->forget(self::SESSION_KEY);
    }

    /**
     * @param  array<string, mixed>  $values
     */
    public function merge(Request $request, array $values): void
    {
        $values = array_filter(
            $values,
            fn (mixed $value): bool => ! $value instanceof UploadedFile
        );

        $request->session()->put(
            self::SESSION_KEY,
            array_merge($this->data($request), $values)
        );
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function stepCompleted(array $data, int $step): bool
    {
        return match ($step) {
            1 => isset($data['first_name'], $data['last_name'], $data['complete_address'], $data['region']),
            2 => isset($data['training_program_id'], $data['enrollment_type']),
            3 => isset($data['documents']['picture_2x2'], $data['documents']['valid_id']),
            4 => isset($data['payment_method'], $data['payment_proof']['temp_path']),
            default => true,
        };
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function firstIncompleteStep(array $data): int
    {
        foreach ([1, 2, 3, 4] as $step) {
            if (! $this->stepCompleted($data, $step)) {
                return $step;
            }
        }

        return 5;
    }

    /**
     * @return Collection<int, TrainingProgram>
     */
    public function availablePrograms(): Collection
    {
        return TrainingProgram::active()
            ->withCount('slotConsumingEnrollments')
            ->orderByDesc('is_featured')
            ->get();
    }

    /**
     * @param  array<string, mixed>  $data
     * @return Collection<int, TrainingBatch>
     */
    public function availableBatches(array $data): Collection
    {
        $query = TrainingBatch::query()
            ->whereIn('status', [TrainingBatch::STATUS_UPCOMING, TrainingBatch::STATUS_ONGOING])
            ->where('is_accepting_enrollments', true)
            ->withCount('approvedEnrollments')
            ->orderBy('start_date');

        if (empty($data['training_program_id'])) {
            return $query->with('program')->get();
        }

        return $query
            ->where('training_program_id', $data['training_program_id'])
            ->get();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function selectedProgram(array $data): ?TrainingProgram
    {
        if (empty($data['training_program_id'])) {
            return null;
        }

        return TrainingProgram::with('modules')->find($data['training_program_id']);
    }

    /**
     * Persist step 3 uploads in temp storage, replacing older temp files.
     */
    public function storeDocuments(Request $request): void
    {
        $documents = $this->data($request)['documents'] ?? [];

        foreach (self::DOCUMENT_TYPES as $type) {
            $file = $request->file($type);

            if (! $file instanceof UploadedFile) {
                continue;
            }

            $documents[$type] = $this->storeTempFile(
                $request->session()->getId(),
                $file,
                $type,
                is_array($documents[$type] ?? null) ? ($documents[$type]['temp_path'] ?? null) : null,
            );
        }

        $request->session()->put(self::SESSION_KEY.'.documents', $documents);
    }

    /**
     * Persist the step 4 payment proof in temp storage.
     */
    public function storePaymentProof(Request $request): void
    {
        $file = $request->file('payment_proof');

        if (! $file instanceof UploadedFile) {
            return;
        }

        $data = $this->data($request);
        $previous = is_array($data['payment_proof'] ?? null) ? ($data['payment_proof']['temp_path'] ?? null) : null;

        $request->session()->put(self::SESSION_KEY.'.payment_proof', $this->storeTempFile(
            $request->session()->getId(),
            $file,
            'payment-proof',
            is_string($previous) ? $previous : null,
        ));
    }

    /**
     * Remove all temp files created by this wizard session.
     */
    public function purge(Request $request): void
    {
        $data = $this->data($request);
        $disk = Storage::disk('local');

        foreach (($data['documents'] ?? []) as $info) {
            if (! is_array($info)) {
                continue;
            }

            $this->deleteTempFile($info['temp_path'] ?? null);
        }

        $proof = $data['payment_proof'] ?? null;

        if (is_array($proof)) {
            $this->deleteTempFile($proof['temp_path'] ?? null);
        }

        $disk->deleteDirectory('wizard-tmp/'.$request->session()->getId());
    }

    /**
     * @return array{temp_path: string, original_filename: string, mime_type: string|null, file_size: int|false}
     */
    private function storeTempFile(string $sessionId, UploadedFile $file, string $name, ?string $previousPath): array
    {
        $this->deleteTempFile($previousPath);

        $extension = $file->getClientOriginalExtension() ?: 'bin';
        $tempPath = 'wizard-tmp/'.$sessionId.'/'.$name.'-'.now()->timestamp.'.'.$extension;

        Storage::disk('local')->put($tempPath, $file->getContent());

        return [
            'temp_path' => $tempPath,
            'original_filename' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
        ];
    }

    private function deleteTempFile(mixed $path): void
    {
        if (! is_string($path) || $path === '') {
            return;
        }

        $disk = Storage::disk('local');

        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }
}
