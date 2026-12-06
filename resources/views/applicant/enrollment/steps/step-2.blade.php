@php
    $selectedProgramId = (string) old('training_program_id', $wizard['training_program_id'] ?? '');
    $selectedEnrollmentType = old('enrollment_type', $wizard['enrollment_type'] ?? '');
    $selectedBatchId = (string) old('training_batch_id', $wizard['training_batch_id'] ?? '');
    $earlyBirdPrograms = $programs->mapWithKeys(function ($programItem) {
        return [
            (string) $programItem->id => [
                'available' => $programItem->earlyBirdAvailable(),
                'slots' => $programItem->remainingEarlyBirdSlots(),
                'deadline' => $programItem->early_bird_deadline?->format('M j, Y'),
                'earlyBirdFee' => number_format((float) $programItem->early_bird_fee),
                'regularFee' => number_format((float) $programItem->fee),
            ],
        ];
    })->all();
@endphp

<x-layouts.portal :pageTitle="'Enrollment — Training Information'">
    <div class="mx-auto max-w-4xl">
        <div class="overflow-hidden rounded-2xl border border-tech-border bg-abyss">
            @include('applicant.enrollment._wizard-nav')

            <form
                method="POST"
                action="{{ route('applicant.enrollment.save', ['step' => 2]) }}"
                class="px-4 py-6 sm:px-8 sm:py-8"
                x-data="{
                    programId: '{{ $selectedProgramId }}',
                    batchId: '{{ $selectedBatchId }}',
                    type: '{{ $selectedEnrollmentType }}',
                    programs: {{ Js::from($earlyBirdPrograms) }},
                    get selected() {
                        return this.programs[this.programId] ?? null;
                    },
                    get earlyBirdAvailable() {
                        return Boolean(this.selected?.available);
                    },
                    init() {
                        if (this.type === 'early_bird' && this.programId && ! this.earlyBirdAvailable) {
                            this.type = 'regular';
                        }
                    },
                    selectProgram(id) {
                        this.programId = String(id);
                        if (this.type === 'early_bird' && ! this.earlyBirdAvailable) {
                            this.type = 'regular';
                        }
                    },
                    selectBatch(id) {
                        const nextId = String(id);
                        this.batchId = this.batchId === nextId ? '' : nextId;
                    }
                }"
            >
                @csrf

                {{-- Program selection --}}
                <fieldset>
                    <legend class="tech-label text-mint">Select Training Program</legend>
                    <div class="mt-5 grid gap-5 lg:grid-cols-2">
                        @foreach ($programs as $programItem)
                            @php
                                $isSelectedProgram = (int) $selectedProgramId === $programItem->id;
                                $earlyBirdAvailable = $programItem->earlyBirdAvailable();
                                $earlyBirdSlots = $programItem->remainingEarlyBirdSlots();
                            @endphp
                            <label
                                class="group relative block cursor-pointer rounded-2xl border-2 p-6 transition-all duration-300"
                                :class="programId === '{{ $programItem->id }}' ? 'border-mint bg-mint/5 shadow-mint' : 'border-tech-border bg-void/50 hover:border-mint/40'"
                            >
                                <input
                                    type="radio"
                                    name="training_program_id"
                                    value="{{ $programItem->id }}"
                                    required
                                    class="peer sr-only"
                                    @checked($isSelectedProgram)
                                    @change="selectProgram('{{ $programItem->id }}')"
                                />

                                <span class="flex items-start justify-between gap-4">
                                    <span class="min-w-0">
                                        <span class="flex items-center gap-2">
                                            <span
                                                class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full border-2 transition-colors group-hover:border-mint/60"
                                                :class="programId === '{{ $programItem->id }}' ? 'border-mint' : 'border-tech-border'"
                                            >
                                                <span
                                                    class="h-2 w-2 rounded-full"
                                                    :class="programId === '{{ $programItem->id }}' ? 'bg-mint' : 'bg-transparent'"
                                                ></span>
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
                                        <span class="mt-1 block text-[11px] {{ $earlyBirdAvailable ? 'text-lime-pop' : 'text-amber-400' }}">
                                            @if ($earlyBirdAvailable)
                                                {{ $earlyBirdSlots }} early bird {{ $earlyBirdSlots === 1 ? 'slot' : 'slots' }} left
                                                @if ($programItem->early_bird_deadline)
                                                    · until {{ $programItem->early_bird_deadline->format('M j, Y') }}
                                                @endif
                                            @elseif ($programItem->early_bird_deadline && now()->startOfDay()->gt($programItem->early_bird_deadline))
                                                Ended {{ $programItem->early_bird_deadline->format('M j, Y') }}
                                            @else
                                                Early bird slots full
                                            @endif
                                        </span>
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
                        <input type="hidden" name="training_batch_id" :value="batchId" />
                        @forelse ($batches as $batchItem)
                            <button
                                type="button"
                                class="flex w-full cursor-pointer items-start gap-4 rounded-xl border-2 px-5 py-4 text-left transition-all duration-300"
                                :class="batchId === '{{ $batchItem->id }}' ? 'border-mint bg-mint/5' : 'border-tech-border bg-void/50 hover:border-mint/40'"
                                @click="selectBatch('{{ $batchItem->id }}')"
                            >
                                <span
                                    class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full border-2 transition-colors"
                                    :class="batchId === '{{ $batchItem->id }}' ? 'border-mint' : 'border-tech-border'"
                                >
                                    <span
                                        class="h-2 w-2 rounded-full"
                                        :class="batchId === '{{ $batchItem->id }}' ? 'bg-mint' : 'bg-transparent'"
                                    ></span>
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
                            </button>
                        @empty
                            <p class="rounded-xl border border-tech-border bg-void/50 px-5 py-4 text-sm text-mist">
                                No batches accepting enrollments right now — you will be assigned one by the admissions team.
                            </p>
                        @endforelse
                    </div>
                    @error('training_batch_id')
                        <p class="mt-3 flex items-center gap-1.5 text-xs text-red-400">
                            <x-icon name="alert-circle" class="h-3.5 w-3.5" />
                            {{ $message }}
                        </p>
                    @enderror
                </fieldset>

                {{-- Enrollment type --}}
                <fieldset class="mt-10">
                    <legend class="tech-label text-mint">Enrollment Type</legend>
                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        <label
                            class="flex items-start gap-4 rounded-xl border-2 px-5 py-4 transition-all duration-300"
                            :class="{
                                'cursor-pointer': earlyBirdAvailable,
                                'cursor-not-allowed opacity-55': programId && ! earlyBirdAvailable,
                                'border-mint bg-mint/5': type === 'early_bird' && earlyBirdAvailable,
                                'border-tech-border bg-void/50 hover:border-mint/40': type !== 'early_bird' && earlyBirdAvailable,
                                'border-tech-border bg-void/30': ! earlyBirdAvailable
                            }"
                        >
                            <input
                                type="radio"
                                name="enrollment_type"
                                value="early_bird"
                                class="sr-only"
                                x-model="type"
                                :disabled="! earlyBirdAvailable"
                                :required="earlyBirdAvailable || type === 'regular'"
                            />
                            <span
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border"
                                :class="type === 'early_bird' && earlyBirdAvailable ? 'border-mint/50 bg-mint/10 text-mint' : 'border-tech-border bg-void text-mist'"
                            >
                                <x-icon name="zap" class="h-5 w-5" />
                            </span>
                            <span>
                                <span class="flex items-center gap-2 text-sm font-semibold text-starlight">
                                    Early Bird
                                    <span class="font-tech text-xs text-lime-pop" x-text="selected ? ('PHP ' + selected.earlyBirdFee) : 'PHP {{ number_format((float) ($program?->early_bird_fee ?? 15000)) }}'"></span>
                                </span>
                                <span class="mt-0.5 block text-xs leading-relaxed text-mist">Discounted rate for early registrants.</span>
                            </span>
                        </label>

                        <label
                            class="flex cursor-pointer items-start gap-4 rounded-xl border-2 px-5 py-4 transition-all duration-300"
                            :class="type === 'regular' ? 'border-mint bg-mint/5' : 'border-tech-border bg-void/50 hover:border-mint/40'"
                        >
                            <input type="radio" name="enrollment_type" value="regular" required class="sr-only" x-model="type" />
                            <span
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border"
                                :class="type === 'regular' ? 'border-mint/50 bg-mint/10 text-mint' : 'border-tech-border bg-void text-mist'"
                            >
                                <x-icon name="wallet" class="h-5 w-5" />
                            </span>
                            <span>
                                <span class="flex items-center gap-2 text-sm font-semibold text-starlight">
                                    Regular
                                    <span class="font-tech text-xs text-lime-pop" x-text="selected ? ('PHP ' + selected.regularFee) : 'PHP {{ number_format((float) ($program?->fee ?? 20000)) }}'"></span>
                                </span>
                                <span class="mt-0.5 block text-xs leading-relaxed text-mist">Standard training fee.</span>
                            </span>
                        </label>
                    </div>

                    <div class="mt-3 space-y-2 text-xs leading-relaxed">
                        <p x-show="! programId" x-cloak class="flex items-start gap-2 text-mist">
                            <x-icon name="info" class="mt-0.5 h-3.5 w-3.5 shrink-0" />
                            Select a training program first to check Early Bird eligibility based on the deadline and remaining slots.
                        </p>

                        <p x-show="programId && earlyBirdAvailable" x-cloak class="flex items-start gap-2 text-lime-pop">
                            <x-icon name="badge-percent" class="mt-0.5 h-3.5 w-3.5 shrink-0" />
                            <span>
                                You are eligible for Early Bird
                                <span x-show="selected?.deadline"> until <span class="font-semibold" x-text="selected?.deadline"></span></span>.
                                <span class="font-semibold" x-text="selected?.slots"></span>
                                early bird <span x-text="selected?.slots === 1 ? 'slot' : 'slots'"></span> remaining.
                                Your Early Bird rate is confirmed once the admissions team approves your application.
                            </span>
                        </p>

                        <p x-show="programId && ! earlyBirdAvailable && selected?.deadline && selected?.slots > 0" x-cloak class="flex items-start gap-2 text-amber-400">
                            <x-icon name="clock" class="mt-0.5 h-3.5 w-3.5 shrink-0" />
                            <span>
                                Early Bird ended on <span class="font-semibold" x-text="selected?.deadline"></span>.
                                Please enroll as Regular.
                            </span>
                        </p>

                        <p x-show="programId && ! earlyBirdAvailable && (! selected?.deadline || selected?.slots <= 0)" x-cloak class="flex items-start gap-2 text-amber-400">
                            <x-icon name="users" class="mt-0.5 h-3.5 w-3.5 shrink-0" />
                            <span>
                                <template x-if="selected?.deadline && selected?.slots <= 0">
                                    <span>
                                        No Early Bird slots left
                                        <span x-show="selected?.deadline"> (deadline was <span class="font-semibold" x-text="selected?.deadline"></span>)</span>.
                                        Please enroll as Regular.
                                    </span>
                                </template>
                                <template x-if="! selected?.deadline">
                                    <span>No Early Bird slots remain for this program. Please enroll as Regular.</span>
                                </template>
                            </span>
                        </p>
                    </div>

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
                        <x-ui.select label="Training Location" name="training_location_id" required
                                     placeholder="Select training location"
                                     :value="$wizard['training_location_id'] ?? ''"
                                     :options="$trainingLocations"
                                     hint="Locations are set by the TechTalk admissions team." />
                    </div>
                </fieldset>

                {{-- Actions --}}
                <div class="form-actions">
                    <a href="{{ route('applicant.enrollment.create', ['step' => 1]) }}" class="btn-ghost !px-5 !py-2.5 !text-sm">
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
