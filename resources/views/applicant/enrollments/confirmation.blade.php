<x-layouts.portal :pageTitle="'Application Submitted'">
    <div class="mx-auto max-w-3xl">
        {{-- Success hero --}}
        <section class="relative overflow-hidden rounded-2xl border border-mint/40 bg-abyss tech-grid px-4 py-10 text-center sm:px-8 sm:py-12">
            <div class="circuit-bg pointer-events-none absolute inset-0"></div>
            <div class="pointer-events-none absolute left-1/2 top-0 h-64 w-64 -translate-x-1/2 rounded-full bg-mint/10 blur-[100px]"></div>

            <div class="relative">
                <span class="mx-auto flex h-20 w-20 items-center justify-center rounded-full border-2 border-mint/50 bg-mint/10 shadow-mint">
                    <x-icon name="check" class="h-9 w-9 text-mint" />
                </span>
                <h2 class="display-heading mt-7 text-3xl sm:text-5xl">
                    Application <span class="gradient-text glow-text">Submitted</span>
                </h2>
                <p class="mx-auto mt-4 max-w-lg text-sm leading-relaxed text-mist">
                    Your enrollment application has been received and is now queued for review by the TechTalk admissions team. Keep your reference number for any follow-ups.
                </p>
                <p class="mx-auto mt-7 w-full max-w-full rounded-xl border border-mint/40 bg-mint/10 px-4 py-4 sm:w-fit sm:px-8">
                    <span class="tech-label block text-mint">Reference Number</span>
                    <span class="font-tech mt-1.5 block break-all text-xl font-bold tracking-wide text-starlight sm:text-2xl sm:tracking-[0.2em]">{{ $enrollment->reference_number }}</span>
                </p>

                @php($facebookUrl = setting('facebook_url'))
                <div class="mx-auto mt-6 max-w-xl rounded-xl border border-cyan-glow/30 bg-cyan-glow/5 px-5 py-5 text-left">
                    <div class="flex items-start gap-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-cyan-glow/40 bg-cyan-glow/10">
                            <x-icon name="facebook" class="h-5 w-5 text-cyan-glow" />
                        </span>
                        <div class="min-w-0">
                            <p class="tech-label text-cyan-glow">Payment & Faster Review</p>
                            <p class="mt-2 text-sm leading-relaxed text-mist">
                                For payment and a faster review, message our official Facebook account.
                                Download your enrollment confirmation below, then send it in Facebook Messenger so the admissions team can arrange your payment.
                            </p>
                            @if (filled($facebookUrl))
                                <a href="{{ $facebookUrl }}" target="_blank" rel="noopener"
                                   class="btn-outline mt-4 inline-flex !px-4 !py-2 !text-xs">
                                    <x-icon name="facebook" class="h-4 w-4" />
                                    MESSAGE US ON FACEBOOK
                                    <x-icon name="external-link" class="h-3.5 w-3.5" />
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Summary --}}
        <section class="mt-8 rounded-2xl border border-tech-border bg-abyss p-5 sm:p-8">
            <h3 class="tech-label text-cyan-glow">Application Summary</h3>
            <div class="mt-6 grid gap-x-8 gap-y-5 sm:grid-cols-2">
                @foreach ([
                    ['user', 'Applicant', $enrollment->user->full_name],
                    ['graduation-cap', 'Program', $enrollment->program->title],
                    ['calendar-days', 'Batch', $enrollment->batch?->name ?? 'To be assigned'],
                    ['tag', 'Enrollment Type', ucfirst(str_replace('_', ' ', $enrollment->enrollment_type))],
                    ['wallet', 'Fee Amount', 'PHP '.number_format((float) $enrollment->fee_amount)],
                ] as [$icon, $label, $value])
                    <div class="flex items-start gap-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-tech-border bg-void">
                            <x-icon :name="$icon" class="h-4.5 w-4.5 text-mint" />
                        </span>
                        <div>
                            <p class="text-xs text-mist">{{ $label }}</p>
                            <p class="mt-0.5 break-words text-sm font-semibold text-starlight">{{ $value }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Next steps --}}
        <section class="mt-8 rounded-2xl border border-tech-border bg-abyss p-5 sm:p-8">
            <h3 class="tech-label text-cyan-glow">What Happens Next?</h3>
            <ol class="mt-6 space-y-5">
                @foreach ([
                    'Message our official Facebook account, send your enrollment confirmation, and arrange your payment there.',
                    'The admissions team verifies your payment and reviews your application.',
                    'You receive a notification once your enrollment is approved and your slot is reserved.',
                    'Report to your assigned training batch on the scheduled start date.',
                ] as $index => $nextStep)
                    <li class="flex items-start gap-4">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full border border-mint/40 bg-mint/10 font-display text-xs font-bold text-mint">{{ $index + 1 }}</span>
                        <p class="text-sm leading-relaxed text-starlight/90">{{ $nextStep }}</p>
                    </li>
                @endforeach
            </ol>
        </section>

        {{-- Actions --}}
        <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
            <a href="{{ route('applicant.enrollments.show', $enrollment) }}" class="btn-primary">
                <x-icon name="file-text" class="h-4.5 w-4.5" />
                TRACK MY APPLICATION
            </a>
            <a href="{{ route('applicant.enrollments.confirmation.print', $enrollment) }}" class="btn-outline">
                <x-icon name="download" class="h-4.5 w-4.5" />
                DOWNLOAD CONFIRMATION PDF
            </a>
            <a href="{{ route('applicant.dashboard') }}" class="btn-ghost">
                <x-icon name="layout-dashboard" class="h-4.5 w-4.5" />
                BACK TO DASHBOARD
            </a>
        </div>
    </div>
</x-layouts.portal>
