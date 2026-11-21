@props([
    'label' => null,
    'name',
    'options' => [],
    'value' => null,
    'required' => false,
    'placeholder' => null,
    'hint' => null,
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

    <div class="relative">
        <select
            id="{{ $name }}"
            name="{{ $name }}"
            @if ($required) required @endif
            class="form-input appearance-none pr-10 @error($name) border-red-500/60 @enderror"
        >
            @if ($placeholder)
                <option value="" @selected(old($name, $value) === null || old($name, $value) === '')>{{ $placeholder }}</option>
            @endif
            @foreach ($options as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected(old($name, $value) == $optionValue)>{{ $optionLabel }}</option>
            @endforeach
        </select>
        <x-icon name="chevron-down" class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-mist" />
    </div>

    @if ($hint)
        <p class="mt-1.5 text-xs text-mist/70">{{ $hint }}</p>
    @endif

    @error($name)
        <p class="mt-1.5 flex items-center gap-1.5 text-xs text-red-400">
            <x-icon name="alert-circle" class="h-3.5 w-3.5" />
            {{ $message }}
        </p>
    @enderror
</div>
