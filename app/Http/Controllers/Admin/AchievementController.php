<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AchievementStoreRequest;
use App\Models\Achievement;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AchievementController extends Controller
{
    public function index(): View
    {
        $achievements = Achievement::query()
            ->ordered()
            ->get();

        return view('admin.achievements.index', [
            'achievements' => $achievements,
            'maxImages' => AchievementStoreRequest::MAX_IMAGES,
            'activeCount' => $achievements->where('is_active', true)->count(),
            'canAddMore' => $achievements->count() < AchievementStoreRequest::MAX_IMAGES,
        ]);
    }

    public function store(AchievementStoreRequest $request): RedirectResponse
    {
        $contentHash = $request->contentHash();
        $path = $request->file('image')->store('achievements', 'public');

        $achievement = Achievement::create([
            ...$request->achievementAttributes(),
            'image_path' => $path,
            'content_hash' => $contentHash,
            'sort_order' => (int) Achievement::query()->max('sort_order') + 1,
        ]);

        app(ActivityLogger::class)->log(
            $request->user(),
            'achievement_created',
            'Added achievement carousel image'.($achievement->title ? " {$achievement->title}" : ''),
            ['achievement_id' => $achievement->id]
        );

        return redirect()->route('admin.achievements.index')
            ->with('success', 'Slide uploaded successfully.');
    }

    public function moveUp(Request $request, Achievement $achievement): RedirectResponse
    {
        $neighbor = Achievement::query()
            ->where('sort_order', '<', $achievement->sort_order)
            ->orderByDesc('sort_order')
            ->orderByDesc('id')
            ->first();

        if ($neighbor === null) {
            return redirect()->route('admin.achievements.index');
        }

        $this->swapSortOrder($achievement, $neighbor);

        app(ActivityLogger::class)->log(
            $request->user(),
            'achievement_reordered',
            'Moved achievement slide up',
            ['achievement_id' => $achievement->id]
        );

        return redirect()->route('admin.achievements.index')
            ->with('success', 'Slide moved up.');
    }

    public function moveDown(Request $request, Achievement $achievement): RedirectResponse
    {
        $neighbor = Achievement::query()
            ->where('sort_order', '>', $achievement->sort_order)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->first();

        if ($neighbor === null) {
            return redirect()->route('admin.achievements.index');
        }

        $this->swapSortOrder($achievement, $neighbor);

        app(ActivityLogger::class)->log(
            $request->user(),
            'achievement_reordered',
            'Moved achievement slide down',
            ['achievement_id' => $achievement->id]
        );

        return redirect()->route('admin.achievements.index')
            ->with('success', 'Slide moved down.');
    }

    public function toggleActive(Request $request, Achievement $achievement): RedirectResponse
    {
        $achievement->update(['is_active' => ! $achievement->is_active]);

        $label = $achievement->is_active ? 'activated' : 'deactivated';

        app(ActivityLogger::class)->log(
            $request->user(),
            'achievement_toggled',
            "Achievement slide {$label}",
            ['achievement_id' => $achievement->id, 'is_active' => $achievement->is_active]
        );

        return redirect()->route('admin.achievements.index')
            ->with('success', $achievement->is_active ? 'Slide activated.' : 'Slide deactivated.');
    }

    public function destroy(Request $request, Achievement $achievement): RedirectResponse
    {
        $this->deleteStoredImage($achievement->image_path);

        $achievementId = $achievement->id;
        $title = $achievement->title;
        $achievement->delete();

        app(ActivityLogger::class)->log(
            $request->user(),
            'achievement_deleted',
            'Removed achievement carousel image'.($title ? " {$title}" : ''),
            ['achievement_id' => $achievementId]
        );

        return redirect()->route('admin.achievements.index')
            ->with('success', 'Slide deleted.');
    }

    private function swapSortOrder(Achievement $first, Achievement $second): void
    {
        DB::transaction(function () use ($first, $second): void {
            $firstOrder = $first->sort_order;
            $secondOrder = $second->sort_order;

            $first->update(['sort_order' => $secondOrder]);
            $second->update(['sort_order' => $firstOrder]);
        });
    }

    /**
     * Delete an uploaded file from the public disk when it lives under storage.
     * Legacy seeded files under public/images/achievements are left in place.
     */
    private function deleteStoredImage(string $imagePath): void
    {
        if (str_starts_with($imagePath, 'images/')) {
            return;
        }

        if (Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
        }
    }
}
