<x-layouts.admin :pageTitle="'Training Programs'">
    {{-- Header --}}
    <section class="rounded-2xl border border-tech-border bg-abyss px-6 py-5">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-display text-lg font-bold uppercase text-starlight">Training Programs</h2>
                <p class="mt-1 text-xs text-mist">Manage the programs, fees, slots, and course modules shown to applicants.</p>
            </div>
            <a href="{{ route('admin.programs.create') }}" class="btn-primary shrink-0 !px-5 !py-2.5 !text-sm">
                <x-icon name="plus" class="h-4 w-4" />
                NEW PROGRAM
            </a>
        </div>
    </section>

    {{-- Table --}}
    <section class="mt-6 overflow-hidden rounded-2xl border border-tech-border bg-abyss">
        <div class="overflow-x-auto">
            <table class="tech-table min-w-[860px]">
                <thead>
                    <tr>
                        <th>Program</th>
                        <th>Fees</th>
                        <th class="text-right">Slots</th>
                        <th class="text-right">Modules</th>
                        <th class="text-right">Batches</th>
                        <th class="text-right">Enrollments</th>
                        <th>State</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($programs as $program)
                        <tr>
                            <td>
                                <div class="flex items-center gap-2">
                                    <p class="text-sm font-semibold text-starlight">{{ $program->title }}</p>
                                    @if ($program->is_featured)
                                        <span class="badge border border-lime-pop/30 bg-lime-pop/10 text-lime-pop">FEATURED</span>
                                    @endif
                                </div>
                                <p class="mt-0.5 text-xs text-mist">{{ $program->duration }} · {{ $program->slug }}</p>
                            </td>
                            <td>
                                <p class="text-sm font-semibold text-starlight">PHP {{ number_format((float) $program->fee) }}</p>
                                <p class="mt-0.5 text-xs text-lime-pop">Early bird: PHP {{ number_format((float) $program->early_bird_fee) }}</p>
                            </td>
                            <td class="text-right">
                                <p class="text-sm text-starlight">{{ $program->remainingSlots() }} / {{ $program->max_slots }}</p>
                                <p class="mt-0.5 text-xs text-mist">{{ $program->remainingEarlyBirdSlots() }} early bird</p>
                            </td>
                            <td class="text-right text-sm text-mist">{{ $program->modules_count }}</td>
                            <td class="text-right text-sm text-mist">{{ $program->batches_count }}</td>
                            <td class="text-right text-sm text-mist">{{ $program->enrollments_count }}</td>
                            <td>
                                <div class="flex flex-wrap justify-end gap-1.5">
                                    <span class="badge border {{ $program->is_active ? 'border-mint/30 bg-mint/10 text-mint' : 'border-red-500/30 bg-red-500/10 text-red-400' }}">
                                        {{ $program->is_active ? 'Active' : 'Hidden' }}
                                    </span>
                                    <span class="badge border {{ $program->is_enrollment_open ? 'border-cyan-glow/30 bg-cyan-glow/10 text-cyan-glow' : 'border-tech-border bg-void text-mist' }}">
                                        {{ $program->is_enrollment_open ? 'Open' : 'Closed' }}
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="flex items-center justify-end">
                                    <a href="{{ route('admin.programs.edit', $program) }}"
                                       class="inline-flex items-center gap-1.5 rounded-lg border border-tech-border px-3 py-1.5 text-xs font-semibold text-mist transition-all hover:border-mint/50 hover:text-mint">
                                        <x-icon name="pencil" class="h-3.5 w-3.5" />
                                        MANAGE
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-sm text-mist">
                                No training programs yet.
                                <a href="{{ route('admin.programs.create') }}" class="text-cyan-glow underline-offset-4 hover:underline">Create the first one</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.admin>
