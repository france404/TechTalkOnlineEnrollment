<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingsUpdateRequest;
use App\Services\ActivityLogger;
use App\Services\Settings;
use App\Services\SponsorManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingsController extends Controller
{
    /**
     * Section labels keyed by the Website Settings dropdown section slug.
     *
     * @var array<string, string>
     */
    private const SECTIONS = [
        'home' => 'Home',
        'about' => 'About',
        'how-to-enroll' => 'How to Enroll',
        'contact' => 'Contact',
        'techtalk-branch' => 'TechTalk Branch',
    ];

    /**
     * Text setting keys editable inside each Website Settings section.
     *
     * @var array<string, list<string>>
     */
    private const SECTION_TEXT_KEYS = [
        'home' => [
            'site_tagline',
            'promo_headline',
            'promo_subheadline',
            'promo_training_days',
            'promo_early_bird_label',
            'promo_regular_label',
            'hero_title_line_1',
            'hero_title_line_2',
            'hero_title_line_3',
            'hero_subtitle',
            'hero_description',
            'slots_note',
            'instructor_label',
            'instructor_name',
            'instructor_bio',
            'instructor_section_label',
            'instructor_headline',
            'instructor_headline_accent',
            'instructor_description',
            'instructor_points',
        ],
        'about' => [
            'about_text',
        ],
        'how-to-enroll' => [
            'payment_instructions',
        ],
        'contact' => [
            'contact_email',
            'contact_phone',
            'contact_address',
            'contact_hours',
            'facebook_url',
        ],
        'techtalk-branch' => [],
    ];

    public function __construct(private SponsorManager $sponsors) {}

    public function edit(Request $request, Settings $settings): View
    {
        $requestedSection = (string) $request->query('section', 'home');
        $activeSection = array_key_exists($requestedSection, self::SECTIONS) ? $requestedSection : 'home';

        return view('admin.settings', [
            'settings' => $settings,
            'values' => $this->currentValues($settings),
            'branches' => $settings->branches(),
            'sponsorRows' => $this->sponsors->rowsForForm(),
            'instructorPhotoUrl' => $settings->instructorPhotoUrl(),
            'activeSection' => $activeSection,
            'sectionTitle' => self::SECTIONS[$activeSection],
        ]);
    }

    public function update(SettingsUpdateRequest $request, Settings $settings, ActivityLogger $activityLogger): RedirectResponse
    {
        $requestedSection = $request->input('section');
        $section = is_string($requestedSection) && array_key_exists($requestedSection, self::SECTIONS)
            ? $requestedSection
            : null;

        $values = [];
        $textKeys = $section !== null ? self::SECTION_TEXT_KEYS[$section] : $settings->textKeys();

        foreach ($textKeys as $key) {
            $values[$key] = $request->string($key)->value() ?: null;
        }

        if ($section === null || $section === 'home') {
            $values['show_login_panel'] = $request->boolean('show_login_panel');
            $this->syncInstructorPhoto($request, $settings, $values);
        }

        if ($section === null || $section === 'how-to-enroll') {
            $values['payment_methods'] = collect($request->input('payment_methods', []))
                ->filter(fn (mixed $method): bool => is_array($method) && trim((string) ($method['name'] ?? '')) !== '')
                ->map(fn (array $method): array => [
                    'name' => trim((string) $method['name']),
                    'details' => trim((string) ($method['details'] ?? '')),
                ])
                ->values()
                ->all();
        }

        if ($section === 'techtalk-branch') {
            $values['branches'] = collect($request->input('branches', []))
                ->filter(fn (mixed $branch): bool => is_array($branch) && trim((string) ($branch['name'] ?? '')) !== '')
                ->values()
                ->map(fn (array $branch, int $index): array => [
                    'code' => trim((string) ($branch['code'] ?? '')) ?: chr(65 + ($index % 26)),
                    'name' => trim((string) ($branch['name'] ?? '')),
                    'bio' => trim((string) ($branch['bio'] ?? '')),
                    'location' => trim((string) ($branch['location'] ?? '')),
                    'mapsQuery' => trim((string) ($branch['mapsQuery'] ?? '')) ?: trim((string) ($branch['name'] ?? '')),
                    'landmark' => trim((string) ($branch['landmark'] ?? '')),
                    'lat' => is_numeric($branch['lat'] ?? null) ? (float) $branch['lat'] : 14.8205,
                    'lng' => is_numeric($branch['lng'] ?? null) ? (float) $branch['lng'] : 120.9568,
                ])
                ->all();
        }

        if ($values !== []) {
            $settings->set($values);
        }

        if ($section === null || $section === 'home') {
            $this->sponsors->sync($request);
        }

        $activityLogger->log(
            $request->user(),
            'settings_updated',
            $section !== null ? 'Updated website settings ('.self::SECTIONS[$section].')' : 'Updated website settings',
            ['section' => $section, 'keys' => array_keys($values)]
        );

        return redirect()->route('admin.settings', $section !== null ? ['section' => $section] : [])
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
