<?php

namespace Tests;

use App\Models\User;
use App\Services\Settings;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class InstructorSettingsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_save_lead_instructor_profile_and_photo(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'instructor_label' => 'Lead Instructor',
                'instructor_name' => 'Josh Badillo',
                'instructor_bio' => 'Board-level repair specialist.',
                'instructor_section_label' => 'Instructor Information',
                'instructor_headline' => 'Learn From a',
                'instructor_headline_accent' => 'Working Expert',
                'instructor_description' => 'Practicing professionals teach every class.',
                'instructor_points' => "Hands-on repair experience\nApple and Android diagnostics",
                'instructor_photo' => UploadedFile::fake()->createWithContent('instructor.png', $png),
            ])
            ->assertRedirect(route('admin.settings'))
            ->assertSessionHas('success');

        $settings = app(Settings::class);

        $this->assertSame('Josh Badillo', $settings->get('instructor_name'));
        $this->assertSame(['Hands-on repair experience', 'Apple and Android diagnostics'], $settings->instructorPoints());
        $this->assertNotNull($settings->get('instructor_photo_path'));
        Storage::disk('public')->assertExists((string) $settings->get('instructor_photo_path'));

        $this->get(route('public.home'))
            ->assertOk()
            ->assertSee('Josh Badillo', false)
            ->assertSee('Hands-on repair experience', false)
            ->assertSee((string) $settings->get('instructor_photo_path'), false);
    }
}
