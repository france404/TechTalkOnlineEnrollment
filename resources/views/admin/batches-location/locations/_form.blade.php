{{-- Shared training location form fields (used by create + edit) --}}
<div class="grid gap-5 sm:grid-cols-2">
    <x-ui.input label="Location Name" name="name" required :value="$location?->name" placeholder="TechTalk Quezon City Center" class="sm:col-span-2" />
    <x-ui.select label="Region" name="region" required placeholder="Select region"
                 :value="$location?->region"
                 :options="$regions" />
    <div class="sm:col-span-2">
        <x-ui.textarea label="Address" name="address" :value="$location?->address" rows="3"
                       placeholder="Building, street, city, province" />
    </div>
</div>

<div class="mt-6">
    <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-tech-border bg-void/50 px-5 py-4 transition-colors hover:border-mint/40">
        <input type="hidden" name="is_active" value="0" />
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', (bool) ($location?->is_active ?? true)))
               class="mt-0.5 h-4 w-4 shrink-0 cursor-pointer appearance-none rounded border border-tech-border bg-void checked:border-mint checked:bg-mint" />
        <span>
            <span class="block text-sm font-semibold text-starlight">Active location</span>
            <span class="mt-0.5 block text-xs text-mist">Inactive locations stay in records but are marked as unavailable.</span>
        </span>
    </label>
</div>
