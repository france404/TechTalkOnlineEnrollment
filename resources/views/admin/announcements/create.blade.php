<x-layouts.admin :pageTitle="'New Announcement'">
    <form method="POST" action="{{ route('admin.announcements.store') }}"
          class="rounded-2xl border border-tech-border bg-abyss px-4 py-6 sm:px-8 sm:py-8">
        @csrf

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="tech-label text-cyan-glow">Compose</p>
                <h2 class="mt-2 font-display text-xl font-bold uppercase text-starlight">New Announcement</h2>
                <p class="mt-2 text-xs text-mist">Broadcast updates to every applicant dashboard.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.announcements.index') }}" class="btn-ghost !px-5 !py-2.5 !text-sm">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    ALL ANNOUNCEMENTS
                </a>
                <button type="submit" class="btn-primary !px-5 !py-2.5 !text-sm">
                    <x-icon name="megaphone" class="h-4 w-4" />
                    SAVE ANNOUNCEMENT
                </button>
            </div>
        </div>

        <div class="mt-8">
            @include('admin.announcements._form')
        </div>
    </form>
</x-layouts.admin>
