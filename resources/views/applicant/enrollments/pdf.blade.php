<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Enrollment Confirmation — {{ $enrollment->reference_number }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #05090D;
            font-size: 12px;
            line-height: 1.45;
            margin: 0;
            padding: 28px;
        }
        h1 {
            font-size: 20px;
            margin: 0;
        }
        .muted {
            color: #6b7280;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.12em;
        }
        .header {
            border-bottom: 2px solid #05090D;
            padding-bottom: 16px;
            margin-bottom: 18px;
        }
        .header-table,
        .grid-table,
        .payments {
            width: 100%;
            border-collapse: collapse;
        }
        .banner {
            border: 1px solid #05090D;
            background: #F4F7FF;
            padding: 12px 14px;
            margin-bottom: 22px;
        }
        .section {
            margin-top: 22px;
        }
        .grid-table td {
            width: 50%;
            vertical-align: top;
            padding: 0 18px 12px 0;
        }
        .label {
            color: #6b7280;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin: 0 0 2px;
        }
        .value {
            font-size: 12px;
            font-weight: bold;
            margin: 0;
        }
        .payments th,
        .payments td {
            text-align: left;
            padding: 8px 6px;
            border-bottom: 1px solid #d1d5db;
        }
        .payments th {
            color: #6b7280;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }
        .signatures {
            margin-top: 40px;
            width: 100%;
        }
        .signatures td {
            width: 50%;
            padding-right: 30px;
            vertical-align: top;
        }
        .sig-line {
            border-bottom: 1px solid #9ca3af;
            height: 40px;
        }
        .footer {
            margin-top: 28px;
            border-top: 1px solid #d1d5db;
            padding-top: 12px;
            color: #6b7280;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <table class="header-table">
            <tr>
                <td>
                    <h1>TechTalk Training Center</h1>
                    <p style="margin: 4px 0 0; color: #6b7280;">Mobile Phone Repair Expert Training</p>
                </td>
                <td style="text-align: right;">
                    <p class="muted">Enrollment Confirmation</p>
                    <p style="margin: 4px 0 0; font-size: 16px; font-weight: bold; letter-spacing: 0.08em;">
                        {{ $enrollment->reference_number }}
                    </p>
                </td>
            </tr>
        </table>
    </div>

    <div class="banner">
        This certifies that the application below was submitted through the TechTalk Online Enrollment System.
        @if ($enrollment->isConfirmed())
            The enrollment has been <strong>APPROVED and CONFIRMED</strong>.
        @else
            Current status: <strong>{{ strtoupper($enrollment->statusLabel()) }}</strong> — verification in progress.
        @endif
    </div>

    <div class="section">
        <p class="muted">Applicant Information</p>
        <table class="grid-table" style="margin-top: 10px;">
            <tr>
                <td>
                    <p class="label">Full Name</p>
                    <p class="value">{{ $enrollment->user->full_name }}</p>
                </td>
                <td>
                    <p class="label">Email Address</p>
                    <p class="value">{{ $enrollment->user->email }}</p>
                </td>
            </tr>
            <tr>
                <td>
                    <p class="label">Contact Number</p>
                    <p class="value">{{ $enrollment->user->contact_number ?? '—' }}</p>
                </td>
                <td>
                    <p class="label">Date of Birth</p>
                    <p class="value">{{ $enrollment->user->profile?->date_of_birth?->format('F j, Y') ?? '—' }}</p>
                </td>
            </tr>
        </table>
    </div>

    <div class="section">
        <p class="muted">Enrollment Details</p>
        <table class="grid-table" style="margin-top: 10px;">
            <tr>
                <td>
                    <p class="label">Training Program</p>
                    <p class="value">{{ $enrollment->program->title }}</p>
                </td>
                <td>
                    <p class="label">Batch</p>
                    <p class="value">{{ $enrollment->batch?->name ?? 'To be assigned' }}</p>
                </td>
            </tr>
            <tr>
                <td>
                    <p class="label">Schedule</p>
                    <p class="value">{{ $enrollment->batch?->schedule ?? 'To be announced' }}</p>
                </td>
                <td>
                    <p class="label">Venue</p>
                    <p class="value">{{ $enrollment->batch?->venue ?? 'To be announced' }}</p>
                </td>
            </tr>
            <tr>
                <td>
                    <p class="label">Enrollment Type</p>
                    <p class="value">{{ ucfirst(str_replace('_', ' ', $enrollment->enrollment_type)) }}</p>
                </td>
                <td>
                    <p class="label">Fee Amount</p>
                    <p class="value">PHP {{ number_format((float) $enrollment->fee_amount) }}</p>
                </td>
            </tr>
            <tr>
                <td>
                    <p class="label">Submitted</p>
                    <p class="value">{{ $enrollment->submitted_at?->format('F j, Y g:i A') ?? '—' }}</p>
                </td>
                <td>
                    <p class="label">Payment Status</p>
                    <p class="value">{{ $enrollment->paymentStatusLabel() }}</p>
                </td>
            </tr>
            @if ($enrollment->location)
                <tr>
                    <td>
                        <p class="label">Training Location</p>
                        <p class="value">{{ $enrollment->location->name }}</p>
                    </td>
                    <td></td>
                </tr>
            @endif
        </table>
    </div>

    @if ($enrollment->payments->isNotEmpty())
        <div class="section">
            <p class="muted">Payments on Record</p>
            <table class="payments" style="margin-top: 8px;">
                <thead>
                    <tr>
                        <th>Reference No.</th>
                        <th>Method</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($enrollment->payments as $payment)
                        <tr>
                            <td><strong>{{ $payment->reference_number }}</strong></td>
                            <td>{{ $payment->payment_method }}</td>
                            <td>PHP {{ number_format((float) $payment->amount) }}</td>
                            <td><strong>{{ $payment->statusLabel() }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <table class="signatures">
        <tr>
            <td>
                <div class="sig-line"></div>
                <p style="margin: 6px 0 0; color: #6b7280; font-size: 11px;">Applicant Signature</p>
            </td>
            <td>
                <div class="sig-line"></div>
                <p style="margin: 6px 0 0; color: #6b7280; font-size: 11px;">Authorized TechTalk Representative</p>
            </td>
        </tr>
    </table>

    <div class="footer">
        Generated {{ now()->format('F j, Y g:i A') }} · TechTalk Online Enrollment System.<br>
        This document is system-generated. For verification, contact {{ setting('contact_email') }} or {{ setting('contact_phone') }} with your reference number.
    </div>
</body>
</html>
