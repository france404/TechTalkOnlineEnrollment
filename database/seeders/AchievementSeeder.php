<?php

namespace Database\Seeders;

use App\Models\Achievement;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class AchievementSeeder extends Seeder
{
    /**
     * Seeds achievement photos from the public gallery folder.
     */
    public function run(): void
    {
        $directory = public_path('images/achievements');

        if (! File::isDirectory($directory)) {
            return;
        }

        $files = collect(File::files($directory))
            ->filter(fn (\SplFileInfo $file): bool => in_array(
                strtolower($file->getExtension()),
                ['jpg', 'jpeg', 'png', 'webp', 'gif'],
                true,
            ))
            ->sortBy(fn (\SplFileInfo $file): string => $file->getFilename())
            ->values();

        foreach ($files as $index => $file) {
            $imagePath = 'images/achievements/'.$file->getFilename();

            Achievement::updateOrCreate(
                ['image_path' => $imagePath],
                [
                    'title' => 'Training Highlight '.($index + 1),
                    'caption' => 'TechTalk training batch moment',
                    'content_hash' => Achievement::hashUploadedFile($file->getPathname()),
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}
