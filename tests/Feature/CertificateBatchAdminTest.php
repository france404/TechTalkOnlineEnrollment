<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\CertificateBatch;
use App\Models\Enrollment;
use App\Models\TrainingBatch;
use App\Models\TrainingProgram;
use App\Models\User;
use App\Notifications\CertificateIssued;
use App\Services\CertificateGenerator;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CertificateBatchAdminTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_cannot_access_certificates_training(): void
    {
        $this->get(route('admin.certificates.index'))
            ->assertRedirect();
    }

    public function test_applicant_cannot_access_certificates_training(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);

        $this->actingAs($applicant)
            ->get(route('admin.certificates.index'))
            ->assertRedirect(route('applicant.dashboard'));
    }

    public function test_admin_can_create_certificate_batch_for_approved_enrollments_only(): void
    {
        Storage::fake('local');
        $this->seedCertificateAssets();

        $admin = User::factory()->admin()->create();
        $program = TrainingProgram::factory()->create();
        $trainingBatch = TrainingBatch::factory()->completed()->create([
            'training_program_id' => $program->id,
        ]);

        $approved = User::factory()->create([
            'role' => User::ROLE_APPLICANT,
            'first_name' => 'Arvin',
            'middle_name' => 'Dela',
            'last_name' => 'Mediana',
            'suffix' => null,
        ]);
        Enrollment::factory()->approved()->create([
            'user_id' => $approved->id,
            'training_program_id' => $program->id,
            'training_batch_id' => $trainingBatch->id,
        ]);

        $pending = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        Enrollment::factory()->create([
            'user_id' => $pending->id,
            'training_program_id' => $program->id,
            'training_batch_id' => $trainingBatch->id,
            'status' => Enrollment::STATUS_PENDING,
        ]);

        $response = $this->actingAs($admin)
            ->post(route('admin.certificates.store'), [
                'training_batch_id' => $trainingBatch->id,
            ]);

        $certificateBatch = CertificateBatch::query()->first();
        $this->assertNotNull($certificateBatch);

        $response->assertRedirect(route('admin.certificates.show', $certificateBatch));

        $this->assertDatabaseCount('certificates', 1);
        $certificate = Certificate::query()->first();
        $this->assertSame($approved->id, $certificate->user_id);
        $this->assertSame('ARVIN D. MEDIANA', $certificate->recipient_name);
        $this->assertSame(Certificate::STATUS_GENERATED, $certificate->status);
        $this->assertNotNull($certificate->file_path);
        Storage::disk('local')->assertExists($certificate->file_path);
    }

    public function test_admin_can_update_recipient_name_and_regenerate(): void
    {
        Storage::fake('local');
        $this->seedCertificateAssets();

        [$admin, $certificateBatch, $certificate] = $this->createGeneratedCertificateBatch();

        $this->actingAs($admin)
            ->put(route('admin.certificates.update-recipient', [$certificateBatch, $certificate]), [
                'recipient_name' => 'Juan P. Cruz',
            ])
            ->assertRedirect();

        $certificate->refresh();
        $this->assertSame('JUAN P. CRUZ', $certificate->recipient_name);
        $this->assertSame(Certificate::STATUS_GENERATED, $certificate->status);
        Storage::disk('local')->assertExists($certificate->file_path);
    }

    public function test_admin_can_send_one_certificate_and_release_it(): void
    {
        Storage::fake('local');
        $this->seedCertificateAssets();
        Notification::fake();

        [$admin, $certificateBatch, $certificate] = $this->createGeneratedCertificateBatch();

        $this->actingAs($admin)
            ->post(route('admin.certificates.send-one', [$certificateBatch, $certificate]))
            ->assertRedirect();

        $certificate->refresh();
        $this->assertSame(Certificate::STATUS_RELEASED, $certificate->status);
        $this->assertNotNull($certificate->sent_at);
        $this->assertNotNull($certificate->released_at);

        Notification::assertSentTo($certificate->user, CertificateIssued::class);
    }

    public function test_admin_can_send_selected_certificates_only(): void
    {
        Storage::fake('local');
        $this->seedCertificateAssets();
        Notification::fake();

        $admin = User::factory()->admin()->create();
        $program = TrainingProgram::factory()->create();
        $trainingBatch = TrainingBatch::factory()->completed()->create([
            'training_program_id' => $program->id,
        ]);

        $students = User::factory()->count(2)->create(['role' => User::ROLE_APPLICANT]);
        foreach ($students as $student) {
            Enrollment::factory()->approved()->create([
                'user_id' => $student->id,
                'training_program_id' => $program->id,
                'training_batch_id' => $trainingBatch->id,
            ]);
        }

        $this->actingAs($admin)
            ->post(route('admin.certificates.store'), [
                'training_batch_id' => $trainingBatch->id,
            ])
            ->assertRedirect();

        $certificateBatch = CertificateBatch::query()->firstOrFail();
        $certificates = $certificateBatch->certificates()->with('user')->orderBy('id')->get();
        $selected = $certificates->first();
        $skipped = $certificates->last();

        $this->actingAs($admin)
            ->post(route('admin.certificates.send-all', $certificateBatch), [
                'certificate_ids' => [$selected->id],
            ])
            ->assertRedirect();

        $this->assertSame(Certificate::STATUS_RELEASED, $selected->fresh()->status);
        $this->assertSame(Certificate::STATUS_GENERATED, $skipped->fresh()->status);
        Notification::assertSentTo($selected->user, CertificateIssued::class);
        Notification::assertNotSentTo($skipped->user, CertificateIssued::class);
        $this->assertSame(CertificateBatch::STATUS_PARTIALLY_SENT, $certificateBatch->fresh()->status);
    }

    public function test_send_selected_requires_at_least_one_certificate(): void
    {
        Storage::fake('local');
        $this->seedCertificateAssets();

        [$admin, $certificateBatch] = $this->createGeneratedCertificateBatch();

        $this->actingAs($admin)
            ->from(route('admin.certificates.show', $certificateBatch))
            ->post(route('admin.certificates.send-all', $certificateBatch), [])
            ->assertRedirect(route('admin.certificates.show', $certificateBatch))
            ->assertSessionHasErrors('certificate_ids');
    }

    public function test_admin_can_preview_certificate(): void
    {
        Storage::fake('local');
        $this->seedCertificateAssets();

        [$admin, $certificateBatch, $certificate] = $this->createGeneratedCertificateBatch();

        $this->actingAs($admin)
            ->get(route('admin.certificates.preview', [$certificateBatch, $certificate]))
            ->assertOk()
            ->assertHeader('content-type', 'image/png');
    }

    public function test_admin_can_view_certificate_batch_manage_page(): void
    {
        Storage::fake('local');
        $this->seedCertificateAssets();

        [$admin, $certificateBatch] = $this->createGeneratedCertificateBatch();

        $this->actingAs($admin)
            ->get(route('admin.certificates.show', $certificateBatch))
            ->assertOk()
            ->assertSee('SEND SELECTED', false)
            ->assertSee('DOWNLOAD SELECTED', false)
            ->assertSee('PREVIEW', false)
            ->assertSee('DOWNLOAD', false);
    }

    public function test_admin_can_download_one_certificate_by_recipient_name(): void
    {
        Storage::fake('local');
        $this->seedCertificateAssets();

        [$admin, $certificateBatch, $certificate] = $this->createGeneratedCertificateBatch();
        $certificate->forceFill(['recipient_name' => 'FRANCE YBANEZ'])->save();
        app(CertificateGenerator::class)->generate($certificate->fresh());

        $response = $this->actingAs($admin)
            ->get(route('admin.certificates.download', [$certificateBatch, $certificate]));

        $response->assertOk()
            ->assertHeader('content-type', 'image/png')
            ->assertHeader('content-disposition', 'attachment; filename="FRANCE_YBANEZ.png"');
    }

    public function test_admin_can_download_selected_certificates_as_zip_folder(): void
    {
        Storage::fake('local');
        $this->seedCertificateAssets();

        $admin = User::factory()->admin()->create();
        $program = TrainingProgram::factory()->create();
        $trainingBatch = TrainingBatch::factory()->completed()->create([
            'training_program_id' => $program->id,
            'code' => 'JAN202701',
        ]);

        $students = User::factory()->count(2)->create(['role' => User::ROLE_APPLICANT]);
        foreach ($students as $student) {
            Enrollment::factory()->approved()->create([
                'user_id' => $student->id,
                'training_program_id' => $program->id,
                'training_batch_id' => $trainingBatch->id,
            ]);
        }

        $this->actingAs($admin)
            ->post(route('admin.certificates.store'), [
                'training_batch_id' => $trainingBatch->id,
            ])
            ->assertRedirect();

        $certificateBatch = CertificateBatch::query()->firstOrFail();
        $certificates = $certificateBatch->certificates()->orderBy('id')->get();
        $selected = $certificates->first();
        $skipped = $certificates->last();

        $selected->forceFill(['recipient_name' => 'FRANCE YBANEZ'])->save();
        app(CertificateGenerator::class)->generate($selected->fresh());

        $response = $this->actingAs($admin)
            ->post(route('admin.certificates.download-selected', $certificateBatch), [
                'certificate_ids' => [$selected->id],
            ]);

        $response->assertOk()
            ->assertHeader('content-type', 'application/zip')
            ->assertDownload('Certificates_JAN202701.zip');

        $tmp = tempnam(sys_get_temp_dir(), 'cert-dl-');
        file_put_contents($tmp, $response->streamedContent());

        $zip = new \ZipArchive;
        $this->assertTrue($zip->open($tmp));
        $this->assertNotFalse($zip->locateName('Certificates_JAN202701/FRANCE_YBANEZ.png'));
        $this->assertFalse($zip->locateName('Certificates_JAN202701/'.$skipped->downloadFilename()));
        $zip->close();
        @unlink($tmp);
    }

    public function test_download_selected_requires_at_least_one_certificate(): void
    {
        Storage::fake('local');
        $this->seedCertificateAssets();

        [$admin, $certificateBatch] = $this->createGeneratedCertificateBatch();

        $this->actingAs($admin)
            ->from(route('admin.certificates.show', $certificateBatch))
            ->post(route('admin.certificates.download-selected', $certificateBatch), [])
            ->assertRedirect(route('admin.certificates.show', $certificateBatch))
            ->assertSessionHasErrors('certificate_ids');
    }

    public function test_cannot_create_duplicate_certificate_batch_for_same_training_batch(): void
    {
        Storage::fake('local');
        $this->seedCertificateAssets();

        [$admin, $certificateBatch] = $this->createGeneratedCertificateBatch();

        $this->actingAs($admin)
            ->from(route('admin.certificates.create'))
            ->post(route('admin.certificates.store'), [
                'training_batch_id' => $certificateBatch->training_batch_id,
            ])
            ->assertRedirect(route('admin.certificates.create'))
            ->assertSessionHasErrors('training_batch_id');
    }

    /**
     * @return array{0: User, 1: CertificateBatch, 2: Certificate}
     */
    private function createGeneratedCertificateBatch(): array
    {
        $admin = User::factory()->admin()->create();
        $program = TrainingProgram::factory()->create();
        $trainingBatch = TrainingBatch::factory()->completed()->create([
            'training_program_id' => $program->id,
        ]);
        $student = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        Enrollment::factory()->approved()->create([
            'user_id' => $student->id,
            'training_program_id' => $program->id,
            'training_batch_id' => $trainingBatch->id,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.certificates.store'), [
                'training_batch_id' => $trainingBatch->id,
            ])
            ->assertRedirect();

        $certificateBatch = CertificateBatch::query()->firstOrFail();
        $certificate = $certificateBatch->certificates()->firstOrFail();

        return [$admin, $certificateBatch, $certificate];
    }

    private function seedCertificateAssets(): void
    {
        $templatePath = resource_path('certificate-templates/default.jpg');

        if (! is_file($templatePath)) {
            $templateDir = dirname($templatePath);
            if (! is_dir($templateDir)) {
                mkdir($templateDir, 0755, true);
            }

            $image = imagecreatetruecolor(1024, 723);
            $bg = imagecolorallocate($image, 245, 245, 245);
            imagefilledrectangle($image, 0, 0, 1023, 722, $bg);
            imagejpeg($image, $templatePath, 90);
            imagedestroy($image);
        }

        $this->assertFileExists(resource_path('fonts/LiberationSans-Bold.ttf'));
    }
}
