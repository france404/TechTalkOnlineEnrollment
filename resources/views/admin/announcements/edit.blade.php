<x-layouts.admin :pageTitle="'Announcement — '.$announcement->title">
    <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}"
          class="rounded-2xl border border-tech-border bg-abyss px-4 py-6 sm:px-8 sm:py-8">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="tech-label text-cyan-glow">Edit Announcement</p>
                <h2 class="mt-2 font-display text-xl font-bold uppercase text-starlight">{{ $announcement->title }}</h2>
                <div class="mt-3 flex flex-wrap gap-2">
                    @if ($announcement->is_published)
                        <span class="badge border border-mint/30 bg-mint/10 text-mint">Published</span>
                        <span class="badge border border-tech-border bg-void text-mist">{{ $announcement->published_at?->format('M j, Y g:i A') }}</span>
                    @else
                        <span class="badge border border-tech-border bg-void text-mist">Draft</span>
                    @endif
                </div>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.announcements.index') }}" class="btn-ghost !px-5 !py-2.5 !text-sm">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    ALL ANNOUNCEMENTS
                </a>
                <button type="submit" class="btn-primary !px-5 !py-2.5 !text-sm">
                    <x-icon name="save" class="h-4 w-4" />
                    SAVE CHANGES
                </button>
            </div>
        </div>

        <div class="mt-8">
            @include('admin.announcements._form')
        </div>
    </form>
</x-layouts.admin>
