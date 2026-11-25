<?php

namespace App\Services;

use App\Models\ApplicantProfile;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\TrainingProgram;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MockDataGenerator
{
    public const TYPE_APPLICANTS = 'applicants';

    public const TYPE_ENROLLMENTS = 'enrollments';

    public const TYPE_PAYMENTS = 'payments';

    /**
     * @return array<string, string>
     */
    public static function types(): array
    {
        return [
            self::TYPE_APPLICANTS => 'Applicants (users + profiles)',
            self::TYPE_ENROLLMENTS => 'Enrollments (with applicants)',
            self::TYPE_PAYMENTS => 'Payments (with enrollments)',
        ];
    }

    /**
     * @return array{created: int, type: string, summary: string}
     */
    public function generate(string $type, int $count): array
    {
        return match ($type) {
            self::TYPE_APPLICANTS => $this->generateApplicants($count),
            self::TYPE_ENROLLMENTS => $this->generateEnrollments($count),
            self::TYPE_PAYMENTS => $this->generatePayments($count),
            default => throw new \InvalidArgumentException("Unknown mock data type [{$type}]."),
        };
    }

    /**
     * @return array{created: int, type: string, summary: string}
     */
    public function generateApplicants(int $count): array
    {
        $created = DB::transaction(function () use ($count): int {
            $made = 0;

            for ($i = 0; $i < $count; $i++) {
                $this->createApplicant();
                $made++;
            }

            return $made;
        });

        return [
            'created' => $created,
            'type' => self::TYPE_APPLICANTS,
            'summary' => "Created {$created} mock applicant".($created === 1 ? '' : 's').' with profiles.',
        ];
    }

    /**
     * @return array{created: int, type: string, summary: string}
     */
    public function generateEnrollments(int $count): array
    {
        $program = $this->resolveProgram();

        $created = DB::transaction(function () use ($count, $program): int {
            $made = 0;

            for ($i = 0; $i < $count; $i++) {
                $this->createEnrollment($program);
                $made++;
            }

            return $made;
        });

        return [
            'created' => $created,
            'type' => self::TYPE_ENROLLMENTS,
            'summary' => "Created {$created} mock enrollment".($created === 1 ? '' : 's').' with applicants.',
        ];
    }

    /**
     * @return array{created: int, type: string, summary: string}
     */
    public function generatePayments(int $count): array
    {
        $program = $this->resolveProgram();

        $created = DB::transaction(function () use ($count, $program): int {
            $made = 0;

            for ($i = 0; $i < $count; $i++) {
                $enrollment = $this->createEnrollment($program);
                Payment::factory()->pendingVerification()->create([
                    'enrollment_id' => $enrollment->id,
                    'amount' => $enrollment->fee_amount,
                    'payer_name' => $enrollment->user->full_name,
                ]);
                $enrollment->update(['payment_status' => Enrollment::PAYMENT_PENDING_VERIFICATION]);
                $made++;
            }

            return $made;
        });

        return [
            'created' => $created,
            'type' => self::TYPE_PAYMENTS,
            'summary' => "Created {$created} mock payment".($created === 1 ? '' : 's').' with enrollments.',
        ];
    }

    public function sampleEnrollment(): Enrollment
    {
        $enrollment = Enrollment::query()->with(['program', 'user'])->latest('id')->first();

        if ($enrollment !== null) {
            return $enrollment;
        }

        return $this->createEnrollment($this->resolveProgram())->load(['program', 'user']);
    }

    public function samplePayment(): Payment
    {
        $payment = Payment::query()->with(['enrollment.program', 'enrollment.user'])->latest('id')->first();

        if ($payment !== null) {
            return $payment;
        }

        $enrollment = $this->sampleEnrollment();

        $payment = Payment::factory()->verified()->create([
            'enrollment_id' => $enrollment->id,
            'amount' => $enrollment->fee_amount,
            'payer_name' => $enrollment->user->full_name,
        ]);

        $enrollment->update(['payment_status' => Enrollment::PAYMENT_VERIFIED]);

        return $payment->load(['enrollment.program', 'enrollment.user']);
    }

    private function createApplicant(): User
    {
        $user = User::factory()->create([
            'role' => User::ROLE_APPLICANT,
        ]);

        ApplicantProfile::factory()->create([
            'user_id' => $user->id,
        ]);

        return $user;
    }

    private function createEnrollment(TrainingProgram $program): Enrollment
    {
        $user = $this->createApplicant();

        return Enrollment::factory()->underReview()->create([
            'user_id' => $user->id,
            'training_program_id' => $program->id,
            'reference_number' => 'TT-MOCK-'.strtoupper(Str::random(8)),
        ]);
    }

    private function resolveProgram(): TrainingProgram
    {
        return TrainingProgram::query()->orderBy('id')->first()
            ?? TrainingProgram::factory()->create();
    }
}
