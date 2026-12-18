<x-layouts.admin :pageTitle="'New Location'">
    <form method="POST" action="{{ route('admin.batches-location.locations.store') }}"
          class="rounded-2xl border border-tech-border bg-abyss px-4 py-6 sm:px-8 sm:py-8">
        @csrf

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="tech-label text-cyan-glow">Batches & Location</p>
                <h2 class="mt-2 font-display text-xl font-bold uppercase text-starlight">New Location</h2>
                <p class="mt-2 text-xs text-mist">Add a managed training location under Luzon, Visayas, or Mindanao.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.batches-location.locations.index') }}" class="btn-ghost !px-5 !py-2.5 !text-sm">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    ALL LOCATIONS
                </a>
                <button type="submit" class="btn-primary !px-5 !py-2.5 !text-sm">
                    <x-icon name="plus" class="h-4 w-4" />
                    SAVE LOCATION
                </button>
            </div>
        </div>

        <div class="mt-8">
            @include('admin.batches-location.locations._form')
        </div>
    </form>
</x-layouts.admin>
