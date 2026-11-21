<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TrainingLocationRequest;
use App\Models\ApplicantProfile;
use App\Models\Enrollment;
use App\Models\TrainingBatch;
use App\Models\TrainingLocation;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainingLocationController extends Controller
{
    public function index(): View
    {
        $regionCounts = Enrollment::query()
            ->where('enrollments.status', Enrollment::STATUS_APPROVED)
            ->join('users', 'users.id', '=', 'enrollments.user_id')
            ->leftJoin('applicant_profiles', 'applicant_profiles.user_id', '=', 'users.id')
            ->selectRaw('applicant_profiles.region as region, COUNT(*) as total')
            ->groupBy('applicant_profiles.region')
            ->pluck('total', 'region');

        $summary = [];
        foreach (ApplicantProfile::REGIONS as $key => $label) {
            $summary[$key] = [
                'label' => $label,
                'count' => (int) ($regionCounts[$key] ?? 0),
            ];
        }

        $assignedCount = array_sum(array_column($summary, 'count'));
        $totalApproved = Enrollment::query()
            ->where('status', Enrollment::STATUS_APPROVED)
            ->count();

        $summary['unset'] = [
            'label' => 'Unspecified',
            'count' => max(0, $totalApproved - $assignedCount),
        ];

        $venues = TrainingBatch::query()
            ->whereNotNull('venue')
            ->where('venue', '!=', '')
            ->withCount('approvedEnrollments')
            ->get()
            ->groupBy('venue')
            ->map(fn ($group) => (object) [
                'venue' => $group->first()->venue,
                'batch_count' => $group->count(),
                'enrolled_count' => (int) $group->sum('approved_enrollments_count'),
            ])
            ->sortBy('venue', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $locations = TrainingLocation::query()
            ->orderBy('name')
            ->paginate(per_page())
            ->withQueryString();

        return view('admin.batches-location.locations.index', [
            'summary' => $summary,
            'venues' => $venues,
            'locations' => $locations,
            'regions' => ApplicantProfile::REGIONS,
        ]);
    }

    public function create(): View
    {
        return view('admin.batches-location.locations.create', [
            'location' => new TrainingLocation(['is_active' => true]),
            'regions' => ApplicantProfile::REGIONS,
        ]);
    }

    public function store(TrainingLocationRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $location = TrainingLocation::create([
            'name' => $validated['name'],
            'region' => $validated['region'],
            'address' => $validated['address'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        app(ActivityLogger::class)->log(
            $request->user(),
            'training_location_created',
            "Created training location {$location->name}",
            ['training_location_id' => $location->id]
        );

        return redirect()->route('admin.batches-location.locations.index')
            ->with('success', 'Training location created successfully.');
    }

    public function edit(TrainingLocation $location): View
    {
        return view('admin.batches-location.locations.edit', [
            'location' => $location,
            'regions' => ApplicantProfile::REGIONS,
        ]);
    }

    public function update(TrainingLocationRequest $request, TrainingLocation $location): RedirectResponse
    {
        $validated = $request->validated();

        $location->update([
            'name' => $validated['name'],
            'region' => $validated['region'],
            'address' => $validated['address'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        app(ActivityLogger::class)->log(
            $request->user(),
            'training_location_updated',
            "Updated training location {$location->name}",
            ['training_location_id' => $location->id]
        );

        return redirect()->route('admin.batches-location.locations.index')
            ->with('success', 'Training location updated successfully.');
    }

    public function destroy(Request $request, TrainingLocation $location): RedirectResponse
    {
        $name = $location->name;
        $id = $location->id;
        $location->delete();

        app(ActivityLogger::class)->log(
            $request->user(),
            'training_location_deleted',
            "Deleted training location {$name}",
            ['training_location_id' => $id]
        );

        return redirect()->route('admin.batches-location.locations.index')
            ->with('success', 'Training location deleted.');
    }
}
