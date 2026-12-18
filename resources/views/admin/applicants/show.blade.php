<x-layouts.admin :pageTitle="'Applicant — '.$applicant->full_name">
    {{-- Header --}}
    <section class="rounded-2xl border border-tech-border bg-abyss tech-grid px-4 py-6 sm:px-8 sm:py-7">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex min-w-0 items-start gap-4 sm:items-center sm:gap-5">
                <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-cyan-glow/40 bg-cyan-glow/10 font-display text-xl font-bold text-cyan-glow">
                    {{ $applicant->initials }}
                </span>
                <div class="min-w-0">
                    <h2 class="break-words font-display text-xl font-bold uppercase text-starlight sm:text-2xl">{{ $applicant->full_name }}</h2>
                    <p class="mt-1 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-mist">
                        <span class="inline-flex min-w-0 items-center gap-1.5">
                            <x-icon name="mail" class="h-3.5 w-3.5 shrink-0 text-mint" />
                            <span class="break-email">{{ $applicant->email }}</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <x-icon name="phone" class="h-3.5 w-3.5 text-mint" />
                            {{ $applicant->contact_number ?? '—' }}
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <x-icon name="calendar" class="h-3.5 w-3.5 text-mint" />
                            Registered {{ $applicant->created_at->format('M j, Y') }}
                        </span>
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <span class="badge border {{ $applicant->isActive() ? 'border-mint/30 bg-mint/10 text-mint' : 'border-red-500/30 bg-red-500/10 text-red-400' }}">
                    <x-icon name="{{ $applicant->isActive() ? 'check-circle-2' : 'x-circle' }}" class="h-3 w-3" />
                    {{ ucfirst($applicant->status) }}
                </span>
                <span class="badge border {{ $applicant->email_verified_at ? 'border-mint/30 bg-mint/10 text-mint' : 'border-amber-500/30 bg-amber-500/10 text-amber-400' }}">
                    <x-icon name="badge-check" class="h-3 w-3" />
                    {{ $applicant->email_verified_at ? 'Email verified' : 'Email unverified' }}
                </span>
                <a href="{{ route('admin.applicants.edit', $applicant) }}" class="btn-outline !px-5 !py-2.5 !text-sm">
                    <x-icon name="pencil" class="h-4 w-4" />
                    EDIT RECORD
                </a>
            </div>
        </div>
    </section>

    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        {{-- Profile details --}}
        <section class="rounded-2xl border border-tech-border bg-abyss lg:col-span-1">
            <div class="border-b border-tech-border px-6 py-5">
                <h3 class="font-display text-base font-bold uppercase tracking-wide text-starlight">Profile</h3>
            </div>
            <div class="space-y-5 px-4 py-6 sm:px-6">
                @foreach ([
                    ['cake', 'Date of Birth', $applicant->profile?->date_of_birth?->format('F j, Y') ?? '—'],
                    ['user', 'Gender', $applicant->profile?->gender ? ucfirst($applicant->profile->gender) : '—'],
                    ['heart', 'Civil Status', $applicant->profile?->civil_status ? ucfirst($applicant->profile->civil_status) : '—'],
                ] as [$icon, $label, $value])
                    <div class="flex items-start gap-3">
                        <x-icon :name="$icon" class="mt-0.5 h-4 w-4 shrink-0 text-mint" />
                        <div class="min-w-0">
                            <p class="text-xs text-mist">{{ $label }}</p>
                            <p class="mt-0.5 break-words text-sm font-medium text-starlight">{{ $value }}</p>
                        </div>
                    </div>
                @endforeach
                <div class="flex items-start gap-3">
                    <x-icon name="map" class="mt-0.5 h-4 w-4 shrink-0 text-mint" />
                    <div>
                        <p class="text-xs text-mist">Region</p>
                        <p class="mt-0.5 text-sm font-medium text-starlight">{{ $applicant->profile?->region_label ?? '—' }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-mint" />
                    <div>
                        <p class="text-xs text-mist">Complete Address</p>
                        <p class="mt-0.5 break-words text-sm font-medium leading-relaxed text-starlight">{{ $applicant->profile?->complete_address ?? '—' }}</p>
                    </div>
                </div>
            </div>
        </section>

        @if ($applicant->testimonial)
            <section class="rounded-2xl border border-tech-border bg-abyss lg:col-span-3">
                <div class="border-b border-tech-border px-6 py-5">
                    <h3 class="font-display text-base font-bold uppercase tracking-wide text-starlight">Training Testimonial</h3>
                </div>
                <div class="px-6 py-6">
                    <p class="font-display text-2xl font-bold text-mint">{{ $applicant->testimonial->rating }}/5</p>
                    <p class="mt-3 text-sm leading-relaxed text-starlight/90">"{{ $applicant->testimonial->quote }}"</p>
                    <p class="mt-3 text-xs text-mist">{{ $applicant->testimonial->displayRole() }} · {{ $applicant->testimonial->is_published ? 'Published' : 'Hidden' }}</p>
                </div>
            </section>
        @endif

        {{-- Enrollments --}}
        <section class="rounded-2xl border border-tech-border bg-abyss lg:col-span-2">
            <div class="border-b border-tech-border px-6 py-5">
                <h3 class="font-display text-base font-bold uppercase tracking-wide text-starlight">Enrollment History</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="tech-table min-w-[640px]">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Program</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($applicant->enrollments as $enrollment)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.enrollments.show', $enrollment) }}" class="font-tech text-xs tracking-wider text-cyan-glow transition-colors hover:text-mint">
                                        {{ $enrollment->reference_number }}
                                    </a>
                                    <p class="mt-0.5 text-xs text-mist">{{ $enrollment->created_at->format('M j, Y') }}</p>
                                </td>
                                <td class="text-sm">{{ $enrollment->program->title }}</td>
                                <td><x-status-badge :status="$enrollment->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="py-10 text-center text-sm text-mist"><div class="table-empty">This applicant has no enrollment applications.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.admin>
