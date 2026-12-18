<x-layouts.portal :pageTitle="'Dashboard'">
    {{-- Email verification reminder --}}
    @if (! auth()->user()->hasVerifiedEmail())
        <section class="flex flex-col gap-3 rounded-2xl border border-amber-500/30 bg-amber-500/10 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div class="flex min-w-0 items-start gap-3">
                <x-icon name="mail-warning" class="mt-0.5 h-5 w-5 shrink-0 text-amber-400" />
                <p class="text-sm leading-relaxed text-starlight">
                    <span class="font-semibold">Verify your email address.</span>
                    <span class="text-mist">Secure your account and enrollment updates — check your inbox for the verification link.</span>
                </p>
            </div>
            <a href="{{ route('verification.notice') }}" class="btn-outline w-full shrink-0 !border-amber-500/40 !px-5 !py-2.5 !text-sm !text-amber-400 hover:!border-amber-400 sm:w-auto">
                VERIFY NOW
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </section>
    @endif

    {{-- Welcome banner --}}
    <section class="relative overflow-hidden rounded-2xl border border-tech-border bg-abyss tech-grid px-4 py-6 sm:px-8 sm:py-8">
        <div class="circuit-bg pointer-events-none absolute inset-0"></div>
        <div class="relative flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between lg:gap-6">
            <div class="min-w-0">
                <p class="tech-label text-cyan-glow">Welcome back</p>
                <h2 class="display-heading mt-2 text-2xl sm:text-4xl">
                    Hey, <span class="gradient-text glow-text">{{ auth()->user()->first_name }}</span>
                </h2>
                <p class="mt-3 max-w-xl text-sm text-mist">
                    @if ($activeEnrollment)
                        Track your enrollment progress below, or jump straight to your application status.
                    @else
                        You have no active enrollment yet. Start your application to secure a slot in the next training batch.
                    @endif
                </p>
            </div>
            <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
                <a href="{{ route('applicant.testimonial') }}" class="btn-outline w-full shrink-0 sm:w-auto">
                    <x-icon name="star" class="h-4.5 w-4.5" />
                    {{ $testimonial ? 'UPDATE TESTIMONIAL' : 'TESTIMONIAL' }}
                </a>
                <a href="{{ route('applicant.enrollment.start') }}" class="btn-primary w-full shrink-0 sm:w-auto">
                    <x-icon name="zap" class="h-4.5 w-4.5" />
                    {{ $activeEnrollment ? 'NEW ENROLLMENT' : 'START ENROLLMENT' }}
                </a>
            </div>
        </div>
    </section>

    <section class="mt-8 rounded-2xl border border-tech-border bg-abyss p-4 sm:p-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0">
                <p class="tech-label text-mint">Training feedback</p>
                <h3 class="mt-2 font-display text-lg font-bold uppercase text-starlight">Rate your training</h3>
                <p class="mt-1 text-sm text-mist">
                    @if ($testimonial)
                        You rated the training {{ $testimonial->rating }} out of 5. You can update your testimonial anytime.
                    @elseif ($canSubmitTestimonial)
                        Tell us how the training went. 1 is the lowest and 5 is the highest.
                    @else
                        After you finish training, use this button to rate the program from 1 to 5.
                    @endif
                </p>
            </div>
            <a href="{{ route('applicant.testimonial') }}" class="btn-primary w-full shrink-0 !px-5 !py-2.5 !text-sm sm:w-auto">
                <x-icon name="star" class="h-4 w-4" />
                {{ $testimonial ? 'UPDATE RATING' : 'RATE TRAINING' }}
            </a>
        </div>
    </section>

    {{-- Stat cards --}}
    <section class="mt-8 grid gap-4 sm:grid-cols-2">
        @foreach ([
            ['loader', 'Pending Review', $stats['pending'], 'text-amber-400', 'border-amber-500/30'],
            ['check-circle-2', 'Approved', $stats['approved'], 'text-mint', 'border-mint/30'],
        ] as [$icon, $label, $value, $textColor, $borderColor])
            <div class="neon-card rounded-2xl p-4 sm:p-6">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg border {{ $borderColor }} bg-void">
                        <x-icon :name="$icon" class="h-5 w-5 {{ $textColor }}" />
                    </span>
                </div>
                <p class="mt-4 font-display text-3xl font-bold {{ $textColor }}">{{ $value }}</p>
                <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-mist">{{ $label }}</p>
            </div>
        @endforeach
    </section>

    {{-- Active enrollment tracker --}}
    @if ($activeEnrollment)
        <section class="mt-8 rounded-2xl border border-tech-border bg-abyss p-4 sm:p-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="min-w-0">
                    <p class="tech-label text-cyan-glow">Active Application</p>
                    <h3 class="mt-2 font-display text-lg font-bold text-starlight sm:text-xl">
                        {{ $activeEnrollment->program->title }}
                    </h3>
                    <p class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-mist">
                        <span class="break-all font-tech tracking-wider text-mint">{{ $activeEnrollment->reference_number }}</span>
                        <span class="inline-flex items-center gap-1">
                            <x-icon name="calendar" class="h-3.5 w-3.5" />
                            {{ $activeEnrollment->submitted_at?->format('M j, Y') ?? 'Not submitted' }}
                        </span>
                        <span>{{ ucfirst(str_replace('_', ' ', $activeEnrollment->enrollment_type)) }} · PHP {{ number_format((float) $activeEnrollment->fee_amount) }}</span>
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                    <x-status-badge :status="$activeEnrollment->status" />
                    <a href="{{ route('applicant.enrollments.show', $activeEnrollment) }}" class="btn-outline w-full !px-5 !py-2.5 !text-sm sm:w-auto">
                        VIEW DETAILS
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
            </div>

            {{-- Tracker --}}
            <ol class="mt-8 grid gap-4 sm:grid-cols-4">
                @foreach ($activeEnrollment->trackerSteps() as $index => $trackerStep)
                    <li class="relative">
                        <div class="flex items-center gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border-2 transition-all duration-300
                                {{ $trackerStep['complete'] ? 'border-mint bg-mint/15 text-mint shadow-mint' : ($trackerStep['active'] ? 'border-cyan-glow bg-cyan-glow/10 text-cyan-glow' : 'border-tech-border bg-void text-mist') }}">
                                @if ($trackerStep['complete'])
                                    <x-icon name="check" class="h-4 w-4" />
                                @else
                                    <span class="font-display text-xs font-bold">{{ $index + 1 }}</span>
                                @endif
                            </span>
                            @if (! $loop->last)
                                <span class="hidden h-0.5 flex-1 rounded {{ $trackerStep['complete'] ? 'bg-mint/50' : 'bg-tech-border' }} sm:block"></span>
                            @endif
                        </div>
                        <p class="mt-3 text-xs font-semibold leading-tight {{ $trackerStep['complete'] ? 'text-mint' : ($trackerStep['active'] ? 'text-cyan-glow' : 'text-mist') }}">
                            {{ $trackerStep['label'] }}
                        </p>
                    </li>
                @endforeach
            </ol>
        </section>
    @endif

    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        {{-- Recent enrollments --}}
        <section class="rounded-2xl border border-tech-border bg-abyss lg:col-span-2">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-tech-border px-4 py-5 sm:px-6">
                <h3 class="font-display text-base font-bold uppercase tracking-wide text-starlight">My Applications</h3>
                <a href="{{ route('applicant.enrollments.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-mint transition-colors hover:text-lime-pop">
                    View all
                    <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                </a>
            </div>
            <div class="table-scroll">
                <table class="tech-table min-w-[560px]">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Program</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($enrollments as $enrollment)
                            <tr>
                                <td>
                                    <a href="{{ route('applicant.enrollments.show', $enrollment) }}" class="font-tech text-xs tracking-wider text-mint transition-colors hover:text-lime-pop">
                                        {{ $enrollment->reference_number }}
                                    </a>
                                    <p class="mt-0.5 text-xs text-mist">{{ $enrollment->submitted_at?->format('M j, Y') ?? $enrollment->created_at->format('M j, Y') }}</p>
                                </td>
                                <td class="text-sm">{{ $enrollment->program->title }}</td>
                                <td><x-status-badge :status="$enrollment->status" /></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-10 text-center text-mist">
                                    <div class="table-empty">
                                        No enrollment applications yet.
                                        <a href="{{ route('applicant.enrollment.start') }}" class="text-mint underline-offset-4 hover:underline">Start one now</a>.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Announcements --}}
        <section class="rounded-2xl border border-tech-border bg-abyss">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-tech-border px-4 py-5 sm:px-6">
                <h3 class="font-display text-base font-bold uppercase tracking-wide text-starlight">Announcements</h3>
                <x-icon name="megaphone" class="h-4 w-4 text-mint" />
            </div>
            <div class="divide-y divide-tech-border/60">
                @forelse ($announcements as $announcement)
                    <article class="px-6 py-4">
                        <p class="flex items-center gap-2 text-xs text-mist">
                            <span class="pulse-dot inline-block h-1.5 w-1.5 rounded-full bg-mint"></span>
                            {{ $announcement->published_at?->format('M j, Y') ?? $announcement->created_at->format('M j, Y') }}
                        </p>
                        <h4 class="mt-1.5 text-sm font-semibold text-starlight">{{ $announcement->title }}</h4>
                        <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-mist">{{ $announcement->content }}</p>
                    </article>
                @empty
                    <p class="px-6 py-8 text-center text-sm text-mist">No announcements yet.</p>
                @endforelse
            </div>
        </section>
    </div>

    {{-- My batches --}}
    @if ($myBatches->isNotEmpty())
        <section class="mt-8 rounded-2xl border border-tech-border bg-abyss p-6">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h3 class="font-display text-base font-bold uppercase tracking-wide text-starlight">My Training Schedule</h3>
                <a href="{{ route('applicant.schedules') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-mint transition-colors hover:text-lime-pop">
                    Full schedule
                    <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                </a>
            </div>
            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                @foreach ($myBatches as $batch)
                    <div class="flex items-start gap-4 rounded-xl border border-tech-border bg-void/60 px-5 py-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-mint/30 bg-mint/10">
                            <x-icon name="calendar-days" class="h-5 w-5 text-mint" />
                        </span>
                        <div>
                            <p class="text-sm font-semibold text-starlight">{{ $batch->name }}</p>
                            <p class="mt-0.5 text-xs text-mist">{{ $batch->program->title }}</p>
                            <p class="mt-1.5 text-xs text-cyan-glow">{{ $batch->schedule_range }} · {{ $batch->schedule }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.portal>
