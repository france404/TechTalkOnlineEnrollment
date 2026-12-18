<x-layouts.admin :pageTitle="'Achievements Carousel'">
    {{-- Upload slide --}}
    <section class="rounded-2xl border border-tech-border bg-abyss px-6 py-6 sm:px-8 sm:py-8">
        <div class="flex items-center gap-2">
            <x-icon name="upload" class="h-5 w-5 text-cyan-glow" />
            <h2 class="font-display text-lg font-bold uppercase text-starlight">Upload slide</h2>
        </div>

        @if ($canAddMore)
            <form method="POST" action="{{ route('admin.achievements.store') }}" enctype="multipart/form-data" class="mt-6">
                @csrf

                <div class="grid gap-5 lg:grid-cols-2">
                    <div>
                        <label for="image" class="mb-2 block text-sm font-medium text-mist">Choose File</label>
                        <input
                            id="image"
                            type="file"
                            name="image"
                            accept=".jpg,.jpeg,.png,.webp"
                            required
                            class="form-input file:mr-3 file:rounded-lg file:border-0 file:bg-cyan-glow/15 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-cyan-glow @error('image') border-red-500/60 @enderror"
                        />
                        <p class="mt-2 text-xs text-mist/70">
                            JPG, PNG, or WEBP up to 5&nbsp;MB. Stored on the public disk.
                        </p>
                        @error('image')
                            <p class="mt-1.5 flex items-center gap-1.5 text-xs text-red-400">
                                <x-icon name="alert-circle" class="h-3.5 w-3.5" />
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="title" class="mb-2 block text-sm font-medium text-mist">Alt text</label>
                        <input
                            id="title"
                            type="text"
                            name="title"
                            value="{{ old('title', 'TechTalk achievement') }}"
                            placeholder="TechTalk achievement"
                            class="form-input @error('title') border-red-500/60 @enderror"
                        />
                        <p class="mt-2 text-xs text-mist/70">
                            Short description for accessibility. Defaults to &ldquo;TechTalk achievement&rdquo; if blank.
                        </p>
                        @error('title')
                            <p class="mt-1.5 flex items-center gap-1.5 text-xs text-red-400">
                                <x-icon name="alert-circle" class="h-3.5 w-3.5" />
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6">
                    <button type="submit" class="btn-primary !px-5 !py-2.5 !text-sm">
                        <x-icon name="upload" class="h-4 w-4" />
                        Upload
                    </button>
                </div>
            </form>
        @else
            <div class="mt-6 rounded-xl border border-amber-500/30 bg-amber-500/5 px-5 py-4 text-sm text-amber-300">
                Carousel is full ({{ $maxImages }} slides). Delete a slide before uploading another.
            </div>
        @endif
    </section>

    {{-- Slides grid --}}
    <section class="mt-8">
        <div class="mb-4 flex items-end justify-between gap-4">
            <h3 class="font-display text-lg font-bold uppercase text-starlight">Slides</h3>
            <p class="font-tech text-xs uppercase tracking-[0.18em] text-mist">
                {{ $achievements->count() }} / {{ $maxImages }}
                <span class="text-mist/50">·</span>
                {{ $activeCount }} active
            </p>
        </div>

        @forelse ($achievements as $index => $achievement)
            @if ($loop->first)
                <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
            @endif

            <article class="overflow-hidden rounded-2xl border border-tech-border bg-abyss shadow-lg shadow-void/40">
                <div class="relative aspect-[16/10] overflow-hidden bg-void">
                    <img
                        src="{{ $achievement->image_url }}"
                        alt="{{ $achievement->title ?: 'TechTalk achievement' }}"
                        class="h-full w-full object-cover"
                    />

                    <span class="absolute left-3 top-3 flex h-8 w-8 items-center justify-center rounded-full bg-mint/90 font-tech text-xs font-bold text-void shadow-lg">
                        #{{ $index + 1 }}
                    </span>

                    @if ($achievement->is_active)
                        <span class="absolute right-3 top-3 rounded-full bg-mint px-3 py-1 text-[11px] font-semibold uppercase tracking-wide text-void shadow-lg">
                            Active
                        </span>
                    @else
                        <span class="absolute right-3 top-3 rounded-full bg-carbon/90 px-3 py-1 text-[11px] font-semibold uppercase tracking-wide text-mist shadow-lg">
                            Inactive
                        </span>
                    @endif
                </div>

                <div class="border-t border-tech-border px-4 py-3">
                    <p class="truncate text-sm font-semibold text-starlight">
                        {{ $achievement->title ?: 'TechTalk achievement' }}
                    </p>

                    <div class="mt-3 grid grid-cols-2 gap-2">
                        <form method="POST" action="{{ route('admin.achievements.move-up', $achievement) }}">
                            @csrf
                            <button
                                type="submit"
                                @disabled($loop->first)
                                class="flex w-full items-center justify-center gap-1.5 rounded-lg border border-cyan-glow/40 bg-cyan-glow/10 px-3 py-2 text-xs font-semibold text-cyan-glow transition-colors hover:bg-cyan-glow/20 disabled:cursor-not-allowed disabled:opacity-40"
                                title="Move up"
                            >
                                <x-icon name="arrow-up" class="h-3.5 w-3.5" />
                                Move Up
                            </button>
                        </form>

                        <form method="POST" action="{{ route('admin.achievements.move-down', $achievement) }}">
                            @csrf
                            <button
                                type="submit"
                                @disabled($loop->last)
                                class="flex w-full items-center justify-center gap-1.5 rounded-lg border border-cyan-glow/40 bg-cyan-glow/10 px-3 py-2 text-xs font-semibold text-cyan-glow transition-colors hover:bg-cyan-glow/20 disabled:cursor-not-allowed disabled:opacity-40"
                                title="Move down"
                            >
                                <x-icon name="arrow-down" class="h-3.5 w-3.5" />
                                Move Down
                            </button>
                        </form>

                        <form method="POST" action="{{ route('admin.achievements.toggle-active', $achievement) }}">
                            @csrf
                            @if ($achievement->is_active)
                                <x-ui.confirm
                                    title="Deactivate this slide?"
                                    message="It will be hidden from the public achievements page until you activate it again."
                                    confirm-label="DEACTIVATE"
                                    cancel-label="KEEP ACTIVE"
                                    class="w-full"
                                >
                                    <x-slot:trigger>
                                        <button
                                            type="button"
                                            class="flex w-full items-center justify-center gap-1.5 rounded-lg border border-tech-border bg-void/60 px-3 py-2 text-xs font-semibold text-mist transition-colors hover:border-starlight/30 hover:text-starlight"
                                        >
                                            Deactivate
                                        </button>
                                    </x-slot:trigger>
                                </x-ui.confirm>
                            @else
                                <x-ui.confirm
                                    title="Activate this slide?"
                                    message="It will appear on the public achievements page."
                                    confirm-label="ACTIVATE"
                                    cancel-label="CANCEL"
                                    tone="primary"
                                    class="w-full"
                                >
                                    <x-slot:trigger>
                                        <button
                                            type="button"
                                            class="flex w-full items-center justify-center gap-1.5 rounded-lg border border-tech-border bg-void/60 px-3 py-2 text-xs font-semibold text-mist transition-colors hover:border-starlight/30 hover:text-starlight"
                                        >
                                            Activate
                                        </button>
                                    </x-slot:trigger>
                                </x-ui.confirm>
                            @endif
                        </form>

                        <form method="POST" action="{{ route('admin.achievements.destroy', $achievement) }}">
                            @csrf
                            @method('DELETE')
                            <x-ui.confirm
                                title="Delete this slide?"
                                message="This photo will be removed from the achievements page. This cannot be undone."
                                confirm-label="DELETE"
                                cancel-label="KEEP"
                                class="w-full"
                            >
                                <x-slot:trigger>
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-center gap-1.5 rounded-lg border border-tech-border bg-void/60 px-3 py-2 text-xs font-semibold text-mist transition-colors hover:border-red-500/50 hover:text-red-400"
                                    >
                                        Delete
                                    </button>
                                </x-slot:trigger>
                            </x-ui.confirm>
                        </form>
                    </div>
                </div>
            </article>

            @if ($loop->last)
                </div>
            @endif
        @empty
            <div class="rounded-2xl border border-dashed border-tech-border bg-abyss px-4 py-12 text-center sm:px-8 sm:py-14">
                <x-icon name="images" class="mx-auto h-8 w-8 text-mist/50" />
                <p class="mt-4 text-sm text-mist">No slides yet. Upload your first achievement photo above.</p>
            </div>
        @endforelse
    </section>
</x-layouts.admin>
