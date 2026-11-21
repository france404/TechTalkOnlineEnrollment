@props([
    'label' => null,
    'name',
    'value' => null,
    'placeholder' => null,
    'required' => false,
    'autocomplete' => 'current-password',
])

<div {{ $attributes }}
     x-data="{ visible: false }">
    @if ($label)
        <label for="{{ $name }}" class="mb-2 flex items-center gap-1.5 text-sm font-medium text-mist">
            {{ $label }}
            @if ($required)
                <span class="text-mint">*</span>
            @endif
        </label>
    @endif

    <div class="relative">
        <input
            id="{{ $name }}"
            :type="visible ? 'text' : 'password'"
            name="{{ $name }}"
            value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder }}"
            @if ($required) required @endif
            autocomplete="{{ $autocomplete }}"
            class="form-input pr-12 @error($name) border-red-500/60 @enderror"
        />
        <button type="button"
                @click="visible = ! visible"
                class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-mist transition-colors hover:text-mint"
                :aria-label="visible ? 'Hide password' : 'Show password'">
            {{-- Wrap icons so Alpine toggles the span; Lucide replaces <i> and would break x-show on the icon itself. --}}
            <span x-show="! visible" class="flex items-center justify-center">
                <x-icon name="eye" class="h-4.5 w-4.5" />
            </span>
            <span x-show="visible" x-cloak class="flex items-center justify-center">
                <x-icon name="eye-off" class="h-4.5 w-4.5" />
            </span>
        </button>
    </div>

    @error($name)
        <p class="mt-1.5 flex items-center gap-1.5 text-xs text-red-400">
            <x-icon name="alert-circle" class="h-3.5 w-3.5" />
            {{ $message }}
        </p>
    @enderror
</div>
