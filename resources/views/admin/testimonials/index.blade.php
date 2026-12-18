<x-layouts.admin :pageTitle="'Testimonials'">
    <section class="rounded-2xl border border-tech-border bg-abyss px-6 py-5">
        <h2 class="font-display text-lg font-bold uppercase text-starlight">Graduate Testimonials</h2>
        <p class="mt-1 text-xs text-mist">Applicants rate training from 1 (lowest) to 5 (highest). Published reviews appear on the homepage.</p>
    </section>

    <section class="mt-6 overflow-hidden rounded-2xl border border-tech-border bg-abyss">
        <div class="overflow-x-auto">
            <table class="tech-table min-w-[860px]">
                <thead>
                    <tr>
                        <th>Graduate</th>
                        <th>Rating</th>
                        <th>Testimonial</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($testimonials as $testimonial)
                        <tr>
                            <td>
                                <a href="{{ route('admin.applicants.show', $testimonial->user) }}" class="text-sm font-semibold text-starlight transition-colors hover:text-mint">
                                    {{ $testimonial->user?->full_name ?? 'Applicant' }}
                                </a>
                                <p class="mt-0.5 text-xs text-mist">{{ $testimonial->displayRole() }}</p>
                                <p class="mt-0.5 text-xs text-mist">{{ $testimonial->enrollment?->program?->title ?? 'Training' }}</p>
                            </td>
                            <td>
                                <p class="font-display text-lg font-bold text-mint">{{ $testimonial->rating }}/5</p>
                                <div class="mt-1 flex gap-0.5 text-mint" aria-label="{{ $testimonial->rating }} out of 5">
                                    @foreach (range(1, 5) as $star)
                                        <x-icon name="star" class="h-3.5 w-3.5 {{ $star <= $testimonial->rating ? 'fill-current' : 'text-mist/40' }}" />
                                    @endforeach
                                </div>
                            </td>
                            <td class="max-w-sm text-sm leading-relaxed text-starlight/90">{{ $testimonial->quote }}</td>
                            <td>
                                @if ($testimonial->is_published)
                                    <span class="badge border border-mint/30 bg-mint/10 text-mint">Published</span>
                                @else
                                    <span class="badge border border-tech-border bg-void text-mist">Hidden</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    @if ($testimonial->is_published)
                                        <form method="POST" action="{{ route('admin.testimonials.unpublish', $testimonial) }}">
                                            @csrf
                                            <x-ui.confirm
                                                title="Hide this testimonial?"
                                                message="It will disappear from the homepage. The applicant rating stays on file."
                                                confirm-label="HIDE"
                                                cancel-label="KEEP PUBLISHED"
                                            >
                                                <x-slot:trigger>
                                                    <button type="button" class="btn-ghost !px-3.5 !py-1.5 !text-xs">
                                                        <x-icon name="eye-off" class="h-3.5 w-3.5" />
                                                        HIDE
                                                    </button>
                                                </x-slot:trigger>
                                            </x-ui.confirm>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.testimonials.publish', $testimonial) }}">
                                            @csrf
                                            <x-ui.confirm
                                                title="Publish this testimonial?"
                                                message="It will appear on the homepage under From Our Graduates."
                                                confirm-label="PUBLISH"
                                                cancel-label="KEEP HIDDEN"
                                                tone="primary"
                                            >
                                                <x-slot:trigger>
                                                    <button type="button" class="btn-outline !px-3.5 !py-1.5 !text-xs">
                                                        <x-icon name="eye" class="h-3.5 w-3.5" />
                                                        PUBLISH
                                                    </button>
                                                </x-slot:trigger>
                                            </x-ui.confirm>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}">
                                        @csrf
                                        @method('DELETE')
                                        <x-ui.confirm
                                            title="Delete this testimonial?"
                                            message="This permanently removes the applicant rating and review."
                                            confirm-label="DELETE"
                                            cancel-label="KEEP"
                                        >
                                            <x-slot:trigger>
                                                <button type="button"
                                                        class="flex h-8 w-8 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-red-500/50 hover:text-red-400"
                                                        aria-label="Delete testimonial">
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
                                <div class="table-empty">No graduate testimonials yet. Applicants can submit one from their portal after training.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-ui.pagination :paginator="$testimonials" label="testimonials" />
    </section>
</x-layouts.admin>
