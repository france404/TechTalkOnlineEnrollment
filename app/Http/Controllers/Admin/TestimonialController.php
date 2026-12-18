<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Testimonial::class);

        $testimonials = Testimonial::query()
            ->with(['user', 'enrollment.program'])
            ->latest()
            ->paginate(per_page())
            ->withQueryString();

        return view('admin.testimonials.index', [
            'testimonials' => $testimonials,
        ]);
    }

    public function publish(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $this->authorize('manage', $testimonial);

        $testimonial->update([
            'is_published' => true,
            'published_at' => now(),
        ]);

        app(ActivityLogger::class)->log(
            $request->user(),
            'testimonial_published',
            'Published a graduate testimonial',
            ['testimonial_id' => $testimonial->id],
            $testimonial
        );

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial published on the homepage.');
    }

    public function unpublish(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $this->authorize('manage', $testimonial);

        $testimonial->update([
            'is_published' => false,
        ]);

        app(ActivityLogger::class)->log(
            $request->user(),
            'testimonial_unpublished',
            'Hid a graduate testimonial from the homepage',
            ['testimonial_id' => $testimonial->id],
            $testimonial
        );

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial hidden from the homepage.');
    }

    public function destroy(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $this->authorize('delete', $testimonial);

        $testimonialId = $testimonial->id;
        $testimonial->delete();

        app(ActivityLogger::class)->log(
            $request->user(),
            'testimonial_deleted',
            'Deleted a graduate testimonial',
            ['testimonial_id' => $testimonialId]
        );

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial deleted.');
    }
}
