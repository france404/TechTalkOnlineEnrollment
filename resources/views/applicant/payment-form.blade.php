<x-layouts.portal :pageTitle="'Submit Payment'">
    <div class="mx-auto max-w-3xl">
        {{-- Header --}}
        <section class="rounded-2xl border border-tech-border bg-abyss px-8 py-7">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="tech-label text-cyan-glow">Payment for</p>
                    <h2 class="mt-2 font-display text-2xl font-bold uppercase text-starlight">{{ $enrollment->program->title }}</h2>
                    <p class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-mist">
                        <span class="font-tech tracking-wider text-mint">{{ $enrollment->reference_number }}</span>
                        <span>Fee due: <span class="font-semibold text-starlight">PHP {{ number_format((float) $enrollment->fee_amount) }}</span></span>
                        <span>Remaining: <span class="font-semibold text-starlight">PHP {{ number_format($enrollment->remainingPayableAmount()) }}</span></span>
                    </p>
                </div>
                <a href="{{ route('applicant.payments.index') }}" class="btn-ghost shrink-0 !px-5 !py-2.5 !text-sm">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    BACK TO PAYMENTS
                </a>
            </div>
        </section>

        {{-- Instructions --}}
        <div class="mt-6 rounded-xl border border-mint/25 bg-mint/5 px-5 py-5">
            <p class="tech-label text-mint">How to Pay</p>
            <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-mist">{{ setting('payment_instructions') }}</p>
        </div>

        {{-- Channels (GCash only) --}}
        <div class="mt-6 grid gap-3 sm:grid-cols-2">
            @foreach (payment_methods() as $method)
                <div class="flex items-center gap-4 rounded-xl border border-mint/40 bg-mint/5 px-4 py-3.5">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-mint/30 bg-mint/10">
                        <x-icon name="credit-card" class="h-5 w-5 text-mint" />
                    </span>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-starlight">{{ $method['name'] }}</p>
                        <p class="mt-0.5 text-xs text-mist">{{ $method['details'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('applicant.payments.store', $enrollment) }}"
              enctype="multipart/form-data" class="mt-6 rounded-2xl border border-tech-border bg-abyss px-8 py-8">
            @csrf

            <fieldset>
                <legend class="tech-label text-mint">Payment Details</legend>
                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <x-ui.select label="Payment Method" name="payment_method" required
                                 :value="\App\Models\Payment::METHOD_GCASH"
                                 :options="collect(payment_methods())->mapWithKeys(fn ($method) => [$method['name'] => $method['name']])->all()" />
                    <x-ui.input label="Payer Name" name="payer_name" required
                                :value="auth()->user()->full_name"
                                placeholder="Name of the person who paid" />
                    <x-ui.input label="GCash Reference Number" name="payer_reference" required
                                placeholder="e.g. 1048100712000"
                                filter="digits"
                                :maxlength="\App\Models\Payment::GCASH_REFERENCE_LENGTH"
                                pattern="[0-9]{13}"
                                hint="Exactly 13 digits only. Each reference can only be used once." />
                    <x-ui.select label="Amount Paid (PHP)" name="amount" required
                                 :value="old('amount', array_key_first($amountOptions))"
                                 :options="$amountOptions"
                                 placeholder="Select amount"
                                 hint="Pay the remaining balance to complete your training fee. Remaining: PHP {{ number_format($enrollment->remainingPayableAmount()) }}" />
                    <div class="sm:col-span-2">
                        <x-ui.textarea label="Remarks (optional)" name="remarks"
                                       placeholder="Anything the admissions team should know about your payment" />
                    </div>
                </div>
            </fieldset>

            <fieldset class="mt-8">
                <legend class="tech-label text-mint">Proof of Payment</legend>
                <div class="mt-5">
                    <x-ui.file-upload name="payment_proof" required
                                      accept=".jpg,.jpeg,.png,.pdf"
                                      hint="Screenshot of the payment confirmation or scanned receipt · JPG, JPEG, PNG, or PDF · max 4MB" />
                </div>
            </fieldset>

            <p class="mt-6 flex items-start gap-3 rounded-xl border border-amber-500/25 bg-amber-500/5 px-4 py-3.5 text-xs leading-relaxed text-amber-400">
                <x-icon name="shield-alert" class="mt-0.5 h-4 w-4 shrink-0" />
                TechTalk will never ask for your payment through unofficial channels. Your payment is only official once verified by the admissions team and an acknowledgment receipt is issued.
            </p>

            <div class="form-actions">
                <p class="hidden text-xs text-mist sm:block">Payments are verified within 1-2 business days.</p>
                <x-ui.confirm
                    title="Submit this payment?"
                    message="The admissions team will review your proof of payment within 1-2 business days. Make sure the amount and receipt are correct."
                    confirm-label="SUBMIT PAYMENT"
                    cancel-label="GO BACK"
                    tone="primary"
                >
                    <x-slot:trigger>
                        <button type="button" class="btn-primary w-full sm:w-auto">
                            <x-icon name="send" class="h-4.5 w-4.5" />
                            SUBMIT PAYMENT
                        </button>
                    </x-slot:trigger>
                </x-ui.confirm>
            </div>
        </form>
    </div>
</x-layouts.portal>
