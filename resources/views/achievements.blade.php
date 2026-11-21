<x-layouts.public title="Achievements">
    {{-- Page hero --}}
    <section class="relative overflow-hidden bg-void tech-grid">
        <div class="circuit-bg pointer-events-none absolute inset-0"></div>
        <div class="pointer-events-none absolute -right-32 top-0 h-96 w-96 rounded-full bg-mint/10 blur-[130px]"></div>
        <div class="pointer-events-none absolute -left-24 bottom-0 h-72 w-72 rounded-full bg-cyan-glow/10 blur-[110px]"></div>

        <div class="relative mx-auto max-w-7xl px-5 py-16 sm:px-10 lg:px-14 lg:py-20">
            <div class="max-w-3xl">
                <span class="tech-label rounded-full border border-mint/40 bg-mint/10 px-4 py-1.5 text-mint">Our Achievements</span>
                <h1 class="display-heading mt-6 text-4xl sm:text-6xl lg:text-7xl">
                    Proof of <span class="gradient-text glow-text">Progress</span>
                </h1>
                <p class="mt-6 max-w-2xl text-base leading-relaxed text-mist">
                    Moments from our training batches, certifications, and technician community — the people and milestones that define TechTalk.
                </p>
            </div>
        </div>
    </section>

    {{-- Achievement slider --}}
    <section class="border-t border-tech-border/60 bg-abyss">
        <div class="mx-auto max-w-7xl px-5 py-14 sm:px-10 lg:px-14">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="tech-label text-cyan-glow">Gallery</p>
                    <h2 class="display-heading mt-3 text-4xl sm:text-5xl">Training Highlights</h2>
                </div>
                <p class="max-w-md text-sm leading-relaxed text-mist">
                    Browse photos from completed programs, batch celebrations, and certified technicians ready for the bench.
                </p>
            </div>

            @if ($images->isEmpty())
                <div class="neon-card mt-12 rounded-2xl p-10 text-center">
                    <p class="text-mist">Achievement photos will appear here soon.</p>
                </div>
            @else
                <div class="mt-10"
                     x-data="achievementSlider({{ Js::from($images) }})"
                     @mouseenter="stop()"
                     @mouseleave="start()"
                     @keydown.arrow-right.window="next(); restart()"
                     @keydown.arrow-left.window="previous(); restart()">
                    <div class="relative">
                        <div class="overflow-hidden rounded-2xl border border-tech-border bg-void/40">
                            <div class="relative h-[min(78vh,820px)] min-h-[420px] w-full sm:min-h-[520px]">
                                <img :src="current?.src"
                                     :alt="current?.alt || ''"
                                     class="h-full w-full object-contain bg-void sm:object-cover"
                                     fetchpriority="high" />

                                <div class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-void/90 via-void/40 to-transparent px-5 pb-5 pt-20 sm:px-8 sm:pb-7">
                                    <p class="font-display text-lg font-bold uppercase tracking-wide text-starlight sm:text-2xl"
                                       x-text="current?.title || current?.alt || ''"
                                       x-show="current?.title || current?.alt"></p>
                                    <p class="mt-1 max-w-2xl text-sm text-mist"
                                       x-text="current?.caption || ''"
                                       x-show="current?.caption"></p>
                                </div>
                            </div>
                        </div>

                        <button type="button"
                                @click.prevent="previous(); restart()"
                                class="absolute left-3 top-1/2 z-20 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-xl border border-mint/40 bg-void/85 text-mint shadow-lg backdrop-blur-sm transition-all hover:bg-mint/15 hover:shadow-mint sm:left-5 sm:h-14 sm:w-14"
                                aria-label="Previous photo">
                            <x-icon name="chevron-left" class="pointer-events-none h-6 w-6" />
                        </button>

                        <button type="button"
                                @click.prevent="next(); restart()"
                                class="absolute right-3 top-1/2 z-20 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-xl border border-mint/40 bg-void/85 text-mint shadow-lg backdrop-blur-sm transition-all hover:bg-mint/15 hover:shadow-mint sm:right-5 sm:h-14 sm:w-14"
                                aria-label="Next photo">
                            <x-icon name="chevron-right" class="pointer-events-none h-6 w-6" />
                        </button>
                    </div>

                    <div class="mt-6 flex flex-col items-center gap-5">
                        <p class="font-tech text-xs uppercase tracking-[0.22em] text-mist">
                            <span class="text-mint" x-text="active + 1"></span>
                            <span class="mx-2 text-tech-border">/</span>
                            <span x-text="total"></span>
                        </p>

                        <div class="flex flex-wrap items-center justify-center gap-2">
                            <template x-for="(image, index) in images" :key="index">
                                <button type="button"
                                        @click.prevent="goTo(index)"
                                        class="h-2.5 rounded-full transition-all duration-300"
                                        :class="active === index ? 'w-8 bg-mint shadow-mint' : 'w-2.5 bg-tech-border hover:bg-mist/50'"
                                        :aria-label="`Go to photo ${index + 1}`"></button>
                            </template>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- CTA --}}
    <section class="border-t border-tech-border/60 bg-void">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-8 px-5 py-16 sm:px-10 lg:flex-row lg:items-center lg:px-14">
            <div>
                <p class="tech-label text-cyan-glow">Ready to join them?</p>
                <h2 class="display-heading mt-3 text-3xl sm:text-4xl">Start Your Training Journey</h2>
                <p class="mt-3 max-w-xl text-sm leading-relaxed text-mist">
                    Enroll in the Mobile Phone Repair Expert program and become part of the next batch of certified technicians.
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('public.how-to-enroll') }}" class="btn-primary">
                    <x-icon name="clipboard-list" class="h-4.5 w-4.5" />
                    HOW TO ENROLL
                </a>
                <a href="{{ route('public.training') }}" class="btn-ghost">
                    VIEW TRAINING
                </a>
            </div>
        </div>
    </section>
</x-layouts.public>
