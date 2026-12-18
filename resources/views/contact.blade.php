<x-layouts.public>
    {{-- Page hero --}}
    <section class="relative overflow-hidden bg-void tech-grid">
        <div class="circuit-bg pointer-events-none absolute inset-0"></div>
        <div class="pointer-events-none absolute -right-32 top-10 h-96 w-96 rounded-full bg-mint/10 blur-[130px]"></div>

        <div class="relative mx-auto max-w-7xl px-5 py-20 sm:px-10 lg:px-14 lg:py-28">
            <div class="max-w-3xl">
                <span class="tech-label rounded-full border border-mint/40 bg-mint/10 px-4 py-1.5 text-mint">Contact Us</span>
                <h1 class="display-heading mt-6 text-4xl sm:text-6xl lg:text-7xl">
                    Let's <span class="gradient-text glow-text">Talk Tech</span>
                </h1>
                <p class="mt-6 max-w-2xl text-base leading-relaxed text-mist">
                    Questions about the training, schedules, or your enrollment application? Reach out through any of the channels below and our admissions team will get back to you.
                </p>
                @if (! empty($inquiryTool))
                    <div class="mt-6 rounded-2xl border border-mint/30 bg-mint/10 px-5 py-4">
                        <p class="tech-label text-mint">Tool inquiry</p>
                        <p class="mt-2 text-sm leading-relaxed text-starlight">
                            You are inquiring about <span class="font-semibold">{{ $inquiryTool }}</span>. Mention this tool when you call, email, or message TechTalk so we can confirm price and stock.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Contact channels --}}
    <section class="border-t border-tech-border/60 bg-abyss">
        <div class="mx-auto max-w-7xl px-5 py-20 sm:px-10 lg:px-14">
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['map-pin', 'Visit Us', setting('contact_address'), 'navigation'],
                    ['phone', 'Call Us', setting('contact_phone'), 'phone-call'],
                    ['mail', 'Email Us', setting('contact_email'), 'send'],
                    ['clock', 'Office Hours', setting('contact_hours'), 'calendar'],
                ] as [$icon, $title, $value])
                    <div class="neon-card min-w-0 rounded-2xl p-5 sm:p-7">
                        <span class="flex h-11 w-11 items-center justify-center rounded-lg border border-mint/30 bg-mint/10">
                            <x-icon :name="$icon" class="h-5 w-5 text-mint" />
                        </span>
                        <h3 class="mt-5 font-display text-base font-bold uppercase tracking-wide text-starlight">{{ $title }}</h3>
                        <p class="mt-2 break-email text-sm leading-relaxed text-mist">{{ $value }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-10 grid gap-6 lg:grid-cols-5">
                {{-- Info panel --}}
                <div class="neon-card min-w-0 rounded-2xl p-5 sm:p-8 lg:col-span-2">
                    <p class="tech-label text-cyan-glow">Quick Answers</p>
                    <h3 class="mt-3 font-display text-2xl font-bold uppercase text-starlight">Before You Message</h3>
                    <div class="mt-6 space-y-6">
                        @foreach ([
                            ['How do I enroll?', 'Create an account, complete the 3-step online application, and wait for approval within 1-2 business days.'],
                            ['Do you offer early bird pricing?', 'Yes — a discounted early bird rate is available for a limited number of slots before the deadline.'],
                            ['Where are classes held?', 'At our training facility — see the address above. Schedule details for each batch are on the Training page.'],
                        ] as [$question, $answer])
                            <div>
                                <p class="flex items-start gap-2 text-sm font-semibold text-starlight">
                                    <x-icon name="help-circle" class="mt-0.5 h-4 w-4 shrink-0 text-mint" />
                                    {{ $question }}
                                </p>
                                <p class="mt-1.5 pl-6 text-xs leading-relaxed text-mist">{{ $answer }}</p>
                            </div>
                        @endforeach
                    </div>
                    <a href="{{ route('public.how-to-enroll') }}" class="btn-outline mt-8 w-full">
                        <x-icon name="clipboard-list" class="h-4.5 w-4.5" />
                        FULL ENROLLMENT GUIDE
                    </a>
                </div>

                {{-- Social / official channels --}}
                <div class="neon-card flex min-w-0 flex-col gap-8 rounded-2xl p-5 sm:p-8 lg:col-span-3">
                    <div>
                        <p class="tech-label text-cyan-glow">Official Channels</p>
                        <h3 class="mt-3 font-display text-2xl font-bold uppercase text-starlight">Connect With TechTalk</h3>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <a href="{{ setting('facebook_url', '#') }}" target="_blank" rel="noopener"
                           class="group flex items-center gap-4 rounded-xl border border-tech-border bg-void/60 px-5 py-4 transition-all duration-300 hover:border-mint/50 hover:bg-mint/5">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-tech-border transition-colors group-hover:border-mint/50">
                                <x-icon name="facebook" class="h-5 w-5 text-mist transition-colors group-hover:text-mint" />
                            </span>
                            <div class="min-w-0">
                                <p class="font-semibold text-starlight">Facebook Page</p>
                                <p class="mt-0.5 text-xs text-mist">Announcements & batch updates</p>
                            </div>
                            <x-icon name="external-link" class="ml-auto h-4 w-4 text-mist transition-colors group-hover:text-mint" />
                        </a>

                        <div class="flex min-w-0 items-center gap-4 rounded-xl border border-tech-border bg-void/60 px-4 py-4 sm:px-5">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-tech-border">
                                <x-icon name="mail" class="h-5 w-5 text-mist" />
                            </span>
                            <div class="min-w-0">
                                <p class="font-semibold text-starlight">Email Support</p>
                                <p class="mt-0.5 break-email text-xs text-mist">{{ setting('contact_email') }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 rounded-xl border border-tech-border bg-void/60 px-5 py-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-tech-border">
                                <x-icon name="phone" class="h-5 w-5 text-mist" />
                            </span>
                            <div class="min-w-0">
                                <p class="font-semibold text-starlight">Hotline</p>
                                <p class="mt-0.5 break-words text-xs text-mist">{{ setting('contact_phone') }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 rounded-xl border border-tech-border bg-void/60 px-5 py-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-tech-border">
                                <x-icon name="map-pin" class="h-5 w-5 text-mist" />
                            </span>
                            <div class="min-w-0">
                                <p class="font-semibold text-starlight">Training Facility</p>
                                <p class="mt-0.5 break-words text-xs text-mist">{{ setting('contact_address') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-auto rounded-xl border border-mint/30 bg-mint/5 px-5 py-4">
                        <p class="flex items-start gap-3 text-xs leading-relaxed text-mist">
                            <x-icon name="shield-check" class="mt-0.5 h-4 w-4 shrink-0 text-mint" />
                            For concerns about your application, log in to the portal and use the Messages & Notifications section, or email us with your enrollment reference number.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="border-t border-tech-border/60 bg-void">
        <div class="relative overflow-hidden">
            <div class="pointer-events-none absolute inset-0 bg-mint/[0.04]"></div>
            <div class="relative mx-auto flex max-w-7xl flex-col items-center gap-8 px-5 py-20 text-center sm:px-10 lg:px-14">
                <h2 class="display-heading max-w-2xl text-4xl sm:text-5xl">Secure Your Slot <span class="gradient-text glow-text">Today</span></h2>
                <p class="max-w-xl text-sm leading-relaxed text-mist">{{ setting('slots_note') }}</p>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="{{ auth()->check() ? route('applicant.enrollment.start') : route('register') }}" class="btn-primary">
                        <x-icon name="zap" class="h-4.5 w-4.5" />
                        ENROLL NOW
                    </a>
                    <a href="{{ route('public.training') }}" class="btn-outline">
                        <x-icon name="wrench" class="h-4.5 w-4.5" />
                        VIEW TRAINING PROGRAM
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
