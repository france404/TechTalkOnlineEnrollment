<?php

namespace Tests\Feature;

use App\Models\Tool;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminToolTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_cannot_open_admin_tools_and_is_redirected_to_login(): void
    {
        $this->get(route('admin.tools.index'))
            ->assertRedirect(route('login'));
    }

    public function test_applicant_cannot_open_admin_tools_and_is_returned_to_dashboard(): void
    {
        $applicant = User::factory()->create();

        $this->actingAs($applicant)
            ->get(route('admin.tools.index'))
            ->assertRedirect(route('applicant.dashboard'));
    }

    public function test_admin_can_create_tool_with_image_price_and_stock_and_it_appears_publicly(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
        $image = UploadedFile::fake()->createWithContent('rework.png', $png);

        $this->actingAs($admin)
            ->post(route('admin.tools.store'), [
                'name' => 'Board Holder Clamp',
                'description' => 'Keeps the PCB steady during soldering.',
                'price' => 1250.75,
                'stock' => 9,
                'image' => $image,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.tools.index'))
            ->assertSessionHas('success');

        $tool = Tool::query()->where('name', 'Board Holder Clamp')->first();

        $this->assertNotNull($tool);
        $this->assertSame('1250.75', $tool->price);
        $this->assertSame(9, $tool->stock);
        $this->assertTrue($tool->is_active);
        Storage::disk('public')->assertExists($tool->image_path);

        $this->get(route('public.home'))
            ->assertOk()
            ->assertSee('Board Holder Clamp', false)
            ->assertSee('PHP 1,250.75', false)
            ->assertSee('9 in stock', false);

        $this->get(route('public.tools'))
            ->assertOk()
            ->assertSee('Board Holder Clamp', false);
    }

    public function test_admin_update_changes_price_and_stock_on_public_pages(): void
    {
        $admin = User::factory()->admin()->create();
        $tool = Tool::factory()->create([
            'name' => 'Flux Pen',
            'price' => 200,
            'stock' => 4,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.tools.update', $tool), [
                'name' => 'Flux Pen',
                'description' => 'Updated flux pen.',
                'price' => 275,
                'stock' => 18,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.tools.index'))
            ->assertSessionHas('success');

        $tool->refresh();

        $this->assertSame('275.00', $tool->price);
        $this->assertSame(18, $tool->stock);

        $this->get(route('public.tools'))
            ->assertOk()
            ->assertSee('PHP 275.00', false)
            ->assertSee('18 in stock', false);
    }

    public function test_creating_a_tool_without_required_fields_shows_validation_messages(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.tools.create'))
            ->post(route('admin.tools.store'), [])
            ->assertRedirect(route('admin.tools.create'))
            ->assertSessionHasErrors([
                'name' => 'Please enter a tool name.',
                'price' => 'Please enter a price.',
                'stock' => 'Please enter the stock quantity.',
                'image' => 'Please upload a tool image.',
            ]);

        $this->assertSame(0, Tool::query()->count());
    }

    public function test_admin_tools_index_escapes_tool_names(): void
    {
        $admin = User::factory()->admin()->create();
        Tool::factory()->create([
            'name' => '<script>alert("xss")</script>',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.tools.index'))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert("xss")</script>', false);
    }
}
