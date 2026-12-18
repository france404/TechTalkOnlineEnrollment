<x-layouts.admin :pageTitle="'Batch — '.$batch->name">
    {{-- Edit form --}}
    <form method="POST" action="{{ route('admin.batches.update', $batch) }}"
          class="rounded-2xl border border-tech-border bg-abyss px-4 py-6 sm:px-8 sm:py-8">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="tech-label text-cyan-glow">Edit Batch</p>
                <h2 class="mt-2 font-display text-xl font-bold uppercase text-starlight">{{ $batch->name }}</h2>
                <div class="mt-3 flex flex-wrap gap-2">
                    <span class="badge border border-tech-border bg-void text-mist">{{ $batch->enrolledCount() }} / {{ $batch->capacity }} enrolled</span>
                    <span class="badge border border-lime-pop/30 bg-lime-pop/10 text-lime-pop">{{ $batch->remainingSlots() }} slots left</span>
                    <span class="badge border border-mint/30 bg-mint/10 text-mint">{{ $batch->schedule_range }}</span>
                </div>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.batches.index') }}" class="btn-ghost !px-5 !py-2.5 !text-sm">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    ALL BATCHES
                </a>
                <button type="submit" class="btn-primary !px-5 !py-2.5 !text-sm">
                    <x-icon name="save" class="h-4 w-4" />
                    SAVE BATCH
                </button>
            </div>
        </div>

        <div class="mt-8">
            @include('admin.batches._form')
        </div>
    </form>

    {{-- Enrolled applicants --}}
    <section class="mt-8 overflow-hidden rounded-2xl border border-tech-border bg-abyss">
        <div class="border-b border-tech-border px-4 py-5 sm:px-8 sm:py-6">
            <h3 class="font-display text-base font-bold uppercase tracking-wide text-starlight">Enrolled Applicants</h3>
            <p class="mt-1 text-xs text-mist">Approved enrollments assigned to this batch.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="tech-table min-w-[720px]">
                <thead>
                    <tr>
                        <th>Applicant</th>
                        <th>Reference</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($batch->enrollments as $enrollment)
                        <tr>
                            <td>
                                <a href="{{ route('admin.applicants.show', $enrollment->user) }}" class="text-sm font-medium transition-colors hover:text-mint">
                                    {{ $enrollment->user->full_name }}
                                </a>
                                <p class="mt-0.5 break-email text-xs text-mist">{{ $enrollment->user->email }}</p>
                            </td>
                            <td>
                                <a href="{{ route('admin.enrollments.show', $enrollment) }}" class="font-tech text-xs tracking-wider text-cyan-glow transition-colors hover:text-mint">
                                    {{ $enrollment->reference_number }}
                                </a>
                            </td>
                            <td><x-status-badge :status="$enrollment->status" /></td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.enrollments.show', $enrollment) }}"
                                       class="flex h-8 w-8 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-cyan-glow/50 hover:text-cyan-glow" aria-label="Review enrollment">
                                        <x-icon name="eye" class="h-3.5 w-3.5" />
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-sm text-mist"><div class="table-empty">No enrollments assigned to this batch yet.</div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.admin>
