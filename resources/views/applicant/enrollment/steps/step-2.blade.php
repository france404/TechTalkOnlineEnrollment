<x-layouts.portal :pageTitle="'Enrollment — Training Information'">
    <div class="mx-auto max-w-4xl">
        <div class="overflow-hidden rounded-2xl border border-tech-border bg-abyss">
            @include('applicant.enrollment._wizard-nav')

            <form method="POST" action="{{ route('applicant.enrollment.save', ['step' => 2]) }}" class="px-6 py-8 sm:px-8">
                @csrf

                {{-- Program selection --}}
                <fieldset>
                    <legend class="tech-label text-mint">Select Training Program</legend>
                    <div class="mt-5 grid gap-5 lg:grid-cols-2">
                        @foreach ($programs as $programItem)
                            @php
                                $isSelectedProgram = (int) old('training_program_id', $wizard['training_program_id'] ?? 0) === $programItem->id;
                                $earlyBirdAvailable = $programItem->earlyBirdAvailable();
                            @endphp
                            <label class="group relative block cursor-pointer rounded-2xl border-2 p-6 transition-all duration-300
                                {{ $isSelectedProgram ? 'border-mint bg-mint/5 shadow-mint' : 'border-tech-border bg-void/50 hover:border-mint/40' }}">
                                <input type="radio" name="training_program_id" value="{{ $programItem->id }}" required
                                       class="peer sr-only" @checked($isSelectedProgram) />

                                <span class="flex items-start justify-between gap-4">
                                    <span class="min-w-0">
                                        <span class="flex items-center gap-2">
                                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full border-2
                                                {{ $isSelectedProgram ? 'border-mint' : 'border-tech-border' }} transition-colors group-hover:border-mint/60">
                                                <span class="h-2 w-2 rounded-full {{ $isSelectedProgram ? 'bg-mint' : 'bg-transparent' }}"></span>
                                            </span>
                                            <span class="font-display text-lg font-bold uppercase leading-tight text-starlight">{{ $programItem->title }}</span>
                                        </span>
                                        <span class="mt-2 block text-sm leading-relaxed text-mist">{{ $programItem->subtitle }}</span>
                                        <span class="mt-3 flex flex-wrap items-center gap-2">
                                            <span class="badge border border-cyan-glow/30 bg-cyan-glow/10 text-cyan-glow">
                                                <x-icon name="clock" class="h-3 w-3" />
                                                {{ $programItem->duration }}
                                            </span>
                                            <span class="badge border border-tech-border bg-void text-mist">
                                                <x-icon name="users" class="h-3 w-3" />
                                                {{ $programItem->remainingSlots() }} slots left
                                            </span>
                                        </span>
                                    </span>
                                </span>

                                <span class="mt-5 flex items-end justify-between border-t border-tech-border pt-4">
                                    <span>
                                        <span class="tech-label block text-mint">Early Bird</span>
                                        <span class="font-display text-2xl font-bold text-starlight">PHP {{ number_format((float) $programItem->early_bird_fee) }}</span>
                                    </span>
                                    <span class="text-right">
                                        <span class="tech-label block text-mist">Regular</span>
                                        <span class="font-display text-2xl font-bold text-mist">PHP {{ number_format((float) $programItem->fee) }}</span>
                                    </span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('training_program_id')
                        <p class="mt-3 flex items-center gap-1.5 text-xs text-red-400">
                            <x-icon name="alert-circle" class="h-3.5 w-3.5" />
                            {{ $message }}
                        </p>
                    @enderror
                </fieldset>

                {{-- Batch selection --}}
                <fieldset class="mt-10">
                    <legend class="tech-label text-mint">Preferred Batch <span class="text-mist/60">(optional)</span></legend>
                    <p class="mt-2 text-xs text-mist/70">
                        Pick the schedule that works for you. If you skip this, the admissions team will assign you to the earliest batch with available slots.
                    </p>
                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        @forelse ($batches as $batchItem)
                            @php
                                $isSelectedBatch = (int) old('training_batch_id', $wizard['training_batch_id'] ?? 0) === $batchItem->id;
                            @endphp
                            <label class="flex cursor-pointer items-start gap-4 rounded-xl border-2 px-5 py-4 transition-all duration-300
                                {{ $isSelectedBatch ? 'border-mint bg-mint/5' : 'border-tech-border bg-void/50 hover:border-mint/40' }}">
                                <input type="radio" name="training_batch_id" value="{{ $batchItem->id }}" class="sr-only" @checked($isSelectedBatch) />
                                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full border-2
                                    {{ $isSelectedBatch ? 'border-mint' : 'border-tech-border' }} transition-colors group-hover:border-mint/60">
                                    <span class="h-2 w-2 rounded-full {{ $isSelectedBatch ? 'bg-mint' : 'bg-transparent' }}"></span>
                                </span>
                                <span class="min-w-0">
                                    <span class="block text-sm font-semibold text-starlight">{{ $batchItem->name }}</span>
                                    <span class="mt-0.5 block text-xs text-mist">{{ $batchItem->schedule_range }} · {{ $batchItem->schedule }}</span>
                                    <span class="mt-1 block text-xs text-cyan-glow">{{ $batchItem->venue }}</span>
                                    <span class="mt-1.5 inline-flex items-center gap-1.5 text-[11px] {{ $batchItem->remainingSlots() > 0 ? 'text-mint' : 'text-red-400' }}">
                                        <x-icon name="users" class="h-3 w-3" />
                                        {{ $batchItem->remainingSlots() }} / {{ $batchItem->capacity }} slots
                                    </span>
                                </span>
                            </label>
                        @empty
                            <p class="rounded-xl border border-tech-border bg-void/50 px-5 py-4 text-sm text-mist">
                                No batches accepting enrollments right now — you will be assigned one by the admissions team.
                            </p>
                        @endforelse
                    </div>
                </fieldset>

                {{-- Enrollment type --}}
                <fieldset class="mt-10" x-data="{ type: '{{ old('enrollment_type', $wizard['enrollment_type'] ?? '') }}' }">
                    <legend class="tech-label text-mint">Enrollment Type</legend>
                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        @php
                            $selectedType = old('enrollment_type', $wizard['enrollment_type'] ?? '');
                        @endphp
                        @foreach ([
                            'early_bird' => ['zap', 'Early Bird', 'Discounted rate for early registrants.', number_format((float) ($program?->early_bird_fee ?? 15000))],
                            'regular' => ['wallet', 'Regular', 'Standard training fee.', number_format((float) ($program?->fee ?? 20000))],
                        ] as $typeValue => [$typeIcon, $typeTitle, $typeDescription, $typeFee])
                            <label class="flex cursor-pointer items-start gap-4 rounded-xl border-2 px-5 py-4 transition-all duration-300
                                {{ $selectedType === $typeValue ? 'border-mint bg-mint/5' : 'border-tech-border bg-void/50 hover:border-mint/40' }}">
                                <input type="radio" name="enrollment_type" value="{{ $typeValue }}" required class="sr-only"
                                       x-model="type" @checked($selectedType === $typeValue) />
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border {{ $selectedType === $typeValue ? 'border-mint/50 bg-mint/10' : 'border-tech-border bg-void' }}">
                                    <x-icon :name="$typeIcon" class="h-5 w-5 {{ $selectedType === $typeValue ? 'text-mint' : 'text-mist' }}" />
                                </span>
                                <span>
                                    <span class="flex items-center gap-2 text-sm font-semibold text-starlight">
                                        {{ $typeTitle }}
                                        <span class="font-tech text-xs text-lime-pop">PHP {{ $typeFee }}</span>
                                    </span>
                                    <span class="mt-0.5 block text-xs leading-relaxed text-mist">{{ $typeDescription }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    <p x-show="type === 'early_bird'" x-cloak class="mt-3 flex items-start gap-2 text-xs leading-relaxed text-lime-pop">
                        <x-icon name="badge-percent" class="mt-0.5 h-3.5 w-3.5 shrink-0" />
                        Early bird slots are limited. Your early bird eligibility is confirmed once the admissions team approves your application.
                    </p>
                    @error('enrollment_type')
                        <p class="mt-3 flex items-center gap-1.5 text-xs text-red-400">
                            <x-icon name="alert-circle" class="h-3.5 w-3.5" />
                            {{ $message }}
                        </p>
                    @enderror
                </fieldset>

                {{-- Background --}}
                <fieldset class="mt-10">
                    <legend class="tech-label text-mint">Background</legend>
                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <x-ui.select label="Technician Knowledge" name="technician_knowledge" required
                                     placeholder="Select your knowledge level"
                                     :value="$wizard['technician_knowledge'] ?? auth()->user()->profile?->technician_knowledge"
                                     :options="\App\Models\ApplicantProfile::TECHNICIAN_KNOWLEDGE_LEVELS" />
                        <x-ui.select label="Previous Repair Experience" name="previous_repair_experience" required
                                     placeholder="Select your experience level"
                                     :value="$wizard['previous_repair_experience'] ?? auth()->user()->profile?->previous_repair_experience"
                                     :options="['none' => 'None — complete beginner', 'basic' => 'Basic — screen batteries, simple swaps', 'intermediate' => 'Intermediate — components & diagnostics', 'advanced' => 'Advanced — board-level repair experience']" />
                        <x-ui.input label="Occupation" name="occupation"
                                    :value="$wizard['occupation'] ?? auth()->user()->profile?->occupation"
                                    placeholder="e.g. Student, Technician, Entrepreneur" />
                    </div>
                </fieldset>

                {{-- Actions --}}
                <div class="mt-10 flex items-center justify-between border-t border-tech-border pt-7">
                    <a href="{{ route('applicant.enrollment.create', ['step' => 1]) }}" class="btn-ghost !px-5 !py-2.5 !text-sm">
                        <x-icon name="arrow-left" class="h-4 w-4" />
                        BACK
                    </a>
                    <button type="submit" class="btn-primary">
                        CONTINUE TO DOCUMENTS
                        <x-icon name="arrow-right" class="h-4.5 w-4.5" />
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.portal>
