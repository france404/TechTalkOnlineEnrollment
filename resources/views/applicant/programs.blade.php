<x-layouts.portal :pageTitle="'Training Programs'">
    <section class="space-y-6">
        @forelse ($programs as $program)
            <article class="neon-card overflow-hidden rounded-2xl">
                <div class="flex flex-col gap-6 border-b border-tech-border bg-carbon/60 px-4 py-6 sm:px-8 sm:py-7 lg:flex-row lg:items-center lg:justify-between">
                    <div class="min-w-0">
                        @if ($program->hero_badge)
                            <span class="tech-label rounded-full border border-lime-pop/40 bg-lime-pop/10 px-3 py-1 text-lime-pop">{{ $program->hero_badge }}</span>
                        @endif
                        <h2 class="display-heading mt-3 text-xl sm:text-3xl">{{ $program->title }}</h2>
                        <p class="mt-2 max-w-2xl text-sm leading-relaxed text-mist">{{ $program->subtitle }}</p>
                        <div class="mt-4 flex flex-wrap gap-2">
                            <span class="badge border border-cyan-glow/30 bg-cyan-glow/10 text-cyan-glow">
                                <x-icon name="clock" class="h-3 w-3" />
                                {{ $program->duration }}
                            </span>
                            <span class="badge border border-mint/30 bg-mint/10 text-mint">
                                <x-icon name="users" class="h-3 w-3" />
                                {{ $program->remainingSlots() }} slots left
                            </span>
                            <span class="badge border {{ $program->is_enrollment_open ? 'border-mint/30 bg-mint/10 text-mint' : 'border-red-500/30 bg-red-500/10 text-red-400' }}">
                                <x-icon name="{{ $program->is_enrollment_open ? 'unlock' : 'lock' }}" class="h-3 w-3" />
                                <span class="sm:hidden">{{ $program->is_enrollment_open ? 'Open' : 'Closed' }}</span>
                                <span class="hidden sm:inline">{{ $program->is_enrollment_open ? 'Open for enrollment' : 'Enrollment closed' }}</span>
                            </span>
                        </div>
                    </div>

                    <div class="shrink-0 lg:text-right">
                        <p class="tech-label text-mint">Early Bird</p>
                        <p class="font-display text-3xl font-bold text-mint glow-text">PHP {{ number_format((float) $program->early_bird_fee) }}</p>
                        <p class="mt-1 text-xs text-mist">Regular: PHP {{ number_format((float) $program->fee) }}</p>
                        @if ($program->early_bird_deadline)
                            <p class="mt-1 text-xs text-amber-400">Early bird until {{ $program->early_bird_deadline->format('M j, Y') }}</p>
                        @endif
                        @if ($program->is_enrollment_open)
                            <a href="{{ route('applicant.enrollment.start') }}" class="btn-primary mt-4 w-full lg:w-auto">
                                <x-icon name="zap" class="h-4 w-4" />
                                ENROLL NOW
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Modules --}}
                @if ($program->modules->isNotEmpty())
                    <div class="grid gap-px bg-tech-border/60 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($program->modules->groupBy('category') as $category => $modules)
                            <div class="bg-void px-6 py-6">
                                <h3 class="tech-label text-cyan-glow">{{ \App\Models\CourseModule::CATEGORIES[$category] ?? $category }}</h3>
                                <ul class="mt-4 space-y-2.5">
                                    @foreach ($modules as $module)
                                        <li class="flex items-start gap-2.5 text-xs">
                                            <x-icon name="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-mint" />
                                            <span class="text-starlight/90">{{ $module->title }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Batches --}}
                @if ($program->batches->isNotEmpty())
                    <div class="border-t border-tech-border px-4 py-5 sm:px-8 sm:py-6">
                        <h3 class="tech-label text-cyan-glow">Available Batches</h3>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            @foreach ($program->batches as $batch)
                                <div class="flex items-start gap-4 rounded-xl border border-tech-border bg-void/50 px-5 py-4">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-mint/30 bg-mint/10">
                                        <x-icon name="calendar-days" class="h-5 w-5 text-mint" />
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-starlight">{{ $batch->name }}</p>
                                        <p class="mt-0.5 text-xs text-mist">{{ $batch->schedule_range }} · {{ $batch->schedule }}</p>
                                        <p class="mt-1 text-xs text-cyan-glow">{{ $batch->venue }}</p>
                                        <p class="mt-1.5 text-[11px] {{ $batch->is_accepting_enrollments ? 'text-mint' : 'text-mist/60' }}">
                                            {{ $batch->is_accepting_enrollments ? $batch->remainingSlots().' / '.$batch->capacity.' slots open' : 'Not accepting enrollments' }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </article>
        @empty
            <div class="rounded-2xl border border-tech-border bg-abyss py-16 text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-tech-border bg-void">
                    <x-icon name="wrench" class="h-6 w-6 text-mist" />
                </span>
                <p class="mt-4 font-display text-base font-bold text-starlight">No programs published yet</p>
                <p class="mt-1.5 text-sm text-mist">Check back soon — new training programs are announced regularly.</p>
            </div>
        @endforelse
    </section>
</x-layouts.portal>
