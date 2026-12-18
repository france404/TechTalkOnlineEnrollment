<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminWebsiteSettingsSectionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sidebar_shows_website_settings_dropdown_items(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.settings'));

        $response->assertOk()
            ->assertSee('Website Settings')
            ->assertSee(route('admin.settings', ['section' => 'home']), false)
            ->assertSee(route('admin.tools.index'), false)
            ->assertSee(route('admin.settings', ['section' => 'about']), false)
            ->assertSee(route('admin.programs.index'), false)
            ->assertSee(route('admin.settings', ['section' => 'how-to-enroll']), false)
            ->assertSee(route('admin.achievements.index'), false)
            ->assertSee(route('admin.settings', ['section' => 'contact']), false)
            ->assertSee(route('admin.settings', ['section' => 'techtalk-branch']), false);
    }

    public function test_saving_about_section_does_not_overwrite_other_sections(): void
    {
        $admin = User::factory()->admin()->create();
        $settings = app(Settings::class);
        $settings->set([
            'site_tagline' => 'Original Tagline',
            'contact_email' => 'hello@techtalk.test',
        ]);

        $response = $this->actingAs($admin)->put(route('admin.settings.update'), [
            'section' => 'about',
            'about_text' => 'Updated About TechTalk content.',
        ]);

        $response->assertRedirect(route('admin.settings', ['section' => 'about']));

        $this->assertSame('Updated About TechTalk content.', $settings->get('about_text'));
        $this->assertSame('Original Tagline', $settings->get('site_tagline'));
        $this->assertSame('hello@techtalk.test', $settings->get('contact_email'));
    }

    public function test_saving_techtalk_branch_section_updates_public_branches_page(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->put(route('admin.settings.update'), [
            'section' => 'techtalk-branch',
            'branches' => [
                [
                    'code' => 'A',
                    'name' => 'TechTalk Gadgets Repair - Quezon City',
                    'bio' => 'FIXED PHONE, MAKES IT NEW!',
                    'location' => 'Google Map/Waze: TechTalk QC',
                    'mapsQuery' => 'TechTalk QC',
                    'landmark' => 'Near SM North EDSA',
                    'lat' => 14.6565,
                    'lng' => 121.0305,
                ],
            ],
        ]);

        $response->assertRedirect(route('admin.settings', ['section' => 'techtalk-branch']));

        $publicResponse = $this->get(route('public.branches'));

        $publicResponse->assertOk()
            ->assertSee('TechTalk Gadgets Repair - Quezon City')
            ->assertSee('Near SM North EDSA');
    }
}
