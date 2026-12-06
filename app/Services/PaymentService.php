<?php

namespace App\Services;

use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\PaymentChannel;
use App\Models\UploadedFile as StoredFile;
use App\Models\User;
use App\Support\SidebarBadges;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentService
{
    /**
     * Generate a unique payment reference number.
     */
    public function generateReferenceNumber(): string
    {
        do {
            $reference = 'PAY-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
        } while (Payment::where('reference_number', $reference)->exists());

        return $reference;
    }

    /**
     * Submit a payment proof for an enrollment.
     *
     * @param  array<string, mixed>  $data
     * @param  UploadedFile|array{temp_path: string, original_filename: string, mime_type: string, file_size: int}|null  $proof
     */
    public function submit(Enrollment $enrollment, User $user, array $data, UploadedFile|array|null $proof): Payment
    {
        $payment = DB::transaction(function () use ($enrollment, $data, $proof) {
            $enrollment = Enrollment::query()->lockForUpdate()->findOrFail($enrollment->id);

            if (in_array($enrollment->status, [Enrollment::STATUS_REJECTED, Enrollment::STATUS_CANCELLED], true)) {
                throw new \RuntimeException('This enrollment application is no longer active.');
            }

            $remaining = $enrollment->remainingPayableAmount();

            if ($remaining <= 0.009) {
                throw new \RuntimeException('This enrollment is already fully covered by verified or pending payments.');
            }

            $amount = round((float) $data['amount'], 2);

            if ($amount - $remaining > 0.009) {
                throw new \RuntimeException(
                    'Payment amount exceeds the remaining balance of PHP '.number_format($remaining, 2).'.'
                );
            }

            $channel = $this->resolvePaymentChannel((string) $data['payment_method']);

            $payment = Payment::create([
                'enrollment_id' => $enrollment->id,
                'reference_number' => $this->generateReferenceNumber(),
                'payment_method' => $data['payment_method'],
                'payment_channel_id' => $channel?->id,
                'payer_name' => $data['payer_name'],
                'payer_reference' => Payment::normalizePayerReference(
                    isset($data['payer_reference']) ? (string) $data['payer_reference'] : null
                ),
                'amount' => $amount,
                'status' => Payment::STATUS_PENDING_VERIFICATION,
                'remarks' => $data['remarks'] ?? null,
            ]);

            if ($proof !== null) {
                $this->attachProof($payment, $proof);
            }

            $enrollment->syncPaymentStatusFromPayments();

            return $payment;
        });

        app(ActivityLogger::class)->log(
            $user,
            'payment_submitted',
            "Submitted payment {$payment->reference_number} for enrollment {$enrollment->reference_number}",
            ['payment_id' => $payment->id, 'amount' => $payment->amount],
            $payment
        );

        SidebarBadges::forgetPendingPaymentsCount();

        return $payment->load(['enrollment.user']);
    }

    /**
     * Attach a proof of payment from a direct upload or a temp wizard file.
     *
     * @param  UploadedFile|array{temp_path: string, original_filename: string, mime_type: string, file_size: int}  $proof
     */
    private function attachProof(Payment $payment, UploadedFile|array $proof): void
    {
        if ($proof instanceof UploadedFile) {
            $stored = StoredFile::storeUploaded($proof, "payments/{$payment->reference_number}");
            $payment->update(['uploaded_file_id' => $stored->id]);

            return;
        }

        $extension = pathinfo($proof['temp_path'] ?? '', PATHINFO_EXTENSION) ?: 'bin';
        $target = "payments/{$payment->reference_number}/proof-{$payment->id}.{$extension}";
        $stored = StoredFile::storeMovedTemp($proof, $target);

        if ($stored !== null) {
            $payment->update(['uploaded_file_id' => $stored->id]);
        }
    }

    /**
     * Admin decision on a pending payment.
     */
    public function decide(Payment $payment, User $admin, string $decision, ?string $remarks): Payment
    {
        $payment = DB::transaction(function () use ($payment, $admin, $decision, $remarks) {
            $payment = Payment::query()->lockForUpdate()->findOrFail($payment->id);

            if ($payment->status !== Payment::STATUS_PENDING_VERIFICATION) {
                throw new \RuntimeException('This payment has already been processed.');
            }

            $payment->update([
                'status' => $decision === 'verify' ? Payment::STATUS_VERIFIED : Payment::STATUS_REJECTED,
                'verified_by' => $admin->id,
                'verified_at' => now(),
                'remarks' => $remarks,
            ]);

            $payment->enrollment->syncPaymentStatusFromPayments();

            return $payment->fresh(['enrollment']);
        });

        $action = $decision === 'verify' ? 'payment_verified' : 'payment_rejected';
        $description = ($decision === 'verify' ? 'Verified' : 'Rejected')
            ." payment {$payment->reference_number} for enrollment {$payment->enrollment->reference_number}";

        app(ActivityLogger::class)->log($admin, $action, $description, [
            'payment_id' => $payment->id,
            'enrollment_id' => $payment->enrollment_id,
        ], $payment);

        SidebarBadges::forgetPendingPaymentsCount();

        return $payment;
    }

    private function resolvePaymentChannel(string $method): ?PaymentChannel
    {
        $code = PaymentChannel::codeFromName($method);

        $fallbackCode = Str::slug($method);
        $resolvedCode = $code !== '' ? $code : ($fallbackCode !== '' ? $fallbackCode : 'other');

        return PaymentChannel::query()->firstOrCreate(
            ['code' => $resolvedCode],
            [
                'name' => $method,
                'details' => null,
                'sort_order' => 100,
                'is_active' => true,
            ]
        );
    }
}
