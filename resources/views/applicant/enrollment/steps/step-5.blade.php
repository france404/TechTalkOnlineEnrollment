<x-layouts.portal :pageTitle="'Enrollment — Review & Submit'">
    @php
        $documentLabels = [
            'picture_2x2' => '2x2 ID Picture',
            'valid_id' => 'Valid ID',
            'supporting_document' => 'Supporting Document',
        ];
        $fullName = trim(
            ($wizard['first_name'] ?? '').' '.
            (! empty($wizard['middle_name']) ? $wizard['middle_name'].' ' : '').
            ($wizard['last_name'] ?? '').
            (! empty($wizard['suffix']) ? ' '.$wizard['suffix'] : '')
        );
    @endphp

    <div class="mx-auto max-w-4xl">
        <div class="overflow-hidden rounded-2xl border border-tech-border bg-abyss">
            @include('applicant.enrollment._wizard-nav')

            <form method="POST" action="{{ route('applicant.enrollment.submit') }}" class="px-6 py-8 sm:px-8">
                @csrf

                {{-- Personal info review --}}
                <section>
                    <div class="flex items-center justify-between">
                        <h3 class="tech-label text-mint">01 · Personal Information</h3>
                        <a href="{{ route('applicant.enrollment.create', ['step' => 1]) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-cyan-glow transition-colors hover:text-mint">
                            <x-icon name="pencil" class="h-3 w-3" />
                            EDIT
                        </a>
                    </div>
                    <div class="mt-4 grid gap-x-8 gap-y-3 rounded-xl border border-tech-border bg-void/50 px-6 py-5 sm:grid-cols-2">
                        @foreach ([
                            'Name' => $fullName,
                            'Date of Birth' => isset($wizard['date_of_birth']) ? \Carbon\Carbon::parse($wizard['date_of_birth'])->format('M j, Y') : '—',
                            'Age' => isset($wizard['date_of_birth']) ? \Carbon\Carbon::parse($wizard['date_of_birth'])->age.' years old' : '—',
                            'Gender' => isset($wizard['gender']) ? ucfirst($wizard['gender']) : '—',
                            'Civil Status' => isset($wizard['civil_status']) ? ucfirst($wizard['civil_status']) : '—',
                            'Contact Number' => $wizard['contact_number'] ?? '—',
                            'Email Address' => $wizard['email'] ?? '—',
                            'Emergency Contact' => ($wizard['emergency_contact_person'] ?? '—').' · '.($wizard['emergency_contact_number'] ?? ''),
                        ] as $label => $value)
                            <div>
                                <p class="text-xs text-mist">{{ $label }}</p>
                                <p class="mt-0.5 text-sm font-medium text-starlight">{{ $value }}</p>
                            </div>
                        @endforeach
                        <div>
                            <p class="text-xs text-mist">Region</p>
                            <p class="mt-0.5 text-sm font-medium text-starlight">
                                {{ \App\Models\ApplicantProfile::REGIONS[$wizard['region'] ?? ''] ?? ($wizard['region'] ?? '—') }}
                            </p>
                        </div>
                        <div class="sm:col-span-2">
                            <p class="text-xs text-mist">Complete Address</p>
                            <p class="mt-0.5 text-sm font-medium text-starlight">{{ $wizard['complete_address'] ?? '—' }}</p>
                        </div>
                    </div>
                </section>

                {{-- Training info review --}}
                <section class="mt-9">
                    <div class="flex items-center justify-between">
                        <h3 class="tech-label text-mint">02 · Training Information</h3>
                        <a href="{{ route('applicant.enrollment.create', ['step' => 2]) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-cyan-glow transition-colors hover:text-mint">
                            <x-icon name="pencil" class="h-3 w-3" />
                            EDIT
                        </a>
                    </div>
                    <div class="mt-4 grid gap-x-8 gap-y-3 rounded-xl border border-tech-border bg-void/50 px-6 py-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <p class="text-xs text-mist">Training Program</p>
                            <p class="mt-0.5 text-sm font-medium text-starlight">{{ $program?->title ?? '—' }}</p>
                            @if ($program)
                                <p class="mt-0.5 text-xs text-mist">{{ $program->subtitle }}</p>
                            @endif
                        </div>
                        @if (! empty($wizard['training_batch_id']))
                            @php
                                $selectedBatch = $batches->firstWhere('id', (int) $wizard['training_batch_id']);
                            @endphp
                            @if ($selectedBatch)
                                <div class="sm:col-span-2">
                                    <p class="text-xs text-mist">Preferred Batch</p>
                                    <p class="mt-0.5 text-sm font-medium text-starlight">{{ $selectedBatch->name }} · {{ $selectedBatch->schedule_range }}</p>
                                    <p class="mt-0.5 text-xs text-mist">{{ $selectedBatch->schedule }} · {{ $selectedBatch->venue }}</p>
                                </div>
                            @endif
                        @endif
                        @foreach ([
                            'Enrollment Type' => ($wizard['enrollment_type'] ?? '') === 'early_bird' ? 'Early Bird — PHP '.number_format((float) ($program?->early_bird_fee ?? 0)) : 'Regular — PHP '.number_format((float) ($program?->fee ?? 0)),
                            'Technician Knowledge' => \App\Models\ApplicantProfile::TECHNICIAN_KNOWLEDGE_LEVELS[$wizard['technician_knowledge'] ?? ''] ?? '—',
                            'Repair Experience' => match ($wizard['previous_repair_experience'] ?? '') {
                                'none' => 'None — complete beginner',
                                'basic' => 'Basic — screen batteries, simple swaps',
                                'intermediate' => 'Intermediate — components & diagnostics',
                                'advanced' => 'Advanced — board-level repair experience',
                                default => '—',
                            },
                            'Occupation' => $wizard['occupation'] ?: '—',
                        ] as $label => $value)
                            <div>
                                <p class="text-xs text-mist">{{ $label }}</p>
                                <p class="mt-0.5 text-sm font-medium text-starlight">{{ $value }}</p>
                            </div>
                        @endforeach
                    </div>
                </section>

                {{-- Documents review --}}
                <section class="mt-9">
                    <div class="flex items-center justify-between">
                        <h3 class="tech-label text-mint">03 · Document Requirements</h3>
                        <a href="{{ route('applicant.enrollment.create', ['step' => 3]) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-cyan-glow transition-colors hover:text-mint">
                            <x-icon name="pencil" class="h-3 w-3" />
                            EDIT
                        </a>
                    </div>
                    <div class="mt-4 space-y-3 rounded-xl border border-tech-border bg-void/50 px-6 py-5">
                        @foreach ($documentLabels as $type => $label)
                            @if (isset($wizard['documents'][$type]))
                                <div class="flex items-center gap-3">
                                    <x-icon name="file-check-2" class="h-4 w-4 shrink-0 text-mint" />
                                    <p class="text-sm font-medium text-starlight">{{ $label }}</p>
                                    <p class="truncate text-xs text-mist">{{ $wizard['documents'][$type]['original_filename'] }} · {{ number_format($wizard['documents'][$type]['file_size'] / 1024) }} KB</p>
                                    <span class="badge ml-auto border border-mint/30 bg-mint/10 text-mint">READY</span>
                                </div>
                            @else
                                <div class="flex items-center gap-3">
                                    <x-icon name="file-x" class="h-4 w-4 shrink-0 text-mist" />
                                    <p class="text-sm font-medium text-mist">{{ $label }}</p>
                                    <span class="badge ml-auto border border-tech-border bg-void text-mist">NOT PROVIDED</span>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </section>

                {{-- Payment review --}}
                <section class="mt-9">
                    <div class="flex items-center justify-between">
                        <h3 class="tech-label text-mint">04 · Payment Information</h3>
                        <a href="{{ route('applicant.enrollment.create', ['step' => 4]) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-cyan-glow transition-colors hover:text-mint">
                            <x-icon name="pencil" class="h-3 w-3" />
                            EDIT
                        </a>
                    </div>
                    <div class="mt-4 grid gap-x-8 gap-y-3 rounded-xl border border-tech-border bg-void/50 px-6 py-5 sm:grid-cols-2">
                        @foreach ([
                            'Payment Method' => $wizard['payment_method'] ?? '—',
                            'Payer Name' => $wizard['payer_name'] ?? '—',
                            'Reference Number' => $wizard['payer_reference'] ?? '—',
                            'Amount Paid' => 'PHP '.number_format((float) ($wizard['amount'] ?? 0)),
                        ] as $label => $value)
                            <div>
                                <p class="text-xs text-mist">{{ $label }}</p>
                                <p class="mt-0.5 text-sm font-medium text-starlight">{{ $value }}</p>
                            </div>
                        @endforeach
                        <div class="sm:col-span-2">
                            <p class="text-xs text-mist">Proof of Payment</p>
                            @if (isset($wizard['payment_proof']['temp_path']))
                                <p class="mt-0.5 flex items-center gap-2 text-sm font-medium text-starlight">
                                    <x-icon name="file-check-2" class="h-4 w-4 text-mint" />
                                    {{ $wizard['payment_proof']['original_filename'] }} · {{ number_format($wizard['payment_proof']['file_size'] / 1024) }} KB
                                </p>
                            @else
                                <p class="mt-0.5 text-sm font-medium text-mist">Not uploaded</p>
                            @endif
                        </div>
                    </div>
                </section>

                {{-- Consent --}}
                <section class="mt-9">
                    <h3 class="tech-label text-mint">05 · Consent</h3>
                    <div class="mt-4 space-y-4 rounded-xl border border-tech-border bg-void/50 px-6 py-5">
                        <label class="flex cursor-pointer items-start gap-3">
                            <input type="checkbox" name="terms" value="1" required
                                   class="mt-0.5 h-4 w-4 shrink-0 cursor-pointer appearance-none rounded border border-tech-border bg-void checked:border-mint checked:bg-mint focus:outline-none focus:ring-2 focus:ring-mint/30" />
                            <span class="text-sm leading-relaxed text-mist">
                                I accept the <span class="font-semibold text-starlight">Terms and Conditions</span> of TechTalk Training Center. I understand that my enrollment is subject to slot availability and verification by the admissions team, and that the training fee is non-refundable once my slot is confirmed.
                            </span>
                        </label>
                        @error('terms')
                            <p class="flex items-center gap-1.5 text-xs text-red-400">
                                <x-icon name="alert-circle" class="h-3.5 w-3.5" />
                                {{ $message }}
                            </p>
                        @enderror

                        <label class="flex cursor-pointer items-start gap-3">
                            <input type="checkbox" name="privacy" value="1" required
                                   class="mt-0.5 h-4 w-4 shrink-0 cursor-pointer appearance-none rounded border border-tech-border bg-void checked:border-mint checked:bg-mint focus:outline-none focus:ring-2 focus:ring-mint/30" />
                            <span class="text-sm leading-relaxed text-mist">
                                I consent to the collection and processing of my personal information in accordance with the <span class="font-semibold text-starlight">Data Privacy Act of 2012 (RA 10173)</span>. I understand my documents will be used solely for enrollment processing and training administration.
                            </span>
                        </label>
                        @error('privacy')
                            <p class="flex items-center gap-1.5 text-xs text-red-400">
                                <x-icon name="alert-circle" class="h-3.5 w-3.5" />
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </section>

                {{-- Fee summary --}}
                <div class="mt-9 flex items-center justify-between rounded-xl border border-mint/30 bg-mint/5 px-6 py-5">
                    <div>
                        <p class="tech-label text-mint">Total Fee Due</p>
                        <p class="display-heading mt-1 text-3xl text-starlight">
                            PHP {{ number_format((float) ($program?->fee ?? 0)) }}
                        </p>
                        @if (($wizard['enrollment_type'] ?? '') === 'early_bird')
                            <p class="mt-1 text-xs text-lime-pop">Early bird rate applied — PHP {{ number_format((float) ($program?->early_bird_fee ?? 0)) }}</p>
                        @endif
                    </div>
                    <x-icon name="graduation-cap" class="h-10 w-10 text-mint" />
                </div>

                {{-- Actions --}}
                <div class="mt-10 flex items-center justify-between border-t border-tech-border pt-7">
                    <a href="{{ route('applicant.enrollment.create', ['step' => 4]) }}" class="btn-ghost !px-5 !py-2.5 !text-sm">
                        <x-icon name="arrow-left" class="h-4 w-4" />
                        BACK
                    </a>
                    <x-ui.confirm
                        title="Submit this application?"
                        message="After you submit, you can no longer edit this application from the wizard. Please review your details before continuing."
                        confirm-label="SUBMIT APPLICATION"
                        cancel-label="REVIEW AGAIN"
                        tone="primary"
                    >
                        <x-slot:trigger>
                            <button type="button" class="btn-primary">
                                <x-icon name="send" class="h-4.5 w-4.5" />
                                SUBMIT APPLICATION
                            </button>
                        </x-slot:trigger>
                    </x-ui.confirm>
                </div>
            </form>
        </div>
    </div>
</x-layouts.portal>
