<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\LoginCaptcha;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginDefaultAdminTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_opening_login_creates_the_default_admin_account(): void
    {
        $this->app['env'] = 'local';

        $this->get(route('login'))
            ->assertOk();

        $admin = User::query()->where('email', 'techtalkofficial2026@gmail.com')->first();

        $this->assertNotNull($admin);
        $this->assertModelExists($admin);
        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertSame(User::STATUS_ACTIVE, $admin->status);
        $this->assertTrue(Hash::check('TechTalk@2026', $admin->password));
    }

    public function test_opening_login_restores_the_default_email_as_an_active_admin(): void
    {
        $this->app['env'] = 'local';

        $account = User::factory()->create([
            'email' => 'techtalkofficial2026@gmail.com',
            'role' => User::ROLE_APPLICANT,
            'status' => User::STATUS_INACTIVE,
        ]);

        $this->get(route('login'))
            ->assertOk();

        $account->refresh();

        $this->assertSame(User::ROLE_ADMIN, $account->role);
        $this->assertSame(User::STATUS_ACTIVE, $account->status);
        $this->assertTrue(Hash::check('TechTalk@2026', $account->password));
    }

    public function test_default_admin_can_sign_in_and_open_the_admin_dashboard(): void
    {
        $this->app['env'] = 'local';
        $this->seed(AdminUserSeeder::class);

        $this->get(route('login'))
            ->assertOk();

        $this->post(route('login.attempt'), [
            '_token' => session()->token(),
            'email' => 'techtalkofficial2026@gmail.com',
            'password' => 'TechTalk@2026',
            'captcha' => session(LoginCaptcha::SESSION_ANSWER),
        ])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();
        $this->assertTrue(auth()->user()?->isAdmin());

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('techtalkofficial2026@gmail.com');
    }
}
