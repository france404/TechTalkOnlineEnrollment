<x-layouts.admin :pageTitle="'Certificates Training'">
    <section class="flex flex-col gap-4 rounded-2xl border border-tech-border bg-abyss px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="font-display text-lg font-bold uppercase text-starlight">Certificates Training</h2>
            <p class="mt-1 text-xs text-mist">Generate and send certificates for completed training batches.</p>
        </div>
        <a href="{{ route('admin.certificates.create') }}" class="btn-primary !px-5 !py-2.5 !text-sm">
            <x-icon name="plus" class="h-4 w-4" />
            NEW CERTIFICATE BATCH
        </a>
    </section>

    <section class="mt-6 overflow-hidden rounded-2xl border border-tech-border bg-abyss">
        <div class="overflow-x-auto">
            <table class="tech-table min-w-[820px]">
                <thead>
                    <tr>
                        <th>Training Batch</th>
                        <th>Program</th>
                        <th>Certificates</th>
                        <th>Status</th>
                        <th>Created By</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($batches as $batch)
                        <tr>
                            <td>
                                <a href="{{ route('admin.certificates.show', $batch) }}" class="text-sm font-semibold text-starlight transition-colors hover:text-mint">
                                    {{ $batch->trainingBatch?->name ?? '—' }}
                                </a>
                                <p class="mt-0.5 font-tech text-xs tracking-wider text-cyan-glow">{{ $batch->trainingBatch?->code }}</p>
                            </td>
                            <td class="text-sm text-mist">{{ $batch->trainingBatch?->program?->title ?? '—' }}</td>
                            <td class="text-sm text-mist">
                                <span class="font-tech text-starlight">{{ $batch->released_certificates_count }}</span>
                                <span class="text-mist">/ {{ $batch->certificates_count }} sent</span>
                            </td>
                            <td>
                                <span class="badge border {{ match ($batch->status) {
                                    'sent' => 'border-mint/30 bg-mint/10 text-mint',
                                    'partially_sent' => 'border-cyan-glow/30 bg-cyan-glow/10 text-cyan-glow',
                                    'generated' => 'border-lime-pop/30 bg-lime-pop/10 text-lime-pop',
                                    default => 'border-tech-border bg-void text-mist',
                                } }}">{{ $batch->statusLabel() }}</span>
                            </td>
                            <td class="text-sm text-mist">{{ $batch->creator?->full_name ?? '—' }}</td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.certificates.show', $batch) }}"
                                       class="btn-ghost !px-3.5 !py-1.5 !text-xs">
                                        <x-icon name="eye" class="h-3.5 w-3.5" />
                                        MANAGE
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="!py-14 text-center">
                                <div class="table-empty">
                                    <p class="font-display text-base font-bold text-starlight">No certificate batches yet</p>
                                    <p class="mt-1 text-sm text-mist">Select a training batch with approved students to start generating certificates.</p>
                                    <a href="{{ route('admin.certificates.create') }}" class="btn-outline mt-5 !px-5 !py-2.5 !text-sm">
                                        <x-icon name="plus" class="h-4 w-4" />
                                        CREATE FIRST BATCH
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($batches->hasPages())
            <div class="border-t border-tech-border px-6 py-4">
                {{ $batches->links() }}
            </div>
        @endif
    </section>
</x-layouts.admin>
