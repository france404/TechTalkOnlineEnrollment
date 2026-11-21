<x-layouts.portal :pageTitle="'Enrollment — Payment Information'">
    @php
        $dueAmount = ($program && ($wizard['enrollment_type'] ?? '') === 'early_bird')
            ? $program->early_bird_fee
            : $program?->fee ?? 20000;
    @endphp

    <div class="mx-auto max-w-4xl">
        <div class="overflow-hidden rounded-2xl border border-tech-border bg-abyss">
            @include('applicant.enrollment._wizard-nav')

            <form method="POST" action="{{ route('applicant.enrollment.save', ['step' => 4]) }}"
                  enctype="multipart/form-data" class="px-6 py-8 sm:px-8">
                @csrf

                {{-- Payment instructions --}}
                <div class="rounded-xl border border-mint/25 bg-mint/5 px-5 py-5">
                    <p class="tech-label text-mint">Payment Instructions</p>
                    <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-mist">{{ setting('payment_instructions') }}</p>
                </div>

                {{-- Payment channels --}}
                <fieldset class="mt-8">
                    <legend class="tech-label text-mint">Choose Payment Channel</legend>
                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        @foreach (payment_methods() as $index => $method)
                            @php
                                $selectedMethod = old('payment_method', $wizard['payment_method'] ?? '');
                            @endphp
                            <label class="flex cursor-pointer items-start gap-4 rounded-xl border-2 px-5 py-4 transition-all duration-300
                                {{ $selectedMethod === $method['name'] ? 'border-mint bg-mint/5' : 'border-tech-border bg-void/50 hover:border-mint/40' }}">
                                <input type="radio" name="payment_method" value="{{ $method['name'] }}" required class="sr-only"
                                       @checked($selectedMethod === $method['name']) />
                                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full border-2
                                    {{ $selectedMethod === $method['name'] ? 'border-mint' : 'border-tech-border' }}">
                                    <span class="h-2 w-2 rounded-full {{ $selectedMethod === $method['name'] ? 'bg-mint' : 'bg-transparent' }}"></span>
                                </span>
                                <span class="min-w-0">
                                    <span class="block text-sm font-semibold text-starlight">{{ $method['name'] }}</span>
                                    <span class="mt-0.5 block text-xs leading-relaxed text-mist">{{ $method['details'] }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('payment_method')
                        <p class="mt-3 flex items-center gap-1.5 text-xs text-red-400">
                            <x-icon name="alert-circle" class="h-3.5 w-3.5" />
                            {{ $message }}
                        </p>
                    @enderror
                </fieldset>

                {{-- Payment details --}}
                <fieldset class="mt-10">
                    <legend class="tech-label text-mint">Payment Details</legend>
                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <x-ui.input label="Payer Name" name="payer_name" required
                                    :value="$wizard['payer_name'] ?? auth()->user()->full_name"
                                    placeholder="Name of the person who paid" />
                        <x-ui.input label="Reference / Transaction Number" name="payer_reference" required
                                    :value="$wizard['payer_reference'] ?? ''"
                                    placeholder="e.g. GCash ref no., bank slip no." hint="Found on your payment receipt or app history." />
                        <x-ui.input label="Amount Paid (PHP)" name="amount" type="number" required
                                    :value="old('amount', $wizard['amount'] ?? $dueAmount)"
                                    hint="Training fee due: PHP {{ number_format((float) $dueAmount) }}" />
                        <x-ui.textarea label="Remarks (optional)" name="remarks"
                                       :value="$wizard['remarks'] ?? ''"
                                       placeholder="Anything the admissions team should know about your payment" />
                    </div>
                </fieldset>

                {{-- Proof of payment --}}
                <fieldset class="mt-10">
                    <legend class="tech-label text-mint">Proof of Payment</legend>
                    <div class="mt-5">
                        @if (isset($wizard['payment_proof']['temp_path']))
                            <div class="mb-4 rounded-xl border border-mint/40 bg-mint/5 px-5 py-4">
                                <div class="flex items-center gap-4">
                                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-mint/40 bg-mint/10">
                                        <x-icon name="check-circle-2" class="h-5 w-5 text-mint" />
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-semibold text-starlight">Proof of payment — uploaded</p>
                                        <p class="mt-0.5 truncate text-xs text-mist">{{ $wizard['payment_proof']['original_filename'] }} · {{ number_format($wizard['payment_proof']['file_size'] / 1024) }} KB</p>
                                    </div>
                                    <span class="badge border border-mint/30 bg-mint/10 text-mint">SAVED</span>
                                </div>
                                <p class="mt-3 text-xs text-mist/70">Upload a new file below to replace it.</p>
                            </div>
                            <x-ui.file-upload name="payment_proof" hint="JPG, JPEG, PNG, or PDF · max 4MB" />
                        @else
                            <x-ui.file-upload label="Proof of Payment" name="payment_proof" required
                                              accept=".jpg,.jpeg,.png,.pdf"
                                              hint="Screenshot of the payment confirmation or scanned receipt · max 4MB" />
                        @endif
                    </div>
                </fieldset>

                {{-- Security note --}}
                <p class="mt-8 flex items-start gap-3 rounded-xl border border-amber-500/25 bg-amber-500/5 px-4 py-3.5 text-xs leading-relaxed text-amber-400">
                    <x-icon name="shield-alert" class="mt-0.5 h-4 w-4 shrink-0" />
                    TechTalk will never ask for your payment through unofficial channels. Your payment is only considered official once verified by the admissions team and an acknowledgment receipt is issued.
                </p>

                {{-- Actions --}}
                <div class="mt-10 flex items-center justify-between border-t border-tech-border pt-7">
                    <a href="{{ route('applicant.enrollment.create', ['step' => 3]) }}" class="btn-ghost !px-5 !py-2.5 !text-sm">
                        <x-icon name="arrow-left" class="h-4 w-4" />
                        BACK
                    </a>
                    <button type="submit" class="btn-primary">
                        CONTINUE TO REVIEW
                        <x-icon name="arrow-right" class="h-4.5 w-4.5" />
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.portal>
