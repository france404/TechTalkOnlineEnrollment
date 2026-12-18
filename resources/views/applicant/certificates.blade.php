<x-layouts.portal :pageTitle="'Certificates'">
    <section class="rounded-2xl border border-tech-border bg-abyss">
        <div class="flex flex-col gap-4 border-b border-tech-border px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-display text-lg font-bold uppercase text-starlight">My Certificates</h2>
                <p class="mt-1 text-xs text-mist">Certificates released after you finish training appear here.</p>
            </div>
            <a href="{{ route('applicant.testimonial') }}" class="btn-outline w-full !px-5 !py-2.5 !text-sm sm:w-auto">
                <x-icon name="star" class="h-4 w-4" />
                TESTIMONIAL
            </a>
        </div>

        <div class="space-y-4 px-6 py-6">
            @forelse ($certificates as $certificate)
                <div class="neon-card flex flex-col gap-5 rounded-xl px-6 py-5 sm:flex-row sm:items-center">
                    <div class="flex min-w-0 flex-1 items-start gap-4">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-mint/40 bg-mint/10 shadow-mint">
                            <x-icon name="award" class="h-6 w-6 text-mint" />
                        </span>
                        <div class="min-w-0">
                            <p class="font-display text-base font-bold uppercase text-starlight">
                                {{ $certificate->enrollment?->program?->title ?? 'Certificate of Completion' }}
                            </p>
                            <p class="mt-0.5 text-xs text-mist">
                                {{ $certificate->certificateBatch?->trainingBatch?->name ?? 'Training batch' }}
                            </p>
                            <div class="mt-2 flex flex-wrap gap-2">
                                <span class="badge max-w-full break-all border border-cyan-glow/30 bg-cyan-glow/10 text-cyan-glow">
                                    {{ $certificate->certificate_number }}
                                </span>
                                @if ($certificate->released_at)
                                    <span class="badge border border-tech-border bg-void text-mist">
                                        Issued {{ $certificate->released_at->format('M j, Y') }}
                                    </span>
                                @endif
                            </div>
                            <p class="mt-2 text-xs text-mist">Awarded to {{ $certificate->recipient_name }}</p>
                        </div>
                    </div>

                    <div class="flex shrink-0 flex-wrap gap-2">
                        <a href="{{ route('applicant.certificates.show', $certificate) }}"
                           target="_blank"
                           class="btn-outline !px-4 !py-2 !text-sm">
                            <x-icon name="eye" class="h-4 w-4" />
                            VIEW
                        </a>
                        <a href="{{ route('applicant.certificates.download', $certificate) }}"
                           class="btn-primary !px-4 !py-2 !text-sm">
                            <x-icon name="download" class="h-4 w-4" />
                            DOWNLOAD
                        </a>
                    </div>
                </div>
            @empty
                <div class="rounded-xl border border-tech-border bg-void/50 py-14 text-center">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-tech-border bg-void">
                        <x-icon name="award" class="h-6 w-6 text-mist" />
                    </span>
                    <p class="mt-4 font-display text-base font-bold text-starlight">No certificates yet</p>
                    <p class="mx-auto mt-1.5 max-w-sm text-sm text-mist">
                        Once your training is finished and admin releases your certificate, it will show up here for viewing and download.
                    </p>
                    <a href="{{ route('applicant.schedules') }}" class="btn-outline mt-6">
                        <x-icon name="calendar-days" class="h-4 w-4" />
                        VIEW MY SCHEDULE
                    </a>
                </div>
            @endforelse
        </div>
    </section>
</x-layouts.portal>
