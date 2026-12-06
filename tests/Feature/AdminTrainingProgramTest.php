<?php

namespace Tests\Feature;

use App\Models\TrainingProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminTrainingProgramTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_programs_index_shows_duration_and_fees_without_slots_column(): void
    {
        $admin = User::factory()->admin()->create();
        $program = TrainingProgram::factory()->create([
            'title' => 'Mobile Phone Repair Expert',
            'duration' => '5 Days Seminar',
            'fee' => 20000,
            'early_bird_fee' => 15000,
            'max_slots' => 30,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.programs.index'))
            ->assertOk()
            ->assertSee('Mobile Phone Repair Expert', false)
            ->assertSee('5 Days Seminar', false)
            ->assertSee('PHP 20,000', false)
            ->assertSee('Early bird: PHP 15,000', false)
            ->assertDontSee('>Slots<', false)
            ->assertDontSee($program->remainingSlots().' / '.$program->max_slots, false);
    }

    public function test_admin_can_create_program_without_slot_fields(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.programs.store'), [
                'title' => 'Board Level Repair',
                'slug' => 'board-level-repair',
                'duration' => '3 Days Seminar',
                'fee' => 18000,
                'early_bird_fee' => 14000,
                'is_enrollment_open' => '1',
                'is_featured' => '0',
                'is_active' => '1',
            ])
            ->assertRedirect();

        $program = TrainingProgram::query()->where('slug', 'board-level-repair')->first();

        $this->assertNotNull($program);
        $this->assertSame('3 Days Seminar', $program->duration);
        $this->assertSame(18000.0, (float) $program->fee);
        $this->assertSame(30, $program->max_slots);
        $this->assertSame(10, $program->early_bird_slots);
    }

    public function test_admin_can_update_program_without_changing_slot_fields(): void
    {
        $admin = User::factory()->admin()->create();
        $program = TrainingProgram::factory()->create([
            'max_slots' => 25,
            'early_bird_slots' => 8,
            'fee' => 20000,
            'early_bird_fee' => 15000,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.programs.update', $program), [
                'title' => $program->title,
                'slug' => $program->slug,
                'duration' => '7 Days Intensive',
                'fee' => 22000,
                'early_bird_fee' => 16000,
                'is_enrollment_open' => '1',
                'is_featured' => '0',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.programs.edit', $program));

        $program->refresh();

        $this->assertSame('7 Days Intensive', $program->duration);
        $this->assertSame(22000.0, (float) $program->fee);
        $this->assertSame(25, $program->max_slots);
        $this->assertSame(8, $program->early_bird_slots);
    }

    public function test_program_edit_page_does_not_show_slot_badges_or_inputs(): void
    {
        $admin = User::factory()->admin()->create();
        $program = TrainingProgram::factory()->create([
            'max_slots' => 30,
            'early_bird_slots' => 10,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.programs.edit', $program))
            ->assertOk()
            ->assertDontSee('name="max_slots"', false)
            ->assertDontSee('name="early_bird_slots"', false)
            ->assertDontSee('slots left', false)
            ->assertDontSee('early bird slots', false)
            ->assertSee('Batches &amp; Schedules', false);
    }
}
