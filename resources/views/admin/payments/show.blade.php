<x-layouts.admin :pageTitle="'Payment — '.$payment->reference_number">
    {{-- Header --}}
    <section class="rounded-2xl border border-tech-border bg-abyss px-8 py-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-3">
                    <p class="tech-label text-cyan-glow">Verify Payment</p>
                    <x-payment-badge :status="$payment->status" />
                </div>
                <h2 class="mt-3 font-tech text-xl font-bold tracking-wider text-starlight">{{ $payment->reference_number }}</h2>
                <p class="mt-1 text-xs text-mist">
                    Submitted {{ $payment->created_at->format('M j, Y g:i A') }} · PHP {{ number_format((float) $payment->amount, 2) }} via {{ $payment->payment_method }}
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.payments.index') }}" class="btn-ghost !px-5 !py-2.5 !text-sm">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    ALL PAYMENTS
                </a>
                <a href="{{ route('admin.enrollments.show', $payment->enrollment) }}" class="btn-outline !px-5 !py-2.5 !text-sm">
                    <x-icon name="file-text" class="h-4 w-4" />
                    VIEW ENROLLMENT
                </a>
            </div>
        </div>
    </section>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        {{-- Applicant + payment details --}}
        <section class="rounded-2xl border border-tech-border bg-abyss xl:col-span-2">
            <div class="border-b border-tech-border px-8 py-6">
                <h3 class="font-display text-base font-bold uppercase tracking-wide text-starlight">Payment Details</h3>
            </div>

            <dl class="grid gap-x-8 gap-y-5 px-8 py-6 sm:grid-cols-2">
                <div>
                    <dt class="tech-label text-mist">Payment Reference</dt>
                    <dd class="mt-1.5 font-tech text-sm tracking-wider text-starlight">{{ $payment->reference_number }}</dd>
                </div>
                <div>
                    <dt class="tech-label text-mist">Amount</dt>
                    <dd class="mt-1.5 text-sm font-semibold text-starlight">PHP {{ number_format((float) $payment->amount, 2) }}</dd>
                </div>
                <div>
                    <dt class="tech-label text-mist">Method</dt>
                    <dd class="mt-1.5 text-sm text-starlight">{{ $payment->payment_method }}</dd>
                </div>
                <div>
                    <dt class="tech-label text-mist">Payer Name</dt>
                    <dd class="mt-1.5 text-sm text-starlight">{{ $payment->payer_name }}</dd>
                </div>
                <div>
                    <dt class="tech-label text-mist">Payer / Transaction Reference</dt>
                    <dd class="mt-1.5 font-tech text-sm tracking-wider text-starlight">{{ $payment->payer_reference }}</dd>
                </div>
                <div>
                    <dt class="tech-label text-mist">Submitted At</dt>
                    <dd class="mt-1.5 text-sm text-starlight">{{ $payment->created_at->format('M j, Y g:i A') }}</dd>
                </div>
                @if ($payment->remarks)
                    <div class="sm:col-span-2">
                        <dt class="tech-label text-mist">Applicant Remarks</dt>
                        <dd class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-mist">{{ $payment->remarks }}</dd>
                    </div>
                @endif
            </dl>

            {{-- Proof of payment --}}
            <div class="border-t border-tech-border px-8 py-6">
                <p class="tech-label text-mint">Proof of Payment</p>
                <div class="mt-4 flex flex-wrap items-center gap-4 rounded-xl border border-tech-border bg-void/50 px-5 py-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-mint/30 bg-mint/10">
                        <x-icon name="file-image" class="h-5 w-5 text-mint" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-starlight">{{ $payment->proof_original_name }}</p>
                        <p class="mt-0.5 text-xs text-mist">
                            {{ strtoupper((string) \Illuminate\Support\Str::afterLast((string) $payment->proof_original_name, '.')) }}
                            @if ($payment->proof_size) · {{ number_format($payment->proof_size / 1024, 1) }} KB @endif
                        </p>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('documents.payment-proof.preview', $payment) }}" target="_blank" rel="noopener" class="btn-ghost !px-4 !py-2 !text-xs">
                            <x-icon name="eye" class="h-3.5 w-3.5" />
                            PREVIEW
                        </a>
                        <a href="{{ route('documents.payment-proof', $payment) }}" class="btn-outline !px-4 !py-2 !text-xs">
                            <x-icon name="download" class="h-3.5 w-3.5" />
                            DOWNLOAD
                        </a>
                    </div>
                </div>
            </div>

            {{-- Verification decision --}}
            <div class="border-t border-tech-border px-8 py-6">
                @if ($payment->status === \App\Models\Payment::STATUS_PENDING_VERIFICATION)
                    <p class="tech-label text-mint">Verification Decision</p>
                    <form method="POST" action="{{ route('admin.payments.decide', $payment) }}" class="mt-4">
                        @csrf

                        <label for="remarks" class="mb-2 block text-sm font-medium text-mist">Remarks (optional)</label>
                        <textarea id="remarks" name="remarks" rows="3" placeholder="e.g. Amount matched bank record for Jan 12."
                                  class="form-input resize-y @error('remarks') border-red-500/60 @enderror">{{ old('remarks') }}</textarea>
                        @error('remarks')
                            <p class="mt-1.5 flex items-center gap-1.5 text-xs text-red-400">
                                <x-icon name="alert-circle" class="h-3.5 w-3.5" />
                                {{ $message }}
                            </p>
                        @enderror

                        <div class="mt-5 flex flex-wrap gap-3">
                            <x-ui.confirm
                                title="Verify this payment?"
                                message="The applicant will be notified that this payment has been verified."
                                confirm-label="VERIFY PAYMENT"
                                cancel-label="GO BACK"
                                tone="primary"
                                submit-name="decision"
                                submit-value="verify"
                            >
                                <x-slot:trigger>
                                    <button type="button" class="btn-primary !px-5 !py-2.5 !text-sm">
                                        <x-icon name="check-circle-2" class="h-4 w-4" />
                                        VERIFY PAYMENT
                                    </button>
                                </x-slot:trigger>
                            </x-ui.confirm>
                            <x-ui.confirm
                                title="Reject this payment?"
                                message="The applicant will be notified that this payment was rejected and may need to submit a new proof."
                                confirm-label="REJECT PAYMENT"
                                cancel-label="GO BACK"
                                submit-name="decision"
                                submit-value="reject"
                            >
                                <x-slot:trigger>
                                    <button type="button" class="btn-outline !px-5 !py-2.5 !text-sm !text-red-400 hover:!border-red-500/50">
                                        <x-icon name="x-circle" class="h-4 w-4" />
                                        REJECT PAYMENT
                                    </button>
                                </x-slot:trigger>
                            </x-ui.confirm>
                        </div>
                    </form>
                @else
                    <p class="tech-label text-mint">Verification Result</p>
                    <dl class="mt-4 grid gap-x-8 gap-y-5 sm:grid-cols-2">
                        <div>
                            <dt class="tech-label text-mist">Decision</dt>
                            <dd class="mt-1.5">
                                <span class="badge border {{ $payment->status === \App\Models\Payment::STATUS_VERIFIED ? 'border-mint/30 bg-mint/10 text-mint' : 'border-red-500/30 bg-red-500/10 text-red-400' }}">
                                    {{ $payment->statusLabel() }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="tech-label text-mist">Verified By</dt>
                            <dd class="mt-1.5 text-sm text-starlight">{{ $payment->verifier?->full_name ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="tech-label text-mist">Verified At</dt>
                            <dd class="mt-1.5 text-sm text-starlight">{{ $payment->verified_at?->format('M j, Y g:i A') ?? '—' }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="tech-label text-mist">Admin Remarks</dt>
                            <dd class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-mist">{{ $payment->remarks ?? 'No remarks recorded.' }}</dd>
                        </div>
                    </dl>
                @endif
            </div>
        </section>

        {{-- Applicant + enrollment summary --}}
        <div class="space-y-6">
            <section class="rounded-2xl border border-tech-border bg-abyss">
                <div class="border-b border-tech-border px-6 py-5">
                    <h3 class="font-display text-base font-bold uppercase tracking-wide text-starlight">Applicant</h3>
                </div>
                <div class="space-y-4 px-6 py-6">
                    <a href="{{ route('admin.applicants.show', $payment->enrollment->user) }}" class="flex items-center gap-4 rounded-xl border border-tech-border bg-void/50 px-4 py-3.5 transition-colors hover:border-mint/40">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-cyan-glow/30 bg-cyan-glow/10 font-tech text-sm font-bold text-cyan-glow">
                            {{ $payment->enrollment->user->initials }}
                        </span>
                        <span class="min-w-0">
                            <span class="block truncate text-sm font-semibold text-starlight">{{ $payment->enrollment->user->full_name }}</span>
                            <span class="block truncate text-xs text-mist">{{ $payment->enrollment->user->email }}</span>
                        </span>
                    </a>
                    <dl class="space-y-3 text-sm">
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-mist">Contact</dt>
                            <dd class="text-right text-starlight">{{ $payment->enrollment->user->contact_number ?? '—' }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-mist">Complete Address</dt>
                            <dd class="text-right text-starlight">{{ $payment->enrollment->user->profile?->complete_address ?? '—' }}</dd>
                        </div>
                    </dl>
                </div>
            </section>

            <section class="rounded-2xl border border-tech-border bg-abyss">
                <div class="border-b border-tech-border px-6 py-5">
                    <h3 class="font-display text-base font-bold uppercase tracking-wide text-starlight">Enrollment</h3>
                </div>
                <dl class="space-y-4 px-6 py-6 text-sm">
                    <div>
                        <dt class="tech-label text-mist">Reference</dt>
                        <dd class="mt-1.5">
                            <a href="{{ route('admin.enrollments.show', $payment->enrollment) }}" class="font-tech text-xs tracking-wider text-cyan-glow transition-colors hover:text-mint">
                                {{ $payment->enrollment->reference_number }}
                            </a>
                        </dd>
                    </div>
                    <div>
                        <dt class="tech-label text-mist">Program</dt>
                        <dd class="mt-1.5 text-starlight">{{ $payment->enrollment->program->title }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-mist">Enrollment Status</dt>
                        <dd><x-status-badge :status="$payment->enrollment->status" /></dd>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-mist">Payment Status</dt>
                        <dd><x-payment-badge :status="$payment->enrollment->payment_status" /></dd>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-mist">Fee Due</dt>
                        <dd class="text-starlight">PHP {{ number_format((float) $payment->enrollment->fee_amount, 2) }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-mist">Difference</dt>
                        <dd class="{{ (float) $payment->amount < (float) $payment->enrollment->fee_amount ? 'text-amber-400' : 'text-mint' }}">
                            PHP {{ number_format((float) $payment->amount - (float) $payment->enrollment->fee_amount, 2) }}
                        </dd>
                    </div>
                </dl>

                @if ($payment->enrollment->requirements->isNotEmpty())
                    <div class="border-t border-tech-border px-6 py-5">
                        <p class="tech-label text-mint">Submitted Documents</p>
                        <ul class="mt-3 space-y-2">
                            @foreach ($payment->enrollment->requirements as $requirement)
                                <li>
                                    <a href="{{ route('documents.requirement', $requirement) }}" class="flex items-center gap-2 text-xs text-mist transition-colors hover:text-mint">
                                        <x-icon name="file" class="h-3.5 w-3.5 text-mint" />
                                        <span class="truncate">{{ $requirement->typeLabel() }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-layouts.admin>
