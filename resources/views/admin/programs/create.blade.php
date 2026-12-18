<x-layouts.admin :pageTitle="'New Training Program'">
    <div class="mx-auto max-w-3xl">
        <form method="POST" action="{{ route('admin.programs.store') }}" enctype="multipart/form-data"
              class="rounded-2xl border border-tech-border bg-abyss px-4 py-6 sm:px-8 sm:py-8">
            @csrf

            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="tech-label text-cyan-glow">Create Program</p>
                    <h2 class="mt-2 font-display text-xl font-bold uppercase text-starlight">New Training Program</h2>
                </div>
                <a href="{{ route('admin.programs.index') }}" class="btn-ghost !px-5 !py-2.5 !text-sm">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    BACK
                </a>
            </div>

            <div class="mt-8">
                @include('admin.programs._form')
            </div>

            <div class="mt-8 flex items-center justify-end border-t border-tech-border pt-7">
                <button type="submit" class="btn-primary">
                    <x-icon name="plus" class="h-4.5 w-4.5" />
                    CREATE PROGRAM
                </button>
            </div>
        </form>

        <p class="mt-4 text-xs text-mist/70">
            <x-icon name="info" class="mr-1.5 inline h-3.5 w-3.5" />
            After creating the program you can add course modules, then set batch schedules and slot capacity under Batches &amp; Schedules.
        </p>
    </div>
</x-layouts.admin>
