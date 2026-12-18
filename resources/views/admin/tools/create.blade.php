<x-layouts.admin :pageTitle="'New Tool'">
    <div class="mx-auto max-w-3xl">
        <form method="POST" action="{{ route('admin.tools.store') }}" enctype="multipart/form-data"
              class="rounded-2xl border border-tech-border bg-abyss px-4 py-6 sm:px-8 sm:py-8">
            @csrf

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="tech-label text-cyan-glow">Create Tool</p>
                    <h2 class="mt-2 font-display text-xl font-bold uppercase text-starlight">New Tool</h2>
                    <p class="mt-2 text-xs text-mist">After saving, this tool appears on the homepage and the public Tools page.</p>
                </div>
                <a href="{{ route('admin.tools.index') }}" class="btn-ghost !px-5 !py-2.5 !text-sm">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    ALL TOOLS
                </a>
            </div>

            <div class="mt-8">
                @include('admin.tools._form')
            </div>

            <div class="mt-8 flex items-center justify-end border-t border-tech-border pt-7">
                <button type="submit" class="btn-primary">
                    <x-icon name="plus" class="h-4.5 w-4.5" />
                    SAVE TOOL
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
