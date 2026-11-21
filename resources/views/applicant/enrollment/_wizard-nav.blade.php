{{-- Wizard progress indicator + step header chrome --}}
<div class="border-b border-tech-border px-6 py-6 sm:px-8">
    <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="tech-label text-cyan-glow">Step {{ $step }} of 5</p>
            <h2 class="mt-1.5 font-display text-2xl font-bold uppercase text-starlight">{{ $steps[$step] }}</h2>
        </div>
        <form method="POST" action="{{ route('applicant.enrollment.cancel') }}">
            @csrf
            <x-ui.confirm
                title="Discard this application?"
                message="All information and uploaded documents from this wizard will be permanently deleted. This cannot be undone."
                confirm-label="YES, DISCARD"
                cancel-label="KEEP EDITING"
            >
                <x-slot:trigger>
                    <button type="button"
                            class="inline-flex items-center gap-2 rounded-lg border border-tech-border px-4 py-2 text-xs font-semibold text-mist transition-all hover:border-red-500/50 hover:text-red-400">
                        <x-icon name="x" class="h-3.5 w-3.5" />
                        DISCARD APPLICATION
                    </button>
                </x-slot:trigger>
            </x-ui.confirm>
        </form>
    </div>

    {{-- Progress bar --}}
    <ol class="mt-7 grid grid-cols-5 gap-2">
        @foreach ($steps as $stepNumber => $stepLabel)
            @php
                $isComplete = $stepNumber < $step;
                $isCurrent = $stepNumber === $step;
            @endphp
            <li class="group">
                <a href="{{ $stepNumber < $step ? route('applicant.enrollment.create', ['step' => $stepNumber]) : '#' }}"
                   class="{{ $stepNumber < $step ? '' : 'pointer-events-none' }}">
                    <div class="h-1.5 rounded-full transition-all duration-300
                        {{ $isCurrent ? 'bg-gradient-to-r from-mint to-lime-pop shadow-mint' : ($isComplete ? 'bg-mint/60' : 'bg-tech-border') }}"></div>
                    <p class="mt-3 truncate text-[11px] font-semibold uppercase tracking-wide
                        {{ $isCurrent ? 'text-mint' : ($isComplete ? 'text-starlight/70' : 'text-mist/50') }}">
                        {{ str_pad((string) $stepNumber, 2, '0', STR_PAD_LEFT) }} · {{ $stepLabel }}
                    </p>
                </a>
            </li>
        @endforeach
    </ol>
</div>
