<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Enrollment Confirmation — {{ $enrollment->reference_number }}</title>
    @fonts
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-void p-6 print:bg-white print:p-0">
    <div class="mx-auto max-w-3xl">
        {{-- Print toolbar (hidden on paper) --}}
        <div class="no-print mb-6 flex items-center justify-between">
            <p class="text-xs uppercase tracking-widest text-mist">Enrollment confirmation document</p>
            <button onclick="window.print()" class="btn-primary !px-5 !py-2.5 !text-sm">
                <x-icon name="printer" class="h-4 w-4" />
                PRINT
            </button>
        </div>

        {{-- Sheet --}}
        <div class="print-sheet rounded-2xl px-10 py-12 shadow-panel print:rounded-none print:shadow-none">
            {{-- Header --}}
            <div class="flex items-start justify-between border-b-2 border-[#05090D] pb-6">
                <div class="flex items-center gap-4">
                    <x-logo class="h-14 w-14 rounded-xl border-2 border-[#05090D]" />
                    <div>
                        <p class="font-display text-2xl font-bold tracking-tight text-[#05090D]">TechTalk Training Center</p>
                        <p class="mt-1 text-xs text-gray-500">Mobile Phone Repair Expert Training</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-500">Enrollment Confirmation</p>
                    <p class="font-tech mt-1 text-lg font-bold tracking-[0.15em] text-[#05090D]">{{ $enrollment->reference_number }}</p>
                </div>
            </div>

            {{-- Status banner --}}
            <div class="mt-6 rounded-lg border border-[#05090D] bg-[#F4F7FF] px-5 py-4">
                <p class="text-xs leading-relaxed text-gray-700">
                    This certifies that the application below was submitted through the TechTalk Online Enrollment System.
                    @if ($enrollment->isConfirmed())
                        The enrollment has been <span class="font-bold text-[#05090D]">APPROVED and CONFIRMED</span>.
                    @else
                        Current status: <span class="font-bold text-[#05090D]">{{ strtoupper($enrollment->statusLabel()) }}</span> — verification in progress.
                    @endif
                </p>
            </div>

            {{-- Applicant info --}}
            <div class="mt-8">
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-500">Applicant Information</p>
                <div class="mt-4 grid grid-cols-2 gap-x-10 gap-y-4">
                    @foreach ([
                        'Full Name' => $enrollment->user->full_name,
                        'Email Address' => $enrollment->user->email,
                        'Contact Number' => $enrollment->user->contact_number ?? '—',
                        'Date of Birth' => $enrollment->user->profile?->date_of_birth?->format('F j, Y') ?? '—',
                    ] as $label => $value)
                        <div>
                            <p class="text-[11px] uppercase tracking-wide text-gray-500">{{ $label }}</p>
                            <p class="mt-0.5 text-sm font-semibold text-[#05090D]">{{ $value }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Enrollment info --}}
            <div class="mt-8">
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-500">Enrollment Details</p>
                <div class="mt-4 grid grid-cols-2 gap-x-10 gap-y-4">
                    @foreach ([
                        'Training Program' => $enrollment->program->title,
                        'Batch' => $enrollment->batch?->name ?? 'To be assigned',
                        'Schedule' => $enrollment->batch?->schedule ?? 'To be announced',
                        'Venue' => $enrollment->batch?->venue ?? 'To be announced',
                        'Enrollment Type' => ucfirst(str_replace('_', ' ', $enrollment->enrollment_type)),
                        'Fee Amount' => 'PHP '.number_format((float) $enrollment->fee_amount),
                        'Submitted' => $enrollment->submitted_at?->format('F j, Y g:i A') ?? '—',
                        'Payment Status' => $enrollment->paymentStatusLabel(),
                    ] as $label => $value)
                        <div>
                            <p class="text-[11px] uppercase tracking-wide text-gray-500">{{ $label }}</p>
                            <p class="mt-0.5 text-sm font-semibold text-[#05090D]">{{ $value }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Payments --}}
            @if ($enrollment->payments->isNotEmpty())
                <div class="mt-8">
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-500">Payments on Record</p>
                    <table class="mt-3 w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-gray-300 text-[11px] uppercase tracking-wide text-gray-500">
                                <th class="py-2">Reference No.</th>
                                <th class="py-2">Method</th>
                                <th class="py-2">Amount</th>
                                <th class="py-2">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($enrollment->payments as $payment)
                                <tr class="border-b border-gray-200">
                                    <td class="py-2.5 font-semibold text-[#05090D]">{{ $payment->reference_number }}</td>
                                    <td class="py-2.5 text-gray-700">{{ $payment->payment_method }}</td>
                                    <td class="py-2.5 text-gray-700">PHP {{ number_format((float) $payment->amount) }}</td>
                                    <td class="py-2.5 font-semibold text-[#05090D]">{{ $payment->statusLabel() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- Signatures --}}
            <div class="mt-12 grid grid-cols-2 gap-16">
                <div>
                    <div class="h-14 border-b border-gray-400"></div>
                    <p class="mt-2 text-xs text-gray-500">Applicant Signature</p>
                </div>
                <div>
                    <div class="h-14 border-b border-gray-400"></div>
                    <p class="mt-2 text-xs text-gray-500">Authorized TechTalk Representative</p>
                </div>
            </div>

            {{-- Footer --}}
            <div class="mt-10 border-t border-gray-300 pt-5 text-[11px] leading-relaxed text-gray-500">
                <p>
                    Generated {{ now()->format('F j, Y g:i A') }} · TechTalk Online Enrollment System.<br>
                    This document is system-generated. For verification, contact {{ setting('contact_email') }} or {{ setting('contact_phone') }} with your reference number.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
