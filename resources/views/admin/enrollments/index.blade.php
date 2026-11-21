<x-layouts.admin :pageTitle="'Enrollments'">
    {{-- Filters --}}
    <section class="rounded-2xl border border-tech-border bg-abyss px-6 py-5">
        <form method="GET" action="{{ route('admin.enrollments.index') }}" class="grid gap-4 lg:grid-cols-4 lg:items-end">
            <input type="hidden" name="per_page" value="{{ per_page() }}" />
            <div>
                <label for="search" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-mist">Search</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Reference no. or applicant" class="form-input" />
            </div>
            <div>
                <label for="status" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-mist">Status</label>
                <select id="status" name="status" class="form-input appearance-none">
                    <option value="">All statuses</option>
                    @foreach (\App\Models\Enrollment::STATUSES as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="payment_status" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-mist">Payment</label>
                <select id="payment_status" name="payment_status" class="form-input appearance-none">
                    <option value="">All payment statuses</option>
                    @foreach (\App\Models\Enrollment::PAYMENT_STATUSES as $paymentStatus => $paymentLabel)
                        <option value="{{ $paymentStatus }}" @selected(request('payment_status') === $paymentStatus)>{{ $paymentLabel }}</option>
                    @endforeach
                </select>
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
            <div>
                <label for="from" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-mist">From</label>
                <input type="date" id="from" name="from" value="{{ request('from') }}" class="form-input" />
            </div>
            <div>
                <label for="to" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-mist">To</label>
                <input type="date" id="to" name="to" value="{{ request('to') }}" class="form-input" />
            </div>
            <div class="flex flex-wrap items-center gap-3 lg:col-span-2">
                <button type="submit" class="btn-primary !px-5 !py-2.5 !text-sm">
                    <x-icon name="search" class="h-4 w-4" />
                    APPLY FILTERS
                </button>
                <a href="{{ route('admin.enrollments.index') }}" class="btn-ghost !px-5 !py-2.5 !text-sm">RESET</a>
                <a href="{{ route('admin.enrollments.export', request()->query()) }}" class="btn-outline ml-auto !px-5 !py-2.5 !text-sm">
                    <x-icon name="download" class="h-4 w-4" />
                    EXPORT CSV
                </a>
            </div>
        </form>
    </section>

    {{-- Table --}}
    <section class="mt-6 overflow-hidden rounded-2xl border border-tech-border bg-abyss">
        <div class="overflow-x-auto">
            <table class="tech-table min-w-[860px]">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Applicant</th>
                        <th>Program</th>
                        <th>Batch</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($enrollments as $enrollment)
                        <tr>
                            <td>
                                <a href="{{ route('admin.enrollments.show', $enrollment) }}" class="font-tech text-xs tracking-wider text-cyan-glow transition-colors hover:text-mint">
                                    {{ $enrollment->reference_number }}
                                </a>
                                <p class="mt-0.5 text-xs text-mist">{{ $enrollment->created_at->format('M j, Y') }}</p>
                            </td>
                            <td>
                                <a href="{{ route('admin.applicants.show', $enrollment->user) }}" class="text-sm font-medium transition-colors hover:text-mint">
                                    {{ $enrollment->user->full_name }}
                                </a>
                            </td>
                            <td class="text-sm text-mist">{{ $enrollment->program->title }}</td>
                            <td class="text-sm text-mist">{{ $enrollment->batch?->name ?? '—' }}</td>
                            <td>
                                <span class="badge border {{ $enrollment->enrollment_type === 'early_bird' ? 'border-lime-pop/30 bg-lime-pop/10 text-lime-pop' : 'border-tech-border bg-void text-mist' }}">
                                    {{ ucfirst(str_replace('_', ' ', $enrollment->enrollment_type)) }}
                                </span>
                            </td>
                            <td><x-status-badge :status="$enrollment->status" /></td>
                            <td><x-payment-badge :status="$enrollment->payment_status" /></td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.enrollments.show', $enrollment) }}"
                                       class="flex h-8 w-8 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-cyan-glow/50 hover:text-cyan-glow" aria-label="Review">
                                        <x-icon name="eye" class="h-3.5 w-3.5" />
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-sm text-mist">No enrollments match your filters.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-ui.pagination :paginator="$enrollments" label="enrollments" />
    </section>
</x-layouts.admin>
