<x-layouts.portal :pageTitle="'Enrollment — Document Requirements'">
    <div class="mx-auto max-w-4xl">
        <div class="overflow-hidden rounded-2xl border border-tech-border bg-abyss">
            @include('applicant.enrollment._wizard-nav')

            <form method="POST" action="{{ route('applicant.enrollment.save', ['step' => 3]) }}"
                  enctype="multipart/form-data" class="px-6 py-8 sm:px-8">
                @csrf

                <p class="flex items-start gap-3 rounded-xl border border-cyan-glow/25 bg-cyan-glow/5 px-4 py-3.5 text-xs leading-relaxed text-mist">
                    <x-icon name="shield-check" class="mt-0.5 h-4 w-4 shrink-0 text-cyan-glow" />
                    Your documents are stored in secure private storage and are only accessible to you and the TechTalk admissions team. Accepted formats: JPG, JPEG, PNG, and PDF — max 4MB each.
                </p>

                <fieldset class="mt-8">
                    <legend class="tech-label text-mint">Required Documents</legend>
                    <div class="mt-5 grid gap-6 lg:grid-cols-2">
                        {{-- 2x2 picture --}}
                        @if (isset($wizard['documents']['picture_2x2']))
                            <div class="rounded-xl border border-mint/40 bg-mint/5 px-5 py-4">
                                <div class="flex items-center gap-4">
                                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-mint/40 bg-mint/10">
                                        <x-icon name="check-circle-2" class="h-5 w-5 text-mint" />
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-semibold text-starlight">2x2 Picture — uploaded</p>
                                        <p class="mt-0.5 truncate text-xs text-mist">{{ $wizard['documents']['picture_2x2']['original_filename'] }} · {{ number_format($wizard['documents']['picture_2x2']['file_size'] / 1024) }} KB</p>
                                    </div>
                                    <span class="badge border border-mint/30 bg-mint/10 text-mint">SAVED</span>
                                </div>
                                <p class="mt-3 text-xs text-mist/70">Upload a new file below to replace it.</p>
                                <div class="mt-3">
                                    <x-ui.file-upload name="picture_2x2" hint="JPG, JPEG, or PNG · max 4MB" />
                                </div>
                            </div>
                        @else
                            <x-ui.file-upload label="2x2 ID Picture" name="picture_2x2" required
                                              accept=".jpg,.jpeg,.png"
                                              hint="Recent 2x2 photo with white background · JPG, JPEG, or PNG · max 4MB" />
                        @endif

                        {{-- Valid ID --}}
                        @if (isset($wizard['documents']['valid_id']))
                            <div class="rounded-xl border border-mint/40 bg-mint/5 px-5 py-4">
                                <div class="flex items-center gap-4">
                                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-mint/40 bg-mint/10">
                                        <x-icon name="check-circle-2" class="h-5 w-5 text-mint" />
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-semibold text-starlight">Valid ID — uploaded</p>
                                        <p class="mt-0.5 truncate text-xs text-mist">{{ $wizard['documents']['valid_id']['original_filename'] }} · {{ number_format($wizard['documents']['valid_id']['file_size'] / 1024) }} KB</p>
                                    </div>
                                    <span class="badge border border-mint/30 bg-mint/10 text-mint">SAVED</span>
                                </div>
                                <p class="mt-3 text-xs text-mist/70">Upload a new file below to replace it.</p>
                                <div class="mt-3">
                                    <x-ui.file-upload name="valid_id" hint="JPG, JPEG, PNG, or PDF · max 4MB" />
                                </div>
                            </div>
                        @else
                            <x-ui.file-upload label="Valid ID" name="valid_id" required
                                              accept=".jpg,.jpeg,.png,.pdf"
                                              hint="Any government-issued ID (Passport, Driver's License, UMID, etc.) · max 4MB" />
                        @endif
                    </div>
                </fieldset>

                <fieldset class="mt-10">
                    <legend class="tech-label text-mint">Optional</legend>
                    <div class="mt-5">
                        @if (isset($wizard['documents']['supporting_document']))
                            <div class="rounded-xl border border-mint/40 bg-mint/5 px-5 py-4">
                                <div class="flex items-center gap-4">
                                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-mint/40 bg-mint/10">
                                        <x-icon name="check-circle-2" class="h-5 w-5 text-mint" />
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-semibold text-starlight">Supporting Document — uploaded</p>
                                        <p class="mt-0.5 truncate text-xs text-mist">{{ $wizard['documents']['supporting_document']['original_filename'] }} · {{ number_format($wizard['documents']['supporting_document']['file_size'] / 1024) }} KB</p>
                                    </div>
                                    <span class="badge border border-mint/30 bg-mint/10 text-mint">SAVED</span>
                                </div>
                                <p class="mt-3 text-xs text-mist/70">Upload a new file below to replace it.</p>
                                <div class="mt-3">
                                    <x-ui.file-upload name="supporting_document" hint="JPG, JPEG, PNG, or PDF · max 4MB" />
                                </div>
                            </div>
                        @else
                            <x-ui.file-upload label="Supporting Document (optional)" name="supporting_document"
                                              accept=".jpg,.jpeg,.png,.pdf"
                                              hint="Certificates, employment ID, or any document that supports your application · max 4MB" />
                        @endif
                    </div>
                </fieldset>

                {{-- Actions --}}
                <div class="mt-10 flex items-center justify-between border-t border-tech-border pt-7">
                    <a href="{{ route('applicant.enrollment.create', ['step' => 2]) }}" class="btn-ghost !px-5 !py-2.5 !text-sm">
                        <x-icon name="arrow-left" class="h-4 w-4" />
                        BACK
                    </a>
                    <button type="submit" class="btn-primary">
                        CONTINUE TO PAYMENT
                        <x-icon name="arrow-right" class="h-4.5 w-4.5" />
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.portal>
