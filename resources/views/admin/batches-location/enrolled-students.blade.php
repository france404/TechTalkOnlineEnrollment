<x-layouts.admin :pageTitle="'Enrolled Students'">
    <section class="rounded-2xl border border-tech-border bg-abyss px-6 py-5">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="tech-label text-cyan-glow">Batches & Location</p>
                <h2 class="mt-2 font-display text-lg font-bold uppercase text-starlight">Enrolled Students</h2>
                <p class="mt-1 text-xs text-mist">Approved applicants filtered by the region they registered with.</p>
            </div>
        </div>

        <div class="mt-5 flex flex-wrap gap-2">
            <a href="{{ route('admin.batches-location.enrolled-students', request()->except(['region', 'page'])) }}"
               class="badge border px-3 py-1.5 text-xs font-semibold transition-colors {{ $selectedRegion === '' ? 'border-mint/40 bg-mint/15 text-mint' : 'border-tech-border bg-void text-mist hover:border-mint/30 hover:text-starlight' }}">
                All regions
            </a>
            @foreach ($regions as $key => $label)
                <a href="{{ route('admin.batches-location.enrolled-students', array_merge(request()->except(['page']), ['region' => $key])) }}"
                   class="badge border px-3 py-1.5 text-xs font-semibold transition-colors {{ $selectedRegion === $key ? 'border-mint/40 bg-mint/15 text-mint' : 'border-tech-border bg-void text-mist hover:border-mint/30 hover:text-starlight' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.batches-location.enrolled-students') }}" class="mt-5 grid gap-4 lg:grid-cols-4 lg:items-end">
            <input type="hidden" name="per_page" value="{{ per_page() }}" />
            @if ($selectedRegion !== '')
                <input type="hidden" name="region" value="{{ $selectedRegion }}" />
            @endif
            <div class="lg:col-span-2">
                <label for="search" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-mist">Search</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Reference no. or applicant" class="form-input" />
            </div>
            <div>
                <label for="program" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-mist">Program</label>
                <select id="program" name="program" class="form-input appearance-none">
                    <option value="">All programs</option>
                    @foreach ($programs as $program)
                        <option value="{{ $program->id }}" @selected((string) request('program') === (string) $program->id)>{{ $program->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <button type="submit" class="btn-primary !px-5 !py-2.5 !text-sm">
                    <x-icon name="search" class="h-4 w-4" />
                    APPLY
                </button>
                <a href="{{ route('admin.batches-location.enrolled-students') }}" class="btn-ghost !px-5 !py-2.5 !text-sm">RESET</a>
            </div>
        </form>
    </section>

    <section class="mt-6 overflow-hidden rounded-2xl border border-tech-border bg-abyss">
        <div class="overflow-x-auto">
            <table class="tech-table min-w-[920px]">
                <thead>
                    <tr>
                        <th>Applicant</th>
                        <th>Program</th>
                        <th>Batch</th>
                        <th>Region</th>
                        <th>Address</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($enrollments as $enrollment)
                        <tr>
                            <td>
                                <a href="{{ route('admin.applicants.show', $enrollment->user) }}" class="text-sm font-medium transition-colors hover:text-mint">
                                    {{ $enrollment->user->full_name }}
                                </a>
                                <p class="mt-0.5 break-email text-xs text-mist">{{ $enrollment->user->email }}</p>
                                <p class="mt-0.5 font-tech text-[10px] tracking-wider text-cyan-glow">{{ $enrollment->reference_number }}</p>
                            </td>
                            <td class="text-sm text-mist">{{ $enrollment->program->title }}</td>
                            <td class="text-sm text-mist">{{ $enrollment->batch?->name ?? '—' }}</td>
                            <td>
                                @if ($enrollment->user->profile?->region_label)
                                    <span class="badge border border-mint/30 bg-mint/10 text-mint">{{ $enrollment->user->profile->region_label }}</span>
                                @else
                                    <span class="badge border border-tech-border bg-void text-mist">Unset</span>
                                @endif
                            </td>
                            <td class="max-w-xs truncate text-sm text-mist" title="{{ $enrollment->user->profile?->complete_address }}">
                                {{ $enrollment->user->profile?->complete_address ?? '—' }}
                            </td>
                            <td><x-status-badge :status="$enrollment->status" /></td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.enrollments.show', $enrollment) }}"
                                       class="flex h-8 w-8 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-cyan-glow/50 hover:text-cyan-glow"
                                       aria-label="View enrollment">
                                        <x-icon name="eye" class="h-3.5 w-3.5" />
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-sm text-mist"><div class="table-empty">No approved enrollments match your filters.</div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-ui.pagination :paginator="$enrollments" label="enrolled students" />
    </section>
</x-layouts.admin>
