<x-layouts.admin :pageTitle="'Dashboard'">
    {{-- Stat cards --}}
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['users', 'Total Applicants', number_format($stats['total_applicants']), 'text-starlight', 'border-tech-border', route('admin.applicants.index')],
            ['file-text', 'Total Enrollments', number_format($stats['total_enrollments']), 'text-cyan-glow', 'border-cyan-glow/30', route('admin.enrollments.index')],
            ['loader', 'Pending Review', number_format($stats['pending']), 'text-amber-400', 'border-amber-500/30', route('admin.enrollments.index', ['status' => 'pending,under_review'])],
            ['check-circle-2', 'Approved', number_format($stats['approved']), 'text-mint', 'border-mint/30', route('admin.enrollments.index', ['status' => 'approved'])],
        ] as [$icon, $label, $value, $textColor, $borderColor, $href])
            <a href="{{ $href }}" class="neon-card block rounded-2xl p-6 transition-all hover:border-mint/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-mint/50">
                <div class="flex items-center justify-between">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg border {{ $borderColor }} bg-void">
                        <x-icon :name="$icon" class="h-5 w-5 {{ $textColor }}" />
                    </span>
                </div>
                <p class="mt-4 font-display text-3xl font-bold {{ $textColor }}">{{ $value }}</p>
                <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-mist">{{ $label }}</p>
            </a>
        @endforeach
    </section>

    <section class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['wallet', 'Verified Revenue', 'PHP '.number_format($stats['total_revenue'], 2), 'text-mint', route('admin.payments.index', ['status' => 'verified'])],
            ['badge-check', 'Verified Payments', number_format($stats['verified_payments']), 'text-lime-pop', route('admin.payments.index', ['status' => 'verified'])],
            ['users', 'Available Slots', number_format($stats['available_slots']), 'text-cyan-glow', route('admin.batches.index')],
            ['x-circle', 'Rejected', number_format($stats['rejected']), 'text-red-400', route('admin.enrollments.index', ['status' => 'rejected'])],
        ] as [$icon, $label, $value, $textColor, $href])
            <a href="{{ $href }}" class="block rounded-2xl border border-tech-border bg-carbon/50 p-6 transition-all hover:border-mint/40 hover:bg-carbon/80 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-mint/50">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-mist">{{ $label }}</p>
                    <x-icon :name="$icon" class="h-4.5 w-4.5 {{ $textColor }}" />
                </div>
                <p class="mt-3 font-display text-2xl font-bold {{ $textColor }}">{{ $value }}</p>
            </a>
        @endforeach
    </section>

    {{-- Charts --}}
    <section class="mt-8 grid gap-6 lg:grid-cols-3">
        <div class="rounded-2xl border border-tech-border bg-abyss p-6 lg:col-span-2">
            <div class="flex items-center justify-between">
                <h3 class="font-display text-base font-bold uppercase tracking-wide text-starlight">Monthly Enrollments</h3>
                <span class="tech-label text-mist">{{ now()->year }}</span>
            </div>
            <div class="mt-5 h-72">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>

        <div class="rounded-2xl border border-tech-border bg-abyss p-6">
            <h3 class="font-display text-base font-bold uppercase tracking-wide text-starlight">Enrollment Status</h3>
            <div class="mt-5 h-72">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </section>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        {{-- Recent applicants --}}
        <section class="rounded-2xl border border-tech-border bg-abyss">
            <div class="flex items-center justify-between border-b border-tech-border px-6 py-5">
                <h3 class="font-display text-base font-bold uppercase tracking-wide text-starlight">Recent Applicants</h3>
                <a href="{{ route('admin.applicants.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-cyan-glow transition-colors hover:text-mint">
                    View all
                    <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="tech-table min-w-[480px]">
                    <thead>
                        <tr>
                            <th>Applicant</th>
                            <th>Status</th>
                            <th class="text-right">Enrollments</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentApplicants as $applicant)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.applicants.show', $applicant) }}" class="flex items-center gap-3 transition-colors hover:text-mint">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-tech-border bg-carbon font-display text-xs font-bold text-mist">
                                            {{ $applicant->initials }}
                                        </span>
                                        <span class="min-w-0">
                                            <span class="block truncate text-sm font-semibold text-starlight">{{ $applicant->full_name }}</span>
                                            <span class="block truncate text-xs text-mist">{{ $applicant->email }}</span>
                                        </span>
                                    </a>
                                </td>
                                <td>
                                    <span class="badge border {{ $applicant->isActive() ? 'border-mint/30 bg-mint/10 text-mint' : 'border-red-500/30 bg-red-500/10 text-red-400' }}">
                                        {{ ucfirst($applicant->status) }}
                                    </span>
                                </td>
                                <td class="text-right text-sm text-mist">{{ $applicant->enrollments_count }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="py-8 text-center text-sm text-mist">No applicants yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Recent payments --}}
        <section class="rounded-2xl border border-tech-border bg-abyss">
            <div class="flex items-center justify-between border-b border-tech-border px-6 py-5">
                <h3 class="font-display text-base font-bold uppercase tracking-wide text-starlight">Recent Payments</h3>
                <a href="{{ route('admin.payments.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-cyan-glow transition-colors hover:text-mint">
                    View all
                    <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="tech-table min-w-[520px]">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Applicant</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentPayments as $payment)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.payments.show', $payment) }}" class="font-tech text-xs tracking-wider text-cyan-glow transition-colors hover:text-mint">
                                        {{ $payment->reference_number }}
                                    </a>
                                    <p class="mt-0.5 text-xs text-mist">{{ $payment->created_at->format('M j, Y') }}</p>
                                </td>
                                <td class="text-sm">{{ $payment->enrollment->user->full_name }}</td>
                                <td class="text-sm font-semibold">PHP {{ number_format((float) $payment->amount) }}</td>
                                <td>
                                    <span class="badge border {{ $payment->status === 'verified' ? 'border-mint/30 bg-mint/10 text-mint' : ($payment->status === 'rejected' ? 'border-red-500/30 bg-red-500/10 text-red-400' : 'border-amber-500/30 bg-amber-500/10 text-amber-400') }}">
                                        {{ $payment->statusLabel() }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-8 text-center text-sm text-mist">No payments yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    {{-- Upcoming batches --}}
    <section class="mt-8 rounded-2xl border border-tech-border bg-abyss">
        <div class="flex items-center justify-between border-b border-tech-border px-6 py-5">
            <h3 class="font-display text-base font-bold uppercase tracking-wide text-starlight">Upcoming & Ongoing Batches</h3>
            <a href="{{ route('admin.batches.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-cyan-glow transition-colors hover:text-mint">
                Manage batches
                <x-icon name="arrow-right" class="h-3.5 w-3.5" />
            </a>
        </div>
        <div class="grid gap-4 px-6 py-6 sm:grid-cols-2 xl:grid-cols-3">
            @forelse ($upcomingBatches as $batch)
                <div class="rounded-xl border border-tech-border bg-void/50 px-5 py-4">
                    <div class="flex items-center justify-between gap-2">
                        <p class="truncate text-sm font-semibold text-starlight">{{ $batch->name }}</p>
                        <span class="badge shrink-0 border {{ $batch->status === 'ongoing' ? 'border-mint/30 bg-mint/10 text-mint' : 'border-cyan-glow/30 bg-cyan-glow/10 text-cyan-glow' }}">
                            {{ ucfirst($batch->status) }}
                        </span>
                    </div>
                    <p class="mt-1 truncate text-xs text-mist">{{ $batch->program->title }}</p>
                    <p class="mt-2 text-xs text-cyan-glow">{{ $batch->schedule_range }}</p>
                    <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-tech-border">
                        <div class="h-full rounded-full bg-gradient-to-r from-mint to-lime-pop"
                             style="width: {{ $batch->capacity > 0 ? (int) round($batch->enrolledCount() / $batch->capacity * 100) : 0 }}%"></div>
                    </div>
                    <p class="mt-1.5 text-[11px] text-mist">{{ $batch->enrolledCount() }} / {{ $batch->capacity }} enrolled</p>
                </div>
            @empty
                <p class="py-8 text-center text-sm text-mist sm:col-span-2 xl:col-span-3">No upcoming batches. <a href="{{ route('admin.batches.create') }}" class="text-cyan-glow underline-offset-4 hover:underline">Create one</a>.</p>
            @endforelse
        </div>
    </section>

    {{-- Chart.js wiring --}}
    <script>
        function renderAdminCharts() {
            if (typeof Chart === 'undefined') {
                return;
            }

            const monthlyCtx = document.getElementById('monthlyChart');
            if (monthlyCtx) {
                new Chart(monthlyCtx, {
                    type: 'bar',
                    data: {
                        labels: @json($monthlyLabels),
                        datasets: [{
                            label: 'Enrollments',
                            data: @json($monthlyData),
                            backgroundColor: 'rgba(95, 255, 161, 0.25)',
                            borderColor: '#5FFFA1',
                            borderWidth: 1.5,
                            borderRadius: 6,
                            borderSkipped: false,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                        },
                        scales: {
                            x: {
                                grid: { color: 'rgba(24, 37, 43, 0.6)' },
                                ticks: { color: '#A0AAB8' },
                            },
                            y: {
                                beginAtZero: true,
                                grid: { color: 'rgba(24, 37, 43, 0.6)' },
                                ticks: { color: '#A0AAB8', precision: 0 },
                            },
                        },
                    },
                });
            }

            const statusCtx = document.getElementById('statusChart');
            if (statusCtx) {
                @php
                    $statusColors = [
                        'pending' => '#FBBF24',
                        'under_review' => '#00E5FF',
                        'approved' => '#5FFFA1',
                        'rejected' => '#F87171',
                        'waitlisted' => '#FB923C',
                        'cancelled' => '#A0AAB8',
                    ];
                    $statusLabels = [
                        'pending' => 'Pending',
                        'under_review' => 'Under Review',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                        'waitlisted' => 'Waitlisted',
                        'cancelled' => 'Cancelled',
                    ];
                @endphp
                const statusData = @json(collect(\App\Models\Enrollment::STATUSES)->mapWithKeys(fn ($status) => [$statusLabels[$status] ?? $status => (int) $statusCounts->get($status, 0)]));
                const statusColors = @json(collect(\App\Models\Enrollment::STATUSES)->map(fn ($status) => $statusColors[$status] ?? '#A0AAB8'));

                new Chart(statusCtx, {
                    type: 'doughnut',
                    data: {
                        labels: Object.keys(statusData),
                        datasets: [{
                            data: Object.values(statusData),
                            backgroundColor: statusColors,
                            borderColor: '#080F15',
                            borderWidth: 3,
                            hoverOffset: 8,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '62%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    color: '#A0AAB8',
                                    boxWidth: 12,
                                    padding: 14,
                                    font: { size: 11 },
                                },
                            },
                        },
                    },
                });
            }
        }

        if (typeof Chart !== 'undefined') {
            renderAdminCharts();
        } else {
            document.addEventListener('charts:ready', renderAdminCharts, { once: true });
        }
    </script>
</x-layouts.admin>
