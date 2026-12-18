@php
    $flashMessages = [];

    if (session('success')) {
        $flashMessages[] = ['type' => 'success', 'message' => session('success')];
    }
    if (session('error')) {
        $flashMessages[] = ['type' => 'error', 'message' => session('error')];
    }
    if (session('warning')) {
        $flashMessages[] = ['type' => 'warning', 'message' => session('warning')];
    }
    if (session('info')) {
        $flashMessages[] = ['type' => 'info', 'message' => session('info')];
    }
    if (session('status')) {
        $flashMessages[] = ['type' => 'info', 'message' => session('status')];
    }
@endphp

@if ($flashMessages !== [])
    <div
        x-data="{ open: true }"
        x-show="open"
        x-cloak
        x-transition.opacity.duration.200ms
        class="fixed inset-0 z-[100] flex items-center justify-center bg-void/85 p-5 backdrop-blur-sm"
        role="dialog"
        aria-modal="true"
        aria-labelledby="flash-dialog-title"
        @click.self="open = false"
        @keydown.escape.window="open = false"
    >
        <div class="glass-panel w-full max-w-md rounded-2xl p-5 sm:p-8">
            @foreach ($flashMessages as $flash)
                @php
                    [$title, $iconName, $iconWrap] = match ($flash['type']) {
                        'success' => ['Success', 'check-circle-2', 'border-mint/30 bg-mint/10 text-mint'],
                        'error' => ['Something went wrong', 'alert-triangle', 'border-red-500/30 bg-red-500/10 text-red-400'],
                        'warning' => ['Please review', 'alert-circle', 'border-amber-500/30 bg-amber-500/10 text-amber-400'],
                        default => ['Notice', 'info', 'border-cyan-glow/30 bg-cyan-glow/10 text-cyan-glow'],
                    };
                @endphp
                <div @class(['mt-6 border-t border-tech-border pt-6' => ! $loop->first])>
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl border {{ $iconWrap }}">
                        <x-icon :name="$iconName" class="h-6 w-6" />
                    </span>
                    <h3 @if ($loop->first) id="flash-dialog-title" @endif class="mt-5 font-display text-xl font-bold text-starlight">{{ $title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-mist">{{ $flash['message'] }}</p>
                </div>
            @endforeach

            <button type="button" @click="open = false" class="btn-primary mt-7 w-full !py-2.5 !text-sm" autofocus>
                OK
            </button>
        </div>
    </div>
@endif
