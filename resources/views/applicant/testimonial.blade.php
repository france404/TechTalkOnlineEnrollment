<x-layouts.portal :pageTitle="'Testimonial'">
    <section class="rounded-2xl border border-tech-border bg-abyss px-4 py-6 sm:px-8 sm:py-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="min-w-0">
                <p class="tech-label text-mint">Rate your training</p>
                <h2 class="mt-2 font-display text-lg font-bold uppercase text-starlight sm:text-xl">Training Testimonial</h2>
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-mist">
                    Share how the training went. Rate from <span class="font-semibold text-starlight">1 (lowest)</span> to <span class="font-semibold text-starlight">5 (highest)</span>.
                    Published ratings appear on the homepage under From Our Graduates.
                </p>
            </div>
            <span class="badge shrink-0 border border-mint/30 bg-mint/10 text-mint">
                <x-icon name="star" class="h-3 w-3" />
                1–5 stars
            </span>
        </div>
    </section>

    @if ($testimonial)
        <section class="neon-card mt-6 rounded-2xl p-6 sm:p-7">
            <p class="tech-label text-mint">Your current rating</p>
            <div class="mt-4 flex gap-1 text-mint" aria-label="Your rating: {{ $testimonial->rating }} out of 5">
                @foreach (range(1, 5) as $star)
                    <x-icon name="star" class="h-5 w-5 {{ $star <= $testimonial->rating ? 'fill-current text-mint' : 'text-mist/40' }}" />
                @endforeach
            </div>
            <p class="mt-4 text-sm leading-relaxed text-starlight/90">"{{ $testimonial->quote }}"</p>
            <div class="mt-6 flex items-center gap-3 border-t border-tech-border pt-5">
                <span class="flex h-10 w-10 items-center justify-center rounded-full border border-mint/30 bg-mint/10 font-display text-sm font-bold text-mint">
                    {{ strtoupper(substr($testimonial->displayName(), 0, 1)) }}
                </span>
                <div>
                    <p class="text-sm font-semibold text-starlight">{{ $testimonial->displayName() }}</p>
                    <p class="text-xs text-mist">{{ $testimonial->displayRole() }}</p>
                </div>
            </div>
            @unless ($testimonial->is_published)
                <p class="mt-4 rounded-xl border border-amber-500/30 bg-amber-500/10 px-4 py-3 text-xs text-amber-300">
                    Your testimonial is saved. An administrator hid it from the homepage.
                </p>
            @endunless
        </section>
    @endif

    @if ($canSubmit)
        <form method="POST" action="{{ route('applicant.testimonial.store') }}"
              class="mt-6 rounded-2xl border border-tech-border bg-abyss px-4 py-6 sm:px-8 sm:py-8">
            @csrf

            <fieldset>
                <legend class="tech-label text-mint">Training rating</legend>
                <p class="mt-2 text-xs text-mist">1 is the lowest and 5 is the highest.</p>

                <div class="mt-5" x-data="{ rating: {{ (int) old('rating', $testimonial?->rating ?? 0) }}, hover: 0 }">
                    <div class="flex flex-wrap items-center gap-2" role="radiogroup" aria-label="Training rating from 1 to 5">
                        @foreach (range(1, 5) as $star)
                            <label class="cursor-pointer"
                                   @mouseenter="hover = {{ $star }}"
                                   @mouseleave="hover = 0">
                                <input type="radio"
                                       name="rating"
                                       value="{{ $star }}"
                                       class="sr-only"
                                       x-model.number="rating"
                                       @checked((int) old('rating', $testimonial?->rating ?? 0) === $star)
                                       required>
                                <span class="flex h-12 w-12 items-center justify-center rounded-xl border transition-all"
                                      :class="(hover || rating) >= {{ $star }} ? 'border-mint/50 bg-mint/15 text-mint shadow-mint' : 'border-tech-border bg-void text-mist'">
                                    <x-icon name="star" class="h-6 w-6 fill-current" />
                                </span>
                            </label>
                        @endforeach
                    </div>
                    <p class="mt-3 text-xs text-mist">
                        <span x-show="rating === 0">Tap a star to rate the training.</span>
                        <span x-show="rating === 1" x-cloak>1 — Lowest</span>
                        <span x-show="rating === 2" x-cloak>2 — Fair</span>
                        <span x-show="rating === 3" x-cloak>3 — Good</span>
                        <span x-show="rating === 4" x-cloak>4 — Very good</span>
                        <span x-show="rating === 5" x-cloak>5 — Highest</span>
                    </p>
                </div>

                @error('rating')
                    <p class="mt-2 flex items-center gap-1.5 text-xs text-red-400">
                        <x-icon name="alert-circle" class="h-3.5 w-3.5" />
                        {{ $message }}
                    </p>
                @enderror
            </fieldset>

            <div class="mt-6 grid gap-5">
                <x-ui.input label="Role or title" name="role_title"
                            :value="old('role_title', $testimonial?->role_title ?? $defaultRoleTitle)"
                            maxlength="80"
                            hint="Shown under your name on the homepage, e.g. Service Center Owner." />
                <x-ui.textarea label="Your testimonial" name="quote" required rows="5"
                               :value="old('quote', $testimonial?->quote)"
                               placeholder="Tell future trainees what the training helped you do." />
            </div>

            <div class="mt-6">
                <button type="submit" class="btn-primary w-full !px-5 !py-2.5 !text-sm sm:w-auto">
                    <x-icon name="star" class="h-4 w-4" />
                    {{ $testimonial ? 'UPDATE TESTIMONIAL' : 'SUBMIT TESTIMONIAL' }}
                </button>
            </div>
        </form>
    @else
        <section class="mt-6 rounded-2xl border border-tech-border bg-void/50 px-6 py-12 text-center">
            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-tech-border bg-void">
                <x-icon name="star" class="h-6 w-6 text-mist" />
            </span>
            <p class="mt-4 font-display text-base font-bold text-starlight">Rating unlocks after training</p>
            <p class="mx-auto mt-1.5 max-w-lg text-sm leading-relaxed text-mist">
                You can rate the training from 1 to 5 after your batch is completed or your certificate is released.
            </p>
            <a href="{{ route('applicant.certificates') }}" class="btn-outline mt-6">
                <x-icon name="award" class="h-4 w-4" />
                VIEW CERTIFICATES
            </a>
        </section>
    @endif
</x-layouts.portal>
