<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentDecisionRequest;
use App\Models\Payment;
use App\Notifications\PaymentStatusChanged;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentVerificationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Payment::with(['enrollment.user', 'enrollment.program', 'uploadedFile', 'paymentChannel']);

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        } else {
            $query->latest();
        }

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('reference_number', 'like', "%{$search}%")
                    ->orWhere('payer_reference', 'like', "%{$search}%")
                    ->orWhereHas('enrollment', function ($enrollment) use ($search) {
                        $enrollment->where('reference_number', 'like', "%{$search}%");
                    });
            });
        }

        $payments = $query->paginate(per_page())->withQueryString();

        return view('admin.payments.index', [
            'payments' => $payments,
            'pendingCount' => Payment::where('status', Payment::STATUS_PENDING_VERIFICATION)->count(),
        ]);
    }

    public function show(Payment $payment): View
    {
        $payment->load(['enrollment.user.profile', 'enrollment.program', 'enrollment.requirements.uploadedFile', 'uploadedFile', 'paymentChannel', 'verifier']);

        return view('admin.payments.show', ['payment' => $payment]);
    }

    public function decide(PaymentDecisionRequest $request, Payment $payment, PaymentService $paymentService): RedirectResponse
    {
        try {
            $paymentService->decide(
                $payment,
                $request->user(),
                $request->string('decision')->toString(),
                $request->string('remarks')->value() ?: null
            );
        } catch (\RuntimeException $exception) {
            return redirect()->route('admin.payments.show', $payment)
                ->with('error', $exception->getMessage());
        }

        $payment->refresh();

        // Notify the applicant about the payment decision.
        $payment->enrollment->user->notify(new PaymentStatusChanged($payment));

        return redirect()->route('admin.payments.show', $payment)
            ->with('success', "Payment {$payment->reference_number} has been {$payment->statusLabel()}.");
    }

    public function export(Request $request): StreamedResponse
    {
        $query = Payment::with(['enrollment.user', 'enrollment.program', 'uploadedFile', 'paymentChannel', 'verifier']);

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $payments = $query->orderByDesc('created_at')->get();

        return response()->streamDownload(function () use ($payments): void {
            $out = fopen('php://output', 'w');

            // UTF-8 BOM so spreadsheet apps auto-detect the encoding.
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['Payment Reference', 'Enrollment', 'Applicant', 'Program', 'Method', 'Payer Reference', 'Amount', 'Status', 'Verified By', 'Verified At']);

            foreach ($payments as $payment) {
                fputcsv($out, [
                    $payment->reference_number,
                    $payment->enrollment->reference_number,
                    $payment->enrollment->user->full_name,
                    $payment->enrollment->program->title,
                    $payment->payment_method,
                    $payment->payer_reference,
                    $payment->amount,
                    $payment->statusLabel(),
                    $payment->verifier?->full_name,
                    $payment->verified_at?->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($out);
        }, 'techtalk-payments-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv']);
    }
}
