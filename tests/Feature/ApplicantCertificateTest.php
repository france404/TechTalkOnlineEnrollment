<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\CertificateBatch;
use App\Models\Enrollment;
use App\Models\TrainingBatch;
use App\Models\TrainingProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApplicantCertificateTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_applicant_only_sees_released_certificates(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $other = User::factory()->create(['role' => User::ROLE_APPLICANT]);

        $released = $this->makeCertificateFor($applicant, Certificate::STATUS_RELEASED);
        $this->makeCertificateFor($applicant, Certificate::STATUS_GENERATED);
        $this->makeCertificateFor($other, Certificate::STATUS_RELEASED);

        $response = $this->actingAs($applicant)
            ->get(route('applicant.certificates'));

        $response->assertOk();
        $response->assertSee($released->certificate_number, false);
        $response->assertSee('Certificates', false);
        $response->assertDontSee('No certificates yet', false);
    }

    public function test_applicant_can_download_own_released_certificate(): void
    {
        Storage::fake('local');

        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $certificate = $this->makeCertificateFor($applicant, Certificate::STATUS_RELEASED, withFile: true);

        $this->actingAs($applicant)
            ->get(route('applicant.certificates.download', $certificate))
            ->assertOk()
            ->assertHeader('content-type', 'image/png');
    }

    public function test_applicant_cannot_download_another_users_certificate(): void
    {
        Storage::fake('local');

        $owner = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $intruder = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $certificate = $this->makeCertificateFor($owner, Certificate::STATUS_RELEASED, withFile: true);

        $this->actingAs($intruder)
            ->get(route('applicant.certificates.download', $certificate))
            ->assertNotFound();
    }

    public function test_applicant_cannot_download_unreleased_certificate(): void
    {
        Storage::fake('local');

        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $certificate = $this->makeCertificateFor($applicant, Certificate::STATUS_GENERATED, withFile: true);

        $this->actingAs($applicant)
            ->get(route('applicant.certificates.download', $certificate))
            ->assertNotFound();
    }

    public function test_certificates_nav_link_is_visible_on_portal(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);

        $this->actingAs($applicant)
            ->get(route('applicant.certificates'))
            ->assertOk()
            ->assertSee(route('applicant.certificates'), false);
    }

    private function makeCertificateFor(
        User $user,
        string $status,
        bool $withFile = false
    ): Certificate {
        $program = TrainingProgram::factory()->create();
        $trainingBatch = TrainingBatch::factory()->completed()->create([
            'training_program_id' => $program->id,
        ]);
        $enrollment = Enrollment::factory()->approved()->create([
            'user_id' => $user->id,
            'training_program_id' => $program->id,
            'training_batch_id' => $trainingBatch->id,
        ]);
        $admin = User::factory()->admin()->create();
        $certificateBatch = CertificateBatch::factory()->create([
            'training_batch_id' => $trainingBatch->id,
            'created_by' => $admin->id,
            'status' => $status === Certificate::STATUS_RELEASED
                ? CertificateBatch::STATUS_SENT
                : CertificateBatch::STATUS_GENERATED,
        ]);

        $path = null;
        if ($withFile) {
            $path = 'certificates/'.$certificateBatch->id.'/'.$user->id.'.png';
            Storage::disk('local')->put($path, $this->tinyPng());
        }

        return Certificate::factory()->create([
            'certificate_batch_id' => $certificateBatch->id,
            'enrollment_id' => $enrollment->id,
            'user_id' => $user->id,
            'recipient_name' => strtoupper($user->full_name),
            'status' => $status,
            'file_path' => $path,
            'sent_at' => $status === Certificate::STATUS_RELEASED ? now() : null,
            'released_at' => $status === Certificate::STATUS_RELEASED ? now() : null,
        ]);
    }

    private function tinyPng(): string
    {
        $image = imagecreatetruecolor(8, 8);
        $color = imagecolorallocate($image, 0, 0, 0);
        imagefilledrectangle($image, 0, 0, 7, 7, $color);
        ob_start();
        imagepng($image);
        $binary = (string) ob_get_clean();
        imagedestroy($image);

        return $binary;
    }
}
