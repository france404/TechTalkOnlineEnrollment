<x-layouts.public>
    {{-- Page hero --}}
    <section class="relative overflow-hidden bg-void tech-grid">
        <div class="circuit-bg pointer-events-none absolute inset-0"></div>
        <div class="pointer-events-none absolute -left-32 bottom-0 h-96 w-96 rounded-full bg-mint/10 blur-[130px]"></div>

        <div class="relative mx-auto max-w-7xl px-5 py-20 sm:px-10 lg:px-14 lg:py-28">
            <div class="max-w-3xl">
                <span class="tech-label rounded-full border border-mint/40 bg-mint/10 px-4 py-1.5 text-mint">Enrollment Guide</span>
                <h1 class="display-heading mt-6 text-4xl sm:text-6xl lg:text-7xl">
                    How to <span class="gradient-text glow-text">Enroll</span>
                </h1>
                <p class="mt-6 max-w-2xl text-base leading-relaxed text-mist">
                    The entire enrollment process happens online. Create an account, complete the 5-step application, upload your payment proof, and get verified — all from the TechTalk portal.
                </p>
            </div>
        </div>
    </section>

    {{-- Steps timeline --}}
    <section class="border-t border-tech-border/60 bg-abyss">
        <div class="mx-auto max-w-5xl px-5 py-20 sm:px-10 lg:px-14">
            <ol class="relative space-y-10 border-l-2 border-tech-border pl-8 sm:pl-10">
                @foreach ([
                    ['user-plus', 'Create Your Account', 'Register with your active email address and mobile number. Your email becomes your login credential for the TechTalk portal.', route('register')],
                    ['clipboard-list', 'Complete the Application', 'Fill out the 5-step enrollment form: personal information, training details, document requirements, payment information, and review.', null],
                    ['upload-cloud', 'Upload Your Documents', 'Attach your 2x2 picture, valid ID, and an optional supporting document. Files are stored securely and only visible to the admissions team.', null],
                    ['credit-card', 'Pay the Training Fee', "Send your fee to any official TechTalk payment channel — GCash, Maya, or bank transfer — then upload your proof of payment.", null],
                    ['badge-check', 'Get Verified & Confirmed', 'The admissions team verifies your payment within 1-2 business days. Once approved, your slot is reserved and your enrollment is confirmed.', null],
                ] as $index => [$icon, $title, $description, $cta])
                    <li class="relative">
                        <span class="absolute -left-[52px] top-0 flex h-10 w-10 items-center justify-center rounded-full border border-mint/40 bg-carbon sm:-left-[60px]">
                            <x-icon :name="$icon" class="h-4.5 w-4.5 text-mint" />
                        </span>
                        <p class="tech-label text-mint">STEP {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</p>
                        <h3 class="mt-2 font-display text-2xl font-bold uppercase tracking-wide text-starlight">{{ $title }}</h3>
                        <p class="mt-2 max-w-xl text-sm leading-relaxed text-mist">{{ $description }}</p>
                        @if ($cta && ! auth()->check())
                            <a href="{{ $cta }}" class="btn-outline mt-5 !px-5 !py-2.5 !text-sm">
                                <x-icon :name="$icon" class="h-4 w-4" />
                                CREATE ACCOUNT
                            </a>
                        @endif
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Requirements checklist --}}
    <section class="border-t border-tech-border/60 bg-void tech-grid-fine">
        <div class="mx-auto max-w-7xl px-5 py-20 sm:px-10 lg:px-14">
            <div class="grid gap-12 lg:grid-cols-2">
                <div>
                    <p class="tech-label text-cyan-glow">Before You Start</p>
                    <h2 class="display-heading mt-3 text-3xl sm:text-4xl">Requirements Checklist</h2>
                    <ul class="mt-8 space-y-4">
                        @foreach ([
                            ['check-circle-2', 'Active email address and Philippine mobile number'],
                            ['check-circle-2', 'At least 15 years old at the time of enrollment'],
                            ['check-circle-2', '2x2 ID picture (JPG, JPEG, or PNG, max 4MB)'],
                            ['check-circle-2', 'Any government-issued valid ID (JPG, JPEG, PNG, or PDF, max 4MB)'],
                            ['circle', 'Supporting document — optional (e.g., certificate, employment ID)'],
                            ['circle', 'Proof of payment screenshot or receipt (JPG, JPEG, PNG, or PDF, max 4MB)'],
                        ] as [$iconStyle, $requirement])
                            <li class="flex items-start gap-3 text-sm text-starlight/90">
                                <x-icon :name="$iconStyle" class="mt-0.5 h-4.5 w-4.5 shrink-0 {{ $iconStyle === 'circle' ? 'text-mist' : 'text-mint' }}" />
                                {{ $requirement }}
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <p class="tech-label text-cyan-glow">Payment Channels</p>
                    <h2 class="display-heading mt-3 text-3xl sm:text-4xl">Official Payment Methods</h2>
                    <div class="mt-8 space-y-4">
                        @foreach (payment_methods() as $method)
                            <div class="neon-card flex items-center gap-4 rounded-xl px-5 py-4">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-mint/30 bg-mint/10">
                                    <x-icon name="credit-card" class="h-5 w-5 text-mint" />
                                </span>
                                <div>
                                    <p class="font-semibold text-starlight">{{ $method['name'] }}</p>
                                    <p class="mt-0.5 text-xs text-mist">{{ $method['details'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-6 rounded-xl border border-amber-500/30 bg-amber-500/5 px-5 py-4">
                        <p class="flex items-start gap-3 text-xs leading-relaxed text-amber-400">
                            <x-icon name="shield-alert" class="mt-0.5 h-4 w-4 shrink-0" />
                            TechTalk will NEVER ask for your payment through unofficial channels. Always secure an official acknowledgment receipt.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Available programs --}}
    <section class="border-t border-tech-border/60 bg-abyss">
        <div class="mx-auto max-w-7xl px-5 py-20 sm:px-10 lg:px-14">
            <p class="tech-label text-cyan-glow">Open for Enrollment</p>
            <h2 class="display-heading mt-3 text-4xl sm:text-5xl">Choose Your Program</h2>

            <div class="mt-10 grid gap-6 md:grid-cols-2">
                @forelse ($programs as $program)
                    <div class="neon-card flex flex-col gap-5 rounded-2xl p-8">
                        <div class="flex items-start justify-between gap-4">
                            <h3 class="font-display text-xl font-bold uppercase text-starlight">{{ $program->title }}</h3>
                            <span class="badge border {{ $program->is_enrollment_open ? 'border-mint/30 bg-mint/10 text-mint' : 'border-red-500/30 bg-red-500/10 text-red-400' }}">
                                <x-icon name="{{ $program->is_enrollment_open ? 'unlock' : 'lock' }}" class="h-3.5 w-3.5" />
                                {{ $program->is_enrollment_open ? 'Open' : 'Closed' }}
                            </span>
                        </div>
                        <p class="text-sm leading-relaxed text-mist">{{ $program->subtitle }}</p>
                        <div class="flex items-center justify-between border-t border-tech-border pt-5">
                            <div>
                                <p class="tech-label text-mint">Early Bird</p>
                                <p class="font-display text-2xl font-bold text-starlight">PHP {{ number_format((float) $program->early_bird_fee) }}</p>
                            </div>
                            <div class="text-right">
                                <p class="tech-label text-mist">Slots</p>
                                <p class="font-display text-2xl font-bold {{ $program->remainingSlots() > 0 ? 'text-starlight' : 'text-red-400' }}">{{ $program->remainingSlots() }}</p>
                            </div>
                        </div>
                        <a href="{{ auth()->check() ? route('applicant.enrollment.start') : route('register') }}" class="btn-primary mt-2 w-full @if (! $program->is_enrollment_open) opacity-50 @endif">
                            <x-icon name="zap" class="h-4.5 w-4.5" />
                            START APPLICATION
                        </a>
                    </div>
                @empty
                    <p class="text-mist">No programs are currently open for enrollment.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="border-t border-tech-border/60 bg-void">
        <div class="relative overflow-hidden">
            <div class="pointer-events-none absolute inset-0 bg-mint/[0.04]"></div>
            <div class="relative mx-auto flex max-w-7xl flex-col items-center gap-8 px-5 py-20 text-center sm:px-10 lg:px-14">
                <h2 class="display-heading max-w-2xl text-4xl sm:text-5xl">Five Steps. <span class="gradient-text glow-text">One Future.</span></h2>
                <p class="max-w-xl text-sm leading-relaxed text-mist">
                    The whole process takes about 15 minutes. Have your documents ready before you begin.
                </p>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="{{ auth()->check() ? route('applicant.enrollment.start') : route('register') }}" class="btn-primary">
                        <x-icon name="zap" class="h-4.5 w-4.5" />
                        START YOUR APPLICATION
                    </a>
                    <a href="{{ route('public.contact') }}" class="btn-outline">
                        <x-icon name="message-circle" class="h-4.5 w-4.5" />
                        TALK TO US
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
