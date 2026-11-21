<?php

namespace Database\Seeders;

use App\Models\CourseModule;
use App\Models\TrainingBatch;
use App\Models\TrainingProgram;
use Illuminate\Database\Seeder;

class TrainingProgramSeeder extends Seeder
{
    /**
     * Seeds the flagship TechTalk training program, its course modules,
     * and upcoming training batches.
     */
    public function run(): void
    {
        $program = TrainingProgram::updateOrCreate(
            ['slug' => 'mobile-phone-repair-expert'],
            [
                'title' => 'Mobile Phone Repair Expert',
                'slug' => 'mobile-phone-repair-expert',
                'subtitle' => 'Apple & Android Masterclass · Board Level Repair Training',
                'description' => 'A complete, hands-on professional training program covering Apple and Android mobile phone repair, from basic diagnostics to advanced board-level repair techniques. Built for aspiring and practicing technicians who want to master the craft with industry-standard tools and real repair scenarios.',
                'duration' => '5 Days Seminar',
                'fee' => 20000.00,
                'early_bird_fee' => 15000.00,
                'max_slots' => 30,
                'early_bird_slots' => 10,
                'enrollment_deadline' => now()->addMonths(2)->toDateString(),
                'early_bird_deadline' => now()->addWeeks(3)->toDateString(),
                'is_enrollment_open' => true,
                'is_featured' => true,
                'is_active' => true,
                'hero_badge' => 'CERTIFIED TRAINING PROGRAM',
            ]
        );

        $modules = [
            [CourseModule::CATEGORY_APPLE, 'iPhone Schematics', 'Read and interpret iPhone board schematics and wiring diagrams.'],
            [CourseModule::CATEGORY_APPLE, 'Board Diagnosis', 'Systematic iPhone motherboard diagnostics and fault isolation.'],
            [CourseModule::CATEGORY_APPLE, 'iOS Troubleshooting', 'Software-level iOS diagnostics, restores, and recovery workflows.'],
            [CourseModule::CATEGORY_APPLE, 'NAND Introduction', 'Fundamentals of NAND storage, expansion, and data recovery basics.'],
            [CourseModule::CATEGORY_APPLE, 'Face ID Introduction', 'Understanding and servicing the Face ID subsystem.'],
            [CourseModule::CATEGORY_APPLE, 'True Tone Topics', 'Display True Tone transfer and programming essentials.'],
            [CourseModule::CATEGORY_APPLE, 'Advanced Repair Techniques', 'Micro-soldering and board-level iPhone repair practice.'],
            [CourseModule::CATEGORY_ANDROID, 'Hardware Repair', 'Complete Android hardware diagnostics and component replacement.'],
            [CourseModule::CATEGORY_ANDROID, 'Chip-Level Fixes', 'Identifying and repairing damaged ICs on Android mainboards.'],
            [CourseModule::CATEGORY_ANDROID, 'EMMC', 'eMMC storage concepts, testing, and replacement workflows.'],
            [CourseModule::CATEGORY_ANDROID, 'UFS', 'Universal Flash Storage handling and repair techniques.'],
            [CourseModule::CATEGORY_ANDROID, 'Flashing', 'Professional firmware flashing and software repair tools.'],
            [CourseModule::CATEGORY_ANDROID, 'IMEI Repair Topics', 'Legal and technical overview of IMEI-related repairs and backup.'],
            [CourseModule::CATEGORY_TOOLS, 'Professional Repair Tools', 'Master the tools used in professional repair shops.'],
            [CourseModule::CATEGORY_TOOLS, 'Soldering Equipment', 'Hot air rework stations, soldering irons, and safe working practice.'],
            [CourseModule::CATEGORY_TOOLS, 'Diagnostic Equipment', 'Power supplies, multimeters, and board diagnostic instruments.'],
            [CourseModule::CATEGORY_TOOLS, 'Industry-Standard Tools', 'Work with the same equipment used by professional technicians.'],
            [CourseModule::CATEGORY_BENEFITS, 'Hands-on Training', 'Practice on real devices throughout the program.'],
            [CourseModule::CATEGORY_BENEFITS, 'Expert Instructor', 'Learn from an experienced professional repair technician.'],
            [CourseModule::CATEGORY_BENEFITS, 'Certificate of Completion', 'Receive an official TechTalk training certificate.'],
            [CourseModule::CATEGORY_BENEFITS, 'Lifetime Support', 'Ongoing technical support, subject to program terms.'],
        ];

        foreach ($modules as $index => [$category, $title, $description]) {
            CourseModule::updateOrCreate(
                ['training_program_id' => $program->id, 'title' => $title],
                [
                    'category' => $category,
                    'description' => $description,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }

        $batchStart = now()->addMonths(1)->startOfMonth();

        $batches = [
            ['BATCH-2027-A', 'Batch A — '.now()->addMonths(1)->format('F Y'), $batchStart->copy(), $batchStart->copy()->addDays(4), '9:00 AM – 5:00 PM daily'],
            ['BATCH-2027-B', 'Batch B — '.now()->addMonths(2)->format('F Y'), $batchStart->copy()->addMonth(), $batchStart->copy()->addMonth()->addDays(4), '9:00 AM – 5:00 PM daily'],
        ];

        foreach ($batches as [$code, $name, $start, $end, $schedule]) {
            TrainingBatch::updateOrCreate(
                ['code' => $code],
                [
                    'training_program_id' => $program->id,
                    'name' => $name,
                    'start_date' => $start->toDateString(),
                    'end_date' => $end->toDateString(),
                    'schedule' => $schedule,
                    'venue' => 'TechTalk Training Center, Quezon City',
                    'capacity' => 30,
                    'status' => TrainingBatch::STATUS_UPCOMING,
                    'is_accepting_enrollments' => true,
                ]
            );
        }
    }
}
