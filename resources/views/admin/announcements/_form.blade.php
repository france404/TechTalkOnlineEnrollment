{{-- Shared announcement form fields (used by create + edit) --}}
<div class="grid gap-5">
    <x-ui.input label="Title" name="title" required :value="$announcement?->title" placeholder="New Training Batch Starting February 2026" />
    <x-ui.textarea label="Content" name="content" required :value="$announcement?->content" rows="10"
                   placeholder="Write the announcement shown on the applicant dashboard…" />
</div>

<div class="mt-6">
    <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-tech-border bg-void/50 px-5 py-4 transition-colors hover:border-mint/40">
        <input type="hidden" name="is_published" value="0" />
        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', (bool) ($announcement?->is_published ?? false)))
               class="mt-0.5 h-4 w-4 shrink-0 cursor-pointer appearance-none rounded border border-tech-border bg-void checked:border-mint checked:bg-mint" />
        <span>
            <span class="block text-sm font-semibold text-starlight">Publish immediately</span>
            <span class="mt-0.5 block text-xs text-mist">Published announcements are visible on the applicant dashboard right away.</span>
        </span>
    </label>
</div>
