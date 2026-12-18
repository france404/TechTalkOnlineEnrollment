<x-layouts.public>
    @php
        $featuredProgram = $programs->first();
        $earlyBird = $featuredProgram?->early_bird_fee ?? 15000;
        $regular = $featuredProgram?->fee ?? 20000;
    @endphp

    {{-- Page hero --}}
    <section class="relative overflow-hidden bg-void tech-grid">
        <div class="circuit-bg pointer-events-none absolute inset-0"></div>
        <div class="pointer-events-none absolute -right-32 top-10 h-96 w-96 rounded-full bg-cyan-glow/10 blur-[130px]"></div>

        <div class="relative mx-auto max-w-7xl px-5 py-20 sm:px-10 lg:px-14 lg:py-28">
            <div class="max-w-3xl">
                <span class="tech-label rounded-full border border-mint/40 bg-mint/10 px-4 py-1.5 text-mint">Training Programs</span>
                <h1 class="display-heading mt-6 text-4xl sm:text-6xl lg:text-7xl">
                    Master the <span class="gradient-text glow-text">Art of Repair</span>
                </h1>
                <p class="mt-6 max-w-2xl text-base leading-relaxed text-mist">
                    Every TechTalk program combines focused theory with intensive hands-on bench work. Choose your track and start building professional repair skills.
                </p>
            </div>
        </div>
    </section>

    {{-- Programs + modules --}}
    <section class="border-t border-tech-border/60 bg-abyss">
        <div class="mx-auto max-w-7xl space-y-10 px-5 py-20 sm:px-10 lg:px-14">
            @forelse ($programs as $program)
                @php
                    $moduleGroups = $program->modules->groupBy('category');
                @endphp
                <article class="neon-card overflow-hidden rounded-2xl">
                    <div class="flex flex-col gap-6 border-b border-tech-border/60 bg-carbon/60 px-4 py-6 sm:px-8 sm:py-8 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            @if ($program->hero_badge)
                                <span class="tech-label rounded-full border border-lime-pop/40 bg-lime-pop/10 px-3 py-1 text-lime-pop">{{ $program->hero_badge }}</span>
                            @endif
                            <h2 class="display-heading mt-3 text-3xl sm:text-4xl">{{ $program->title }}</h2>
                            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-mist">{{ $program->subtitle }}</p>
                            <div class="mt-5 flex flex-wrap gap-3">
                                <span class="badge border border-cyan-glow/30 bg-cyan-glow/10 text-cyan-glow">
                                    <x-icon name="clock" class="h-3.5 w-3.5" />
                                    {{ $program->duration }}
                                </span>
                                <span class="badge border border-mint/30 bg-mint/10 text-mint">
                                    <x-icon name="layers" class="h-3.5 w-3.5" />
                                    {{ $program->modules->count() }} Course Modules
                                </span>
                                <span class="badge border {{ $program->remainingSlots() > 0 ? 'border-lime-pop/30 bg-lime-pop/10 text-lime-pop' : 'border-red-500/30 bg-red-500/10 text-red-400' }}">
                                    <x-icon name="users" class="h-3.5 w-3.5" />
                                    {{ $program->remainingSlots() }} slots left
                                </span>
                            </div>
                        </div>

                        <div class="shrink-0 lg:text-right">
                            <p class="tech-label text-mist">Early Bird</p>
                            <p class="font-display text-4xl font-bold text-mint glow-text">PHP {{ number_format((float) $program->early_bird_fee) }}</p>
                            <p class="mt-2 text-sm text-mist">Regular fee: <span class="font-semibold text-starlight">PHP {{ number_format((float) $program->fee) }}</span></p>
                            <a href="{{ auth()->check() ? route('applicant.enrollment.start') : route('register') }}" class="btn-primary mt-5 w-full lg:w-auto">
                                <x-icon name="zap" class="h-4.5 w-4.5" />
                                ENROLL NOW
                            </a>
                        </div>
                    </div>

                    {{-- Course modules by category --}}
                    <div class="grid gap-px bg-tech-border/60 md:grid-cols-2">
                        @foreach ($moduleGroups as $category => $modules)
                            <div class="bg-void px-4 py-6 sm:px-8 sm:py-8">
                                <h3 class="tech-label text-cyan-glow">{{ \App\Models\CourseModule::CATEGORIES[$category] ?? $category }}</h3>
                                <ul class="mt-5 space-y-3.5">
                                    @foreach ($modules as $module)
                                        <li class="flex items-start gap-3">
                                            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded border border-mint/40 bg-mint/10">
                                                <x-icon name="check" class="h-3 w-3 text-mint" />
                                            </span>
                                            <div>
                                                <p class="text-sm font-semibold text-starlight">{{ $module->title }}</p>
                                                @if ($module->description)
                                                    <p class="mt-1 text-xs leading-relaxed text-mist">{{ $module->description }}</p>
                                                @endif
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>

                    @if ($program->description)
                        <div class="border-t border-tech-border/60 px-4 py-5 sm:px-8 sm:py-6">
                            <p class="text-sm leading-relaxed text-mist">{{ $program->description }}</p>
                        </div>
                    @endif
                </article>
            @empty
                <p class="text-mist">Training programs will be published soon.</p>
            @endforelse
        </div>
    </section>

    {{-- Pricing summary --}}
    <section class="border-t border-tech-border/60 bg-void tech-grid-fine">
        <div class="mx-auto max-w-7xl px-5 py-20 sm:px-10 lg:px-14">
            <div class="mx-auto max-w-3xl text-center">
                <p class="tech-label text-cyan-glow">Investment</p>
                <h2 class="display-heading mt-3 text-4xl sm:text-5xl">Training Fees</h2>
            </div>

            <div class="mx-auto mt-12 grid max-w-4xl gap-6 md:grid-cols-2">
                <div class="neon-card neon-card-accent relative min-w-0 rounded-2xl p-5 sm:p-8">
                    <span class="tech-label absolute -top-3 left-6 rounded-full border border-mint/50 bg-mint px-4 py-1 text-void">BEST VALUE</span>
                    <p class="tech-label text-mint">{{ setting('promo_early_bird_label', 'Early Bird') }}</p>
                    <p class="display-heading mt-4 text-5xl text-mint glow-text">PHP {{ number_format((float) $earlyBird) }}</p>
                    <ul class="mt-6 space-y-3 text-sm">
                        @foreach ([
                            'Full access to the ' . ($featuredProgram?->duration ?? '5-day') . ' hands-on training',
                            'All course modules and lab materials',
                            'Certificate of completion',
                            'Priority slot reservation',
                        ] as $benefit)
                            <li class="flex items-start gap-3 text-starlight/90">
                                <x-icon name="check-circle-2" class="mt-0.5 h-4 w-4 shrink-0 text-mint" />
                                {{ $benefit }}
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ auth()->check() ? route('applicant.enrollment.start') : route('register') }}" class="btn-primary mt-8 w-full">
                        <x-icon name="zap" class="h-4.5 w-4.5" />
                        AVAIL EARLY BIRD
                    </a>
                </div>

                <div class="neon-card min-w-0 rounded-2xl p-5 sm:p-8">
                    <p class="tech-label text-mist">{{ setting('promo_regular_label', 'Regular Fee') }}</p>
                    <p class="display-heading mt-4 text-5xl text-starlight">PHP {{ number_format((float) $regular) }}</p>
                    <ul class="mt-6 space-y-3 text-sm">
                        @foreach ([
                            'Same full training coverage',
                            'Enroll after the early bird deadline',
                            'Certificate of completion',
                            'Slot subject to availability',
                        ] as $benefit)
                            <li class="flex items-start gap-3 text-starlight/90">
                                <x-icon name="check-circle-2" class="mt-0.5 h-4 w-4 shrink-0 text-mint" />
                                {{ $benefit }}
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ auth()->check() ? route('applicant.enrollment.start') : route('register') }}" class="btn-outline mt-8 w-full">
                        <x-icon name="graduation-cap" class="h-4.5 w-4.5" />
                        ENROLL REGULAR
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Class schedules --}}
    <section class="border-t border-tech-border/60 bg-abyss">
        <div class="mx-auto max-w-7xl px-5 py-20 sm:px-10 lg:px-14">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="tech-label text-cyan-glow">Class Schedules</p>
                    <h2 class="display-heading mt-3 text-4xl sm:text-5xl">Upcoming Batches</h2>
                </div>
                <a href="{{ route('public.contact') }}" class="btn-ghost">
                    <x-icon name="calendar" class="h-4.5 w-4.5" />
                    REQUEST A SCHEDULE
                </a>
            </div>

            <div class="mt-10 overflow-hidden rounded-2xl border border-tech-border">
                <div class="overflow-x-auto">
                    <table class="tech-table min-w-[720px]">
                        <thead>
                            <tr>
                                <th>Batch</th>
                                <th>Program</th>
                                <th>Schedule</th>
                                <th>Venue</th>
                                <th>Slots</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($batches as $batch)
                                <tr>
                                    <td>
                                        <p class="font-semibold text-starlight">{{ $batch->name }}</p>
                                        <p class="mt-0.5 font-tech text-xs uppercase tracking-wider text-mist">{{ $batch->code }}</p>
                                    </td>
                                    <td class="text-mist">{{ $batch->program->title }}</td>
                                    <td>
                                        <p class="text-starlight">{{ $batch->schedule_range }}</p>
                                        <p class="mt-0.5 text-xs text-mist">{{ $batch->schedule }}</p>
                                    </td>
                                    <td class="text-mist">{{ $batch->venue }}</td>
                                    <td>
                                        <span class="badge border {{ $batch->remainingSlots() > 0 ? 'border-mint/30 bg-mint/10 text-mint' : 'border-red-500/30 bg-red-500/10 text-red-400' }}">
                                            <x-icon name="users" class="h-3.5 w-3.5" />
                                            {{ $batch->remainingSlots() }} / {{ $batch->capacity }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-10 text-center text-mist"><div class="table-empty">New batch schedules will be announced soon.</div></td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <p class="mt-4 text-xs text-mist/70">
                <x-icon name="info" class="mr-1.5 inline h-3.5 w-3.5" />
                {{ setting('slots_note') }} Slot availability updates in real time as enrollments are approved.
            </p>
        </div>
    </section>
</x-layouts.public>
