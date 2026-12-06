@props([
    'label' => null,
    'name',
    'type' => 'text',
    'value' => null,
    'placeholder' => null,
    'required' => false,
    'hint' => null,
    'autocomplete' => null,
    'inputmode' => null,
    'pattern' => null,
    'maxlength' => null,
    'min' => null,
    'max' => null,
    'step' => null,
    'filter' => null,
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
        <input
            id="{{ $name }}"
            type="{{ $type }}"
            name="{{ $name }}"
            value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder }}"
            @if ($required) required @endif
            @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
            @if ($inputmode || $filter === 'digits') inputmode="{{ $inputmode ?? 'numeric' }}" @endif
            @if ($pattern) pattern="{{ $pattern }}" @endif
            @if ($maxlength) maxlength="{{ $maxlength }}" @endif
            @if ($min !== null) min="{{ $min }}" @endif
            @if ($max !== null) max="{{ $max }}" @endif
            @if ($step !== null) step="{{ $step }}" @endif
            @if ($filter === 'letters')
                oninput="this.value = this.value.replace(/[^A-Za-zÀ-ÖØ-öø-ÿÑñ\s.'\-]/g, '')"
            @elseif ($filter === 'digits')
                oninput="this.value = this.value.replace(/\D/g, ''){{ $maxlength ? '.slice(0, '.$maxlength.')' : '' }}"
            @endif
            class="form-input @error($name) border-red-500/60 @enderror"
        />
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
