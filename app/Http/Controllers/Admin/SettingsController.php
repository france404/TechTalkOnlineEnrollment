<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingsUpdateRequest;
use App\Services\ActivityLogger;
use App\Services\Settings;
use App\Services\SponsorManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function __construct(private SponsorManager $sponsors) {}

    public function edit(Settings $settings): View
    {
        return view('admin.settings', [
            'settings' => $settings,
            'values' => $this->currentValues($settings),
            'sponsorRows' => $this->sponsors->rowsForForm(),
            'instructorPhotoUrl' => $settings->instructorPhotoUrl(),
        ]);
    }

    public function update(SettingsUpdateRequest $request, Settings $settings, ActivityLogger $activityLogger): RedirectResponse
    {
        $values = [];

        foreach ($settings->textKeys() as $key) {
            $values[$key] = $request->string($key)->value() ?: null;
        }

        $values['show_login_panel'] = $request->boolean('show_login_panel');
        $values['payment_methods'] = collect($request->input('payment_methods', []))
            ->filter(fn (mixed $method): bool => is_array($method) && trim((string) ($method['name'] ?? '')) !== '')
            ->map(fn (array $method): array => [
                'name' => trim((string) $method['name']),
                'details' => trim((string) ($method['details'] ?? '')),
            ])
            ->values()
            ->all();

        $this->syncInstructorPhoto($request, $settings, $values);

        $settings->set($values);
        $this->sponsors->sync($request);

        $activityLogger->log(
            $request->user(),
            'settings_updated',
            'Updated website settings',
            ['keys' => array_keys($values)]
        );

        return redirect()->route('admin.settings')
            ->with('success', 'Website settings saved successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    private function currentValues(Settings $settings): array
    {
        $values = [];

        foreach ($settings->textKeys() as $key) {
            $values[$key] = $settings->get($key);
        }

        $values['show_login_panel'] = (bool) $settings->get('show_login_panel', true);
        $values['payment_methods'] = $settings->paymentMethods();
        $values['instructor_photo_path'] = $settings->get('instructor_photo_path');

        return $values;
    }

    /**
     * @param  array<string, mixed>  $values
     */
    private function syncInstructorPhoto(SettingsUpdateRequest $request, Settings $settings, array &$values): void
    {
        $currentPath = $settings->get('instructor_photo_path');
        $currentPath = is_string($currentPath) && $currentPath !== '' ? $currentPath : null;
        $photo = $request->file('instructor_photo');
        $disk = Storage::disk('public');

        if ($request->boolean('remove_instructor_photo') && ! $photo instanceof UploadedFile) {
            if ($currentPath !== null && $disk->exists($currentPath)) {
                $disk->delete($currentPath);
            }

            $values['instructor_photo_path'] = null;

            return;
        }

        if (! $photo instanceof UploadedFile) {
            return;
        }

        $storedPath = $photo->store('instructors', 'public');
        $values['instructor_photo_path'] = $storedPath;

        if ($currentPath !== null && $currentPath !== $storedPath && $disk->exists($currentPath)) {
            $disk->delete($currentPath);
        }
    }
}
