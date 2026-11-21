{{-- Shared batch form fields (used by create + edit) --}}
<fieldset>
    <legend class="tech-label text-mint">Batch Details</legend>
    <div class="mt-5 grid gap-5 sm:grid-cols-2">
        <x-ui.select label="Training Program" name="training_program_id" required :value="$batch?->training_program_id" placeholder="Select a program"
                     :options="$programs->pluck('title', 'id')" class="sm:col-span-2"
                     hint="The program this batch delivers." />
        <x-ui.input label="Batch Name" name="name" required :value="$batch?->name" placeholder="Batch 1 — January 2026" />
        <x-ui.input label="Batch Code" name="code" required :value="$batch?->code" placeholder="MPR-2026-01" hint="Letters, numbers, dashes — must be unique." />
    </div>
</fieldset>

<fieldset class="mt-8">
    <legend class="tech-label text-mint">Schedule</legend>
    <div class="mt-5 grid gap-5 sm:grid-cols-2">
        <x-ui.input label="Start Date" name="start_date" type="date" required :value="$batch?->start_date?->format('Y-m-d')" />
        <x-ui.input label="End Date" name="end_date" type="date" required :value="$batch?->end_date?->format('Y-m-d')" />
        <x-ui.input label="Schedule Notes" name="schedule" :value="$batch?->schedule" placeholder="Mon–Fri · 9:00 AM – 4:00 PM" class="sm:col-span-2"
                    hint="Shown to applicants on the schedules page." />
        <x-ui.input label="Venue" name="venue" :value="$batch?->venue" placeholder="TechTalk Training Center, Room 2" class="sm:col-span-2" />
    </div>
</fieldset>

<fieldset class="mt-8">
    <legend class="tech-label text-mint">Capacity & Status</legend>
    <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        <x-ui.input label="Capacity" name="capacity" type="number" required :value="$batch?->capacity" placeholder="30" />
        <x-ui.select label="Status" name="status" required :value="$batch?->status ?? 'upcoming'" :options="[
            'upcoming' => 'Upcoming',
            'ongoing' => 'Ongoing',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
        ]" />
        <div class="flex items-end">
            <label class="flex w-full cursor-pointer items-start gap-3 rounded-xl border border-tech-border bg-void/50 px-5 py-4 transition-colors hover:border-mint/40">
                <input type="hidden" name="is_accepting_enrollments" value="0" />
                <input type="checkbox" name="is_accepting_enrollments" value="1" @checked(old('is_accepting_enrollments', (bool) ($batch?->is_accepting_enrollments ?? false)))
                       class="mt-0.5 h-4 w-4 shrink-0 cursor-pointer appearance-none rounded border border-tech-border bg-void checked:border-mint checked:bg-mint" />
                <span>
                    <span class="block text-sm font-semibold text-starlight">Accepting enrollments</span>
                    <span class="mt-0.5 block text-xs text-mist">Admins can assign approved enrollments to this batch.</span>
                </span>
            </label>
        </div>
    </div>
</fieldset>
