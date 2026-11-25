<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\TemporaryPasswordNotification;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RegistrationTemporaryPasswordTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_registration_rejects_numbers_in_name_fields(): void
    {
        $this->from(route('register'))
            ->post(route('register.store'), $this->validPayload([
                'first_name' => 'Juan2',
                'last_name' => 'Dela Cruz',
            ]))
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors('first_name');
    }

    public function test_registration_rejects_letters_in_contact_number(): void
    {
        $this->from(route('register'))
            ->post(route('register.store'), $this->validPayload([
                'contact_number' => '09AB1234567',
            ]))
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors('contact_number');
    }

    public function test_registration_creates_account_emails_temporary_password_and_does_not_login(): void
    {
        Notification::fake();

        $this->post(route('register.store'), $this->validPayload())
            ->assertRedirect(route('login'))
            ->assertSessionHas('status');

        $this->assertGuest();

        $user = User::query()->where('email', 'juan@example.com')->first();

        $this->assertNotNull($user);
        $this->assertTrue($user->mustChangePassword());
        $this->assertTrue($user->isApplicant());

        Notification::assertSentTo($user, TemporaryPasswordNotification::class);
    }

    public function test_user_with_temporary_password_must_change_it_before_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_APPLICANT,
            'must_change_password' => true,
            'password' => Hash::make('TempPass12'),
        ]);

        $this->actingAs($user)
            ->get(route('applicant.dashboard'))
            ->assertRedirect(route('password.forced'));
    }

    public function test_forced_password_change_clears_flag_and_allows_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_APPLICANT,
            'must_change_password' => true,
            'password' => Hash::make('TempPass12'),
        ]);

        $this->actingAs($user)
            ->put(route('password.forced.update'), [
                'password' => 'NewPass12',
                'password_confirmation' => 'NewPass12',
            ])
            ->assertRedirect(route('applicant.dashboard'));

        $user->refresh();

        $this->assertFalse($user->mustChangePassword());
        $this->assertTrue(Hash::check('NewPass12', $user->password));

        $this->actingAs($user)
            ->get(route('applicant.dashboard'))
            ->assertOk();
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'first_name' => 'Juan',
            'middle_name' => 'Reyes',
            'last_name' => 'Dela Cruz',
            'suffix' => null,
            'email' => 'juan@example.com',
            'contact_number' => '09171234567',
        ], $overrides);
    }
}
