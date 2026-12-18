@props([
    'items' => [],
    'accent' => 'cyan',
])

@php
    /** @var list<array{label: string, url: string|null}> $items */
    $linkClass = $accent === 'mint'
        ? 'text-mint transition-colors hover:text-starlight'
        : 'text-cyan-glow transition-colors hover:text-starlight';
@endphp

@if (count($items) > 0)
    <nav {{ $attributes->class('min-w-0') }} aria-label="Breadcrumb">
        <ol class="tech-label flex min-w-0 flex-wrap items-center gap-x-1.5 gap-y-1 text-mist/70">
            @foreach ($items as $index => $item)
                <li class="inline-flex max-w-full min-w-0 items-center gap-1.5">
                    @if ($index > 0)
                        <x-icon name="chevron-right" class="h-3 w-3 shrink-0 text-mist/40" />
                    @endif

                    @if (! empty($item['url']))
                        <a href="{{ $item['url'] }}" class="{{ $linkClass }} max-w-full break-words">{{ $item['label'] }}</a>
                    @else
                        <span class="min-w-0 break-words text-mist" aria-current="page">{{ $item['label'] }}</span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
