<x-layouts.public>
    {{-- Page hero --}}
    <section class="relative overflow-hidden bg-void tech-grid">
        <div class="circuit-bg pointer-events-none absolute inset-0"></div>
        <div class="pointer-events-none absolute -left-32 top-0 h-96 w-96 rounded-full bg-mint/10 blur-[130px]"></div>

        <div class="relative mx-auto max-w-7xl px-5 py-20 sm:px-10 lg:px-14 lg:py-28">
            <div class="max-w-3xl">
                <span class="tech-label rounded-full border border-mint/40 bg-mint/10 px-4 py-1.5 text-mint">About TechTalk</span>
                <h1 class="display-heading mt-6 text-4xl sm:text-6xl lg:text-7xl">
                    We Train the <span class="gradient-text glow-text">Repair Experts</span> of Tomorrow
                </h1>
                <p class="mt-6 max-w-2xl text-base leading-relaxed text-mist">
                    {{ setting('about_text') }}
                </p>
            </div>
        </div>
    </section>

    {{-- Mission / Vision / Values --}}
    <section class="border-t border-tech-border/60 bg-abyss">
        <div class="mx-auto max-w-7xl px-5 py-20 sm:px-10 lg:px-14">
            <div class="grid gap-6 lg:grid-cols-3">
                @foreach ([
                    ['target', 'Our Mission', 'To make professional-grade mobile phone repair skills accessible to every Filipino technician through hands-on, industry-aligned training.'],
                    ['telescope', 'Our Vision', 'To be the leading technology training center producing board-level repair specialists recognized across the industry.'],
                    ['heart-handshake', 'Our Values', 'Integrity in every repair, mastery in every skill, and genuine care for every student who walks into our training lab.'],
                ] as [$icon, $title, $description])
                    <div class="neon-card min-w-0 rounded-2xl p-5 sm:p-8">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-mint/30 bg-mint/10">
                            <x-icon :name="$icon" class="h-6 w-6 text-mint" />
                        </span>
                        <h3 class="mt-6 font-display text-xl font-bold uppercase tracking-wide text-starlight">{{ $title }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-mist">{{ $description }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- What we teach --}}
    <section class="border-t border-tech-border/60 bg-void">
        <div class="mx-auto max-w-7xl px-5 py-20 sm:px-10 lg:px-14">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="tech-label text-cyan-glow">Curriculum</p>
                    <h2 class="display-heading mt-3 text-4xl sm:text-5xl">What We Teach</h2>
                </div>
                <p class="max-w-md text-sm leading-relaxed text-mist">
                    Our programs are built around real repair bench work — from basic teardown to advanced board-level diagnostics — using industry-standard tools.
                </p>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-2">
                @forelse ($programs as $program)
                    <div class="neon-card min-w-0 rounded-2xl p-5 sm:p-8">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="font-display text-xl font-bold uppercase text-starlight">{{ $program->title }}</h3>
                                <p class="mt-1.5 font-tech text-xs uppercase tracking-[0.18em] text-cyan-glow">{{ $program->duration }}</p>
                            </div>
                            <span class="tech-label rounded-full border border-lime-pop/40 bg-lime-pop/10 px-3 py-1 text-lime-pop">
                                {{ $program->modules->count() }} Modules
                            </span>
                        </div>
                        <p class="mt-4 text-sm leading-relaxed text-mist">{{ $program->description }}</p>

                        <div class="mt-6 space-y-2">
                            @foreach ($program->modules->take(6) as $module)
                                <div class="flex items-start gap-3 text-sm">
                                    <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-mint" />
                                    <span class="text-starlight/90">{{ $module->title }}</span>
                                </div>
                            @endforeach
                            @if ($program->modules->count() > 6)
                                <a href="{{ route('public.training') }}" class="mt-2 inline-flex items-center gap-2 text-sm font-semibold text-mint transition-colors hover:text-lime-pop">
                                    View full curriculum
                                    <x-icon name="arrow-right" class="h-4 w-4" />
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-mist">Training programs will be published soon.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Why TechTalk --}}
    <section class="border-t border-tech-border/60 bg-abyss tech-grid-fine">
        <div class="mx-auto max-w-7xl px-5 py-20 sm:px-10 lg:px-14">
            <p class="tech-label text-cyan-glow">Why Choose Us</p>
            <h2 class="display-heading mt-3 text-4xl sm:text-5xl">Built for Serious Technicians</h2>

            <div class="mt-12 grid gap-px overflow-hidden rounded-2xl border border-tech-border bg-tech-border sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['microscope', 'Board-Level Focus', 'Go beyond screen swaps — master micro-soldering and circuit diagnostics.'],
                    ['briefcase', 'Industry Tools', 'Train on hot air stations, ultrasonic cleaners, and DC power supplies used in real shops.'],
                    ['users', 'Small Batches', 'Limited slots per batch so every student gets hands-on bench time with the instructor.'],
                    ['award', 'Certificate', 'Receive a TechTalk certificate recognized by partner repair centers.'],
                ] as [$icon, $title, $description])
                    <div class="bg-carbon p-5 transition-colors duration-300 hover:bg-[#101A22] sm:p-8">
                        <span class="flex h-11 w-11 items-center justify-center rounded-lg border border-mint/30 bg-mint/10">
                            <x-icon :name="$icon" class="h-5 w-5 text-mint" />
                        </span>
                        <h3 class="mt-5 font-display text-base font-bold uppercase tracking-wide text-starlight">{{ $title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-mist">{{ $description }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="border-t border-tech-border/60 bg-void">
        <div class="relative overflow-hidden">
            <div class="pointer-events-none absolute inset-0 bg-mint/[0.04]"></div>
            <div class="relative mx-auto flex max-w-7xl flex-col items-center gap-8 px-5 py-20 text-center sm:px-10 lg:px-14">
                <h2 class="display-heading max-w-2xl text-4xl sm:text-5xl">Ready to Master the <span class="gradient-text glow-text">Technology?</span></h2>
                <p class="max-w-xl text-sm leading-relaxed text-mist">
                    Join the next batch of aspiring repair specialists. {{ setting('slots_note') }}
                </p>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="{{ auth()->check() ? route('applicant.enrollment.start') : route('register') }}" class="btn-primary">
                        <x-icon name="zap" class="h-4.5 w-4.5" />
                        ENROLL NOW
                    </a>
                    <a href="{{ route('public.how-to-enroll') }}" class="btn-outline">
                        <x-icon name="clipboard-list" class="h-4.5 w-4.5" />
                        HOW TO ENROLL
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
