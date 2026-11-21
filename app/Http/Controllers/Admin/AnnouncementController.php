<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AnnouncementRequest;
use App\Models\Announcement;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = Announcement::with('author')
            ->latest()
            ->paginate(per_page())
            ->withQueryString();

        return view('admin.announcements.index', ['announcements' => $announcements]);
    }

    public function create(): View
    {
        return view('admin.announcements.create', ['announcement' => new Announcement]);
    }

    public function store(AnnouncementRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $announcement = Announcement::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'slug' => $this->uniqueSlug($validated['title']),
            'content' => $validated['content'],
            'is_published' => $request->boolean('is_published'),
            'published_at' => $request->boolean('is_published') ? now() : null,
        ]);

        app(ActivityLogger::class)->log(
            $request->user(),
            'announcement_created',
            "Created announcement {$announcement->title}",
            ['announcement_id' => $announcement->id]
        );

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement created successfully.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.edit', ['announcement' => $announcement]);
    }

    public function update(AnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $validated = $request->validated();

        $announcement->update([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'is_published' => $request->boolean('is_published'),
            'published_at' => $request->boolean('is_published')
                ? ($announcement->published_at ?? now())
                : null,
        ]);

        app(ActivityLogger::class)->log(
            $request->user(),
            'announcement_updated',
            "Updated announcement {$announcement->title}",
            ['announcement_id' => $announcement->id]
        );

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement updated successfully.');
    }

    public function publish(Request $request, Announcement $announcement): RedirectResponse
    {
        $announcement->update([
            'is_published' => true,
            'published_at' => now(),
        ]);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement published.');
    }

    public function unpublish(Request $request, Announcement $announcement): RedirectResponse
    {
        $announcement->update(['is_published' => false]);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement unpublished.');
    }

    public function destroy(Request $request, Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        app(ActivityLogger::class)->log(
            $request->user(),
            'announcement_deleted',
            "Deleted announcement {$announcement->title}",
            ['announcement_id' => $announcement->id]
        );

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement deleted.');
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'announcement';
        $slug = $base;

        while (Announcement::where('slug', $slug)->exists()) {
            $slug = $base.'-'.Str::lower(Str::random(6));
        }

        return $slug;
    }
}
