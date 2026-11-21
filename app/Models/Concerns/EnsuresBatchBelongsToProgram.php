<?php

namespace App\Models\Concerns;

use App\Models\TrainingBatch;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

trait EnsuresBatchBelongsToProgram
{
    public static function bootEnsuresBatchBelongsToProgram(): void
    {
        static::saving(function (Model $enrollment): void {
            $batchId = $enrollment->getAttribute('training_batch_id');

            if ($batchId === null) {
                return;
            }

            $programId = (int) $enrollment->getAttribute('training_program_id');
            $batch = TrainingBatch::query()->find($batchId);

            if ($batch === null || (int) $batch->training_program_id !== $programId) {
                throw new InvalidArgumentException(
                    'The selected training batch does not belong to the selected training program.'
                );
            }
        });
    }
}
