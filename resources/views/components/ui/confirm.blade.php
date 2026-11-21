@props([
    'title',
    'message',
    'confirmLabel' => 'CONFIRM',
    'cancelLabel' => 'CANCEL',
    'tone' => 'danger',
    'submitName' => null,
    'submitValue' => null,
])

@php
    $isDanger = $tone === 'danger';
    $dialogId = 'confirm-'.uniqid();
    $confirmClass = $isDanger
        ? 'btn-primary flex-1 !py-2.5 !text-sm !bg-none !bg-red-500 !text-starlight hover:!shadow-none'
        : 'btn-primary flex-1 !py-2.5 !text-sm';
@endphp

{{-- Teleported so the dialog is not trapped by sidebar transforms or table overflow. The captured form is submitted with requestSubmit(). --}}
<div
    x-data='{
        open: false,
        form: null,
        submitting: false,
        submitName: @js($submitName),
        submitValue: @js($submitValue),
        openDialog(event) {
            const control = event.target.closest("button, a");

            if (control && control.disabled) {
                return;
            }

            this.form = event.target.closest("form");
            this.open = true;
        },
        close() {
            this.open = false;
        },
        confirm() {
            if (this.submitting || ! this.form) {
                return;
            }

            this.form.querySelectorAll("[data-confirm-field]").forEach((field) => field.remove());

            if (this.submitName) {
                const input = document.createElement("input");
                input.type = "hidden";
                input.name = this.submitName;
                input.value = this.submitValue ?? "";
                input.setAttribute("data-confirm-field", "");
                this.form.appendChild(input);
            }

            if (! this.form.checkValidity()) {
                this.form.querySelectorAll("[data-confirm-field]").forEach((field) => field.remove());
                this.open = false;
                this.$nextTick(() => this.form.reportValidity());

                return;
            }

            this.submitting = true;
            this.form.requestSubmit();
        },
    }'
    {{ $attributes->class('contents') }}
>
    <div class="contents" @click="openDialog($event)">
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
            @click.self="close()"
            @keydown.escape.window="close()"
        >
            <div class="glass-panel w-full max-w-md rounded-2xl p-8">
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
                        <button type="button" @click="confirm()" class="{{ $confirmClass }}">{{ $confirmLabel }}</button>
                    @endisset
                </div>
            </div>
        </div>
    </template>
</div>
