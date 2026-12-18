<x-layouts.public>
    @php
        $program = $featuredProgram;
        $earlyBird = $program?->early_bird_fee ?? 15000;
        $regular = $program?->fee ?? 20000;
        $remainingSlots = $program?->remainingSlots() ?? 0;
        $earlyBirdSlots = $program?->remainingEarlyBirdSlots() ?? 0;
        $deadline = $program?->enrollment_deadline;
        $highlights = [
            ['smartphone', 'Apple Repair', 'Professional iPhone diagnostics and board repair.'],
            ['bot', 'Android Repair', 'Hardware repair, chip-level fixes, and troubleshooting.'],
            ['circuit-board', 'Board-Level Repair', 'Learn advanced motherboard diagnostics and repair.'],
            ['wrench', 'Hands-on Training', 'Practical training using professional repair tools.'],
        ];
    @endphp

    {{-- =========================================================== --}}
    {{-- HERO — split screen                                         --}}
    {{-- =========================================================== --}}
    <section class="relative flex min-h-[calc(100vh-72px)] flex-col lg:flex-row">
        {{-- LEFT SECTION (72–75%) --}}
        <div class="relative flex min-h-0 flex-1 flex-col justify-between overflow-hidden bg-void tech-grid lg:min-h-[calc(100vh-72px)]">
            <div class="circuit-bg pointer-events-none absolute inset-0"></div>
            <div class="pointer-events-none absolute -left-24 top-16 h-72 w-72 rounded-full bg-mint/10 blur-[120px]"></div>

            <div class="relative z-10 flex h-full flex-col px-5 pb-8 pt-10 sm:px-10 sm:pb-10 sm:pt-14 lg:px-14 lg:pt-20">
                <div class="mb-5 flex flex-wrap items-center gap-2.5 sm:mb-6 sm:gap-3">
                    @if ($program?->hero_badge)
                        <span class="tech-label rounded-full border border-mint/40 bg-mint/10 px-3 py-1.5 text-mint sm:px-4">{{ $program->hero_badge }}</span>
                    @endif
                    <span class="flex items-center gap-2 text-xs text-mist">
                        <span class="pulse-dot inline-block h-1.5 w-1.5 rounded-full bg-mint"></span>
                        {{ $program?->duration ?? '5 Days Seminar' }}
                    </span>
                </div>

                <h1 class="display-heading text-[clamp(2.35rem,10.5vw,3.75rem)] leading-[0.94] sm:text-6xl lg:text-[4.6rem] xl:text-[5.2rem]">
                    {{ setting('hero_title_line_1', 'Become a') }}<br>
                    <span class="text-starlight">{{ setting('hero_title_line_2', 'Mobile Phone') }}</span><br>
                    <span class="gradient-text glow-text">{{ setting('hero_title_line_3', 'Repair Expert') }}</span>
                </h1>

                <p class="mt-5 max-w-xl font-tech text-xs uppercase tracking-[0.16em] text-cyan-glow sm:mt-6 sm:text-sm sm:tracking-[0.18em] sm:text-base">
                    {{ setting('hero_subtitle', 'Apple & Android Masterclass · Board Level Repair Training') }}
                </p>

                <p class="mt-4 max-w-xl text-sm leading-relaxed text-mist sm:mt-5 sm:text-base">
                    {{ setting('hero_description', 'Transform your passion for technology into professional repair skills. Learn advanced mobile phone diagnostics, hardware troubleshooting, chip-level repair, and practical techniques from experienced instructors.') }}
                </p>

                <div class="mt-7 flex w-full flex-col gap-3 sm:mt-8 sm:flex-row sm:flex-wrap sm:gap-4">
                    <a href="#training-program" class="btn-primary w-full sm:w-auto">
                        <x-icon name="graduation-cap" class="h-4.5 w-4.5" />
                        EXPLORE TRAINING
                    </a>
                    <a href="{{ auth()->check() ? route('applicant.enrollment.start') : route('register') }}" class="btn-outline w-full sm:w-auto">
                        <x-icon name="zap" class="h-4.5 w-4.5" />
                        ENROLL NOW
                    </a>
                </div>

                {{-- Mobile hero visual --}}
                <div class="mt-8 flex justify-center xl:hidden">
                    <div class="float-slow hero-visual relative w-[70%] max-w-xs sm:max-w-sm">
                        <img
                            src="{{ asset('images/amt-logo.png') }}"
                            alt="Apple Microsoldering Team logo"
                            class="h-auto w-full object-contain drop-shadow-[0_0_32px_rgba(255,255,255,0.2)]"
                        />
                    </div>
                </div>

                {{-- Desktop hero visual --}}
                <div class="pointer-events-none absolute inset-y-0 right-0 hidden w-[46%] items-center justify-center xl:flex">
                    <div class="float-slow hero-visual relative w-[90%] max-w-lg">
                        <img
                            src="{{ asset('images/amt-logo.png') }}"
                            alt="Apple Microsoldering Team logo"
                            class="h-auto w-full object-contain drop-shadow-[0_0_32px_rgba(255,255,255,0.2)]"
                        />
                    </div>
                </div>
            </div>

            {{-- Training highlights — minimal horizontal blocks --}}
            <div class="relative z-10 border-t border-tech-border/70 bg-abyss/60 backdrop-blur-sm">
                <div class="grid grid-cols-1 divide-y divide-tech-border/60 sm:grid-cols-2 sm:divide-x lg:grid-cols-4">
                    @foreach ($highlights as [$icon, $title, $description])
                        <div class="group flex items-start gap-4 px-6 py-5 transition-colors duration-300 hover:bg-mint/[0.04]">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-mint/30 bg-mint/10 transition-all duration-300 group-hover:border-mint/60 group-hover:shadow-mint">
                                <x-icon :name="$icon" class="h-5 w-5 text-mint" />
                            </span>
                            <div>
                                <h3 class="font-display text-sm font-bold uppercase tracking-wide text-starlight">{{ $title }}</h3>
                                <p class="mt-1 text-xs leading-relaxed text-mist">{{ $description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- RIGHT PROMOTIONAL PANEL (25–28%) --}}
        <aside class="relative w-full shrink-0 overflow-hidden bg-mint text-void lg:w-[27%]">
            <div class="pointer-events-none absolute inset-0 opacity-[0.07]">
                <svg class="h-full w-full" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="circuit" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M0 20 L20 20 L20 0 M20 40 L40 40 L40 20" stroke="#05090D" stroke-width="2" fill="none"/><circle cx="20" cy="20" r="3" fill="#05090D"/></pattern></defs><rect width="100%" height="100%" fill="url(#circuit)"/></svg>
            </div>

            <div class="relative flex h-full flex-col justify-between px-5 py-8 sm:px-7 sm:py-10 lg:px-8 lg:py-14">
                <div>
                    <div class="space-y-1.5">
                        <p class="font-tech text-xs font-bold uppercase tracking-[0.22em] text-void/70">
                            {{ setting('site_tagline', 'Master the Technology') }}
                        </p>
                        <h2 class="display-heading text-2xl leading-[1.05] text-void sm:text-3xl xl:text-4xl">
                            {{ setting('promo_training_days', '5 Days of Hands-on Training') }}
                        </h2>
                        <p class="display-heading text-xl leading-[1.08] text-abyss sm:text-2xl xl:text-3xl">
                            {{ setting('promo_headline', 'Mobile Phone Repair Expert') }}
                        </p>
                    </div>

                    <div class="mt-6 grid gap-4 sm:mt-8 sm:grid-cols-2 lg:mt-10 lg:grid-cols-1 lg:space-y-0">
                        <div class="border-l-4 border-void/60 pl-4">
                            <p class="tech-label text-void/60">{{ setting('promo_early_bird_label', 'Early Bird') }}</p>
                            <p class="font-display text-2xl font-bold text-void sm:text-3xl">PHP {{ number_format((float) $earlyBird) }}</p>
                            <p class="mt-1 flex items-center gap-2 text-xs font-semibold text-void/70">
                                <span class="pulse-dot inline-block h-1.5 w-1.5 rounded-full bg-void"></span>
                                Only {{ $earlyBirdSlots }} early bird slots left
                            </p>
                        </div>
                        <div class="border-l-4 border-void/25 pl-4">
                            <p class="tech-label text-void/60">{{ setting('promo_regular_label', 'Regular Fee') }}</p>
                            <p class="font-display text-xl font-bold text-void/80 sm:text-2xl">PHP {{ number_format((float) $regular) }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-8 sm:mt-10">
                    <p class="text-sm font-semibold leading-relaxed text-void/80">
                        {{ setting('slots_note', 'Limited training slots per batch.') }}
                        @if ($deadline)
                            Enrollment closes <span class="font-bold text-void">{{ $deadline->format('M d, Y') }}</span>.
                        @endif
                    </p>

                    <a href="{{ auth()->check() ? route('applicant.enrollment.start') : route('register') }}"
                       class="mt-5 flex w-full items-center justify-center gap-2 rounded-xl bg-void px-6 py-4 font-display text-base font-bold uppercase tracking-wide text-mint shadow-panel transition-all duration-300 hover:scale-[1.02] hover:shadow-mint">
                        <x-icon name="arrow-right" class="h-5 w-5" />
                        ENROLL NOW
                    </a>

                    <p class="mt-4 text-center text-[11px] font-medium text-void/60">
                        TechTalk Training Center · Quezon City, Philippines
                    </p>
                </div>
            </div>
        </aside>
    </section>

    {{-- =========================================================== --}}
    {{-- ABOUT                                                       --}}
    {{-- =========================================================== --}}
    <section id="about" class="relative border-b border-tech-border bg-abyss py-16 sm:py-24">
        <div class="tech-grid-fine absolute inset-0 opacity-50"></div>
        <div class="relative mx-auto max-w-7xl px-5 lg:px-8">
            <div class="grid items-center gap-10 lg:grid-cols-2 lg:gap-14">
                <div>
                    <span class="tech-label text-mint">// About TechTalk</span>
                    <h2 class="display-heading mt-4 text-3xl sm:text-4xl lg:text-5xl">
                        Professional Training.<br>
                        <span class="gradient-text">Real Repair Skills.</span>
                    </h2>
                    <p class="mt-6 max-w-xl leading-relaxed text-mist">
                        {{ setting('about_text') }}
                    </p>

                    <div class="mt-8 grid grid-cols-1 gap-3 sm:grid-cols-3 sm:gap-4">
                        @foreach ([
                            ['500+', 'Technicians Trained'],
                            ['5', 'Days Hands-on'],
                            ['100%', 'Board-level Focus'],
                        ] as [$stat, $statLabel])
                            <div class="neon-card flex items-center gap-4 rounded-xl p-4 text-left sm:flex-col sm:items-center sm:gap-0 sm:p-4 sm:text-center">
                                <p class="font-display text-2xl font-bold text-mint sm:text-3xl">{{ $stat }}</p>
                                <p class="text-xs text-mist sm:mt-1">{{ $statLabel }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="relative">
                    <div class="neon-card rounded-2xl p-5 sm:p-8">
                        <div class="flex items-center gap-3 sm:gap-4">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-mint/40 bg-mint/10 shadow-mint sm:h-14 sm:w-14">
                                <x-icon name="award" class="h-6 w-6 text-mint sm:h-7 sm:w-7" />
                            </span>
                            <div class="min-w-0">
                                <h3 class="font-display text-lg font-bold sm:text-xl">Certificate of Completion</h3>
                                <p class="text-sm text-mist">Official TechTalk certification</p>
                            </div>
                        </div>

                        <div class="mt-8 space-y-4">
                            @foreach ([
                                ['shield-check', 'Structured curriculum from basics to board-level repair'],
                                ['users', 'Small class sizes for focused mentorship'],
                                ['tool-case', 'Training with industry-standard repair equipment'],
                                ['life-buoy', 'Lifetime support, subject to program terms'],
                            ] as [$benefitIcon, $benefitText])
                                <div class="flex items-start gap-3">
                                    <x-icon :name="$benefitIcon" class="mt-0.5 h-5 w-5 shrink-0 text-mint" />
                                    <p class="text-sm text-starlight/90">{{ $benefitText }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- =========================================================== --}}
    {{-- TOOLS                                                       --}}
    {{-- =========================================================== --}}
    @if ($tools->isNotEmpty())
        <section id="tools" class="relative border-b border-tech-border py-16 sm:py-24">
            <div class="circuit-bg absolute inset-0 opacity-60"></div>
            <div class="relative mx-auto max-w-7xl px-5 lg:px-8">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <span class="tech-label text-mint">// Repair Tools</span>
                        <h2 class="display-heading mt-4 text-3xl sm:text-4xl lg:text-5xl">
                            Tools for the<br>
                            <span class="gradient-text">Repair Bench</span>
                        </h2>
                        <p class="mt-6 max-w-xl leading-relaxed text-mist">
                            Professional tools available from TechTalk. Check the price and stock, then inquire if you want to buy.
                        </p>
                    </div>
                    <a href="{{ route('public.tools') }}" class="btn-outline w-full sm:w-auto">
                        <x-icon name="tool-case" class="h-4.5 w-4.5" />
                        VIEW ALL TOOLS
                    </a>
                </div>

                <div class="mt-10 grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
                    @foreach ($tools as $tool)
                        @include('partials.tool-card', ['tool' => $tool])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- =========================================================== --}}
    {{-- TRAINING PROGRAM + COURSE MODULES                            --}}
    {{-- =========================================================== --}}
    @if ($program)
        <section id="training-program" class="relative py-24">
            <div class="circuit-bg absolute inset-0 opacity-70"></div>
            <div class="relative mx-auto max-w-7xl px-5 lg:px-8">
                <div class="max-w-3xl">
                    <span class="tech-label text-mint">// Training Program</span>
                    <h2 class="display-heading mt-4 text-3xl sm:text-4xl lg:text-5xl">
                        {{ $program->title }}
                    </h2>
                    <p class="mt-3 font-tech text-sm uppercase tracking-[0.18em] text-cyan-glow">{{ $program->subtitle }}</p>
                    <p class="mt-6 leading-relaxed text-mist">{{ $program->description }}</p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <span class="badge border border-mint/30 bg-mint/10 text-mint">
                            <x-icon name="calendar-days" class="h-3.5 w-3.5" />
                            {{ $program->duration }}
                        </span>
                        <span class="badge border border-cyan-glow/30 bg-cyan-glow/10 text-cyan-glow">
                            <x-icon name="users" class="h-3.5 w-3.5" />
                            {{ $program->remainingSlots() }} of {{ $program->max_slots }} slots remaining
                        </span>
                        @if ($program->is_enrollment_open)
                            <span class="badge border border-lime-pop/30 bg-lime-pop/10 text-lime-pop">
                                <x-icon name="check" class="h-3.5 w-3.5" />
                                Enrollment Open
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Course modules --}}
                <div class="mt-16 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                    @foreach (\App\Models\CourseModule::CATEGORIES as $categoryKey => $categoryLabel)
                        @php
                            $modules = $program->modules->where('category', $categoryKey)->where('is_active', true);
                        @endphp
                        @if ($modules->isNotEmpty())
                            <div class="neon-card rounded-2xl p-6">
                                <div class="mb-5 flex items-center gap-3">
                                    <span class="flex h-10 w-10 items-center justify-center rounded-lg border border-mint/30 bg-mint/10">
                                        @php
                                            $categoryIcon = match ($categoryKey) {
                                                'apple_specialist' => 'apple',
                                                'android_specialist' => 'smartphone',
                                                'professional_tools' => 'tool-case',
                                                default => 'award',
                                            };
                                        @endphp
                                        <x-icon :name="$categoryIcon" class="h-5 w-5 text-mint" />
                                    </span>
                                    <h3 class="font-display text-sm font-bold uppercase tracking-wide text-starlight">{{ $categoryLabel }}</h3>
                                </div>
                                <ul class="space-y-2.5">
                                    @foreach ($modules as $module)
                                        <li class="flex items-start gap-2.5">
                                            <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-mint/70"></span>
                                            <div>
                                                <p class="text-sm font-medium text-starlight">{{ $module->title }}</p>
                                                @if ($module->description)
                                                    <p class="mt-0.5 text-xs leading-relaxed text-mist">{{ $module->description }}</p>
                                                @endif
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- =========================================================== --}}
    {{-- PRICING                                                     --}}
    {{-- =========================================================== --}}
    <section id="pricing" class="relative border-y border-tech-border bg-abyss py-16 sm:py-24">
        <div class="tech-grid absolute inset-0 opacity-60"></div>
        <div class="relative mx-auto max-w-7xl px-5 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <span class="tech-label text-mint">// Pricing Plans</span>
                <h2 class="display-heading mt-4 text-3xl sm:text-4xl lg:text-5xl">
                    Invest in Your <span class="gradient-text">Future</span>
                </h2>
                <p class="mt-4 text-sm text-mist sm:text-base">
                    Secure your slot early and save. All fees include training materials, use of professional repair tools, and your certificate of completion.
                </p>
            </div>

            <div class="mx-auto mt-10 grid max-w-4xl gap-8 sm:mt-14 md:grid-cols-2">
                {{-- Early Bird --}}
                <div class="neon-card neon-card-accent relative rounded-2xl p-5 sm:p-8">
                    <span class="absolute -top-3.5 left-5 rounded-full bg-gradient-to-r from-mint to-lime-pop px-4 py-1.5 text-xs font-bold uppercase tracking-wide text-void sm:left-8">
                        Best Value
                    </span>
                    <span class="tech-label text-mint">Early Bird</span>
                    <p class="mt-3 font-display text-4xl font-bold text-starlight sm:text-5xl">
                        PHP {{ number_format((float) $earlyBird) }}
                    </p>
                    <p class="mt-1 text-sm text-mist">Save {{ number_format((float) $regular - (float) $earlyBird) }} when you enroll early</p>

                    <ul class="mt-7 space-y-3">
                        @foreach ([
                            'Full 5-day Mobile Phone Repair Expert training',
                            'Apple & Android Masterclass modules',
                            'Board-level repair hands-on sessions',
                            'Certificate of Completion',
                            'Priority batch scheduling',
                        ] as $perk)
                            <li class="flex items-start gap-3">
                                <x-icon name="check-circle-2" class="mt-0.5 h-4.5 w-4.5 shrink-0 text-mint" />
                                <span class="text-sm text-starlight/90">{{ $perk }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <p class="mt-6 flex items-center gap-2 rounded-lg border border-amber-500/30 bg-amber-500/10 px-4 py-3 text-xs font-semibold text-amber-400">
                        <x-icon name="clock" class="h-4 w-4" />
                        @if ($program?->early_bird_deadline)
                            Early bird until {{ $program->early_bird_deadline->format('M d, Y') }}
                        @else
                            Limited early bird slots only
                        @endif
                    </p>

                    <a href="{{ auth()->check() ? route('applicant.enrollment.start') : route('register') }}" class="btn-primary mt-7 w-full">
                        ENROLL — EARLY BIRD
                    </a>
                </div>

                {{-- Regular --}}
                <div class="neon-card rounded-2xl p-5 sm:p-8">
                    <span class="tech-label text-mist">Regular Fee</span>
                    <p class="mt-3 font-display text-4xl font-bold text-starlight sm:text-5xl">
                        PHP {{ number_format((float) $regular) }}
                    </p>
                    <p class="mt-1 text-sm text-mist">Standard enrollment rate per trainee</p>

                    <ul class="mt-7 space-y-3">
                        @foreach ([
                            'Full 5-day Mobile Phone Repair Expert training',
                            'Apple & Android Masterclass modules',
                            'Board-level repair hands-on sessions',
                            'Certificate of Completion',
                            'Post-training support community',
                        ] as $perk)
                            <li class="flex items-start gap-3">
                                <x-icon name="check-circle-2" class="mt-0.5 h-4.5 w-4.5 shrink-0 text-mint/70" />
                                <span class="text-sm text-starlight/90">{{ $perk }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <p class="mt-6 flex items-center gap-2 rounded-lg border border-tech-border bg-void/60 px-4 py-3 text-xs font-semibold text-mist">
                        <x-icon name="users" class="h-4 w-4" />
                        {{ $remainingSlots }} slots remaining this season
                    </p>

                    <a href="{{ auth()->check() ? route('applicant.enrollment.start') : route('register') }}" class="btn-outline mt-7 w-full">
                        ENROLL — REGULAR
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- =========================================================== --}}
    {{-- ENROLLMENT PROCESS                                          --}}
    {{-- =========================================================== --}}
    <section id="enrollment-process" class="relative py-24">
        <div class="relative mx-auto max-w-7xl px-5 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <span class="tech-label text-mint">// How to Enroll</span>
                <h2 class="display-heading mt-4 text-3xl sm:text-4xl lg:text-5xl">
                    Four Steps to <span class="gradient-text">Certification</span>
                </h2>
            </div>

            <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['user-plus', '01', 'Create Account', 'Register your applicant account with your valid email address.'],
                    ['clipboard-list', '02', 'Complete Application', 'Fill out the online enrollment wizard with your personal and training details.'],
                    ['badge-check', '03', 'Get Approved', 'Once reviewed and approved, your enrollment is confirmed and your slot is reserved.'],
                ] as [$stepIcon, $stepNumber, $stepTitle, $stepDescription])
                    <div class="neon-card group relative rounded-2xl p-6">
                        <span class="font-display absolute right-5 top-4 text-4xl font-bold text-tech-border transition-colors duration-300 group-hover:text-mint/30">{{ $stepNumber }}</span>
                        <span class="flex h-11 w-11 items-center justify-center rounded-lg border border-mint/30 bg-mint/10">
                            <x-icon :name="$stepIcon" class="h-5.5 w-5.5 text-mint" />
                        </span>
                        <h3 class="mt-5 font-display text-base font-bold text-starlight">{{ $stepTitle }}</h3>
                        <p class="mt-2 text-xs leading-relaxed text-mist">{{ $stepDescription }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-12 text-center">
                <a href="{{ route('public.how-to-enroll') }}" class="btn-ghost">
                    <x-icon name="book-open" class="h-4.5 w-4.5" />
                    VIEW DETAILED GUIDE
                </a>
            </div>
        </div>
    </section>

    {{-- =========================================================== --}}
    {{-- UPCOMING BATCHES                                            --}}
    {{-- =========================================================== --}}
    @if ($upcomingBatches->isNotEmpty())
        <section class="relative border-y border-tech-border bg-abyss py-20">
            <div class="relative mx-auto max-w-7xl px-5 lg:px-8">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <div>
                        <span class="tech-label text-mint">// Course Availability</span>
                        <h2 class="display-heading mt-4 text-3xl sm:text-4xl">Upcoming Training Batches</h2>
                    </div>
                    <a href="{{ route('public.training') }}" class="btn-outline !py-2.5 text-sm">
                        ALL SCHEDULES
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>

                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($upcomingBatches as $batch)
                        <div class="neon-card rounded-2xl p-6">
                            <div class="flex items-center justify-between">
                                <span class="tech-label text-cyan-glow">{{ $batch->code }}</span>
                                <span class="badge border border-mint/30 bg-mint/10 text-mint">{{ ucfirst($batch->status) }}</span>
                            </div>
                            <h3 class="mt-3 font-display text-lg font-bold leading-snug text-starlight">{{ $batch->name }}</h3>
                            <p class="mt-1 text-xs text-mist">{{ $batch->program->title }}</p>

                            <div class="mt-5 space-y-2.5 border-t border-tech-border pt-4 text-sm">
                                <p class="flex items-center gap-2.5 text-mist">
                                    <x-icon name="calendar" class="h-4 w-4 text-mint" />
                                    {{ $batch->schedule_range }}
                                </p>
                                @if ($batch->schedule)
                                    <p class="flex items-center gap-2.5 text-mist">
                                        <x-icon name="clock" class="h-4 w-4 text-mint" />
                                        {{ $batch->schedule }}
                                    </p>
                                @endif
                                <p class="flex items-center gap-2.5 text-mist">
                                    <x-icon name="map-pin" class="h-4 w-4 text-mint" />
                                    {{ $batch->venue ?? 'TBA' }}
                                </p>
                            </div>

                            <div class="mt-5">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="text-mist">Slots</span>
                                    <span class="font-semibold text-mint">{{ $batch->enrolledCount() }}/{{ $batch->capacity }}</span>
                                </div>
                                <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-tech-border">
                                    <div class="h-full rounded-full bg-gradient-to-r from-mint to-lime-pop"
                                         style="width: {{ min(100, (int) round($batch->enrolledCount() / max(1, $batch->capacity) * 100)) }}%"></div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- =========================================================== --}}
    {{-- INSTRUCTOR                                                  --}}
    {{-- =========================================================== --}}
    <section class="relative py-24">
        <div class="circuit-bg absolute inset-0 opacity-60"></div>
        <div class="relative mx-auto max-w-7xl px-5 lg:px-8">
            <div class="grid items-center gap-12 lg:grid-cols-2">
                @php
                    $instructorPhotoUrl = $settings->instructorPhotoUrl();
                    $instructorPoints = $settings->instructorPoints();
                @endphp
                <div class="neon-card relative overflow-hidden rounded-2xl p-5 sm:p-10">
                    <div class="tech-grid-fine absolute inset-0 opacity-60"></div>
                    <div class="relative flex flex-col items-start gap-4 sm:flex-row sm:items-center sm:gap-6">
                        <span class="flex size-24 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-mint/40 bg-mint/10 shadow-mint">
                            @if ($instructorPhotoUrl)
                                <img src="{{ $instructorPhotoUrl }}" alt="{{ setting('instructor_name', 'Lead Instructor') }}" class="!size-full object-cover" />
                            @else
                                <x-icon name="user-check" class="h-8 w-8 text-mint" />
                            @endif
                        </span>
                        <div class="min-w-0">
                            <span class="tech-label text-cyan-glow">{{ setting('instructor_label', 'Lead Instructor') }}</span>
                            <h3 class="mt-2 font-display text-xl font-bold text-starlight sm:text-2xl">{{ setting('instructor_name', 'Professional Repair Specialist') }}</h3>
                        </div>
                    </div>
                    <p class="relative mt-7 leading-relaxed text-mist">
                        {{ setting('instructor_bio', 'The Mobile Phone Repair Expert program is led by an experienced board-level repair technician with years of hands-on industry practice across Apple and Android devices, from micro-soldering to full motherboard restoration.') }}
                    </p>
                </div>

                <div>
                    <span class="tech-label text-mint">// {{ setting('instructor_section_label', 'Instructor Information') }}</span>
                    <h2 class="display-heading mt-4 text-3xl sm:text-4xl lg:text-5xl">
                        {{ setting('instructor_headline', 'Learn From a') }} <span class="gradient-text">{{ setting('instructor_headline_accent', 'Working Expert') }}</span>
                    </h2>
                    <p class="mt-5 leading-relaxed text-mist">
                        {{ setting('instructor_description', 'TechTalk instructors are practicing professionals — not just teachers. Every technique demonstrated in class comes from real repair bench experience, shared with the exact tools and workflows used in professional repair shops.') }}
                    </p>
                    <ul class="mt-7 space-y-4">
                        @foreach ($instructorPoints as $instructorPoint)
                            <li class="flex items-start gap-3">
                                <x-icon name="terminal" class="mt-0.5 h-5 w-5 shrink-0 text-mint" />
                                <span class="text-sm text-starlight/90">{{ $instructorPoint }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- =========================================================== --}}
    {{-- TESTIMONIALS                                                --}}
    {{-- =========================================================== --}}
    <section class="relative border-y border-tech-border bg-abyss py-24">
        <div class="relative mx-auto max-w-7xl px-5 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <span class="tech-label text-mint">// Testimonials</span>
                <h2 class="display-heading mt-4 text-3xl sm:text-4xl lg:text-5xl">
                    From Our <span class="gradient-text">Graduates</span>
                </h2>
            </div>

            <div class="mt-14 grid gap-6 md:grid-cols-3">
                @foreach ($homepageTestimonials as $homepageTestimonial)
                    <div class="neon-card rounded-2xl p-7">
                        <div class="flex gap-1 text-mint" aria-label="{{ $homepageTestimonial['rating'] }} out of 5">
                            @foreach (range(1, 5) as $star)
                                <x-icon name="star" class="h-4 w-4 {{ $star <= $homepageTestimonial['rating'] ? 'fill-current' : 'text-mist/40' }}" />
                            @endforeach
                        </div>
                        <p class="mt-5 text-sm leading-relaxed text-starlight/90">"{{ $homepageTestimonial['quote'] }}"</p>
                        <div class="mt-6 flex items-center gap-3 border-t border-tech-border pt-5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full border border-mint/30 bg-mint/10 font-display text-sm font-bold text-mint">
                                {{ strtoupper(substr($homepageTestimonial['name'], 0, 1)) }}
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-starlight">{{ $homepageTestimonial['name'] }}</p>
                                <p class="text-xs text-mist">{{ $homepageTestimonial['role'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- =========================================================== --}}
    {{-- FAQ                                                          --}}
    {{-- =========================================================== --}}
    <section id="faq" class="relative py-24">
        <div class="relative mx-auto max-w-4xl px-5 lg:px-8">
            <div class="text-center">
                <span class="tech-label text-mint">// FAQ</span>
                <h2 class="display-heading mt-4 text-3xl sm:text-4xl lg:text-5xl">
                    Frequently Asked <span class="gradient-text">Questions</span>
                </h2>
            </div>

            <div class="mt-12 space-y-4" x-data="{ open: 1 }">
                @foreach ([
                    ['Do I need prior repair experience to join?', 'No prior experience is required. The program starts from fundamentals and progresses to advanced board-level repair techniques.'],
                    ['What is included in the training fee?', 'The fee covers all five days of training, use of professional repair tools and equipment during sessions, training materials, and your Certificate of Completion.'],
                    ['How do I reserve an early bird slot?', 'Create an account and complete the online enrollment wizard while early bird slots are still available. Slots are confirmed once your application is approved.'],
                    ['Will I receive a certificate?', 'Yes. Graduates receive an official TechTalk Certificate of Completion after finishing the 5-day program.'],
                    ['Do you offer support after the training?', 'Yes — lifetime support is available subject to program terms. You can reach out to our instructors for technical guidance after the seminar.'],
                ] as $index => [$faqQuestion, $faqAnswer])
                    <div class="neon-card overflow-hidden rounded-xl">
                        <button @click="open = open === {{ $index + 1 }} ? null : {{ $index + 1 }}"
                                class="flex w-full items-center justify-between gap-3 px-4 py-4 text-left sm:gap-4 sm:px-6 sm:py-5">
                            <span class="min-w-0 font-display text-sm font-semibold text-starlight sm:text-base">{{ $faqQuestion }}</span>
                            <span :class="open === {{ $index + 1 }} ? 'rotate-180' : ''"
                                  class="flex h-5 w-5 shrink-0 items-center justify-center transition-transform duration-300">
                                <x-icon name="chevron-down" class="h-5 w-5 text-mint" />
                            </span>
                        </button>
                        <div x-show="open === {{ $index + 1 }}" x-collapse.duration.300ms
                             class="border-t border-tech-border px-6 py-5">
                            <p class="text-sm leading-relaxed text-mist">{{ $faqAnswer }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- =========================================================== --}}
    {{-- ANNOUNCEMENTS                                                --}}
    {{-- =========================================================== --}}
    @if ($announcements->isNotEmpty())
        <section class="relative border-t border-tech-border bg-abyss py-20">
            <div class="relative mx-auto max-w-7xl px-5 lg:px-8">
                <span class="tech-label text-mint">// Announcements</span>
                <h2 class="display-heading mt-4 text-3xl sm:text-4xl">Latest News</h2>

                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    @foreach ($announcements as $announcement)
                        <div class="neon-card rounded-2xl p-7">
                            <p class="tech-label text-cyan-glow">{{ $announcement->published_at?->format('M d, Y') }}</p>
                            <h3 class="mt-3 font-display text-lg font-bold leading-snug text-starlight">{{ $announcement->title }}</h3>
                            <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-mist">{{ Str::limit(strip_tags($announcement->content), 160) }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- =========================================================== --}}
    {{-- CONTACT CTA                                                 --}}
    {{-- =========================================================== --}}
    <section id="contact" class="relative overflow-hidden py-16 sm:py-24">
        <div class="circuit-bg absolute inset-0"></div>
        <div class="pointer-events-none absolute left-1/2 top-1/2 h-[280px] w-[min(100%,720px)] -translate-x-1/2 -translate-y-1/2 rounded-full bg-mint/[0.07] blur-[100px] sm:h-[420px] sm:blur-[140px]"></div>

        <div class="relative mx-auto max-w-5xl px-5 text-center lg:px-8">
            <span class="tech-label text-mint">// Contact Us</span>
            <h2 class="display-heading mt-4 text-3xl sm:text-5xl lg:text-6xl">
                Ready to <span class="gradient-text glow-text">Master</span><br>
                the Technology?
            </h2>
            <p class="mx-auto mt-6 max-w-xl text-sm text-mist sm:text-base">
                Slots are limited per batch. Enroll today or reach out to our admissions team for any questions about the program.
            </p>

            <div class="mt-9 flex flex-col items-stretch justify-center gap-3 sm:flex-row sm:flex-wrap sm:items-center sm:gap-4">
                <a href="{{ auth()->check() ? route('applicant.enrollment.start') : route('register') }}" class="btn-primary w-full !px-9 !py-4 text-base sm:w-auto">
                    <x-icon name="zap" class="h-5 w-5" />
                    ENROLL NOW
                </a>
                <a href="{{ route('public.contact') }}" class="btn-outline w-full !px-9 !py-4 text-base sm:w-auto">
                    <x-icon name="message-circle" class="h-5 w-5" />
                    CONTACT US
                </a>
            </div>

            <div class="mt-10 grid gap-3 sm:mt-14 sm:grid-cols-3 sm:gap-4">
                @foreach ([
                    ['mail', setting('contact_email')],
                    ['phone', setting('contact_phone')],
                    ['clock', setting('contact_hours')],
                ] as [$contactIcon, $contactValue])
                    <div class="glass-panel flex items-center justify-center gap-3 rounded-xl px-4 py-4 sm:px-5">
                        <x-icon :name="$contactIcon" class="h-5 w-5 shrink-0 text-mint" />
                        <span class="min-w-0 break-email text-sm text-starlight/90">{{ $contactValue }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.public>
