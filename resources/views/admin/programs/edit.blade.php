<x-layouts.admin :pageTitle="'Program — '.$program->title">
    {{-- Edit form --}}
    <form method="POST" action="{{ route('admin.programs.update', $program) }}" enctype="multipart/form-data"
          class="rounded-2xl border border-tech-border bg-abyss px-8 py-8">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="tech-label text-cyan-glow">Edit Program</p>
                <h2 class="mt-2 font-display text-xl font-bold uppercase text-starlight">{{ $program->title }}</h2>
                <div class="mt-3 flex flex-wrap gap-2">
                    <span class="badge border border-tech-border bg-void text-mist">{{ $program->remainingSlots() }} / {{ $program->max_slots }} slots left</span>
                    <span class="badge border border-lime-pop/30 bg-lime-pop/10 text-lime-pop">{{ $program->remainingEarlyBirdSlots() }} early bird slots</span>
                </div>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.programs.index') }}" class="btn-ghost !px-5 !py-2.5 !text-sm">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    ALL PROGRAMS
                </a>
                <button type="submit" class="btn-primary !px-5 !py-2.5 !text-sm">
                    <x-icon name="save" class="h-4 w-4" />
                    SAVE PROGRAM
                </button>
            </div>
        </div>

        <div class="mt-8">
            @include('admin.programs._form')
        </div>
    </form>

    {{-- Course modules management --}}
    <section class="mt-8 rounded-2xl border border-tech-border bg-abyss">
        <div class="border-b border-tech-border px-8 py-6">
            <h3 class="font-display text-base font-bold uppercase tracking-wide text-starlight">Course Modules</h3>
            <p class="mt-1 text-xs text-mist">Modules are shown grouped by category on the public curriculum section.</p>
        </div>

        <div class="space-y-8 px-8 py-8">
            @foreach ($moduleCategories as $categoryKey => $categoryLabel)
                @php
                    $categoryModules = $program->modules->where('category', $categoryKey);
                @endphp
                <div>
                    <h4 class="tech-label text-cyan-glow">{{ $categoryLabel }}</h4>

                    <div class="mt-4 space-y-3">
                        @forelse ($categoryModules as $module)
                            <div class="grid items-end gap-3 rounded-xl border border-tech-border bg-void/50 px-5 py-4 sm:grid-cols-12">
                                <form method="POST" action="{{ route('admin.programs.modules.update', ['program' => $program, 'module' => $module]) }}"
                                      class="grid items-end gap-3 sm:col-span-10 sm:grid-cols-10">
                                    @csrf
                                    @method('PUT')

                                    <input type="hidden" name="is_active" value="0" />
                                    <input type="hidden" name="category" value="{{ $categoryKey }}" />
                                    <div class="sm:col-span-4">
                                        <label class="mb-1.5 block text-[11px] uppercase tracking-wide text-mist">Title</label>
                                        <input type="text" name="title" value="{{ $module->title }}" class="form-input !px-3.5 !py-2 !text-sm" required />
                                    </div>
                                    <div class="sm:col-span-4">
                                        <label class="mb-1.5 block text-[11px] uppercase tracking-wide text-mist">Description</label>
                                        <input type="text" name="description" value="{{ $module->description }}" class="form-input !px-3.5 !py-2 !text-sm" />
                                    </div>
                                    <div class="sm:col-span-1">
                                        <label class="mb-1.5 block text-[11px] uppercase tracking-wide text-mist">Order</label>
                                        <input type="number" name="sort_order" value="{{ $module->sort_order }}" class="form-input !px-3.5 !py-2 !text-sm" />
                                    </div>
                                    <div class="sm:col-span-1">
                                        <label class="mb-1.5 flex text-[11px] uppercase tracking-wide text-mist">
                                            <input type="checkbox" name="is_active" value="1" @checked($module->is_active) class="mr-1.5 mt-0.5 h-3.5 w-3.5 appearance-none rounded border border-tech-border bg-void checked:border-mint checked:bg-mint" />
                                            Active
                                        </label>
                                    </div>
                                    <div class="sm:col-span-12 flex justify-end">
                                        <button type="submit" class="btn-outline !px-4 !py-1.5 !text-xs">
                                            <x-icon name="save" class="h-3.5 w-3.5" />
                                            SAVE
                                        </button>
                                    </div>
                                </form>

                                <form method="POST" action="{{ route('admin.programs.modules.destroy', ['program' => $program, 'module' => $module]) }}"
                                      class="flex justify-end sm:col-span-2">
                                    @csrf
                                    @method('DELETE')
                                    <x-ui.confirm
                                        :title="'Delete module “'.$module->title.'”?'"
                                        message="This removes the module from the public curriculum permanently."
                                        confirm-label="DELETE"
                                        cancel-label="KEEP"
                                    >
                                        <x-slot:trigger>
                                            <button type="button"
                                                    class="flex h-9 w-9 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-red-500/50 hover:text-red-400" aria-label="Delete module">
                                                <x-icon name="trash-2" class="h-3.5 w-3.5" />
                                            </button>
                                        </x-slot:trigger>
                                    </x-ui.confirm>
                                </form>
                            </div>
                        @empty
                            <p class="rounded-xl border border-dashed border-tech-border px-5 py-4 text-xs text-mist">No modules in this category yet.</p>
                        @endforelse
                    </div>

                    {{-- Add module form --}}
                    <form method="POST" action="{{ route('admin.programs.modules.store', $program) }}"
                          class="mt-3 grid items-end gap-3 rounded-xl border border-mint/25 bg-mint/[0.03] px-5 py-4 sm:grid-cols-12">
                        @csrf
                        <input type="hidden" name="category" value="{{ $categoryKey }}" />
                        <div class="sm:col-span-4">
                            <label class="mb-1.5 block text-[11px] uppercase tracking-wide text-mist">New module title</label>
                            <input type="text" name="title" class="form-input !px-3.5 !py-2 !text-sm" placeholder="e.g. iPhone Logic Board Diagnostics" required />
                        </div>
                        <div class="sm:col-span-4">
                            <label class="mb-1.5 block text-[11px] uppercase tracking-wide text-mist">Description (optional)</label>
                            <input type="text" name="description" class="form-input !px-3.5 !py-2 !text-sm" />
                        </div>
                        <div class="sm:col-span-1">
                            <label class="mb-1.5 block text-[11px] uppercase tracking-wide text-mist">Order</label>
                            <input type="number" name="sort_order" class="form-input !px-3.5 !py-2 !text-sm" placeholder="auto" />
                        </div>
                        <div class="sm:col-span-3">
                            <button type="submit" class="btn-outline w-full !px-4 !py-2 !text-xs">
                                <x-icon name="plus" class="h-3.5 w-3.5" />
                                ADD MODULE
                            </button>
                        </div>
                    </form>
                </div>
            @endforeach
        </div>
    </section>
</x-layouts.admin>
