<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_can_view_reset_password_form(): void
    {
        $user = User::factory()->create();
        $token = Password::broker()->createToken($user);

        $this->get(route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ]))
            ->assertOk()
            ->assertSee('Set New')
            ->assertSee('Password');
    }

    public function test_authenticated_user_can_open_reset_link_instead_of_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_APPLICANT,
        ]);
        $token = Password::broker()->createToken($user);

        $this->actingAs($user)
            ->get(route('password.reset', [
                'token' => $token,
                'email' => $user->email,
            ]))
            ->assertOk()
            ->assertSee('Set New')
            ->assertSee('Password');

        $this->assertGuest();
    }

    public function test_authenticated_admin_opening_login_is_sent_to_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('login'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_password_reset_link_can_be_requested(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect(route('password.request'))
            ->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_password_can_be_reset_with_valid_token(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('OldPass12'),
            'must_change_password' => true,
        ]);
        $token = Password::broker()->createToken($user);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'NewPass12',
            'password_confirmation' => 'NewPass12',
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('status');

        $user->refresh();

        $this->assertTrue(Hash::check('NewPass12', $user->password));
        $this->assertFalse($user->mustChangePassword());
        $this->assertGuest();
    }
}
