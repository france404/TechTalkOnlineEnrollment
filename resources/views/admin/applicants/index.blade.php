<x-layouts.admin :pageTitle="'Applicants'">
    {{-- Filters --}}
    <section class="rounded-2xl border border-tech-border bg-abyss px-6 py-5">
        <form method="GET" action="{{ route('admin.applicants.index') }}" class="grid gap-4 lg:grid-cols-5 lg:items-end">
            <input type="hidden" name="per_page" value="{{ per_page() }}" />
            <div class="lg:col-span-2">
                <label for="search" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-mist">Search</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Name, email, or contact number"
                       class="form-input" />
            </div>
            <div>
                <label for="status" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-mist">Status</label>
                <select id="status" name="status" class="form-input appearance-none">
                    <option value="">All statuses</option>
                    @foreach (['active' => 'Active', 'inactive' => 'Inactive'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="from" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-mist">Registered from</label>
                <input type="date" id="from" name="from" value="{{ request('from') }}" class="form-input" />
            </div>
            <div class="flex items-end gap-3">
                <div class="flex-1">
                    <label for="to" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-mist">To</label>
                    <input type="date" id="to" name="to" value="{{ request('to') }}" class="form-input" />
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 lg:col-span-5">
                <div class="flex flex-wrap gap-3">
                    <button type="submit" class="btn-primary !px-5 !py-2.5 !text-sm">
                        <x-icon name="search" class="h-4 w-4" />
                        APPLY FILTERS
                    </button>
                    <a href="{{ route('admin.applicants.index') }}" class="btn-ghost !px-5 !py-2.5 !text-sm">RESET</a>
                </div>
                <a href="{{ route('admin.applicants.export', request()->query()) }}" class="btn-outline !px-5 !py-2.5 !text-sm">
                    <x-icon name="download" class="h-4 w-4" />
                    EXPORT CSV
                </a>
            </div>
        </form>
    </section>

    {{-- Table --}}
    <section class="mt-6 overflow-hidden rounded-2xl border border-tech-border bg-abyss">
        <div class="overflow-x-auto">
            <table class="tech-table min-w-[720px]">
                <thead>
                    <tr>
                        <th>Applicant</th>
                        <th>Contact</th>
                        <th>Status</th>
                        <th class="text-right">Enrollments</th>
                        <th>Registered</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($applicants as $applicant)
                        <tr>
                            <td>
                                <a href="{{ route('admin.applicants.show', $applicant) }}" class="flex items-center gap-3 transition-colors hover:text-mint">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-tech-border bg-carbon font-display text-xs font-bold text-mist">
                                        {{ $applicant->initials }}
                                    </span>
                                    <span class="min-w-0">
                                        <span class="block truncate text-sm font-semibold text-starlight">{{ $applicant->full_name }}</span>
                                        <span class="block break-email text-xs text-mist">{{ $applicant->email }}</span>
                                    </span>
                                </a>
                            </td>
                            <td class="text-sm text-mist">{{ $applicant->contact_number ?? '—' }}</td>
                            <td>
                                <span class="badge border {{ $applicant->isActive() ? 'border-mint/30 bg-mint/10 text-mint' : 'border-red-500/30 bg-red-500/10 text-red-400' }}">
                                    <x-icon name="{{ $applicant->isActive() ? 'check-circle-2' : 'x-circle' }}" class="h-3 w-3" />
                                    {{ ucfirst($applicant->status) }}
                                </span>
                            </td>
                            <td class="text-right text-sm">{{ $applicant->enrollments_count }}</td>
                            <td class="text-sm text-mist">{{ $applicant->created_at->format('M j, Y') }}</td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.applicants.show', $applicant) }}"
                                       class="flex h-8 w-8 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-cyan-glow/50 hover:text-cyan-glow" aria-label="View">
                                        <x-icon name="eye" class="h-3.5 w-3.5" />
                                    </a>
                                    <a href="{{ route('admin.applicants.edit', $applicant) }}"
                                       class="flex h-8 w-8 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-mint/50 hover:text-mint" aria-label="Edit">
                                        <x-icon name="pencil" class="h-3.5 w-3.5" />
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-sm text-mist"><div class="table-empty">No applicants match your filters.</div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-ui.pagination :paginator="$applicants" label="applicants" />
    </section>
</x-layouts.admin>
