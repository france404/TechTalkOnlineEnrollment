<x-layouts.portal :pageTitle="'My Enrollment'">
    <section class="rounded-2xl border border-tech-border bg-abyss">
        <div class="flex flex-col gap-4 border-b border-tech-border px-4 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div class="min-w-0">
                <h2 class="font-display text-lg font-bold uppercase text-starlight">Enrollment Applications</h2>
                <p class="mt-1 text-xs text-mist">All applications you have submitted to TechTalk.</p>
            </div>
            <a href="{{ route('applicant.enrollment.start') }}" class="btn-primary w-full !px-5 !py-2.5 !text-sm sm:w-auto">
                <x-icon name="zap" class="h-4 w-4" />
                NEW APPLICATION
            </a>
        </div>

        <div class="table-scroll">
            <table class="tech-table min-w-[760px]">
                <thead>
                    <tr>
                        <th>Reference No.</th>
                        <th>Program</th>
                        <th>Batch</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th>Submitted</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($enrollments as $enrollment)
                        <tr>
                            <td>
                                <a href="{{ route('applicant.enrollments.show', $enrollment) }}" class="font-tech text-xs tracking-wider text-mint transition-colors hover:text-lime-pop">
                                    {{ $enrollment->reference_number }}
                                </a>
                            </td>
                            <td class="text-sm">{{ $enrollment->program->title }}</td>
                            <td class="text-sm text-mist">{{ $enrollment->batch?->name ?? 'To be assigned' }}</td>
                            <td>
                                <span class="badge border {{ $enrollment->enrollment_type === 'early_bird' ? 'border-lime-pop/30 bg-lime-pop/10 text-lime-pop' : 'border-tech-border bg-void text-mist' }}">
                                    {{ ucfirst(str_replace('_', ' ', $enrollment->enrollment_type)) }}
                                </span>
                            </td>
                            <td><x-status-badge :status="$enrollment->status" /></td>
                            <td><x-payment-badge :status="$enrollment->payment_status" /></td>
                            <td class="text-sm text-mist">{{ $enrollment->submitted_at?->format('M j, Y') ?? '—' }}</td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('applicant.enrollments.show', $enrollment) }}"
                                       class="flex h-8 w-8 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-mint/50 hover:text-mint" aria-label="View">
                                        <x-icon name="eye" class="h-3.5 w-3.5" />
                                    </a>
                                    @if ($enrollment->isConfirmed())
                                        <a href="{{ route('applicant.enrollments.confirmation', $enrollment) }}"
                                           class="flex h-8 w-8 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-mint/50 hover:text-mint" aria-label="Confirmation">
                                            <x-icon name="file-check-2" class="h-3.5 w-3.5" />
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-14 text-center">
                                <div class="mx-auto max-w-sm">
                                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-tech-border bg-void">
                                        <x-icon name="file-text" class="h-6 w-6 text-mist" />
                                    </span>
                                    <p class="mt-4 font-display text-base font-bold text-starlight">No applications yet</p>
                                    <p class="mt-1.5 text-sm text-mist">Start your enrollment application to secure a slot in the next training batch.</p>
                                    <a href="{{ route('applicant.enrollment.start') }}" class="btn-primary mt-6">
                                        <x-icon name="zap" class="h-4.5 w-4.5" />
                                        START ENROLLMENT
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-ui.pagination :paginator="$enrollments" label="applications" />
    </section>
</x-layouts.portal>
