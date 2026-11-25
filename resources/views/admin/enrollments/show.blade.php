<x-layouts.admin :pageTitle="'Enrollment '.$enrollment->reference_number">
    {{-- Header --}}
    <section class="rounded-2xl border border-tech-border bg-abyss tech-grid px-8 py-7">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <div class="flex flex-wrap items-center gap-3">
                    <span class="tech-label rounded-full border border-cyan-glow/40 bg-cyan-glow/10 px-4 py-1.5 text-cyan-glow">{{ $enrollment->reference_number }}</span>
                    <x-status-badge :status="$enrollment->status" />
                    <x-payment-badge :status="$enrollment->payment_status" />
                </div>
                <h2 class="display-heading mt-4 text-3xl">{{ $enrollment->program->title }}</h2>
                <p class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs text-mist">
                    <span class="inline-flex items-center gap-1.5">
                        <x-icon name="user" class="h-3.5 w-3.5 text-mint" />
                        {{ $enrollment->user->full_name }}
                    </span>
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
            <a href="{{ route('admin.enrollments.index') }}" class="btn-ghost shrink-0 !px-5 !py-2.5 !text-sm">
                <x-icon name="arrow-left" class="h-4 w-4" />
                ALL ENROLLMENTS
            </a>
        </div>
    </section>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        {{-- Applicant info --}}
        <section class="rounded-2xl border border-tech-border bg-abyss">
            <div class="border-b border-tech-border px-6 py-5">
                <h3 class="font-display text-base font-bold uppercase tracking-wide text-starlight">Applicant</h3>
            </div>
            <div class="grid gap-x-6 gap-y-4 px-6 py-6 sm:grid-cols-2">
                @foreach ([
                    ['user', 'Full Name', $enrollment->user->full_name],
                    ['mail', 'Email', $enrollment->user->email],
                    ['phone', 'Contact Number', $enrollment->user->contact_number ?? '—'],
                    ['cake', 'Date of Birth', $enrollment->user->profile?->date_of_birth?->format('F j, Y') ?? '—'],
                    ['user', 'Gender', $enrollment->user->profile?->gender ? ucfirst($enrollment->user->profile->gender) : '—'],
                    ['heart', 'Civil Status', $enrollment->user->profile?->civil_status ? ucfirst($enrollment->user->profile->civil_status) : '—'],
                    ['briefcase', 'Occupation', $enrollment->user->profile?->occupation ?? '—'],
                    ['cpu', 'Technician Knowledge', \App\Models\ApplicantProfile::TECHNICIAN_KNOWLEDGE_LEVELS[$enrollment->user->profile?->technician_knowledge ?? ''] ?? '—'],
                    ['wrench', 'Repair Experience', $enrollment->user->profile?->previous_repair_experience ? ucfirst($enrollment->user->profile->previous_repair_experience) : '—'],
                    ['siren', 'Emergency Contact', ($enrollment->user->profile?->emergency_contact_person ?? '—').(! empty($enrollment->user->profile?->emergency_contact_number) ? ' · '.$enrollment->user->profile->emergency_contact_number : '')],
                    ['graduation-cap', 'Program', $enrollment->program->title],
                    ['calendar-days', 'Batch', $enrollment->batch?->name ?? 'Not assigned'],
                    ['clock', 'Schedule', $enrollment->batch?->schedule ?? '—'],
                ] as [$icon, $label, $value])
                    <div>
                        <p class="flex items-center gap-1.5 text-xs text-mist">
                            <x-icon :name="$icon" class="h-3.5 w-3.5" />
                            {{ $label }}
                        </p>
                        <p class="mt-1 text-sm font-medium text-starlight">{{ $value }}</p>
                    </div>
                @endforeach
                <div class="sm:col-span-2">
                    <p class="flex items-center gap-1.5 text-xs text-mist">
                        <x-icon name="map-pin" class="h-3.5 w-3.5" />
                        Complete Address
                    </p>
                    <p class="mt-1 text-sm font-medium leading-relaxed text-starlight">{{ $enrollment->user->profile?->complete_address ?? '—' }}</p>
                </div>
            </div>
            @if ($enrollment->remarks)
                <div class="border-t border-tech-border px-6 py-5">
                    <p class="text-xs text-mist">Applicant's remarks</p>
                    <p class="mt-1.5 text-sm leading-relaxed text-starlight/90">{{ $enrollment->remarks }}</p>
                </div>
            @endif
        </section>

        {{-- Documents --}}
        <section class="rounded-2xl border border-tech-border bg-abyss">
            <div class="border-b border-tech-border px-6 py-5">
                <h3 class="font-display text-base font-bold uppercase tracking-wide text-starlight">Documents</h3>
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
                                   class="flex h-9 w-9 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-cyan-glow/50 hover:text-cyan-glow" aria-label="Preview">
                                    <x-icon name="eye" class="h-4 w-4" />
                                </a>
                            @endif
                            <a href="{{ route('documents.requirement', $requirement) }}"
                               class="flex h-9 w-9 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-cyan-glow/50 hover:text-cyan-glow" aria-label="Download">
                                <x-icon name="download" class="h-4 w-4" />
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="rounded-xl border border-tech-border bg-void/50 px-4 py-6 text-center text-sm text-mist">No documents attached.</p>
                @endforelse
            </div>
        </section>
    </div>

    {{-- Payments --}}
    <section class="mt-6 rounded-2xl border border-tech-border bg-abyss">
        <div class="flex items-center justify-between border-b border-tech-border px-6 py-5">
            <h3 class="font-display text-base font-bold uppercase tracking-wide text-starlight">Payments</h3>
            <span class="tech-label text-mist">Fee: PHP {{ number_format((float) $enrollment->fee_amount) }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="tech-table min-w-[720px]">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Method</th>
                        <th>Payer / Reference</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Proof</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($enrollment->payments as $payment)
                        <tr>
                            <td>
                                <a href="{{ route('admin.payments.show', $payment) }}" class="font-tech text-xs tracking-wider text-cyan-glow transition-colors hover:text-mint">
                                    {{ $payment->reference_number }}
                                </a>
                                <p class="mt-0.5 text-xs text-mist">{{ $payment->created_at->format('M j, Y') }}</p>
                            </td>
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
                                   class="inline-flex items-center gap-1.5 text-xs font-semibold text-cyan-glow transition-colors hover:text-mint">
                                    <x-icon name="download" class="h-3.5 w-3.5" />
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-8 text-center text-sm text-mist">No payments submitted.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Status management --}}
    <section class="mt-6 rounded-2xl border border-mint/25 bg-abyss p-8"
             x-data="{ status: '{{ old('status', $enrollment->status) }}' }">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="font-display text-base font-bold uppercase tracking-wide text-starlight">Status Management</h3>
                <p class="mt-1 text-xs text-mist">Update the application status. The applicant is notified automatically on every change.</p>
            </div>
            <x-icon name="refresh-cw" class="h-6 w-6 text-mint" />
        </div>

        @if ($enrollment->admin_remarks)
            <div class="mt-5 rounded-xl border border-tech-border bg-void/50 px-5 py-4">
                <p class="text-xs text-mist">Current remarks to applicant</p>
                <p class="mt-1 text-sm leading-relaxed text-starlight/90">{{ $enrollment->admin_remarks }}</p>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.enrollments.update-status', $enrollment) }}" class="mt-6 grid gap-5 lg:grid-cols-2">
            @csrf

            <div>
                <label for="status" class="mb-2 flex items-center gap-1.5 text-sm font-medium text-mist">
                    New Status <span class="text-mint">*</span>
                </label>
                <select id="status" name="status" required x-model="status" class="form-input appearance-none">
                    @foreach (\App\Models\Enrollment::STATUSES as $status)
                        <option value="{{ $status }}" @selected(old('status', $enrollment->status) === $status)>
                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                        </option>
                    @endforeach
                </select>
                @error('status')
                    <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div x-show="status === 'approved'" x-cloak>
                <label for="training_batch_id" class="mb-2 flex items-center gap-1.5 text-sm font-medium text-mist">
                    Assign Batch
                    <span class="text-xs text-mist/60">(recommended)</span>
                </label>
                <select id="training_batch_id" name="training_batch_id" class="form-input appearance-none">
                    <option value="">Keep current ({{ $enrollment->batch?->name ?? 'none' }})</option>
                    @foreach ($batches as $batch)
                        <option value="{{ $batch->id }}" @selected(old('training_batch_id') === (string) $batch->id)>
                            {{ $batch->name }} · {{ $batch->remainingSlots() }}/{{ $batch->capacity }} slots
                        </option>
                    @endforeach
                </select>
                @error('training_batch_id')
                    <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="lg:col-span-2">
                <x-ui.textarea label="Remarks to applicant (optional)" name="admin_remarks"
                               :value="old('admin_remarks', $enrollment->admin_remarks)"
                               placeholder="Shown to the applicant, e.g. reasons for rejection or special instructions" />
            </div>

            <div class="flex items-center justify-end lg:col-span-2">
                <x-ui.confirm
                    title="Update this enrollment status?"
                    message="The applicant is notified automatically. Approving an enrollment reserves a training slot."
                    confirm-label="UPDATE STATUS"
                    cancel-label="GO BACK"
                    tone="primary"
                >
                    <x-slot:trigger>
                        <button type="button" class="btn-primary">
                            <x-icon name="save" class="h-4.5 w-4.5" />
                            UPDATE STATUS
                        </button>
                    </x-slot:trigger>
                </x-ui.confirm>
            </div>
        </form>

        <p class="mt-4 flex items-start gap-3 rounded-xl border border-amber-500/25 bg-amber-500/5 px-4 py-3 text-xs leading-relaxed text-amber-400">
            <x-icon name="alert-circle" class="mt-0.5 h-4 w-4 shrink-0" />
            Approving an enrollment reserves a training slot. Slot and early bird limits are enforced automatically — if a batch is full you will be notified and the status will not change.
        </p>
    </section>
</x-layouts.admin>
