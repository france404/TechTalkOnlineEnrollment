@props([
    'paginator',
    'label' => 'results',
])

@php
    $perPageOptions = [10, 20, 50, 100];
    $currentPerPage = (int) $paginator->perPage();
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col gap-4 border-t border-tech-border px-6 py-4 text-xs text-mist sm:flex-row sm:items-center sm:justify-between']) }}>
    <div class="flex flex-wrap items-center gap-3">
        <p>Showing {{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }} of {{ $paginator->total() }} {{ $label }}</p>

        <form method="GET" action="{{ url()->current() }}" class="flex items-center gap-2">
            @foreach (request()->except(['page', 'per_page']) as $key => $value)
                @if (is_array($value))
                    @foreach ($value as $nested)
                        <input type="hidden" name="{{ $key }}[]" value="{{ $nested }}" />
                    @endforeach
                @else
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}" />
                @endif
            @endforeach

            <label for="per_page" class="whitespace-nowrap">Show</label>
            <div class="relative">
                <select
                    id="per_page"
                    name="per_page"
                    class="form-input appearance-none !w-auto !py-1.5 !pr-8 text-base sm:text-xs"
                    onchange="this.form.submit()"
                    aria-label="Results per page"
                >
                    @foreach ($perPageOptions as $option)
                        <option value="{{ $option }}" @selected($currentPerPage === $option)>{{ $option }}</option>
                    @endforeach
                </select>
                <x-icon name="chevron-down" class="pointer-events-none absolute right-2 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-mist" />
            </div>
        </form>
    </div>

    <div>
        {{ $paginator->links() }}
    </div>
</div>
