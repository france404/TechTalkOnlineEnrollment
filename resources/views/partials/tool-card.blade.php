<article class="neon-card flex h-full flex-col overflow-hidden rounded-2xl">
    <div class="relative aspect-[4/3] overflow-hidden bg-void">
        <img src="{{ $tool->image_url }}" alt="{{ $tool->name }}" class="h-full w-full object-cover" />
        @unless ($tool->isInStock())
            <span class="absolute left-3 top-3 rounded-full bg-void/90 px-3 py-1 text-[11px] font-semibold uppercase tracking-wide text-mist">
                Out of stock
            </span>
        @endunless
    </div>
    <div class="flex flex-1 flex-col px-5 py-5">
        <h3 class="font-display text-lg font-bold uppercase tracking-wide text-starlight">{{ $tool->name }}</h3>
        @if ($tool->description)
            <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-mist">{{ $tool->description }}</p>
        @endif
        <div class="mt-4 flex items-end justify-between gap-3">
            <p class="font-display text-xl font-bold text-mint">PHP {{ number_format((float) $tool->price, 2) }}</p>
            <p class="text-xs font-semibold uppercase tracking-wide {{ $tool->isInStock() ? 'text-cyan-glow' : 'text-mist' }}">
                {{ $tool->isInStock() ? number_format($tool->stock).' in stock' : 'Out of stock' }}
            </p>
        </div>
        <a href="{{ route('public.contact', ['tool' => $tool->name]) }}" class="btn-outline mt-5 w-full !py-2.5 !text-sm">
            <x-icon name="message-circle" class="h-4 w-4" />
            INQUIRE
        </a>
    </div>
</article>
