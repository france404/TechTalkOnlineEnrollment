<x-layouts.admin :pageTitle="'Tools'">
    <section class="rounded-2xl border border-tech-border bg-abyss px-6 py-5">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-display text-lg font-bold uppercase text-starlight">Tools</h2>
                <p class="mt-1 text-xs text-mist">Add repair tools with price, stock, and image. Saved tools appear on the homepage and the public Tools page.</p>
            </div>
            <a href="{{ route('admin.tools.create') }}" class="btn-primary shrink-0 !px-5 !py-2.5 !text-sm">
                <x-icon name="plus" class="h-4 w-4" />
                ADD TOOL
            </a>
        </div>
    </section>

    <section class="mt-6 overflow-hidden rounded-2xl border border-tech-border bg-abyss">
        <div class="overflow-x-auto">
            <table class="tech-table min-w-[860px]">
                <thead>
                    <tr>
                        <th>Tool</th>
                        <th>Price</th>
                        <th class="text-right">Stock</th>
                        <th>State</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tools as $tool)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <img src="{{ $tool->image_url }}" alt="{{ $tool->name }}" class="h-12 w-12 shrink-0 rounded-lg border border-tech-border object-cover bg-void" />
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-starlight">{{ $tool->name }}</p>
                                        @if ($tool->description)
                                            <p class="mt-0.5 truncate text-xs text-mist">{{ $tool->description }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p class="text-sm font-semibold text-starlight">PHP {{ number_format((float) $tool->price, 2) }}</p>
                            </td>
                            <td class="text-right text-sm text-mist">{{ number_format($tool->stock) }}</td>
                            <td>
                                <span class="badge border {{ $tool->is_active ? 'border-mint/30 bg-mint/10 text-mint' : 'border-red-500/30 bg-red-500/10 text-red-400' }}">
                                    {{ $tool->is_active ? 'Active' : 'Hidden' }}
                                </span>
                            </td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.tools.edit', $tool) }}"
                                       class="inline-flex items-center gap-1.5 rounded-lg border border-tech-border px-3 py-1.5 text-xs font-semibold text-mist transition-all hover:border-mint/50 hover:text-mint">
                                        <x-icon name="pencil" class="h-3.5 w-3.5" />
                                        MANAGE
                                    </a>
                                    <form method="POST" action="{{ route('admin.tools.destroy', $tool) }}">
                                        @csrf
                                        @method('DELETE')
                                        <x-ui.confirm
                                            title="Delete this tool?"
                                            :message="'“'.$tool->name.'” will be removed from the public Tools catalog.'"
                                            confirm-label="DELETE"
                                            cancel-label="KEEP"
                                        >
                                            <x-slot:trigger>
                                                <button type="button" class="flex h-8 w-8 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-rose-400/50 hover:text-rose-400" aria-label="Delete tool">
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
                            <td colspan="5" class="py-12 text-center text-sm text-mist">
                                <div class="table-empty">
                                    No tools yet.
                                    <a href="{{ route('admin.tools.create') }}" class="text-cyan-glow underline-offset-4 hover:underline">Add the first one</a>.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.admin>
