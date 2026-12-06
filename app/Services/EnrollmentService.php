<?php

namespace App\Services;

use App\Models\Enrollment;
use App\Models\TrainingBatch;
use App\Models\TrainingProgram;
use App\Models\UploadedFile;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EnrollmentService
{
    /**
     * Generate a unique, human-friendly enrollment reference number.
     */
    public function generateReferenceNumber(): string
    {
        do {
            $reference = 'TT-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
        } while (Enrollment::where('reference_number', $reference)->exists());

        return $reference;
    }

    /**
     * Persist a complete enrollment application inside a database transaction.
     *
     * @param  array<string, mixed>  $data
     * @param  array<string, array{temp_path: string, original_filename: string, mime_type: string, file_size: int}>  $documents
     */
    public function submit(User $user, TrainingProgram $program, array $data, array $documents): Enrollment
    {
        $enrollment = DB::transaction(function () use ($user, $program, $data, $documents) {
            $slotManager = app(SlotManager::class);
            $availability = $slotManager->validateAvailability($program, $data['enrollment_type']);

            if (! $availability['ok']) {
                throw new \RuntimeException($availability['message']);
            }

            if (! empty($data['training_batch_id'])) {
                $batchCheck = $slotManager->validateBatch(
                    TrainingBatch::findOrFail($data['training_batch_id']),
                    $program
                );

                if (! $batchCheck['ok']) {
                    throw new \RuntimeException($batchCheck['message']);
                }
            }

            $existing = Enrollment::where('user_id', $user->id)
                ->where('training_program_id', $program->id)
                ->active()
                ->lockForUpdate()
                ->first();

            if ($existing !== null) {
                throw new \RuntimeException('You already have an active application for this training program.');
            }

            $fee = $data['enrollment_type'] === 'early_bird'
                ? $program->early_bird_fee
                : $program->fee;

            $enrollment = Enrollment::create([
                'user_id' => $user->id,
                'training_program_id' => $program->id,
                'training_batch_id' => $data['training_batch_id'] ?? null,
                'training_location_id' => $data['training_location_id'] ?? null,
                'reference_number' => $this->generateReferenceNumber(),
                'enrollment_type' => $data['enrollment_type'],
                'status' => Enrollment::STATUS_PENDING,
                'payment_status' => Enrollment::PAYMENT_UNPAID,
                'fee_amount' => $fee,
                'remarks' => $data['remarks'] ?? null,
                'terms_accepted_at' => now(),
                'submitted_at' => now(),
            ]);

            $this->storeRequirements($enrollment, $documents);

            $user->profile()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'date_of_birth' => $data['date_of_birth'],
                    'gender' => $data['gender'],
                    'civil_status' => $data['civil_status'],
                    'complete_address' => $data['complete_address'],
                    'region' => $data['region'],
                    'emergency_contact_person' => $data['emergency_contact_person'] ?? null,
                    'emergency_contact_number' => $data['emergency_contact_number'] ?? null,
                    'occupation' => $data['occupation'] ?? null,
                    'previous_repair_experience' => $data['previous_repair_experience'] ?? null,
                    'technician_knowledge' => $data['technician_knowledge'] ?? null,
                ]
            );

            $user->update([
                'first_name' => $data['first_name'],
                'middle_name' => $data['middle_name'] ?? null,
                'last_name' => $data['last_name'],
                'suffix' => $data['suffix'] ?? null,
                'contact_number' => $data['contact_number'],
            ]);

            return $enrollment;
        });

        app(ActivityLogger::class)->log(
            $user,
            'enrollment_submitted',
            "Submitted enrollment {$enrollment->reference_number} for {$program->title}",
            ['enrollment_id' => $enrollment->id, 'program' => $program->title, 'type' => $data['enrollment_type']],
            $enrollment
        );

        return $enrollment->load(['program', 'batch', 'location', 'requirements']);
    }

    /**
     * Move uploaded requirement documents from temp storage into private
     * enrollment folders and create their database records.
     *
     * @param  array<string, array{temp_path: string, original_filename: string, mime_type: string, file_size: int}>  $documents
     */
    public function storeRequirements(Enrollment $enrollment, array $documents): void
    {
        $disk = Storage::disk('local');

        foreach ($documents as $type => $info) {
            if (empty($info['temp_path']) || ! $disk->exists($info['temp_path'])) {
                continue;
            }

            $extension = pathinfo($info['temp_path'], PATHINFO_EXTENSION) ?: 'bin';
            $target = "enrollments/{$enrollment->reference_number}/{$type}-{$enrollment->id}.{$extension}";

            $uploadedFile = UploadedFile::storeMovedTemp($info, $target);

            if ($uploadedFile !== null) {
                $enrollment->requirements()->create([
                    'requirement_type' => $type,
                    'uploaded_file_id' => $uploadedFile->id,
                ]);
            }
        }
    }
}
