<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApplicantProfile;
use App\Models\Enrollment;
use App\Models\TrainingProgram;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnrolledStudentController extends Controller
{
    public function index(Request $request): View
    {
        $region = $request->query('region');

        if ($region !== null && $region !== '' && ! array_key_exists($region, ApplicantProfile::REGIONS)) {
            abort(404);
        }

        $query = Enrollment::query()
            ->where('status', Enrollment::STATUS_APPROVED)
            ->with(['user.profile', 'program', 'batch']);

        if ($region) {
            $query->whereHas('user.profile', function ($profile) use ($region): void {
                $profile->where('region', $region);
            });
        }

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search): void {
                $q->where('reference_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($user) use ($search): void {
                        $user->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($programId = $request->query('program')) {
            $query->where('training_program_id', $programId);
        }

        $enrollments = $query->latest('approved_at')
            ->latest()
            ->paginate(per_page())
            ->withQueryString();

        return view('admin.batches-location.enrolled-students', [
            'enrollments' => $enrollments,
            'programs' => TrainingProgram::orderBy('title')->get(),
            'regions' => ApplicantProfile::REGIONS,
            'selectedRegion' => is_string($region) ? $region : '',
        ]);
    }
}
