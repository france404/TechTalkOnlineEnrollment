<x-layouts.admin :pageTitle="'Payment Verification'">
    {{-- Summary + filters --}}
    <section class="rounded-2xl border border-tech-border bg-abyss px-6 py-5">
        <div class="flex flex-col gap-4 border-b border-tech-border pb-5 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex items-center gap-4">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border {{ $pendingCount > 0 ? 'border-amber-500/40 bg-amber-500/10' : 'border-mint/30 bg-mint/10' }}">
                    <x-icon name="badge-check" class="h-5 w-5 {{ $pendingCount > 0 ? 'text-amber-400' : 'text-mint' }}" />
                </span>
                <div>
                    <p class="font-display text-base font-bold text-starlight">{{ $pendingCount }} pending verification</p>
                    <p class="mt-0.5 text-xs text-mist">Verify submitted payment proofs to move enrollments forward.</p>
                </div>
            </div>
            <a href="{{ route('admin.payments.export', request()->query()) }}" class="btn-outline !px-5 !py-2.5 !text-sm">
                <x-icon name="download" class="h-4 w-4" />
                EXPORT CSV
            </a>
        </div>

        <form method="GET" action="{{ route('admin.payments.index') }}" class="mt-5 grid gap-4 lg:grid-cols-3 lg:items-end">
            <input type="hidden" name="per_page" value="{{ per_page() }}" />
            <div class="lg:col-span-2">
                <label for="search" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-mist">Search</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Payment ref, payer ref, or enrollment ref" class="form-input" />
            </div>
            <div>
                <label for="status" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-mist">Status</label>
                <select id="status" name="status" class="form-input appearance-none">
                    <option value="">All statuses</option>
                    @foreach (\App\Models\Payment::STATUSES as $status => $label)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-wrap items-center gap-3 lg:col-span-3">
                <button type="submit" class="btn-primary !px-5 !py-2.5 !text-sm">
                    <x-icon name="search" class="h-4 w-4" />
                    APPLY FILTERS
                </button>
                <a href="{{ route('admin.payments.index') }}" class="btn-ghost !px-5 !py-2.5 !text-sm">RESET</a>
            </div>
        </form>
    </section>

    {{-- Table --}}
    <section class="mt-6 overflow-hidden rounded-2xl border border-tech-border bg-abyss">
        <div class="overflow-x-auto">
            <table class="tech-table min-w-[920px]">
                <thead>
                    <tr>
                        <th>Payment Ref</th>
                        <th>Enrollment</th>
                        <th>Applicant</th>
                        <th>Program</th>
                        <th>Method</th>
                        <th>Payer Reference</th>
                        <th class="text-right">Amount</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        <tr>
                            <td>
                                <a href="{{ route('admin.payments.show', $payment) }}" class="font-tech text-xs tracking-wider text-cyan-glow transition-colors hover:text-mint">
                                    {{ $payment->reference_number }}
                                </a>
                                <p class="mt-0.5 text-xs text-mist">{{ $payment->created_at->format('M j, Y') }}</p>
                            </td>
                            <td>
                                <a href="{{ route('admin.enrollments.show', $payment->enrollment) }}" class="font-tech text-xs tracking-wider text-mint transition-colors hover:text-lime-pop">
                                    {{ $payment->enrollment->reference_number }}
                                </a>
                            </td>
                            <td>
                                <a href="{{ route('admin.applicants.show', $payment->enrollment->user) }}" class="text-sm font-medium transition-colors hover:text-mint">
                                    {{ $payment->enrollment->user->full_name }}
                                </a>
                            </td>
                            <td class="text-sm text-mist">{{ $payment->enrollment->program->title }}</td>
                            <td class="text-sm">{{ $payment->payment_method }}</td>
                            <td class="font-tech text-xs tracking-wider text-mist">{{ $payment->payer_reference }}</td>
                            <td class="text-right text-sm font-semibold">PHP {{ number_format((float) $payment->amount) }}</td>
                            <td><x-payment-badge :status="$payment->status" /></td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    @if ($payment->status === \App\Models\Payment::STATUS_PENDING_VERIFICATION)
                                        <span class="badge border border-amber-500/30 bg-amber-500/10 text-amber-400">Action needed</span>
                                    @endif
                                    <a href="{{ route('admin.payments.show', $payment) }}"
                                       class="flex h-8 w-8 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-cyan-glow/50 hover:text-cyan-glow" aria-label="Review payment">
                                        <x-icon name="eye" class="h-3.5 w-3.5" />
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-12 text-center text-sm text-mist">No payments match your filters.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-ui.pagination :paginator="$payments" label="payments" />
    </section>
</x-layouts.admin>
