<?php

namespace App\Services;

use App\Models\TrainingBatch;
use App\Models\TrainingProgram;

class SlotManager
{
    /**
     * Validate that a program can accept a new enrollment of the given type.
     * Loads a pessimistic lock so concurrent submissions cannot overbook.
     *
     * @return array{ok: bool, message: string|null}
     */
    public function validateAvailability(TrainingProgram $program, string $enrollmentType): array
    {
        $program = TrainingProgram::query()->lockForUpdate()->findOrFail($program->id);

        if (! $program->is_active) {
            return ['ok' => false, 'message' => 'This training program is no longer available.'];
        }

        if (! $program->is_enrollment_open) {
            return ['ok' => false, 'message' => 'Enrollment for this training program is currently closed.'];
        }

        if ($program->isDeadlinePassed()) {
            return ['ok' => false, 'message' => 'The enrollment deadline for this program has already passed.'];
        }

        if ($program->remainingSlots() <= 0) {
            return ['ok' => false, 'message' => 'All training slots for this program have been filled. You may join the waitlist by visiting our office.'];
        }

        if ($enrollmentType === 'early_bird' && ! $program->earlyBirdAvailable()) {
            return ['ok' => false, 'message' => 'Early bird slots are no longer available. Please enroll as a regular applicant.'];
        }

        return ['ok' => true, 'message' => null];
    }

    /**
     * Validate that a batch can accept the enrollment and belongs to the program.
     *
     * @return array{ok: bool, message: string|null}
     */
    public function validateBatch(TrainingBatch $batch, TrainingProgram $program): array
    {
        if ($batch->training_program_id !== $program->id) {
            return ['ok' => false, 'message' => 'The selected training batch does not belong to the selected training program.'];
        }

        if (! $batch->is_accepting_enrollments) {
            return ['ok' => false, 'message' => 'The selected training batch is no longer accepting enrollments.'];
        }

        if (! in_array($batch->status, [TrainingBatch::STATUS_UPCOMING, TrainingBatch::STATUS_ONGOING], true)) {
            return ['ok' => false, 'message' => 'The selected training batch is not open for enrollment.'];
        }

        if ($batch->remainingSlots() <= 0) {
            return ['ok' => false, 'message' => 'The selected training batch is already full.'];
        }

        return ['ok' => true, 'message' => null];
    }
}
