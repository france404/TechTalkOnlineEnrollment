<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Enrollment Confirmation — {{ $enrollment->reference_number }}</title>
    @fonts
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen overflow-x-hidden bg-void p-4 print:bg-white print:p-0 sm:p-6">
    <div class="mx-auto min-w-0 max-w-3xl">
        {{-- Print toolbar (hidden on paper) --}}
        <div class="no-print mb-6 flex flex-wrap items-center justify-between gap-3">
            <p class="min-w-0 break-words text-xs uppercase tracking-widest text-mist">Enrollment confirmation document</p>
            <button onclick="window.print()" class="btn-primary !px-5 !py-2.5 !text-sm">
                <x-icon name="printer" class="h-4 w-4" />
                PRINT
            </button>
        </div>

        {{-- Sheet --}}
        <div class="print-sheet rounded-2xl px-4 py-8 shadow-panel print:rounded-none print:shadow-none sm:px-10 sm:py-12">
            {{-- Header --}}
            <div class="flex flex-col gap-4 border-b-2 border-[#05090D] pb-6 sm:flex-row sm:items-start sm:justify-between">
                <div class="flex min-w-0 items-center gap-4">
                    <x-logo class="h-14 w-14 shrink-0 rounded-xl border-2 border-[#05090D]" />
                    <div class="min-w-0">
                        <p class="break-words font-display text-xl font-bold tracking-tight text-[#05090D] sm:text-2xl">TechTalk Training Center</p>
                        <p class="mt-1 text-xs text-gray-500">Mobile Phone Repair Expert Training</p>
                    </div>
                </div>
                <div class="min-w-0 text-left sm:text-right">
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-500">Enrollment Confirmation</p>
                    <p class="font-tech mt-1 break-all text-base font-bold tracking-wide text-[#05090D] sm:text-lg sm:tracking-[0.15em]">{{ $enrollment->reference_number }}</p>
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
                <div class="mt-4 grid grid-cols-1 gap-x-10 gap-y-4 sm:grid-cols-2">
                    @foreach ([
                        'Full Name' => $enrollment->user->full_name,
                        'Email Address' => $enrollment->user->email,
                        'Contact Number' => $enrollment->user->contact_number ?? '—',
                        'Date of Birth' => $enrollment->user->profile?->date_of_birth?->format('F j, Y') ?? '—',
                    ] as $label => $value)
                        <div>
                            <p class="text-[11px] uppercase tracking-wide text-gray-500">{{ $label }}</p>
                            <p class="mt-0.5 break-email text-sm font-semibold text-[#05090D]">{{ $value }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Enrollment info --}}
            <div class="mt-8">
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-500">Enrollment Details</p>
                <div class="mt-4 grid grid-cols-1 gap-x-10 gap-y-4 sm:grid-cols-2">
                    @foreach ([
                        'Training Program' => $enrollment->program->title,
                        'Batch' => $enrollment->batch?->name ?? 'To be assigned',
                        'Schedule' => $enrollment->batch?->schedule ?? 'To be announced',
                        'Venue' => $enrollment->batch?->venue ?? 'To be announced',
                        'Enrollment Type' => ucfirst(str_replace('_', ' ', $enrollment->enrollment_type)),
                        'Fee Amount' => 'PHP '.number_format((float) $enrollment->fee_amount),
                        'Submitted' => $enrollment->submitted_at?->format('F j, Y g:i A') ?? '—',
                    ] as $label => $value)
                        <div>
                            <p class="text-[11px] uppercase tracking-wide text-gray-500">{{ $label }}</p>
                            <p class="mt-0.5 break-email text-sm font-semibold text-[#05090D]">{{ $value }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Signatures --}}
            <div class="mt-12 grid grid-cols-1 gap-8 sm:grid-cols-2 sm:gap-16">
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
                    This document is system-generated. For verification, contact <span class="break-email">{{ setting('contact_email') }}</span> or {{ setting('contact_phone') }} with your reference number.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
