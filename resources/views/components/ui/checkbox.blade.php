@props([
    'label' => null,
    'name',
    'checked' => false,
    'hint' => null,
])

<label class="group flex cursor-pointer items-start gap-3" {{ $attributes }}>
    <input
        type="checkbox"
        name="{{ $name }}"
        value="1"
        @checked(old($name, $checked))
        class="mt-0.5 h-4 w-4 shrink-0 cursor-pointer appearance-none rounded border border-tech-border bg-void checked:border-mint checked:bg-mint focus:outline-none focus:ring-2 focus:ring-mint/30"
    />
    <span>
        @if ($label)
            <span class="text-sm text-starlight">{{ $label }}</span>
        @endif
        @if ($hint)
            <span class="block text-xs text-mist/70">{{ $hint }}</span>
        @endif
    </span>
    @error($name)
        <span class="ml-auto text-xs text-red-400">{{ $message }}</span>
    @enderror
</label>
