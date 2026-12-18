<x-layouts.admin :pageTitle="'Location — '.$location->name">
    <form method="POST" action="{{ route('admin.batches-location.locations.update', $location) }}"
          class="rounded-2xl border border-tech-border bg-abyss px-4 py-6 sm:px-8 sm:py-8">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="tech-label text-cyan-glow">Edit Location</p>
                <h2 class="mt-2 font-display text-xl font-bold uppercase text-starlight">{{ $location->name }}</h2>
                <div class="mt-3 flex flex-wrap gap-2">
                    <span class="badge border border-mint/30 bg-mint/10 text-mint">{{ $location->region_label }}</span>
                    @if ($location->is_active)
                        <span class="badge border border-mint/30 bg-mint/10 text-mint">Active</span>
                    @else
                        <span class="badge border border-tech-border bg-void text-mist">Inactive</span>
                    @endif
                </div>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.batches-location.locations.index') }}" class="btn-ghost !px-5 !py-2.5 !text-sm">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    ALL LOCATIONS
                </a>
                <button type="submit" class="btn-primary !px-5 !py-2.5 !text-sm">
                    <x-icon name="save" class="h-4 w-4" />
                    SAVE CHANGES
                </button>
            </div>
        </div>

        <div class="mt-8">
            @include('admin.batches-location.locations._form')
        </div>
    </form>
</x-layouts.admin>
