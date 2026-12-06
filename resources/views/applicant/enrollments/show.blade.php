<x-layouts.portal :pageTitle="'Enrollment '.$enrollment->reference_number">
    {{-- Header --}}
    <section class="relative overflow-hidden rounded-2xl border border-tech-border bg-abyss tech-grid px-4 py-6 sm:px-8 sm:py-8">
        <div class="circuit-bg pointer-events-none absolute inset-0"></div>
        <div class="relative flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between lg:gap-6">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                    <span class="tech-label max-w-full break-all rounded-full border border-mint/40 bg-mint/10 px-3 py-1.5 text-mint sm:px-4">{{ $enrollment->reference_number }}</span>
                    <x-status-badge :status="$enrollment->status" />
                    <x-payment-badge :status="$enrollment->payment_status" />
                </div>
                <h2 class="display-heading mt-4 text-2xl sm:text-4xl">{{ $enrollment->program->title }}</h2>
                <p class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs text-mist">
                    <span class="inline-flex items-center gap-1.5">
                        <x-icon name="calendar" class="h-3.5 w-3.5 text-mint" />
                        Submitted {{ $enrollment->submitted_at?->format('M j, Y g:i A') ?? '—' }}
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <x-icon name="tag" class="h-3.5 w-3.5 text-mint" />
                        {{ ucfirst(str_replace('_', ' ', $enrollment->enrollment_type)) }} · PHP {{ number_format((float) $enrollment->fee_amount) }}
                    </span>
                </p>
            </div>

            <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row sm:flex-wrap sm:gap-3">
                @if ($enrollment->isConfirmed())
                    <a href="{{ route('applicant.enrollments.confirmation', $enrollment) }}" class="btn-primary w-full !px-5 !py-2.5 !text-sm sm:w-auto">
                        <x-icon name="file-check-2" class="h-4 w-4" />
                        VIEW CONFIRMATION
                    </a>
                @elseif ($enrollment->payment_status === \App\Models\Enrollment::PAYMENT_UNPAID && ! in_array($enrollment->status, [\App\Models\Enrollment::STATUS_REJECTED, \App\Models\Enrollment::STATUS_CANCELLED]))
                    <a href="{{ route('applicant.payments.create', $enrollment) }}" class="btn-primary w-full !px-5 !py-2.5 !text-sm sm:w-auto">
                        <x-icon name="credit-card" class="h-4 w-4" />
                        SUBMIT PAYMENT
                    </a>
                @endif
                <a href="{{ route('applicant.enrollments.index') }}" class="btn-ghost w-full !px-5 !py-2.5 !text-sm sm:w-auto">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    ALL APPLICATIONS
                </a>
            </div>
        </div>
    </section>

    {{-- Tracker --}}
    <section class="mt-8 rounded-2xl border border-tech-border bg-abyss p-4 sm:p-8">
        <h3 class="tech-label text-cyan-glow">Enrollment Tracker</h3>
        <ol class="mt-6 grid gap-6 sm:grid-cols-5">
            @foreach ($enrollment->trackerSteps() as $index => $trackerStep)
                <li>
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border-2 transition-all duration-300
                            {{ $trackerStep['complete'] ? 'border-mint bg-mint/15 text-mint shadow-mint' : ($trackerStep['active'] ? 'border-cyan-glow bg-cyan-glow/10 text-cyan-glow' : 'border-tech-border bg-void text-mist') }}">
                            @if ($trackerStep['complete'])
                                <x-icon name="check" class="h-4.5 w-4.5" />
                            @else
                                <span class="font-display text-sm font-bold">{{ $index + 1 }}</span>
                            @endif
                        </span>
                    </div>
                    <p class="mt-3 text-xs font-semibold leading-tight {{ $trackerStep['complete'] ? 'text-mint' : ($trackerStep['active'] ? 'text-cyan-glow' : 'text-mist') }}">
                        {{ $trackerStep['label'] }}
                    </p>
                </li>
            @endforeach
        </ol>

        @if ($enrollment->status === \App\Models\Enrollment::STATUS_REJECTED && $enrollment->admin_remarks)
            <div class="mt-7 rounded-xl border border-red-500/30 bg-red-500/5 px-5 py-4">
                <p class="flex items-start gap-3 text-sm leading-relaxed text-red-400">
                    <x-icon name="alert-circle" class="mt-0.5 h-4 w-4 shrink-0" />
                    <span><span class="font-semibold">Administrator's remarks:</span> {{ $enrollment->admin_remarks }}</span>
                </p>
            </div>
        @endif
    </section>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        {{-- Application details --}}
        <section class="rounded-2xl border border-tech-border bg-abyss">
            <div class="border-b border-tech-border px-6 py-5">
                <h3 class="font-display text-base font-bold uppercase tracking-wide text-starlight">Application Details</h3>
            </div>
            <div class="grid gap-x-6 gap-y-4 px-6 py-6 sm:grid-cols-2">
                @foreach ([
                    ['user', 'Applicant', $enrollment->user->full_name],
                    ['mail', 'Email', $enrollment->user->email],
                    ['phone', 'Contact Number', $enrollment->user->contact_number ?? '—'],
                    ['graduation-cap', 'Program', $enrollment->program->title],
                    ['calendar-days', 'Batch', $enrollment->batch?->name ?? 'To be assigned'],
                ] as [$icon, $label, $value])
                    <div>
                        <p class="flex items-center gap-1.5 text-xs text-mist">
                            <x-icon :name="$icon" class="h-3.5 w-3.5" />
                            {{ $label }}
                        </p>
                        <p class="mt-1 text-sm font-medium text-starlight">{{ $value }}</p>
                    </div>
                @endforeach
                @if ($enrollment->batch)
                    <div class="sm:col-span-2">
                        <p class="flex items-center gap-1.5 text-xs text-mist">
                            <x-icon name="clock" class="h-3.5 w-3.5" />
                            Schedule
                        </p>
                        <p class="mt-1 text-sm font-medium text-starlight">
                            {{ $enrollment->batch->schedule_range }} · {{ $enrollment->batch->schedule }}
                        </p>
                        <p class="mt-0.5 text-xs text-mist">{{ $enrollment->batch->venue }}</p>
                    </div>
                @endif
            </div>
            @if ($enrollment->remarks)
                <div class="border-t border-tech-border px-6 py-5">
                    <p class="text-xs text-mist">Your remarks</p>
                    <p class="mt-1.5 text-sm leading-relaxed text-starlight/90">{{ $enrollment->remarks }}</p>
                </div>
            @endif
        </section>

        {{-- Uploaded documents --}}
        <section class="rounded-2xl border border-tech-border bg-abyss">
            <div class="border-b border-tech-border px-6 py-5">
                <h3 class="font-display text-base font-bold uppercase tracking-wide text-starlight">Submitted Documents</h3>
            </div>
            <div class="space-y-4 px-6 py-6">
                @forelse ($enrollment->requirements as $requirement)
                    <div class="flex items-center gap-4 rounded-xl border border-tech-border bg-void/50 px-4 py-3.5">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-mint/30 bg-mint/10">
                            <x-icon name="{{ $requirement->isImage() ? 'image' : 'file-text' }}" class="h-5 w-5 text-mint" />
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-starlight">{{ $requirement->typeLabel() }}</p>
                            <p class="mt-0.5 truncate text-xs text-mist">{{ $requirement->original_filename }} · {{ number_format($requirement->file_size / 1024) }} KB</p>
                        </div>
                        <div class="flex items-center gap-2">
                            @if ($requirement->isImage())
                                <a href="{{ route('documents.requirement.preview', $requirement) }}" target="_blank"
                                   class="flex h-9 w-9 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-mint/50 hover:text-mint" aria-label="Preview">
                                    <x-icon name="eye" class="h-4 w-4" />
                                </a>
                            @endif
                            <a href="{{ route('documents.requirement', $requirement) }}"
                               class="flex h-9 w-9 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-mint/50 hover:text-mint" aria-label="Download">
                                <x-icon name="download" class="h-4 w-4" />
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="rounded-xl border border-tech-border bg-void/50 px-4 py-6 text-center text-sm text-mist">No documents were attached to this application.</p>
                @endforelse
            </div>
        </section>
    </div>

    {{-- Payment history --}}
    <section class="mt-6 rounded-2xl border border-tech-border bg-abyss">
        <div class="flex items-center justify-between border-b border-tech-border px-6 py-5">
            <h3 class="font-display text-base font-bold uppercase tracking-wide text-starlight">Payment History</h3>
            <a href="{{ route('applicant.payments.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-mint transition-colors hover:text-lime-pop">
                ALL PAYMENTS
                <x-icon name="arrow-right" class="h-3.5 w-3.5" />
            </a>
        </div>
        <div class="table-scroll">
            <table class="tech-table min-w-[640px]">
                <thead>
                    <tr>
                        <th>Reference No.</th>
                        <th>Method</th>
                        <th>Payer Reference</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Proof</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($enrollment->payments as $payment)
                        <tr>
                            <td class="font-tech text-xs tracking-wider text-mint">{{ $payment->reference_number }}</td>
                            <td class="text-sm">{{ $payment->payment_method }}</td>
                            <td class="text-sm text-mist">{{ $payment->payer_name }} · {{ $payment->payer_reference }}</td>
                            <td class="text-sm font-semibold">PHP {{ number_format((float) $payment->amount) }}</td>
                            <td>
                                <span class="badge border {{ $payment->status === 'verified' ? 'border-mint/30 bg-mint/10 text-mint' : ($payment->status === 'rejected' ? 'border-red-500/30 bg-red-500/10 text-red-400' : 'border-amber-500/30 bg-amber-500/10 text-amber-400') }}">
                                    {{ $payment->statusLabel() }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('documents.payment-proof', $payment) }}"
                                   class="inline-flex items-center gap-1.5 text-xs font-semibold text-mint transition-colors hover:text-lime-pop">
                                    <x-icon name="download" class="h-3.5 w-3.5" />
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-sm text-mist">
                                No payments submitted yet.
                                @if ($enrollment->payment_status === \App\Models\Enrollment::PAYMENT_UNPAID && ! in_array($enrollment->status, [\App\Models\Enrollment::STATUS_REJECTED, \App\Models\Enrollment::STATUS_CANCELLED]))
                                    <a href="{{ route('applicant.payments.create', $enrollment) }}" class="text-mint underline-offset-4 hover:underline">Submit your payment now</a>.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Cancel application --}}
    @if (in_array($enrollment->status, [\App\Models\Enrollment::STATUS_PENDING, \App\Models\Enrollment::STATUS_UNDER_REVIEW, \App\Models\Enrollment::STATUS_WAITLISTED]))
        <section class="mt-6 rounded-2xl border border-red-500/20 bg-red-500/[0.03] px-6 py-5">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-starlight">Cancel this application?</h3>
                    <p class="mt-1 text-xs leading-relaxed text-mist">
                        Cancelling frees your reserved slot. You will need to submit a new application to enroll again.
                    </p>
                </div>
                <form method="POST" action="{{ route('applicant.enrollments.cancel', $enrollment) }}" class="shrink-0">
                    @csrf
                    <x-ui.confirm
                        :title="'Cancel enrollment '.$enrollment->reference_number.'?'"
                        message="This action cannot be undone. Your application and uploaded documents will be marked as cancelled."
                        confirm-label="YES, CANCEL IT"
                        cancel-label="KEEP APPLICATION"
                    >
                        <x-slot:trigger>
                            <button type="button"
                                    class="inline-flex items-center gap-2 rounded-lg border border-red-500/40 bg-red-500/10 px-5 py-2.5 text-xs font-semibold text-red-400 transition-all hover:bg-red-500/20">
                                <x-icon name="ban" class="h-3.5 w-3.5" />
                                CANCEL APPLICATION
                            </button>
                        </x-slot:trigger>
                    </x-ui.confirm>
                </form>
            </div>
        </section>
    @endif
</x-layouts.portal>
