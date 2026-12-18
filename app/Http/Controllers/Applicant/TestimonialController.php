<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTestimonialRequest;
use App\Models\Testimonial;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function edit(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.testimonials.index');
        }

        $this->authorize('create', Testimonial::class);

        $user->loadMissing(['profile', 'testimonial']);

        $eligibleEnrollment = Testimonial::eligibleEnrollmentFor($user);
        $testimonial = $user->testimonial;
        $testimonial?->setRelation('user', $user);

        return view('applicant.testimonial', [
            'testimonial' => $testimonial,
            'eligibleEnrollment' => $eligibleEnrollment,
            'canSubmit' => $eligibleEnrollment !== null,
            'defaultRoleTitle' => Testimonial::defaultRoleTitle($user, $eligibleEnrollment),
        ]);
    }

    public function store(StoreTestimonialRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->loadMissing('profile');

        $eligibleEnrollment = Testimonial::eligibleEnrollmentFor($user);
        $validated = $request->validated();
        $existing = Testimonial::query()->where('user_id', $user->id)->first();

        $roleTitle = trim((string) ($validated['role_title'] ?? ''));

        $testimonial = Testimonial::query()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'enrollment_id' => $eligibleEnrollment?->id,
                'rating' => (int) $validated['rating'],
                'quote' => $validated['quote'],
                'role_title' => $roleTitle !== '' ? $roleTitle : Testimonial::defaultRoleTitle($user, $eligibleEnrollment),
                'is_published' => $existing?->is_published ?? true,
                'published_at' => $existing?->published_at ?? now(),
            ]
        );

        app(ActivityLogger::class)->log(
            $user,
            $existing ? 'testimonial_updated' : 'testimonial_submitted',
            ($existing ? 'Updated' : 'Submitted').' a training testimonial rated '.$testimonial->rating.'/'.Testimonial::MAX_RATING,
            ['testimonial_id' => $testimonial->id, 'rating' => $testimonial->rating],
            $testimonial
        );

        return redirect()->route('applicant.testimonial')
            ->with('success', $existing
                ? 'Your training rating and testimonial were updated.'
                : 'Thank you. Your training rating and testimonial were saved.');
    }
}
