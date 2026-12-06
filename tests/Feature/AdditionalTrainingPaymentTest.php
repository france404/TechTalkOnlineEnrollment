<?php

namespace Tests\Feature;

use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdditionalTrainingPaymentTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_payments_index_shows_pay_remaining_balance_when_downpayment_is_pending(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $enrollment = Enrollment::factory()->create([
            'user_id' => $applicant->id,
            'enrollment_type' => Enrollment::TYPE_REGULAR,
            'fee_amount' => 20000,
            'payment_status' => Enrollment::PAYMENT_PENDING_VERIFICATION,
        ]);

        Payment::factory()->create([
            'enrollment_id' => $enrollment->id,
            'amount' => 5000,
            'status' => Payment::STATUS_PENDING_VERIFICATION,
            'payer_reference' => '1048100712000',
        ]);

        $this->actingAs($applicant)
            ->get(route('applicant.payments.index'))
            ->assertOk()
            ->assertSee('PAY REMAINING BALANCE', false)
            ->assertSee('Remaining: PHP 15,000', false);
    }

    public function test_applicant_can_open_payment_form_for_remaining_balance(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $enrollment = Enrollment::factory()->create([
            'user_id' => $applicant->id,
            'enrollment_type' => Enrollment::TYPE_REGULAR,
            'fee_amount' => 20000,
            'payment_status' => Enrollment::PAYMENT_PENDING_VERIFICATION,
        ]);

        Payment::factory()->create([
            'enrollment_id' => $enrollment->id,
            'amount' => 5000,
            'status' => Payment::STATUS_PENDING_VERIFICATION,
            'payer_reference' => '1048100712001',
        ]);

        $this->actingAs($applicant)
            ->get(route('applicant.payments.create', $enrollment))
            ->assertOk()
            ->assertSee('PHP 15,000 — Remaining Balance (Full Payment)', false)
            ->assertDontSee('Payment Already', false);
    }

    public function test_applicant_can_submit_remaining_balance_payment(): void
    {
        Storage::fake('local');

        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $enrollment = Enrollment::factory()->create([
            'user_id' => $applicant->id,
            'enrollment_type' => Enrollment::TYPE_REGULAR,
            'fee_amount' => 20000,
            'payment_status' => Enrollment::PAYMENT_PARTIALLY_PAID,
        ]);

        Payment::factory()->create([
            'enrollment_id' => $enrollment->id,
            'amount' => 5000,
            'status' => Payment::STATUS_VERIFIED,
            'payer_reference' => '1048100712002',
        ]);

        $this->actingAs($applicant)
            ->post(route('applicant.payments.store', $enrollment), [
                'payment_method' => Payment::METHOD_GCASH,
                'payer_name' => $applicant->full_name,
                'payer_reference' => '2099100712003',
                'amount' => 15000,
                'remarks' => 'Remaining balance',
                'payment_proof' => UploadedFile::fake()->image('remaining-proof.jpg'),
            ])
            ->assertRedirect(route('applicant.enrollments.show', $enrollment))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('payments', [
            'enrollment_id' => $enrollment->id,
            'amount' => 15000.00,
            'payer_reference' => '2099100712003',
            'status' => Payment::STATUS_PENDING_VERIFICATION,
        ]);

        $this->assertSame(
            Enrollment::PAYMENT_PARTIALLY_PAID,
            $enrollment->fresh()->payment_status
        );
    }

    public function test_applicant_cannot_submit_payment_when_fully_covered(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $enrollment = Enrollment::factory()->create([
            'user_id' => $applicant->id,
            'fee_amount' => 20000,
            'payment_status' => Enrollment::PAYMENT_VERIFIED,
        ]);

        Payment::factory()->create([
            'enrollment_id' => $enrollment->id,
            'amount' => 20000,
            'status' => Payment::STATUS_VERIFIED,
            'payer_reference' => '1048100712004',
        ]);

        $this->actingAs($applicant)
            ->get(route('applicant.payments.create', $enrollment))
            ->assertOk()
            ->assertSee('already fully covered', false);
    }
}
