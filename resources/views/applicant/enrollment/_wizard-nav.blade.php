{{-- Wizard progress indicator + step header chrome --}}
<div class="border-b border-tech-border px-4 py-5 sm:px-8 sm:py-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between sm:gap-5">
        <div class="min-w-0">
            <p class="tech-label text-cyan-glow">Step {{ $step }} of {{ count($steps) }}</p>
            <h2 class="mt-1.5 truncate font-display text-xl font-bold uppercase text-starlight sm:text-2xl">{{ $steps[$step] }}</h2>
        </div>
        <form method="POST" action="{{ route('applicant.enrollment.cancel') }}" class="shrink-0">
            @csrf
            <x-ui.confirm
                title="Discard this application?"
                message="All information and uploaded files from this wizard will be permanently deleted. This cannot be undone."
                confirm-label="YES, DISCARD"
                cancel-label="KEEP EDITING"
            >
                <x-slot:trigger>
                    <button type="button"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-tech-border px-4 py-2 text-xs font-semibold text-mist transition-all hover:border-red-500/50 hover:text-red-400 sm:w-auto">
                        <x-icon name="x" class="h-3.5 w-3.5" />
                        <span class="sm:hidden">DISCARD</span>
                        <span class="hidden sm:inline">DISCARD APPLICATION</span>
                    </button>
                </x-slot:trigger>
            </x-ui.confirm>
        </form>
    </div>

    {{-- Progress bar — captions hidden on phones to avoid truncated noise --}}
    <ol class="mt-6 grid grid-cols-4 gap-1.5 sm:mt-7 sm:gap-2">
        @foreach ($steps as $stepNumber => $stepLabel)
            @php
                $isComplete = $stepNumber < $step;
                $isCurrent = $stepNumber === $step;
            @endphp
            <li class="group min-w-0">
                <a href="{{ $stepNumber < $step ? route('applicant.enrollment.create', ['step' => $stepNumber]) : '#' }}"
                   class="{{ $stepNumber < $step ? '' : 'pointer-events-none' }}"
                   @if ($stepNumber < $step) aria-label="Go to step {{ $stepNumber }}: {{ $stepLabel }}" @endif>
                    <div class="h-1.5 rounded-full transition-all duration-300
                        {{ $isCurrent ? 'bg-gradient-to-r from-mint to-lime-pop shadow-mint' : ($isComplete ? 'bg-mint/60' : 'bg-tech-border') }}"></div>
                    <p class="mt-2 hidden truncate text-[11px] font-semibold uppercase tracking-wide sm:mt-3 sm:block
                        {{ $isCurrent ? 'text-mint' : ($isComplete ? 'text-starlight/70' : 'text-mist/50') }}">
                        {{ str_pad((string) $stepNumber, 2, '0', STR_PAD_LEFT) }} · {{ $stepLabel }}
                    </p>
                    <p class="mt-1.5 text-center text-[10px] font-semibold sm:hidden
                        {{ $isCurrent ? 'text-mint' : ($isComplete ? 'text-starlight/70' : 'text-mist/50') }}">
                        {{ str_pad((string) $stepNumber, 2, '0', STR_PAD_LEFT) }}
                    </p>
                </a>
            </li>
        @endforeach
    </ol>
</div>
