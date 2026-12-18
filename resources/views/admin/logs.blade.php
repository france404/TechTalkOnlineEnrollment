<x-layouts.admin :pageTitle="'Activity Logs'">
    {{-- Filters --}}
    <section class="rounded-2xl border border-tech-border bg-abyss px-6 py-5">
        <div class="flex flex-col gap-4 border-b border-tech-border pb-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-display text-lg font-bold uppercase text-starlight">Activity Logs</h2>
                <p class="mt-1 text-xs text-mist">Audit trail of every important action in the system.</p>
            </div>
            <span class="tech-label text-mist">Newest first</span>
        </div>

        <form method="GET" action="{{ route('admin.logs.index') }}" class="mt-5 grid gap-4 lg:grid-cols-3 lg:items-end">
            <input type="hidden" name="per_page" value="{{ per_page() }}" />
            <div class="lg:col-span-2">
                <label for="search" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-mist">Search</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Description, action, or user" class="form-input" />
            </div>
            <div>
                <label for="action" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-mist">Action</label>
                <select id="action" name="action" class="form-input appearance-none">
                    <option value="">All actions</option>
                    @foreach ($actions as $action)
                        <option value="{{ $action }}" @selected(request('action') === $action)>{{ str_replace('_', ' ', $action) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-wrap items-center gap-3 lg:col-span-3">
                <button type="submit" class="btn-primary !px-5 !py-2.5 !text-sm">
                    <x-icon name="search" class="h-4 w-4" />
                    APPLY FILTERS
                </button>
                <a href="{{ route('admin.logs.index') }}" class="btn-ghost !px-5 !py-2.5 !text-sm">RESET</a>
            </div>
        </form>
    </section>

    {{-- Table --}}
    <section class="mt-6 overflow-hidden rounded-2xl border border-tech-border bg-abyss">
        <div class="overflow-x-auto">
            <table class="tech-table min-w-[880px]">
                <thead>
                    <tr>
                        <th>When</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Description</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td>
                                <p class="text-sm text-starlight">{{ $log->created_at->format('M j, Y') }}</p>
                                <p class="mt-0.5 text-xs text-mist">{{ $log->created_at->format('g:i:s A') }}</p>
                            </td>
                            <td>
                                @if ($log->user)
                                    <a href="{{ route('admin.users.edit', $log->user) }}" class="text-sm font-medium transition-colors hover:text-mint">
                                        {{ $log->user->full_name }}
                                    </a>
                                    <p class="mt-0.5 break-email text-xs text-mist">{{ $log->user->email }}</p>
                                @else
                                    <span class="text-sm text-mist">System</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge border border-cyan-glow/30 bg-cyan-glow/10 text-cyan-glow">{{ str_replace('_', ' ', $log->action) }}</span>
                            </td>
                            <td class="max-w-md text-sm text-mist">{{ $log->description }}</td>
                            <td class="font-tech text-xs tracking-wider text-mist">{{ $log->ip_address ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-sm text-mist"><div class="table-empty">No activity logs match your filters.</div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-ui.pagination :paginator="$logs" label="log entries" />
    </section>
</x-layouts.admin>
