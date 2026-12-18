@props([
    'accent' => 'mint',
    'offset' => 'default',
    'role' => 'guest',
])

@php
    $isCyan = $accent === 'cyan';
    $accentText = $isCyan ? 'text-cyan-glow' : 'text-mint';
    $accentBorder = $isCyan ? 'border-cyan-glow/40' : 'border-mint/40';
    $accentBg = $isCyan ? 'bg-cyan-glow/10' : 'bg-mint/10';
    $accentHover = $isCyan ? 'hover:border-cyan-glow/70 hover:text-cyan-glow' : 'hover:border-mint/70 hover:text-mint';
    $buttonShadow = $isCyan ? 'shadow-[0_0_24px_rgba(0,229,255,0.22)]' : 'shadow-mint';
    $userBubble = $isCyan ? 'bg-cyan-glow/15 text-starlight' : 'bg-mint/15 text-starlight';
    $chipClass = $isCyan
        ? 'border-cyan-glow/30 bg-cyan-glow/10 text-cyan-glow hover:bg-cyan-glow/20'
        : 'border-mint/30 bg-mint/10 text-mint hover:bg-mint/20';
    $positionClass = $offset === 'portal'
        ? 'bottom-[calc(5.75rem+env(safe-area-inset-bottom))] lg:bottom-6'
        : 'bottom-5 sm:bottom-6';
    $scopeLabel = match ($role) {
        'admin' => 'Website and admin console',
        'applicant' => 'Website and applicant portal',
        default => 'Public website only',
    };
    $welcome = match ($role) {
        'admin' => 'Ask about the public website or the admin console. I only answer questions this admin account can access.',
        'applicant' => 'Ask about the public website or your applicant portal. I only answer questions this applicant account can access.',
        default => 'Ask about the public TechTalk website, training, how to enroll, contact, or login. Sign in for dashboard help.',
    };
    $placeholder = match ($role) {
        'admin' => 'Ask about the website or admin console...',
        'applicant' => 'Ask about the website or your portal...',
        default => 'Ask about home, training, enroll, or login...',
    };
    $suggestions = match ($role) {
        'admin' => [
            'How do I enroll?',
            'How do I approve an enrollment?',
            'How do I release certificates?',
        ],
        'applicant' => [
            'How do I enroll?',
            'What is my next step?',
            'When can I download my certificate?',
        ],
        default => [
            'How do I enroll?',
            'How does login OTP work?',
            'Where are the TechTalk branches?',
        ],
    };
@endphp

<div
    {{ $attributes->merge(['class' => 'pointer-events-none fixed right-4 z-50 sm:right-6 '.$positionClass]) }}
    x-data="supportChat({
        endpoint: @js(route('support.chat')),
        csrf: @js(csrf_token()),
        suggestions: @js($suggestions),
        welcome: @js($welcome),
    })"
    data-support-chat
>
    <div
        x-show="open"
        x-cloak
        x-transition.opacity.duration.150ms
        class="pointer-events-auto mb-3 flex h-[min(32rem,calc(100dvh-8.5rem))] w-[min(22.5rem,calc(100vw-2rem))] flex-col overflow-hidden rounded-2xl border {{ $accentBorder }} bg-abyss/95 shadow-panel backdrop-blur-xl"
        role="dialog"
        aria-label="TechTalk Support"
        @keydown.escape.window="open = false"
    >
        <div class="flex items-center justify-between gap-3 border-b border-tech-border px-4 py-3">
            <div class="flex min-w-0 items-center gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border {{ $accentBorder }} {{ $accentBg }} {{ $accentText }}">
                    <x-icon name="bot" class="h-4 w-4" />
                </span>
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold text-starlight">TechTalk Support</p>
                    <p class="truncate text-[11px] text-mist">{{ $scopeLabel }}</p>
                </div>
            </div>
            <button
                type="button"
                class="flex h-8 w-8 items-center justify-center rounded-lg border border-tech-border text-mist transition-colors hover:text-starlight"
                @click="open = false"
                aria-label="Close support chat"
            >
                <x-icon name="x" class="h-4 w-4" />
            </button>
        </div>

        <div x-ref="thread" class="min-h-0 flex-1 space-y-3 overflow-y-auto px-4 py-3">
            <template x-for="(message, index) in messages" :key="index">
                <div class="flex" :class="message.role === 'user' ? 'justify-end' : 'justify-start'">
                    <p
                        class="max-w-[90%] whitespace-pre-wrap break-words rounded-2xl px-3 py-2 text-sm leading-relaxed"
                        :class="message.role === 'user' ? '{{ $userBubble }}' : 'border border-tech-border bg-carbon text-mist'"
                        x-text="message.text"
                    ></p>
                </div>
            </template>

            <p x-show="sending" class="text-xs text-mist">Looking that up...</p>
            <p x-show="error" class="text-xs text-red-400" x-text="error"></p>
        </div>

        <div class="border-t border-tech-border px-3 py-3">
            <div class="mb-2 flex flex-wrap gap-1.5">
                <template x-for="suggestion in suggestions" :key="suggestion">
                    <button
                        type="button"
                        class="rounded-full border px-2.5 py-1 text-[11px] font-medium transition-colors {{ $chipClass }}"
                        @click="askSuggestion(suggestion)"
                        x-text="suggestion"
                    ></button>
                </template>
            </div>

            <form class="flex items-end gap-2" @submit.prevent="send()">
                <label class="sr-only" for="support-chat-message">Ask a workflow question</label>
                <textarea
                    id="support-chat-message"
                    x-ref="input"
                    x-model="draft"
                    rows="2"
                    maxlength="500"
                    class="form-input min-h-11 flex-1 resize-none !py-2 text-base sm:text-sm"
                    placeholder="{{ $placeholder }}"
                    @keydown.enter.prevent="if (! $event.shiftKey) send()"
                ></textarea>
                <button
                    type="submit"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border {{ $accentBorder }} {{ $accentBg }} {{ $accentText }} transition-colors disabled:opacity-50"
                    :disabled="sending || draft.trim() === ''"
                    aria-label="Send question"
                >
                    <x-icon name="send" class="h-4 w-4" />
                </button>
            </form>
        </div>
    </div>

    <button
        type="button"
        class="pointer-events-auto ml-auto flex h-14 w-14 items-center justify-center rounded-full border {{ $accentBorder }} {{ $accentBg }} {{ $accentText }} {{ $buttonShadow }} transition-all {{ $accentHover }}"
        @click="toggle()"
        :aria-expanded="open.toString()"
        aria-label="Open TechTalk Support"
    >
        <span x-show="! open">
            <x-icon name="message-circle" class="h-6 w-6" />
        </span>
        <span x-show="open" x-cloak>
            <x-icon name="x" class="h-5 w-5" />
        </span>
    </button>
</div>
