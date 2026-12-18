<x-layouts.public title="Techtalk Branch">
    {{-- Page hero --}}
    <section class="relative overflow-hidden bg-void tech-grid">
        <div class="circuit-bg pointer-events-none absolute inset-0"></div>
        <div class="pointer-events-none absolute -right-32 top-0 h-96 w-96 rounded-full bg-mint/10 blur-[130px]"></div>
        <div class="pointer-events-none absolute -left-24 bottom-0 h-72 w-72 rounded-full bg-cyan-glow/10 blur-[110px]"></div>

        <div class="relative mx-auto max-w-7xl px-5 py-16 sm:px-10 lg:px-14 lg:py-20">
            <div class="max-w-3xl">
                <span class="tech-label rounded-full border border-mint/40 bg-mint/10 px-4 py-1.5 text-mint">Techtalk Branch</span>
                <h1 class="display-heading mt-6 text-4xl sm:text-6xl lg:text-7xl">
                    Find Our <span class="gradient-text glow-text">Shops</span>
                </h1>
                <p class="mt-6 max-w-2xl text-base leading-relaxed text-mist">
                    Visit any TechTalk Gadgets Repair branch in Santa Maria, Bulacan. Select a location to pin it on the map, then open Google Maps or Waze for directions.
                </p>
            </div>
        </div>
    </section>

    {{-- Store locator --}}
    <section class="border-t border-tech-border/60 bg-abyss">
        <div class="mx-auto max-w-7xl px-5 py-14 sm:px-10 lg:px-14"
             x-data="branchLocator({{ Js::from($branches) }})">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="tech-label text-cyan-glow">Store Locator</p>
                    <h2 class="display-heading mt-3 text-4xl sm:text-5xl">{{ count($branches) }} Branches near Santa Maria</h2>
                </div>
                <p class="max-w-md text-sm leading-relaxed text-mist">
                    Phone, tablet, laptop, and printer repairs — same TechTalk service across Guyong, Poblacion, and Parada.
                </p>
            </div>

            <div class="mt-10 grid gap-6 lg:grid-cols-[minmax(0,22rem)_minmax(0,1fr)] xl:grid-cols-[minmax(0,26rem)_minmax(0,1fr)]">
                {{-- Branch list --}}
                <div class="flex max-h-[min(70vh,720px)] flex-col gap-4 overflow-y-auto pr-1">
                    <template x-for="(branch, index) in branches" :key="branch.code">
                        <button type="button"
                                :id="'branch-card-' + index"
                                @click="select(index)"
                                class="neon-card w-full rounded-2xl p-5 text-left transition-all duration-300"
                                :class="selected === index ? 'border-mint/60 shadow-mint ring-1 ring-mint/40' : 'hover:border-mint/30'">
                            <div class="flex items-start gap-4">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border-2 font-tech text-sm font-bold"
                                      :class="selected === index ? 'border-mint bg-mint text-void' : 'border-mint/50 bg-void text-mint'"
                                      x-text="branch.code"></span>
                                <div class="min-w-0 flex-1">
                                    <h3 class="font-display text-lg font-bold text-starlight" x-text="branch.name"></h3>
                                    <p class="mt-2 text-sm leading-relaxed text-mist" x-text="branch.bio"></p>
                                    <p class="mt-3 flex items-start gap-2 text-sm text-starlight/90">
                                        <x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-mint" />
                                        <span class="min-w-0 break-words" x-text="branch.location"></span>
                                    </p>
                                    <p class="mt-1 pl-6 text-xs text-mist" x-text="branch.landmark"></p>

                                    <div class="mt-4 flex flex-wrap gap-3" @click.stop>
                                        <a :href="googleMapsUrl(branch)"
                                           target="_blank"
                                           rel="noopener"
                                           class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wide text-mint transition-colors hover:text-lime-pop">
                                            <x-icon name="map" class="h-3.5 w-3.5" />
                                            Google Maps
                                        </a>
                                        <a :href="wazeUrl(branch)"
                                           target="_blank"
                                           rel="noopener"
                                           class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wide text-cyan-glow transition-colors hover:text-mint">
                                            <x-icon name="navigation" class="h-3.5 w-3.5" />
                                            Waze
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </button>
                    </template>
                </div>

                {{-- Map --}}
                <div class="overflow-hidden rounded-2xl border border-tech-border bg-void/40">
                    <div x-ref="map" class="branch-map h-[min(70vh,720px)] min-h-[420px]"></div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="border-t border-tech-border/60 bg-void">
        <div class="mx-auto max-w-7xl px-5 py-16 text-center sm:px-10 lg:px-14">
            <p class="tech-label text-mint">Need training instead?</p>
            <h2 class="display-heading mt-4 text-4xl sm:text-5xl">Join a TechTalk batch</h2>
            <p class="mx-auto mt-4 max-w-xl text-sm leading-relaxed text-mist">
                Repair shops fix devices. Our training center builds technicians. Enroll in board-level Apple and Android repair programs.
            </p>
            <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                <a href="{{ route('public.how-to-enroll') }}" class="btn-primary">How to Enroll</a>
                <a href="{{ route('public.contact') }}" class="btn-outline">Contact Training Center</a>
            </div>
        </div>
    </section>
</x-layouts.public>
