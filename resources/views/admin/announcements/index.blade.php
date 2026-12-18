<x-layouts.admin :pageTitle="'Announcements'">
    {{-- Header --}}
    <section class="flex flex-col gap-4 rounded-2xl border border-tech-border bg-abyss px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="font-display text-lg font-bold uppercase text-starlight">Announcements</h2>
            <p class="mt-1 text-xs text-mist">Published announcements appear on the applicant dashboard.</p>
        </div>
        <a href="{{ route('admin.announcements.create') }}" class="btn-primary !px-5 !py-2.5 !text-sm">
            <x-icon name="plus" class="h-4 w-4" />
            NEW ANNOUNCEMENT
        </a>
    </section>

    {{-- Table --}}
    <section class="mt-6 overflow-hidden rounded-2xl border border-tech-border bg-abyss">
        <div class="overflow-x-auto">
            <table class="tech-table min-w-[760px]">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Status</th>
                        <th>Published At</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($announcements as $announcement)
                        <tr>
                            <td>
                                <a href="{{ route('admin.announcements.edit', $announcement) }}" class="text-sm font-semibold text-starlight transition-colors hover:text-mint">
                                    {{ $announcement->title }}
                                </a>
                                <p class="mt-0.5 max-w-md truncate text-xs text-mist">{{ Str::limit(strip_tags($announcement->content), 90) }}</p>
                            </td>
                            <td class="text-sm text-mist">{{ $announcement->author?->full_name ?? '—' }}</td>
                            <td>
                                @if ($announcement->is_published)
                                    <span class="badge border border-mint/30 bg-mint/10 text-mint">Published</span>
                                @else
                                    <span class="badge border border-tech-border bg-void text-mist">Draft</span>
                                @endif
                            </td>
                            <td class="text-sm text-mist">{{ $announcement->published_at?->format('M j, Y g:i A') ?? '—' }}</td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    @if ($announcement->is_published)
                                        <form method="POST" action="{{ route('admin.announcements.unpublish', $announcement) }}">
                                            @csrf
                                            <x-ui.confirm
                                                title="Unpublish this announcement?"
                                                :message="'Applicants will no longer see “'.$announcement->title.'”. You can publish it again later.'"
                                                confirm-label="UNPUBLISH"
                                                cancel-label="KEEP PUBLISHED"
                                            >
                                                <x-slot:trigger>
                                                    <button type="button" class="btn-ghost !px-3.5 !py-1.5 !text-xs" title="Hide from applicants">
                                                        <x-icon name="eye-off" class="h-3.5 w-3.5" />
                                                        UNPUBLISH
                                                    </button>
                                                </x-slot:trigger>
                                            </x-ui.confirm>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.announcements.publish', $announcement) }}">
                                            @csrf
                                            <x-ui.confirm
                                                title="Publish this announcement?"
                                                :message="'Applicants will see “'.$announcement->title.'” on their dashboard.'"
                                                confirm-label="PUBLISH"
                                                cancel-label="KEEP DRAFT"
                                                tone="primary"
                                            >
                                                <x-slot:trigger>
                                                    <button type="button" class="btn-outline !px-3.5 !py-1.5 !text-xs" title="Show to applicants">
                                                        <x-icon name="eye" class="h-3.5 w-3.5" />
                                                        PUBLISH
                                                    </button>
                                                </x-slot:trigger>
                                            </x-ui.confirm>
                                        </form>
                                    @endif

                                    <a href="{{ route('admin.announcements.edit', $announcement) }}"
                                       class="flex h-8 w-8 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-cyan-glow/50 hover:text-cyan-glow" aria-label="Edit announcement">
                                        <x-icon name="pencil" class="h-3.5 w-3.5" />
                                    </a>

                                    <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}">
                                        @csrf
                                        @method('DELETE')
                                        <x-ui.confirm
                                            title="Delete this announcement?"
                                            :message="'This permanently removes “'.$announcement->title.'”. Applicants will no longer see it.'"
                                            confirm-label="DELETE"
                                            cancel-label="KEEP"
                                        >
                                            <x-slot:trigger>
                                                <button type="button"
                                                        class="flex h-8 w-8 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-red-500/50 hover:text-red-400" aria-label="Delete announcement">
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
                            <td colspan="5" class="py-12 text-center text-sm text-mist"><div class="table-empty">No announcements yet. Create the first one for your applicants.</div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-ui.pagination :paginator="$announcements" label="announcements" />
    </section>
</x-layouts.admin>
