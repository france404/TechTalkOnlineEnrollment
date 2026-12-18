<x-layouts.admin :pageTitle="'Training Batches'">
    {{-- Filters --}}
    <section class="rounded-2xl border border-tech-border bg-abyss px-6 py-5">
        <form method="GET" action="{{ route('admin.batches.index') }}" class="grid gap-4 lg:grid-cols-4 lg:items-end">
            <input type="hidden" name="per_page" value="{{ per_page() }}" />
            <div>
                <label for="program" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-mist">Program</label>
                <select id="program" name="program" class="form-input appearance-none">
                    <option value="">All programs</option>
                    @foreach ($programs as $program)
                        <option value="{{ $program->id }}" @selected((string) request('program') === (string) $program->id)>{{ $program->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="status" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-mist">Status</label>
                <select id="status" name="status" class="form-input appearance-none">
                    <option value="">All statuses</option>
                    @foreach (\App\Models\TrainingBatch::STATUSES as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-wrap items-center gap-3 lg:col-span-2">
                <button type="submit" class="btn-primary !px-5 !py-2.5 !text-sm">
                    <x-icon name="search" class="h-4 w-4" />
                    APPLY FILTERS
                </button>
                <a href="{{ route('admin.batches.index') }}" class="btn-ghost !px-5 !py-2.5 !text-sm">RESET</a>
                <a href="{{ route('admin.batches.create') }}" class="btn-outline ml-auto !px-5 !py-2.5 !text-sm">
                    <x-icon name="plus" class="h-4 w-4" />
                    NEW BATCH
                </a>
            </div>
        </form>
    </section>

    {{-- Table --}}
    <section class="mt-6 overflow-hidden rounded-2xl border border-tech-border bg-abyss">
        <div class="overflow-x-auto">
            <table class="tech-table min-w-[880px]">
                <thead>
                    <tr>
                        <th>Batch</th>
                        <th>Program</th>
                        <th>Schedule</th>
                        <th>Venue</th>
                        <th>Enrolled</th>
                        <th>Status</th>
                        <th>Accepting</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($batches as $batch)
                        <tr>
                            <td>
                                <a href="{{ route('admin.batches.edit', $batch) }}" class="text-sm font-semibold text-starlight transition-colors hover:text-mint">
                                    {{ $batch->name }}
                                </a>
                                <p class="mt-0.5 font-tech text-xs tracking-wider text-cyan-glow">{{ $batch->code }}</p>
                            </td>
                            <td class="text-sm text-mist">{{ $batch->program->title }}</td>
                            <td class="text-sm text-mist">
                                {{ $batch->schedule_range }}
                                @if ($batch->schedule)
                                    <p class="mt-0.5 text-xs text-mist/70">{{ $batch->schedule }}</p>
                                @endif
                            </td>
                            <td class="text-sm text-mist">{{ $batch->venue ?? '—' }}</td>
                            <td>
                                <span class="font-tech text-sm tracking-wider text-starlight">{{ $batch->enrolledCount() }}</span>
                                <span class="text-xs text-mist">/ {{ $batch->capacity }}</span>
                                <p class="mt-0.5 text-xs {{ $batch->remainingSlots() > 0 ? 'text-mint' : 'text-red-400' }}">
                                    {{ $batch->remainingSlots() }} slots left
                                </p>
                            </td>
                            <td>
                                <span class="badge border {{ match ($batch->status) {
                                    'ongoing' => 'border-cyan-glow/30 bg-cyan-glow/10 text-cyan-glow',
                                    'upcoming' => 'border-mint/30 bg-mint/10 text-mint',
                                    'completed' => 'border-tech-border bg-void text-mist',
                                    'cancelled' => 'border-red-500/30 bg-red-500/10 text-red-400',
                                } }}">{{ ucfirst($batch->status) }}</span>
                            </td>
                            <td>
                                @if ($batch->is_accepting_enrollments)
                                    <span class="badge border border-lime-pop/30 bg-lime-pop/10 text-lime-pop">Open</span>
                                @else
                                    <span class="badge border border-tech-border bg-void text-mist">Closed</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.batches.edit', $batch) }}"
                                       class="flex h-8 w-8 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-cyan-glow/50 hover:text-cyan-glow" aria-label="Edit batch">
                                        <x-icon name="pencil" class="h-3.5 w-3.5" />
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-sm text-mist"><div class="table-empty">No training batches match your filters.</div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-ui.pagination :paginator="$batches" label="batches" />
    </section>
</x-layouts.admin>
