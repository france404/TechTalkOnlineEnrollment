<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_seeding_creates_default_admin_account(): void
    {
        $this->seed(AdminUserSeeder::class);

        $admin = User::query()->where('email', 'techtalkofficial2026@gmail.com')->first();

        $this->assertNotNull($admin);
        $this->assertModelExists($admin);
        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertSame(User::STATUS_ACTIVE, $admin->status);
        $this->assertTrue(Hash::check('TechTalk@2026', $admin->password));
        $this->assertTrue(Auth::attempt([
            'email' => 'techtalkofficial2026@gmail.com',
            'password' => 'TechTalk@2026',
        ]));
    }

    public function test_seeding_renames_previous_default_admin_email(): void
    {
        $previousAdmin = User::factory()->admin()->create([
            'email' => 'noreply.techtalkgadgetsrepair@gmail.com',
        ]);

        $this->seed(AdminUserSeeder::class);

        $previousAdmin->refresh();

        $this->assertSame('techtalkofficial2026@gmail.com', $previousAdmin->email);
        $this->assertSame(User::ROLE_ADMIN, $previousAdmin->role);
        $this->assertDatabaseMissing('users', [
            'email' => 'noreply.techtalkgadgetsrepair@gmail.com',
        ]);
        $this->assertDatabaseCount('users', 1);
    }
}
