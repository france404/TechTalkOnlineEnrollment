@props(['status'])

@php
    [$classes, $icon, $label, $shortLabel] = match ($status) {
        'pending' => ['bg-amber-500/10 text-amber-400 border-amber-500/30', 'clock', 'Pending', 'Pending'],
        'under_review' => ['bg-cyan-glow/10 text-cyan-glow border-cyan-glow/30', 'search', 'Under Review', 'Review'],
        'approved' => ['bg-mint/10 text-mint border-mint/30', 'check-circle-2', 'Approved', 'Approved'],
        'rejected' => ['bg-red-500/10 text-red-400 border-red-500/30', 'x-circle', 'Rejected', 'Rejected'],
        'waitlisted' => ['bg-orange-500/10 text-orange-400 border-orange-500/30', 'hourglass', 'Waitlisted', 'Waitlist'],
        'cancelled' => ['bg-mist/10 text-mist border-mist/30', 'ban', 'Cancelled', 'Cancelled'],
        default => ['bg-mist/10 text-mist border-mist/30', 'circle', ucfirst($status), ucfirst($status)],
    };
@endphp

<span {{ $attributes->merge(['class' => "badge border {$classes}"]) }}>
    <x-icon :name="$icon" class="h-3.5 w-3.5 shrink-0" />
    <span class="sm:hidden">{{ $shortLabel }}</span>
    <span class="hidden sm:inline">{{ $label }}</span>
</span>
