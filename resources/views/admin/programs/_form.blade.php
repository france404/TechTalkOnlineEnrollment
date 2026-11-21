{{-- Shared program form fields (used by create + edit) --}}
<fieldset>
    <legend class="tech-label text-mint">Program Details</legend>
    <div class="mt-5 grid gap-5 sm:grid-cols-2">
        <x-ui.input label="Title" name="title" required :value="$program?->title" placeholder="Mobile Phone Repair Expert Training" class="sm:col-span-2" />
        <x-ui.input label="Slug" name="slug" required :value="$program?->slug" placeholder="mobile-phone-repair-training" hint="URL-friendly identifier — letters, numbers, dashes." class="sm:col-span-2" />
        <x-ui.input label="Subtitle" name="subtitle" :value="$program?->subtitle" placeholder="Apple & Android Masterclass + Board Level Repair" class="sm:col-span-2" />
        <x-ui.input label="Duration" name="duration" required :value="$program?->duration" placeholder="5 Days Seminar" />
        <x-ui.input label="Hero Badge" name="hero_badge" :value="$program?->hero_badge" placeholder="e.g. Most Enrolled Training" />
        <x-ui.textarea label="Description" name="description" :value="$program?->description" rows="4" class="sm:col-span-2" />
    </div>
</fieldset>

<fieldset class="mt-8">
    <legend class="tech-label text-mint">Fees & Slots</legend>
    <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <x-ui.input label="Regular Fee (PHP)" name="fee" type="number" required :value="$program?->fee" placeholder="20000" />
        <x-ui.input label="Early Bird Fee (PHP)" name="early_bird_fee" type="number" required :value="$program?->early_bird_fee" placeholder="15000" />
        <x-ui.input label="Max Slots" name="max_slots" type="number" required :value="$program?->max_slots" placeholder="30" />
        <x-ui.input label="Early Bird Slots" name="early_bird_slots" type="number" required :value="$program?->early_bird_slots" placeholder="10" />
        <x-ui.input label="Enrollment Deadline" name="enrollment_deadline" type="date" :value="$program?->enrollment_deadline?->format('Y-m-d')" />
        <x-ui.input label="Early Bird Deadline" name="early_bird_deadline" type="date" :value="$program?->early_bird_deadline?->format('Y-m-d')" />
    </div>
</fieldset>

<fieldset class="mt-8">
    <legend class="tech-label text-mint">Visibility</legend>
    <div class="mt-5 grid gap-4 sm:grid-cols-3">
        <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-tech-border bg-void/50 px-5 py-4 transition-colors hover:border-mint/40">
            <input type="hidden" name="is_enrollment_open" value="0" />
            <input type="checkbox" name="is_enrollment_open" value="1" @checked(old('is_enrollment_open', (bool) ($program?->is_enrollment_open ?? false)))
                   class="mt-0.5 h-4 w-4 shrink-0 cursor-pointer appearance-none rounded border border-tech-border bg-void checked:border-mint checked:bg-mint" />
            <span>
                <span class="block text-sm font-semibold text-starlight">Open for enrollment</span>
                <span class="mt-0.5 block text-xs text-mist">Applicants can select this program in the wizard.</span>
            </span>
        </label>
        <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-tech-border bg-void/50 px-5 py-4 transition-colors hover:border-mint/40">
            <input type="hidden" name="is_featured" value="0" />
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', (bool) ($program?->is_featured ?? false)))
                   class="mt-0.5 h-4 w-4 shrink-0 cursor-pointer appearance-none rounded border border-tech-border bg-void checked:border-mint checked:bg-mint" />
            <span>
                <span class="block text-sm font-semibold text-starlight">Featured</span>
                <span class="mt-0.5 block text-xs text-mist">Pinned first on the public site and used for pricing display.</span>
            </span>
        </label>
        <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-tech-border bg-void/50 px-5 py-4 transition-colors hover:border-mint/40">
            <input type="hidden" name="is_active" value="0" />
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', (bool) ($program?->is_active ?? true)))
                   class="mt-0.5 h-4 w-4 shrink-0 cursor-pointer appearance-none rounded border border-tech-border bg-void checked:border-mint checked:bg-mint" />
            <span>
                <span class="block text-sm font-semibold text-starlight">Active</span>
                <span class="mt-0.5 block text-xs text-mist">Visible on the public website.</span>
            </span>
        </label>
    </div>
</fieldset>

<fieldset class="mt-8">
    <legend class="tech-label text-mint">Program Image (optional)</legend>
    <div class="mt-5">
        <x-ui.file-upload name="image" accept=".jpg,.jpeg,.png,.webp"
                          hint="Shown on the public training page · JPG, JPEG, PNG, or WebP · max 4MB" />
        @if ($program?->image_path)
            <div class="mt-3 flex items-center gap-3 rounded-xl border border-tech-border bg-void/50 px-4 py-3">
                <x-icon name="image" class="h-4.5 w-4.5 text-mint" />
                <p class="text-xs text-mist">Current image: <span class="text-starlight">{{ basename($program->image_path) }}</span> — upload a new file to replace it.</p>
            </div>
        @endif
    </div>
</fieldset>
