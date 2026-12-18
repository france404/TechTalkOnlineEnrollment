<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApplicantProfile;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ApplicantController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::where('role', User::ROLE_APPLICANT)
            ->withCount('enrollments');

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('contact_number', 'like', "%{$search}%");
            });
        }

        if ($from = $request->query('from')) {
            $query->whereDate('created_at', '>=', Carbon::parse($from));
        }

        if ($to = $request->query('to')) {
            $query->whereDate('created_at', '<=', Carbon::parse($to));
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $applicants = $query->orderByDesc('created_at')
            ->paginate(per_page())
            ->withQueryString();

        return view('admin.applicants.index', ['applicants' => $applicants]);
    }

    public function show(User $applicant): View
    {
        $applicant->load(['profile', 'testimonial', 'enrollments.program', 'enrollments.batch', 'enrollments.payments']);

        return view('admin.applicants.show', ['applicant' => $applicant]);
    }

    public function edit(User $applicant): View
    {
        $applicant->load('profile');

        return view('admin.applicants.edit', ['applicant' => $applicant]);
    }

    public function update(Request $request, User $applicant): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'suffix' => ['nullable', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255', "unique:users,email,{$applicant->id}"],
            'contact_number' => ['nullable', 'string', 'max:30'],
            'status' => ['required', 'in:active,inactive'],
            'complete_address' => ['nullable', 'string', 'max:500'],
            'region' => ['nullable', 'string', Rule::in(array_keys(ApplicantProfile::REGIONS))],
            'occupation' => ['nullable', 'string', 'max:150'],
        ]);

        $applicant->update($validated);

        $applicant->profile()->updateOrCreate(
            ['user_id' => $applicant->id],
            [
                'complete_address' => $validated['complete_address'] ?? null,
                'region' => $validated['region'] ?? null,
                'occupation' => $validated['occupation'] ?? null,
            ]
        );

        app(ActivityLogger::class)->log(
            $request->user(),
            'applicant_updated',
            "Updated applicant record {$applicant->full_name} ({$applicant->email})",
            ['applicant_id' => $applicant->id]
        );

        return redirect()->route('admin.applicants.show', $applicant)
            ->with('success', 'Applicant record updated successfully.');
    }

    public function export(Request $request): StreamedResponse
    {
        $query = User::where('role', User::ROLE_APPLICANT)->orderBy('last_name');

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $applicants = $query->withCount('enrollments')->get();

        return response()->streamDownload(function () use ($applicants): void {
            $out = fopen('php://output', 'w');

            // UTF-8 BOM so spreadsheet apps auto-detect the encoding.
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['ID', 'First Name', 'Middle Name', 'Last Name', 'Suffix', 'Email', 'Contact Number', 'Status', 'Enrollments', 'Registered At']);

            foreach ($applicants as $applicant) {
                fputcsv($out, [
                    $applicant->id,
                    $applicant->first_name,
                    $applicant->middle_name,
                    $applicant->last_name,
                    $applicant->suffix,
                    $applicant->email,
                    $applicant->contact_number,
                    $applicant->status,
                    $applicant->enrollments_count,
                    $applicant->created_at?->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($out);
        }, 'techtalk-applicants-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv']);
    }
}
