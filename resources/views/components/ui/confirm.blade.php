@props([
    'title',
    'message',
    'confirmLabel' => 'CONFIRM',
    'cancelLabel' => 'CANCEL',
    'tone' => 'danger',
    'submitName' => null,
    'submitValue' => null,
    'waitingTitle' => 'Please wait',
    'waitingMessage' => 'Processing your request. Do not close this page.',
])

@php
    $isDanger = $tone === 'danger';
    $dialogId = 'confirm-'.uniqid();
    $confirmClass = $isDanger
        ? 'btn-primary flex-1 !py-2.5 !text-sm !bg-none !bg-red-500 !text-starlight hover:!shadow-none'
        : 'btn-primary flex-1 !py-2.5 !text-sm';
@endphp

{{-- Teleported so the dialog is not trapped by sidebar transforms or table overflow. --}}
<div
    x-data="confirmDialog({ submitName: @js($submitName), submitValue: @js($submitValue) })"
    {{ $attributes->class('contents') }}
>
    <div x-ref="trigger" class="inline-flex w-full max-w-full sm:w-auto">
        {{ $trigger }}
    </div>

    <template x-teleport="body">
        <div
            x-show="open"
            x-cloak
            x-transition.opacity.duration.200ms
            class="fixed inset-0 z-[80] flex items-center justify-center bg-void/85 p-5 backdrop-blur-sm"
            role="dialog"
            aria-modal="true"
            aria-labelledby="{{ $dialogId }}"
            @click.self="if (!submitting) close()"
            @keydown.escape.window="if (open && !submitting) close()"
        >
            <div class="glass-panel w-full max-w-md rounded-2xl p-5 sm:p-8" @click.stop>
                <div x-show="!submitting">
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl border {{ $isDanger ? 'border-red-500/30 bg-red-500/10' : 'border-mint/30 bg-mint/10' }}">
                        <x-icon :name="$isDanger ? 'alert-triangle' : 'info'" class="h-6 w-6 {{ $isDanger ? 'text-red-400' : 'text-mint' }}" />
                    </span>
                    <h3 id="{{ $dialogId }}" class="mt-5 font-display text-xl font-bold text-starlight">{{ $title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-mist">{{ $message }}</p>
                    <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                        <button type="button" @click="close()" class="btn-ghost flex-1 !py-2.5 !text-sm">{{ $cancelLabel }}</button>
                        @isset($confirm)
                            {{ $confirm }}
                        @else
                            <button type="button" @click="submitConfirmed()" class="{{ $confirmClass }}">{{ $confirmLabel }}</button>
                        @endisset
                    </div>
                </div>

                <div x-show="submitting" x-cloak class="py-4 text-center">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-xl border border-mint/10 bg-mint/10">
                        <x-icon name="loader" class="h-7 w-7 animate-spin text-mint" />
                    </span>
                    <h3 class="mt-5 font-display text-xl font-bold text-starlight">{{ $waitingTitle }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-mist">{{ $waitingMessage }}</p>
                </div>
            </div>
        </div>
    </template>
</div>
