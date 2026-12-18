<x-layouts.admin :pageTitle="'User Accounts'">
    {{-- Filters --}}
    <section class="rounded-2xl border border-tech-border bg-abyss px-6 py-5">
        <div class="flex flex-col gap-4 border-b border-tech-border pb-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-display text-lg font-bold uppercase text-starlight">User Accounts</h2>
                <p class="mt-1 text-xs text-mist">Manage admin and applicant accounts.</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="btn-primary !px-5 !py-2.5 !text-sm">
                <x-icon name="user-plus" class="h-4 w-4" />
                NEW ACCOUNT
            </a>
        </div>

        <form method="GET" action="{{ route('admin.users.index') }}" class="mt-5 grid gap-4 lg:grid-cols-3 lg:items-end">
            <input type="hidden" name="per_page" value="{{ per_page() }}" />
            <div class="lg:col-span-2">
                <label for="search" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-mist">Search</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Name or email" class="form-input" />
            </div>
            <div>
                <label for="role" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-mist">Role</label>
                <select id="role" name="role" class="form-input appearance-none">
                    <option value="">All roles</option>
                    <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                    <option value="applicant" @selected(request('role') === 'applicant')>Applicant</option>
                </select>
            </div>
            <div class="flex flex-wrap items-center gap-3 lg:col-span-3">
                <button type="submit" class="btn-primary !px-5 !py-2.5 !text-sm">
                    <x-icon name="search" class="h-4 w-4" />
                    APPLY FILTERS
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn-ghost !px-5 !py-2.5 !text-sm">RESET</a>
            </div>
        </form>
    </section>

    {{-- Table --}}
    <section class="mt-6 overflow-hidden rounded-2xl border border-tech-border bg-abyss">
        <div class="overflow-x-auto">
            <table class="tech-table min-w-[820px]">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th class="text-center">Enrollments</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border {{ $user->isAdmin() ? 'border-cyan-glow/30 bg-cyan-glow/10 text-cyan-glow' : 'border-mint/30 bg-mint/10 text-mint' }} font-tech text-xs font-bold">
                                        {{ $user->initials }}
                                    </span>
                                    <span class="text-sm font-medium text-starlight">{{ $user->full_name }}</span>
                                </div>
                            </td>
                            <td class="break-email text-sm text-mist">{{ $user->email }}</td>
                            <td class="text-sm text-mist">{{ $user->contact_number ?? '—' }}</td>
                            <td>
                                <span class="badge border {{ $user->isAdmin() ? 'border-cyan-glow/30 bg-cyan-glow/10 text-cyan-glow' : 'border-mint/30 bg-mint/10 text-mint' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge border {{ $user->isActive() ? 'border-lime-pop/30 bg-lime-pop/10 text-lime-pop' : 'border-red-500/30 bg-red-500/10 text-red-400' }}">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </td>
                            <td class="text-center font-tech text-sm text-starlight">{{ $user->enrollments_count }}</td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    @if ($user->isApplicant())
                                        <a href="{{ route('admin.applicants.show', $user) }}"
                                           class="flex h-8 w-8 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-cyan-glow/50 hover:text-cyan-glow" aria-label="View applicant profile">
                                            <x-icon name="user" class="h-3.5 w-3.5" />
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                       class="flex h-8 w-8 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-cyan-glow/50 hover:text-cyan-glow" aria-label="Edit account">
                                        <x-icon name="pencil" class="h-3.5 w-3.5" />
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-sm text-mist"><div class="table-empty">No user accounts match your filters.</div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-ui.pagination :paginator="$users" label="accounts" />
    </section>
</x-layouts.admin>
