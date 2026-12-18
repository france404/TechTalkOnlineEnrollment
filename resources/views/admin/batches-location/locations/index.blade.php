<x-layouts.admin :pageTitle="'Location'">
    <section class="rounded-2xl border border-tech-border bg-abyss px-6 py-5">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="tech-label text-cyan-glow">Batches & Location</p>
                <h2 class="mt-2 font-display text-lg font-bold uppercase text-starlight">Location</h2>
                <p class="mt-1 text-xs text-mist">Region enrollment summary, batch venues, and managed training locations.</p>
            </div>
            <a href="{{ route('admin.batches-location.locations.create') }}" class="btn-primary !px-5 !py-2.5 !text-sm">
                <x-icon name="plus" class="h-4 w-4" />
                ADD LOCATION
            </a>
        </div>
    </section>

    {{-- Region summary --}}
    <section class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($summary as $key => $item)
            <div class="rounded-2xl border border-tech-border bg-abyss px-5 py-5">
                <p class="tech-label text-mist/70">{{ $item['label'] }}</p>
                <p class="mt-3 font-display text-3xl font-bold text-starlight">{{ number_format($item['count']) }}</p>
                <p class="mt-1 text-xs text-mist">Approved enrollments</p>
                @if ($key !== 'unset')
                    <a href="{{ route('admin.batches-location.enrolled-students', ['region' => $key]) }}"
                       class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-cyan-glow transition-colors hover:text-mint">
                        View students
                        <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                    </a>
                @endif
            </div>
        @endforeach
    </section>

    {{-- Batch venues --}}
    <section class="mt-6 overflow-hidden rounded-2xl border border-tech-border bg-abyss">
        <div class="border-b border-tech-border px-6 py-5">
            <h3 class="font-display text-base font-bold uppercase tracking-wide text-starlight">Training Venues</h3>
            <p class="mt-1 text-xs text-mist">Distinct venues recorded on training batches.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="tech-table min-w-[640px]">
                <thead>
                    <tr>
                        <th>Venue</th>
                        <th>Batches</th>
                        <th>Enrolled Students</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($venues as $venue)
                        <tr>
                            <td class="text-sm font-medium text-starlight">{{ $venue->venue }}</td>
                            <td class="text-sm text-mist">{{ number_format($venue->batch_count) }}</td>
                            <td class="text-sm text-mist">{{ number_format($venue->enrolled_count) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-10 text-center text-sm text-mist"><div class="table-empty">No batch venues have been set yet.</div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Managed locations CRUD list --}}
    <section class="mt-6 overflow-hidden rounded-2xl border border-tech-border bg-abyss">
        <div class="border-b border-tech-border px-6 py-5">
            <h3 class="font-display text-base font-bold uppercase tracking-wide text-starlight">Managed Locations</h3>
            <p class="mt-1 text-xs text-mist">Master list of training locations by Philippine region.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="tech-table min-w-[760px]">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Region</th>
                        <th>Address</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($locations as $location)
                        <tr>
                            <td>
                                <a href="{{ route('admin.batches-location.locations.edit', $location) }}" class="text-sm font-semibold text-starlight transition-colors hover:text-mint">
                                    {{ $location->name }}
                                </a>
                            </td>
                            <td>
                                <span class="badge border border-mint/30 bg-mint/10 text-mint">{{ $location->region_label }}</span>
                            </td>
                            <td class="max-w-sm truncate text-sm text-mist" title="{{ $location->address }}">
                                {{ $location->address ?: '—' }}
                            </td>
                            <td>
                                @if ($location->is_active)
                                    <span class="badge border border-mint/30 bg-mint/10 text-mint">Active</span>
                                @else
                                    <span class="badge border border-tech-border bg-void text-mist">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.batches-location.locations.edit', $location) }}"
                                       class="flex h-8 w-8 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-cyan-glow/50 hover:text-cyan-glow"
                                       aria-label="Edit location">
                                        <x-icon name="pencil" class="h-3.5 w-3.5" />
                                    </a>
                                    <form method="POST" action="{{ route('admin.batches-location.locations.destroy', $location) }}">
                                        @csrf
                                        @method('DELETE')
                                        <x-ui.confirm
                                            title="Delete this location?"
                                            :message="'“'.$location->name.'” will be removed from the managed locations list.'"
                                            confirm-label="DELETE"
                                            cancel-label="KEEP"
                                        >
                                            <x-slot:trigger>
                                                <button type="button" class="flex h-8 w-8 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-rose-400/50 hover:text-rose-400" aria-label="Delete location">
                                                    <x-icon name="trash-2" class="h-3.5 w-3.5" />
                                                </button>
                                            </x-slot:trigger>
                                        </x-ui.confirm>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-sm text-mist"><div class="table-empty">No managed locations yet. Add one to get started.</div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-ui.pagination :paginator="$locations" label="locations" />
    </section>
</x-layouts.admin>
