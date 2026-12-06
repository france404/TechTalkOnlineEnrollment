<x-layouts.admin :pageTitle="'Notifications'">
    <section class="rounded-2xl border border-tech-border bg-abyss">
        <div class="flex flex-col gap-4 border-b border-tech-border px-4 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div class="min-w-0">
                <h2 class="font-display text-lg font-bold uppercase text-starlight">Notifications</h2>
                <p class="mt-1 text-xs text-mist">New enrollments, payment proofs, and system alerts.</p>
            </div>
            @php
                $hasUnreadNotifications = auth()->user()->unreadNotifications()->exists();
            @endphp
            <form method="POST" action="{{ route('admin.notifications.read-all') }}" class="w-full sm:w-auto">
                @csrf
                <x-ui.confirm
                    title="Mark all notifications as read?"
                    message="Unread badges will be cleared. You can still open each notification afterward."
                    confirm-label="MARK ALL AS READ"
                    cancel-label="CANCEL"
                    tone="primary"
                >
                    <x-slot:trigger>
                        <button type="button" class="btn-outline w-full !px-5 !py-2.5 !text-sm sm:w-auto disabled:cursor-not-allowed disabled:opacity-40"
                                @disabled(! $hasUnreadNotifications)>
                            <x-icon name="check-check" class="h-4 w-4" />
                            <span class="sm:hidden">MARK ALL READ</span>
                            <span class="hidden sm:inline">MARK ALL AS READ</span>
                        </button>
                    </x-slot:trigger>
                </x-ui.confirm>
            </form>
        </div>

        <div class="divide-y divide-tech-border/60">
            @forelse ($notifications as $notification)
                @php
                    $isUnread = $notification->read_at === null;
                    $readUrl = route('admin.notifications.read', $notification->id);
                @endphp
                <a href="{{ $readUrl }}"
                   class="flex items-start gap-4 px-6 py-5 transition-colors duration-200 hover:bg-cyan-glow/[0.03] {{ $isUnread ? 'bg-cyan-glow/[0.02]' : '' }}">
                    <span class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border {{ $isUnread ? 'border-cyan-glow/40 bg-cyan-glow/10' : 'border-tech-border bg-void' }}">
                        <x-icon name="{{ $notification->data['icon'] ?? 'bell' }}" class="h-5 w-5 {{ $isUnread ? 'text-cyan-glow' : 'text-mist' }}" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="flex flex-wrap items-center gap-2 text-sm font-semibold {{ $isUnread ? 'text-starlight' : 'text-mist' }}">
                            {{ $notification->data['title'] ?? 'Notification' }}
                            @if ($isUnread)
                                <span class="rounded-full bg-cyan-glow px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-void">NEW</span>
                            @endif
                        </p>
                        <p class="mt-1 text-xs leading-relaxed text-mist">{{ $notification->data['message'] ?? '' }}</p>
                        <p class="mt-1.5 flex items-center gap-1.5 text-[11px] text-mist/60">
                            <x-icon name="clock" class="h-3 w-3" />
                            {{ $notification->created_at->diffForHumans() }}
                        </p>
                    </div>
                    <x-icon name="chevron-right" class="mt-2 h-4 w-4 shrink-0 text-mist/50" />
                </a>
            @empty
                <div class="py-16 text-center">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-tech-border bg-void">
                        <x-icon name="bell-off" class="h-6 w-6 text-mist" />
                    </span>
                    <p class="mt-4 font-display text-base font-bold text-starlight">No notifications yet</p>
                    <p class="mt-1.5 text-sm text-mist">New applications and payment proofs will show up here.</p>
                </div>
            @endforelse
        </div>

        <x-ui.pagination :paginator="$notifications" label="notifications" />
    </section>
</x-layouts.admin>
