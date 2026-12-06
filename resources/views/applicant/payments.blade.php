<x-layouts.portal :pageTitle="'Payments'">
    <section class="rounded-2xl border border-tech-border bg-abyss">
        <div class="flex flex-col gap-4 border-b border-tech-border px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-display text-lg font-bold uppercase text-starlight">Payments</h2>
                <p class="mt-1 text-xs text-mist">Submit and track your training fee payments.</p>
            </div>
            <span class="tech-label text-mist">Official channels only</span>
        </div>

        {{-- Payment instructions --}}
        <div class="border-b border-tech-border px-6 py-6">
            <div class="rounded-xl border border-mint/25 bg-mint/5 px-5 py-5">
                <p class="tech-label text-mint">Payment Instructions</p>
                <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-mist">{{ setting('payment_instructions') }}</p>
            </div>
        </div>

        {{-- Payment channels --}}
        <div class="border-b border-tech-border px-6 py-6">
            <p class="tech-label text-cyan-glow">Official Payment Channels</p>
            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                @foreach (payment_methods() as $method)
                    <div class="flex items-center gap-4 rounded-xl border border-tech-border bg-void/50 px-4 py-3.5">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-mint/30 bg-mint/10">
                            <x-icon name="credit-card" class="h-5 w-5 text-mint" />
                        </span>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-starlight">{{ $method['name'] }}</p>
                            <p class="mt-0.5 text-xs text-mist">{{ $method['details'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Enrollments with payments --}}
        <div class="space-y-8 px-6 py-6">
            @forelse ($enrollments as $enrollment)
                <div class="rounded-xl border border-tech-border bg-void/50">
                    @php
                        $verifiedTotal = $enrollment->verifiedPaymentsTotal();
                        $pendingTotal = $enrollment->pendingPaymentsTotal();
                        $remainingPayable = $enrollment->remainingPayableAmount();
                        $canSubmitPayment = $enrollment->canSubmitPayment();
                    @endphp
                    <div class="flex flex-col gap-4 border-b border-tech-border px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <a href="{{ route('applicant.enrollments.show', $enrollment) }}" class="font-tech text-xs tracking-wider text-mint transition-colors hover:text-lime-pop">
                                {{ $enrollment->reference_number }}
                            </a>
                            <p class="mt-1 truncate text-sm font-semibold text-starlight">{{ $enrollment->program->title }}</p>
                            <p class="mt-0.5 text-xs text-mist">
                                Fee due: PHP {{ number_format((float) $enrollment->fee_amount) }}
                                @if ($verifiedTotal > 0 || $pendingTotal > 0)
                                    · Paid/pending: PHP {{ number_format($verifiedTotal + $pendingTotal) }}
                                    · Remaining: PHP {{ number_format($remainingPayable) }}
                                @endif
                            </p>
                        </div>
                        <div class="flex shrink-0 flex-wrap items-center gap-3">
                            <x-payment-badge :status="$enrollment->payment_status" />
                            @if ($canSubmitPayment)
                                <a href="{{ route('applicant.payments.create', $enrollment) }}" class="btn-primary !px-5 !py-2.5 !text-sm">
                                    <x-icon name="credit-card" class="h-4 w-4" />
                                    @if ($verifiedTotal > 0 || $pendingTotal > 0)
                                        PAY REMAINING BALANCE
                                    @else
                                        SUBMIT PAYMENT
                                    @endif
                                </a>
                            @endif
                        </div>
                    </div>

                    @if ($enrollment->payments->isNotEmpty())
                        <div class="table-scroll">
                            <table class="tech-table min-w-[600px] !border-0">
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
                                    @foreach ($enrollment->payments as $payment)
                                        <tr>
                                            <td class="font-tech text-xs tracking-wider text-mint">{{ $payment->reference_number }}</td>
                                            <td class="text-sm">{{ $payment->payment_method }}</td>
                                            <td class="text-sm text-mist">{{ $payment->payer_reference }}</td>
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
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="px-5 py-5 text-center text-sm text-mist">No payment submitted for this enrollment yet.</p>
                    @endif
                </div>
            @empty
                <div class="py-14 text-center">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-tech-border bg-void">
                        <x-icon name="wallet" class="h-6 w-6 text-mist" />
                    </span>
                    <p class="mt-4 font-display text-base font-bold text-starlight">No enrollments to pay for</p>
                    <p class="mt-1.5 text-sm text-mist">Submit an enrollment application first — payment options appear here afterward.</p>
                    <a href="{{ route('applicant.enrollment.start') }}" class="btn-primary mt-6">
                        <x-icon name="zap" class="h-4.5 w-4.5" />
                        START ENROLLMENT
                    </a>
                </div>
            @endforelse
        </div>
    </section>
</x-layouts.portal>
