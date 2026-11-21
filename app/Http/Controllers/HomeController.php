<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Announcement;
use App\Models\TrainingBatch;
use App\Models\TrainingProgram;
use App\Services\Settings;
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

        return view('home', [
            'featuredProgram' => $featuredProgram,
            'upcomingBatches' => $upcomingBatches,
            'announcements' => $announcements,
            'settings' => $settings,
        ]);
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

    public function contact(Settings $settings): View
    {
        return view('contact', ['settings' => $settings]);
    }

    public function branches(): View
    {
        $bio = 'FIXED PHONE, MAKES IT NEW! [IPHONE/ANDROID/IPAD/MACBOOK/LAPTOP/PRINTER]';

        $branches = [
            [
                'code' => 'A',
                'name' => 'TechTalk Gadgets Repair - Guyong',
                'bio' => $bio,
                'location' => 'Google Map/Waze: TechTalk Gadgets Repair - Guyong Santa Maria (Harap ng FFHNAS)',
                'mapsQuery' => 'TechTalk Gadgets Repair - Guyong Santa Maria Harap ng FFHNAS',
                'landmark' => 'Harap ng FFHNAS, Guyong, Santa Maria, Bulacan',
                'lat' => 14.8205,
                'lng' => 120.9568,
            ],
            [
                'code' => 'B',
                'name' => 'TechTalk Gadgets Repair - Poblacion Santa Maria',
                'bio' => $bio,
                'location' => 'Google Map/Waze: TechTalk Gadgets Repair - Poblacion Santa Maria (Tapat ng IMART)',
                'mapsQuery' => 'TechTalk Gadgets Repair - Poblacion Santa Maria Tapat ng IMART',
                'landmark' => 'Tapat ng IMART, Poblacion, Santa Maria, Bulacan',
                'lat' => 14.8186,
                'lng' => 120.9562,
            ],
            [
                'code' => 'C',
                'name' => 'TechTalk Gadgets Repair - Parada',
                'bio' => $bio,
                'location' => 'Google Map/Waze: TechTalk Gadgets Repair - Parada Santa Maria (Harap ng GULINAO RICE MILL)',
                'mapsQuery' => 'TechTalk Gadgets Repair - Parada Santa Maria Harap ng GULINAO RICE MILL',
                'landmark' => 'Harap ng Gulinao Rice Mill, Parada, Santa Maria, Bulacan',
                'lat' => 14.8078,
                'lng' => 120.9615,
            ],
        ];

        return view('branches', ['branches' => $branches]);
    }
}
