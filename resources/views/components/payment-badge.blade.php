@props(['status'])

@php
    [$classes, $icon, $label, $shortLabel] = match ($status) {
        'unpaid' => ['bg-mist/10 text-mist border-mist/30', 'wallet', 'Unpaid', 'Unpaid'],
        'pending_verification' => ['bg-amber-500/10 text-amber-400 border-amber-500/30', 'loader', 'Pending Verification', 'Pending'],
        'verified' => ['bg-mint/10 text-mint border-mint/30', 'badge-check', 'Verified', 'Verified'],
        'partially_paid' => ['bg-cyan-glow/10 text-cyan-glow border-cyan-glow/30', 'pie-chart', 'Partially Paid', 'Partial'],
        'rejected' => ['bg-red-500/10 text-red-400 border-red-500/30', 'x-circle', 'Rejected', 'Rejected'],
        default => ['bg-mist/10 text-mist border-mist/30', 'wallet', ucfirst((string) $status), ucfirst((string) $status)],
    };
@endphp

<span {{ $attributes->merge(['class' => "badge border {$classes}"]) }}>
    <x-icon :name="$icon" class="h-3.5 w-3.5 shrink-0" />
    <span class="sm:hidden">{{ $shortLabel }}</span>
    <span class="hidden sm:inline">{{ $label }}</span>
</span>
