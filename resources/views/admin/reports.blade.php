<x-layouts.admin :pageTitle="'Reports'">
    {{-- Report type tabs --}}
    <section class="rounded-2xl border border-tech-border bg-abyss px-6 py-5">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-display text-lg font-bold uppercase text-starlight">Reports</h2>
                <p class="mt-1 text-xs text-mist">Generate and export enrollment analytics.</p>
            </div>
            <a href="{{ route('admin.reports.export', ['type' => $type, 'from' => $from, 'to' => $to]) }}" class="btn-outline !px-5 !py-2.5 !text-sm">
                <x-icon name="download" class="h-4 w-4" />
                EXPORT CSV
            </a>
        </div>

        <nav class="mt-5 flex flex-wrap gap-2" aria-label="Report type">
            @php
                $reportTypes = [
                    'applicants' => 'Applicants',
                    'enrollments' => 'Enrollments',
                    'batches' => 'Batches',
                    'monthly' => 'Monthly Summary',
                ];
            @endphp
            @foreach ($reportTypes as $key => $label)
                <a href="{{ route('admin.reports.index', ['type' => $key, 'from' => $from, 'to' => $to]) }}"
                   class="btn-{{ $type === $key ? 'primary' : 'ghost' }} !px-4 !py-2 !text-xs">
                    {{ strtoupper($label) }}
                </a>
            @endforeach
        </nav>
    </section>

    {{-- Date range --}}
    <section class="mt-6 rounded-2xl border border-tech-border bg-abyss px-6 py-5">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="grid gap-4 sm:grid-cols-4 sm:items-end">
            <input type="hidden" name="type" value="{{ $type }}" />
            <div>
                <label for="from" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-mist">From</label>
                <input type="date" id="from" name="from" value="{{ $from }}" class="form-input" />
            </div>
            <div>
                <label for="to" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-mist">To</label>
                <input type="date" id="to" name="to" value="{{ $to }}" class="form-input" />
            </div>
            <div class="sm:col-span-2">
                <button type="submit" class="btn-primary !px-5 !py-2.5 !text-sm" @if ($type === 'batches') disabled title="The batches report ignores the date range" @endif>
                    <x-icon name="calendar" class="h-4 w-4" />
                    UPDATE RANGE
                </button>
            </div>
        </form>
        @if ($type === 'batches')
            <p class="mt-3 text-xs text-mist/70">The batches report covers all batches regardless of date range.</p>
        @endif
    </section>

    {{-- Summary table --}}
    <section class="mt-6 overflow-hidden rounded-2xl border border-tech-border bg-abyss">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-tech-border px-4 py-4 sm:px-6">
            <h3 class="min-w-0 font-display text-base font-bold uppercase tracking-wide text-starlight">
                {{ $reportTypes[$type] ?? 'Applicants' }} Report
            </h3>
            <span class="tech-label break-words text-mist">{{ $from }} → {{ $to }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="tech-table min-w-[720px]">
                <thead>
                    <tr>
                        @foreach ($summary[0] as $header)
                            <th>{{ $header }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse ($summary[1] as $row)
                        <tr>
                            @foreach ($row as $cell)
                                <td class="text-sm text-mist">{{ $cell }}</td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($summary[0]) }}" class="py-12 text-center text-sm text-mist"><div class="table-empty">No records found for this range.</div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-tech-border px-6 py-4 text-xs text-mist">
            <p>{{ $summary[1]->count() }} record{{ $summary[1]->count() === 1 ? '' : 's' }} in range.</p>
        </div>
    </section>
</x-layouts.admin>
