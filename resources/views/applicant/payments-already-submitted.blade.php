<x-layouts.portal :pageTitle="'Payment Already Submitted'">
    <div class="mx-auto max-w-2xl">
        <section class="relative overflow-hidden rounded-2xl border border-cyan-glow/40 bg-abyss tech-grid px-8 py-12 text-center">
            <div class="circuit-bg pointer-events-none absolute inset-0"></div>

            <div class="relative">
                <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full border-2 border-cyan-glow/50 bg-cyan-glow/10">
                    <x-icon name="loader" class="h-7 w-7 text-cyan-glow" />
                </span>
                <h2 class="display-heading mt-6 text-3xl sm:text-4xl">
                    Payment Already <span class="text-cyan-glow">Submitted</span>
                </h2>
                <p class="mx-auto mt-4 max-w-md text-sm leading-relaxed text-mist">
                    @if ($enrollment->payment_status === \App\Models\Enrollment::PAYMENT_VERIFIED || $enrollment->remainingPayableAmount() <= 0)
                        Your training fee is already fully covered by verified or pending payments. No further payment is needed right now.
                    @else
                        A payment for this enrollment is currently pending verification by the admissions team. Please wait 1-2 business days for the result.
                    @endif
                </p>

                <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                    <a href="{{ route('applicant.enrollments.show', $enrollment) }}" class="btn-primary">
                        <x-icon name="file-text" class="h-4.5 w-4.5" />
                        VIEW ENROLLMENT
                    </a>
                    <a href="{{ route('applicant.payments.index') }}" class="btn-outline">
                        <x-icon name="credit-card" class="h-4.5 w-4.5" />
                        ALL PAYMENTS
                    </a>
                </div>
            </div>
        </section>
    </div>
</x-layouts.portal>
