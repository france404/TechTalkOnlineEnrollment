<?php

namespace App\Services;

use App\Http\Requests\SettingsUpdateRequest;
use App\Models\Sponsor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class SponsorManager
{
    public function __construct(private LogoBackgroundRemover $logos) {}

    /**
     * Sponsor rows for the settings form, including values from a failed save.
     *
     * @return list<array{id: int|null, name: string, logo_url: string|null}>
     */
    public function rowsForForm(): array
    {
        if (! Schema::hasTable('sponsors')) {
            return [];
        }

        $sponsors = Sponsor::query()->ordered()->get()->keyBy('id');
        $submitted = old('sponsors');

        if (is_array($submitted)) {
            $rows = [];

            foreach ($submitted as $row) {
                if (! is_array($row)) {
                    continue;
                }

                $id = isset($row['id']) && $row['id'] !== '' && $row['id'] !== null
                    ? (int) $row['id']
                    : null;
                $existing = $id !== null ? $sponsors->get($id) : null;

                $rows[] = [
                    'id' => $id,
                    'name' => trim((string) ($row['name'] ?? '')),
                    'logo_url' => $existing?->logo_url,
                ];
            }

            return $rows;
        }

        return $sponsors
            ->map(fn (Sponsor $sponsor): array => [
                'id' => $sponsor->id,
                'name' => $sponsor->name,
                'logo_url' => $sponsor->logo_url,
            ])
            ->values()
            ->all();
    }

    /**
     * Create, update, and remove sponsors submitted with the settings form.
     *
     * Sponsors are left untouched when the request did not include the sponsor
     * manager, so other settings saves cannot wipe the footer logos.
     */
    public function sync(SettingsUpdateRequest $request): void
    {
        if (! $request->boolean('sponsors_present') || ! Schema::hasTable('sponsors')) {
            return;
        }

        /** @var array<int|string, mixed> $rows */
        $rows = $request->input('sponsors', []);
        $keptIds = [];
        $order = 1;
        $pathsToDelete = [];

        if (is_array($rows)) {
            foreach ($rows as $index => $row) {
                if (! is_array($row)) {
                    continue;
                }

                $name = trim((string) ($row['name'] ?? ''));
                $id = isset($row['id']) && $row['id'] !== '' && $row['id'] !== null
                    ? (int) $row['id']
                    : null;
                $logo = $request->file('sponsors.'.$index.'.logo');

                if ($name === '' && $id === null && ! $logo instanceof UploadedFile) {
                    continue;
                }

                if ($id !== null) {
                    $sponsor = Sponsor::query()->find($id);

                    if (! $sponsor instanceof Sponsor || $name === '') {
                        continue;
                    }

                    $sponsor->name = $name;
                    $sponsor->sort_order = $order;

                    if ($logo instanceof UploadedFile) {
                        $previousPath = $sponsor->logo_path;
                        $sponsor->logo_path = $this->storeLogo($logo);

                        if ($previousPath !== $sponsor->logo_path) {
                            $pathsToDelete[] = $previousPath;
                        }
                    }

                    $sponsor->save();
                    $keptIds[] = $sponsor->id;
                    $order++;

                    continue;
                }

                if (! $logo instanceof UploadedFile) {
                    continue;
                }

                $sponsor = Sponsor::query()->create([
                    'name' => $name,
                    'logo_path' => $this->storeLogo($logo),
                    'sort_order' => $order,
                ]);

                $keptIds[] = $sponsor->id;
                $order++;
            }
        }

        $removed = Sponsor::query()
            ->when($keptIds !== [], fn (Builder $query) => $query->whereNotIn('id', $keptIds))
            ->get();

        foreach ($removed as $sponsor) {
            $pathsToDelete[] = $sponsor->logo_path;
            $sponsor->delete();
        }

        $disk = Storage::disk('public');

        foreach ($pathsToDelete as $path) {
            if ($path !== '' && $disk->exists($path)) {
                $disk->delete($path);
            }
        }
    }

    /**
     * Reprocess every stored sponsor logo so solid backgrounds become transparent.
     *
     * @return list<array{id: int, name: string, logo_path: string}>
     */
    public function reprocessStoredLogos(): array
    {
        if (! Schema::hasTable('sponsors')) {
            return [];
        }

        $updated = [];

        foreach (Sponsor::query()->ordered()->get() as $sponsor) {
            $newPath = $this->logos->reprocessStoredLogo($sponsor->logo_path);

            if ($newPath !== $sponsor->logo_path) {
                $sponsor->logo_path = $newPath;
                $sponsor->save();
            }

            $updated[] = [
                'id' => $sponsor->id,
                'name' => $sponsor->name,
                'logo_path' => $sponsor->logo_path,
            ];
        }

        return $updated;
    }

    /**
     * Persist a sponsor logo as a transparent PNG.
     */
    private function storeLogo(UploadedFile $logo): string
    {
        try {
            return $this->logos->storeTransparentPng($logo, 'sponsors');
        } catch (\RuntimeException) {
            // JPG/WEBP without GD: keep the upload so settings still save.
            // The admin form also strips backgrounds in the browser before submit.
            return $logo->store('sponsors', 'public');
        }
    }
}
