{{-- Shared tool form fields (used by create + edit) --}}
<div class="grid gap-5 sm:grid-cols-2">
    <x-ui.input label="Tool Name" name="name" required :value="$tool?->name" placeholder="Soldering Station" class="sm:col-span-2" />
    <div class="sm:col-span-2">
        <x-ui.textarea label="Description" name="description" :value="$tool?->description" rows="3"
                       placeholder="Short details shown on the public Tools page." />
    </div>
    <x-ui.input label="Price (PHP)" name="price" type="number" required min="0" step="0.01" :value="$tool?->price" placeholder="1500" />
    <x-ui.input label="Stock" name="stock" type="number" required min="0" step="1" :value="$tool?->stock" placeholder="10" />
</div>

<div class="mt-8">
    <x-ui.file-upload
        name="image"
        accept=".jpg,.jpeg,.png,.webp"
        :required="! $tool?->exists"
        hint="JPG, JPEG, PNG, or WebP · max 4MB"
    />
    @if ($tool?->image_path)
        <div class="mt-3 overflow-hidden rounded-xl border border-tech-border bg-void/50">
            <img src="{{ $tool->image_url }}" alt="{{ $tool->name }}" class="h-40 w-full object-contain bg-void" />
            <p class="px-4 py-3 text-xs text-mist">Current image: <span class="text-starlight">{{ basename($tool->image_path) }}</span> — upload a new file to replace it.</p>
        </div>
    @endif
</div>

<div class="mt-6">
    <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-tech-border bg-void/50 px-5 py-4 transition-colors hover:border-mint/40">
        <input type="hidden" name="is_active" value="0" />
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', (bool) ($tool?->is_active ?? true)))
               class="mt-0.5 h-4 w-4 shrink-0 cursor-pointer appearance-none rounded border border-tech-border bg-void checked:border-mint checked:bg-mint" />
        <span>
            <span class="block text-sm font-semibold text-starlight">Active</span>
            <span class="mt-0.5 block text-xs text-mist">Visible on the homepage Tools section and the public Tools page.</span>
        </span>
    </label>
</div>
