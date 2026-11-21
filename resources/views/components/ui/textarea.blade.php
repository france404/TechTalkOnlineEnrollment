@props([
    'label' => null,
    'name',
    'value' => null,
    'required' => false,
    'placeholder' => null,
    'rows' => 4,
])

<div {{ $attributes }}>
    @if ($label)
        <label for="{{ $name }}" class="mb-2 flex items-center gap-1.5 text-sm font-medium text-mist">
            {{ $label }}
            @if ($required)
                <span class="text-mint">*</span>
            @endif
        </label>
    @endif

    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        @if ($required) required @endif
        class="form-input resize-y @error($name) border-red-500/60 @enderror"
    >{{ old($name, $value) }}</textarea>

    @error($name)
        <p class="mt-1.5 flex items-center gap-1.5 text-xs text-red-400">
            <x-icon name="alert-circle" class="h-3.5 w-3.5" />
            {{ $message }}
        </p>
    @enderror
</div>
