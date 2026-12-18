<x-layouts.admin :pageTitle="'Tool — '.$tool->name">
    <form method="POST" action="{{ route('admin.tools.update', $tool) }}" enctype="multipart/form-data"
          class="rounded-2xl border border-tech-border bg-abyss px-4 py-6 sm:px-8 sm:py-8">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="tech-label text-cyan-glow">Edit Tool</p>
                <h2 class="mt-2 font-display text-xl font-bold uppercase text-starlight">{{ $tool->name }}</h2>
                <p class="mt-2 text-xs text-mist">PHP {{ number_format((float) $tool->price, 2) }} · {{ number_format($tool->stock) }} in stock</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.tools.index') }}" class="btn-ghost !px-5 !py-2.5 !text-sm">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    ALL TOOLS
                </a>
                <button type="submit" class="btn-primary !px-5 !py-2.5 !text-sm">
                    <x-icon name="save" class="h-4 w-4" />
                    SAVE TOOL
                </button>
            </div>
        </div>

        <div class="mt-8">
            @include('admin.tools._form')
        </div>
    </form>
</x-layouts.admin>
