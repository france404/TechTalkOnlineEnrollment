<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApplicantProfileAvatarTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_applicant_can_upload_profile_photo_and_see_host_relative_url(): void
    {
        Storage::fake('public');

        config([
            'app.url' => 'https://stale-tunnel.trycloudflare.com',
            'filesystems.disks.public.url' => '/storage',
        ]);

        $user = User::factory()->create([
            'role' => User::ROLE_APPLICANT,
            'first_name' => 'France',
            'last_name' => 'Ybanez',
        ]);

        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
        $photo = UploadedFile::fake()->createWithContent('avatar.png', $png);

        $this->actingAs($user)
            ->put(route('applicant.profile.update'), [
                'first_name' => 'France',
                'last_name' => 'Ybanez',
                'contact_number' => '09675671234',
                'avatar' => $photo,
            ])
            ->assertRedirect(route('applicant.profile'))
            ->assertSessionHas('success');

        $user->refresh()->load('avatar.uploadedFile');

        $this->assertNotNull($user->avatar);
        $this->assertNotNull($user->avatar_url);
        $this->assertStringStartsWith('/storage/avatars/', $user->avatar_url);
        $this->assertStringNotContainsString('trycloudflare.com', $user->avatar_url);

        Storage::disk('public')->assertExists($user->avatar->uploadedFile->path);

        $this->actingAs($user)
            ->get(route('applicant.profile'))
            ->assertOk()
            ->assertSee($user->avatar_url, false);
    }
}
