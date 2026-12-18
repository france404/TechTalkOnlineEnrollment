<x-layouts.portal :pageTitle="'My Schedule'">
    {{-- My batches --}}
    <section class="rounded-2xl border border-tech-border bg-abyss">
        <div class="border-b border-tech-border px-6 py-5">
            <h2 class="font-display text-lg font-bold uppercase text-starlight">My Training Schedule</h2>
            <p class="mt-1 text-xs text-mist">Batches you are officially enrolled in.</p>
        </div>

        <div class="space-y-4 px-6 py-6">
            @forelse ($myBatches as $batch)
                <div class="neon-card flex flex-col gap-5 rounded-xl px-6 py-5 sm:flex-row sm:items-center">
                    <div class="flex min-w-0 flex-1 items-start gap-4">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-mint/40 bg-mint/10 shadow-mint">
                            <x-icon name="calendar-days" class="h-6 w-6 text-mint" />
                        </span>
                        <div class="min-w-0">
                            <p class="font-display text-base font-bold uppercase text-starlight">{{ $batch->name }}</p>
                            <p class="mt-0.5 text-xs text-mist">{{ $batch->program->title }}</p>
                            <div class="mt-2 flex flex-wrap gap-2">
                                <span class="badge border border-cyan-glow/30 bg-cyan-glow/10 text-cyan-glow">
                                    <x-icon name="calendar" class="h-3 w-3" />
                                    {{ $batch->schedule_range }}
                                </span>
                                <span class="badge border border-tech-border bg-void text-mist">
                                    <x-icon name="clock" class="h-3 w-3" />
                                    {{ $batch->schedule }}
                                </span>
                            </div>
                            <p class="mt-2 flex items-center gap-1.5 text-xs text-mist">
                                <x-icon name="map-pin" class="h-3.5 w-3.5 text-mint" />
                                {{ $batch->venue }}
                            </p>
                        </div>
                    </div>

                    <span class="badge shrink-0 border {{ $batch->status === 'ongoing' ? 'border-mint/40 bg-mint/10 text-mint' : 'border-cyan-glow/30 bg-cyan-glow/10 text-cyan-glow' }}">
                        <x-icon name="{{ $batch->status === 'ongoing' ? 'activity' : 'hourglass' }}" class="h-3.5 w-3.5" />
                        {{ ucfirst($batch->status) }}
                    </span>
                </div>
            @empty
                <div class="rounded-xl border border-tech-border bg-void/50 py-14 text-center">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-tech-border bg-void">
                        <x-icon name="calendar-x" class="h-6 w-6 text-mist" />
                    </span>
                    <p class="mt-4 font-display text-base font-bold text-starlight">No confirmed batches yet</p>
                    <p class="mx-auto mt-1.5 max-w-sm text-sm text-mist">
                        Your schedule appears here once your enrollment is approved and a batch is assigned to you.
                    </p>
                    <a href="{{ route('applicant.enrollments.index') }}" class="btn-outline mt-6">
                        <x-icon name="file-text" class="h-4 w-4" />
                        CHECK MY APPLICATIONS
                    </a>
                </div>
            @endforelse
        </div>
    </section>

    {{-- Open batches --}}
    <section class="mt-8 rounded-2xl border border-tech-border bg-abyss">
        <div class="flex flex-col gap-3 border-b border-tech-border px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-display text-lg font-bold uppercase text-starlight">Open Batches</h2>
                <p class="mt-1 text-xs text-mist">Other batches currently accepting enrollments.</p>
            </div>
            <a href="{{ route('applicant.enrollment.start') }}" class="btn-primary shrink-0 !px-5 !py-2.5 !text-sm">
                <x-icon name="zap" class="h-4 w-4" />
                NEW APPLICATION
            </a>
        </div>

        <div class="table-scroll">
            <table class="tech-table min-w-[680px]">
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
                    @forelse ($openBatches as $batch)
                        <tr>
                            <td>
                                <p class="font-semibold text-starlight">{{ $batch->name }}</p>
                                <p class="mt-0.5 font-tech text-xs uppercase tracking-wider text-mist">{{ $batch->code }}</p>
                            </td>
                            <td class="text-sm text-mist">{{ $batch->program->title }}</td>
                            <td>
                                <p class="text-sm">{{ $batch->schedule_range }}</p>
                                <p class="mt-0.5 text-xs text-mist">{{ $batch->schedule }}</p>
                            </td>
                            <td class="text-sm text-mist">{{ $batch->venue }}</td>
                            <td>
                                <span class="badge border {{ $batch->remainingSlots() > 0 ? 'border-mint/30 bg-mint/10 text-mint' : 'border-red-500/30 bg-red-500/10 text-red-400' }}">
                                    <x-icon name="users" class="h-3.5 w-3.5" />
                                    {{ $batch->remainingSlots() }} / {{ $batch->capacity }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-sm text-mist"><div class="table-empty">No other batches are accepting enrollments right now.</div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.portal>
