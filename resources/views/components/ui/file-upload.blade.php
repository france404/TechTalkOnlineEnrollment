@props([
    'label' => null,
    'name',
    'accept' => '.jpg,.jpeg,.png,.pdf',
    'required' => false,
    'hint' => null,
    'existing' => null,
])

<div {{ $attributes }}
     x-data="fileUpload({
        name: '{{ $name }}',
        existing: @json($existing)
     })">
    @if ($label)
        <label class="mb-2 flex items-center gap-1.5 text-sm font-medium text-mist">
            {{ $label }}
            @if ($required)
                <span class="text-mint">*</span>
            @endif
        </label>
    @endif

    <div class="relative">
        <input type="file"
               id="{{ $name }}-input"
               name="{{ $name }}"
               accept="{{ $accept }}"
               @if ($required) required @endif
               class="hidden"
               @change="handleFile($event)" />

        <button type="button"
                @click="$el.previousElementSibling.click()"
                class="flex w-full items-center gap-4 rounded-lg border border-dashed border-tech-border bg-void/60 px-4 py-4 text-left transition-all duration-200 hover:border-mint/50 hover:bg-mint/5 @error($name) border-red-500/60 @enderror">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-mint/30 bg-mint/10">
                <x-icon name="upload-cloud" class="h-5 w-5 text-mint" />
            </span>
            <span class="min-w-0 flex-1">
                <span class="block break-words text-sm font-medium text-starlight" x-text="fileName || 'Click to upload or drag a file here'"></span>
                <span class="block text-xs text-mist/70" x-text="fileMeta || '{{ $hint }}'"></span>
            </span>
            <span x-show="fileName" x-cloak class="text-mint">
                <x-icon name="check-circle-2" class="h-5 w-5" />
            </span>
        </button>

        {{-- Image preview --}}
        <div x-show="previewUrl" x-cloak class="mt-3 overflow-hidden rounded-lg border border-tech-border">
            <img :src="previewUrl" alt="File preview" class="max-h-48 w-full object-contain bg-void" />
        </div>
    </div>

    @error($name)
        <p class="mt-1.5 flex items-center gap-1.5 text-xs text-red-400">
            <x-icon name="alert-circle" class="h-3.5 w-3.5" />
            {{ $message }}
        </p>
    @enderror

    @if ($errors->has($name) === false && old($name) === null)
        <template x-if="false"></template>
    @endif
</div>
