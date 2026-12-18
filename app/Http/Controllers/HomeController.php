<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Announcement;
use App\Models\Testimonial;
use App\Models\Tool;
use App\Models\TrainingBatch;
use App\Models\TrainingProgram;
use App\Services\Settings;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function home(Settings $settings): View
    {
        $featuredProgram = TrainingProgram::active()
            ->orderByDesc('is_featured')
            ->with(['modules' => fn ($query) => $query->where('is_active', true)])
            ->withCount(['slotConsumingEnrollments', 'earlyBirdConsumingEnrollments'])
            ->first();

        $upcomingBatches = TrainingBatch::query()
            ->with('program')
            ->withCount('approvedEnrollments')
            ->whereIn('status', [TrainingBatch::STATUS_UPCOMING, TrainingBatch::STATUS_ONGOING])
            ->orderBy('start_date')
            ->take(4)
            ->get();

        $announcements = Announcement::published()->latest('published_at')->take(3)->get();

        $tools = Tool::query()
            ->active()
            ->newest()
            ->take(8)
            ->get();

        $publishedTestimonials = Testimonial::query()
            ->published()
            ->with('user')
            ->latest('published_at')
            ->take(3)
            ->get();

        $homepageTestimonials = $publishedTestimonials->isNotEmpty()
            ? $publishedTestimonials->map(fn (Testimonial $testimonial): array => [
                'name' => $testimonial->displayName(),
                'role' => $testimonial->displayRole(),
                'quote' => $testimonial->quote,
                'rating' => $testimonial->rating,
            ])->values()->all()
            : [
                ['name' => 'Joshua M.', 'role' => 'Board-Level Technician', 'quote' => 'The board-level training changed everything for my shop. I now accept iPhone motherboard repairs I used to refuse.', 'rating' => 5],
                ['name' => 'Angelica R.', 'role' => 'Service Center Owner', 'quote' => 'Very hands-on. The instructor lets you work on real devices, and the small class size means you get real guidance.', 'rating' => 5],
                ['name' => 'Mark D.', 'role' => 'Freelance Technician', 'quote' => 'From zero soldering experience to confidently reballing ICs in five days. Worth every peso.', 'rating' => 5],
            ];

        return view('home', [
            'featuredProgram' => $featuredProgram,
            'upcomingBatches' => $upcomingBatches,
            'announcements' => $announcements,
            'tools' => $tools,
            'settings' => $settings,
            'homepageTestimonials' => $homepageTestimonials,
        ]);
    }

    public function tools(): View
    {
        $tools = Tool::query()
            ->active()
            ->newest()
            ->get();

        return view('tools', ['tools' => $tools]);
    }

    public function about(Settings $settings): View
    {
        $programs = TrainingProgram::active()->with(['modules' => fn ($query) => $query->where('is_active', true)])->get();

        return view('about', ['programs' => $programs, 'settings' => $settings]);
    }

    public function training(): View
    {
        $programs = TrainingProgram::active()
            ->with(['modules' => fn ($query) => $query->where('is_active', true)])
            ->withCount('slotConsumingEnrollments')
            ->orderByDesc('is_featured')
            ->get();

        $batches = TrainingBatch::query()
            ->with('program')
            ->withCount('approvedEnrollments')
            ->whereIn('status', [TrainingBatch::STATUS_UPCOMING, TrainingBatch::STATUS_ONGOING])
            ->orderBy('start_date')
            ->get();

        return view('training', ['programs' => $programs, 'batches' => $batches]);
    }

    public function howToEnroll(): View
    {
        $programs = TrainingProgram::active()
            ->withCount('slotConsumingEnrollments')
            ->orderByDesc('is_featured')
            ->get();

        return view('how-to-enroll', ['programs' => $programs]);
    }

    public function achievements(): View
    {
        $achievements = Achievement::query()
            ->active()
            ->ordered()
            ->get();

        $images = $achievements->map(fn (Achievement $achievement): array => [
            'src' => $achievement->image_url,
            'alt' => $achievement->title ?: 'TechTalk achievement photo',
            'title' => $achievement->title,
            'caption' => $achievement->caption,
        ])->values();

        return view('achievements', [
            'achievements' => $achievements,
            'images' => $images,
        ]);
    }

    public function contact(Request $request, Settings $settings): View
    {
        $toolName = trim($request->string('tool')->value());
        $inquiryTool = null;

        if ($toolName !== '') {
            $inquiryTool = Tool::query()
                ->active()
                ->where('name', $toolName)
                ->value('name');
        }

        return view('contact', [
            'settings' => $settings,
            'inquiryTool' => $inquiryTool,
        ]);
    }

    public function branches(Settings $settings): View
    {
        return view('branches', ['branches' => $settings->branches()]);
    }
}
