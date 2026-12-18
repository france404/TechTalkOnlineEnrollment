<x-layouts.admin :pageTitle="'Email outbox'">
    <div
        class="space-y-5"
        x-data="emailOutbox({
            messagesUrl: @js(route('admin.testing.email-outbox.messages')),
            clearUrl: @js(route('admin.testing.email-outbox.clear')),
            csrf: @js(csrf_token()),
            initialMessages: @js($initialMessages),
        })"
    >
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="font-display text-xl font-bold uppercase text-starlight">Email outbox</h2>
                <p class="mt-1 flex flex-wrap items-center gap-2 text-xs text-mist">
                    <span>Dev inbox for captured portal mail (OTP, enrollment, payment). Captured here and sent via SMTP.</span>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-mint/30 bg-mint/10 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-mint">
                        <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-mint"></span>
                        Live
                    </span>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="button"
                        class="btn-outline !px-4 !py-2 !text-xs"
                        @click="clearInbox()"
                        :disabled="messages.length === 0 || clearing">
                    <x-icon name="trash-2" class="h-3.5 w-3.5" />
                    CLEAR
                </button>
            </div>
        </div>

        <section class="rounded-2xl border border-cyan-glow/25 bg-cyan-glow/5 px-5 py-4">
            <div class="flex items-start gap-3">
                <x-icon name="inbox" class="mt-0.5 h-5 w-5 shrink-0 text-cyan-glow" />
                <p class="text-xs text-mist">
                    Outbox is active and updates in realtime. Messages are also sent via
                    <span class="font-mono text-starlight">{{ $mailer }}</span>
                    (including test Gmail accounts). Copies stay in cache until clear or app cache flush.
                </p>
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-tech-border bg-abyss">
            <div class="grid min-h-[32rem] lg:grid-cols-[minmax(16rem,22rem)_minmax(0,1fr)]">
                <aside class="flex min-h-[16rem] flex-col border-b border-tech-border lg:min-h-0 lg:border-b-0 lg:border-r">
                    <div class="flex items-center justify-between border-b border-tech-border px-4 py-3">
                        <div class="flex items-center gap-2">
                            <p class="text-sm font-semibold text-starlight">Inbox</p>
                            <span class="rounded-full bg-cyan-glow/15 px-2 py-0.5 text-[10px] font-bold text-cyan-glow"
                                  x-text="messages.length"></span>
                        </div>
                        <span class="text-[10px] uppercase tracking-wider text-mist/60" x-show="polling">Polling…</span>
                    </div>

                    <div class="flex-1 overflow-y-auto">
                        <template x-if="messages.length === 0">
                            <p class="px-4 py-10 text-center text-xs text-mist/70">
                                No messages yet. Trigger a portal email (login OTP, enrollment/payment status)
                                or send a test notification below.
                            </p>
                        </template>

                        <template x-for="message in messages" :key="message.id">
                            <button type="button"
                                    class="w-full border-b border-tech-border/60 px-4 py-3 text-left transition-colors hover:bg-void/60"
                                    :class="selectedId === message.id ? 'bg-cyan-glow/10' : ''"
                                    @click="select(message.id)">
                                <p class="break-words text-sm font-semibold text-starlight" x-text="message.subject"></p>
                                <p class="mt-1 break-email text-xs text-mist" x-text="(message.to || []).join(', ') || 'No recipients'"></p>
                                <p class="mt-1 text-[10px] uppercase tracking-wider text-mist/60" x-text="formatTime(message.sent_at)"></p>
                            </button>
                        </template>
                    </div>
                </aside>

                <div class="flex min-h-[20rem] flex-col bg-void/40">
                    <template x-if="!selected">
                        <div class="flex flex-1 flex-col items-center justify-center gap-3 px-6 py-16 text-center">
                            <div class="flex h-16 w-16 items-center justify-center rounded-2xl border border-cyan-glow/30 bg-cyan-glow/10 text-cyan-glow">
                                <x-icon name="mail-open" class="h-8 w-8" />
                            </div>
                            <p class="max-w-sm text-sm text-mist">
                                Select a message. Open an item from the inbox to read the HTML body
                                (includes OTP codes and status updates).
                            </p>
                        </div>
                    </template>

                    <template x-if="selected">
                        <div class="flex min-h-0 flex-1 flex-col">
                            <div class="border-b border-tech-border px-5 py-4">
                                <p class="font-display text-lg font-bold text-starlight" x-text="selected.subject"></p>
                                <dl class="mt-3 grid gap-1 text-xs text-mist">
                                    <div class="flex min-w-0 gap-2">
                                        <dt class="w-12 shrink-0 font-semibold text-mist/70">From</dt>
                                        <dd class="min-w-0 break-email" x-text="(selected.from || []).join(', ') || '—'"></dd>
                                    </div>
                                    <div class="flex min-w-0 gap-2">
                                        <dt class="w-12 shrink-0 font-semibold text-mist/70">To</dt>
                                        <dd class="min-w-0 break-email" x-text="(selected.to || []).join(', ') || '—'"></dd>
                                    </div>
                                    <div class="flex min-w-0 gap-2" x-show="(selected.cc || []).length">
                                        <dt class="w-12 shrink-0 font-semibold text-mist/70">Cc</dt>
                                        <dd class="min-w-0 break-email" x-text="(selected.cc || []).join(', ')"></dd>
                                    </div>
                                    <div class="flex gap-2">
                                        <dt class="w-12 shrink-0 font-semibold text-mist/70">Sent</dt>
                                        <dd x-text="formatTime(selected.sent_at)"></dd>
                                    </div>
                                </dl>
                            </div>
                            <iframe
                                class="min-h-[22rem] w-full flex-1 bg-white"
                                sandbox=""
                                title="Email HTML preview"
                                :srcdoc="previewHtml(selected)"
                            ></iframe>
                        </div>
                    </template>
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-tech-border bg-abyss px-6 py-6" x-data="{ open: false }">
            <button type="button" class="flex w-full items-center justify-between gap-3 text-left" @click="open = !open">
                <div>
                    <p class="tech-label text-mint">Send test email</p>
                    <p class="mt-1 text-xs text-mist">
                        Push a sample notification to
                        <span class="break-email text-starlight">{{ auth()->user()->email }}</span>
                        — it will appear in this outbox and go out via SMTP.
                    </p>
                </div>
                <span class="inline-flex transition-transform duration-200" :class="open ? 'rotate-180' : ''">
                    <x-icon name="chevron-down" class="h-4 w-4 text-mist" />
                </span>
            </button>

            <form method="POST" action="{{ route('admin.testing.email-outbox.send') }}" class="mt-5 max-w-xl space-y-4" x-show="open" x-cloak>
                @csrf
                <x-ui.select
                    label="Notification type"
                    name="type"
                    required
                    placeholder="Select notification"
                    :value="old('type')"
                    :options="$notificationTypes"
                />
                <button type="submit" class="btn-primary !px-5 !py-2.5 !text-sm">
                    <x-icon name="mail" class="h-4 w-4" />
                    SEND TEST EMAIL
                </button>
            </form>
        </section>
    </div>
</x-layouts.admin>
