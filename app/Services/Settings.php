<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\PaymentChannel;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class Settings
{
    /**
     * Default values for every supported setting key.
     *
     * @var array<string, mixed>
     */
    protected array $defaults = [
        'site_tagline' => 'Master the Technology',
        'promo_headline' => 'Mobile Phone Repair Expert',
        'promo_subheadline' => 'Apple & Android Masterclass + Board Level Repair Training',
        'promo_training_days' => '5 Days of Hands-on Training',
        'promo_early_bird_label' => 'Early Bird',
        'promo_regular_label' => 'Regular Fee',
        'contact_email' => 'Noreply.TechTalkGadgetsRepair@gmail.com',
        'contact_phone' => '+63 917 123 4567',
        'contact_address' => 'Unit 5, TechHub Building, Quezon City, Metro Manila, Philippines',
        'contact_hours' => 'Monday to Saturday · 9:00 AM to 6:00 PM',
        'facebook_url' => 'https://www.facebook.com/josh.badillo',
        'payment_instructions' => "Send your minimum down payment of PHP 5,000 (or the full training fee) via GCash to the official TechTalk account below. Use your full name as the reference, then upload your proof of payment. Payments are verified by the TechTalk admissions team within 1-2 business days.\n\nIMPORTANT: TechTalk will NEVER ask for your payment through unofficial channels. Always secure an official acknowledgment receipt.",
        'payment_methods' => '[
            {"name": "GCash", "details": "0917-123-4567 · TechTalk Training Center"}
        ]',
        'hero_title_line_1' => 'Become a',
        'hero_title_line_2' => 'Mobile Phone',
        'hero_title_line_3' => 'Repair Expert',
        'hero_subtitle' => 'Apple & Android Masterclass · Board Level Repair Training',
        'hero_description' => 'Transform your passion for technology into professional repair skills. Learn advanced mobile phone diagnostics, hardware troubleshooting, chip-level repair, and practical techniques from experienced instructors.',
        'about_text' => 'TechTalk is a professional technology training center specializing in Apple and Android mobile phone repair education. Our board-level repair training program combines theory with intensive hands-on practice, preparing technicians for real-world repair work. We train aspiring and practicing technicians using industry-standard tools and up-to-date curriculum.',
        'slots_note' => 'Limited training slots per batch.',
        'instructor_label' => 'Lead Instructor',
        'instructor_name' => 'Professional Repair Specialist',
        'instructor_bio' => 'The Mobile Phone Repair Expert program is led by an experienced board-level repair technician with years of hands-on industry practice across Apple and Android devices, from micro-soldering to full motherboard restoration.',
        'instructor_section_label' => 'Instructor Information',
        'instructor_headline' => 'Learn From a',
        'instructor_headline_accent' => 'Working Expert',
        'instructor_description' => 'TechTalk instructors are practicing professionals — not just teachers. Every technique demonstrated in class comes from real repair bench experience, shared with the exact tools and workflows used in professional repair shops.',
        'instructor_points' => "Years of hands-on board-level repair experience\nSpecialized in iPhone and Android diagnostics\nPractical teaching approach with real device practice\nMentorship even after the training program ends",
        'instructor_photo_path' => null,
        'show_login_panel' => true,
    ];

    /**
     * Text settings edited as plain strings on the settings form.
     *
     * @return list<string>
     */
    public function textKeys(): array
    {
        return [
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
            'about_text',
            'slots_note',
            'instructor_label',
            'instructor_name',
            'instructor_bio',
            'instructor_section_label',
            'instructor_headline',
            'instructor_headline_accent',
            'instructor_description',
            'instructor_points',
            'contact_email',
            'contact_phone',
            'contact_address',
            'contact_hours',
            'facebook_url',
            'payment_instructions',
        ];
    }

    /**
     * Public URL for the lead instructor profile photo, if one is stored.
     */
    public function instructorPhotoUrl(): ?string
    {
        $path = $this->get('instructor_photo_path');

        if (! is_string($path) || $path === '') {
            return null;
        }

        return Storage::disk('public')->url($path);
    }

    /**
     * Highlight bullets for the homepage instructor section.
     *
     * @return list<string>
     */
    public function instructorPoints(): array
    {
        $points = $this->get('instructor_points');

        if (! is_string($points) || trim($points) === '') {
            return [];
        }

        return collect(preg_split('/\r\n|\r|\n/', $points) ?: [])
            ->map(fn (string $point): string => trim($point))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * TechTalk branch locations displayed on the public TechTalk Branch page.
     *
     * @return list<array{code: string, name: string, bio: string, location: string, mapsQuery: string, landmark: string, lat: float, lng: float}>
     */
    public function branches(): array
    {
        $configured = $this->get('branches');

        if (is_string($configured)) {
            $decoded = json_decode($configured, true);
            $configured = is_array($decoded) ? $decoded : null;
        }

        if (is_array($configured)) {
            $branches = collect($configured)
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

            if ($branches !== []) {
                return $branches;
            }
        }

        return $this->defaultBranches();
    }

    /**
     * Default Santa Maria branch locations used when no custom branches are saved.
     *
     * @return list<array{code: string, name: string, bio: string, location: string, mapsQuery: string, landmark: string, lat: float, lng: float}>
     */
    public function defaultBranches(): array
    {
        $bio = 'FIXED PHONE, MAKES IT NEW! [IPHONE/ANDROID/IPAD/MACBOOK/LAPTOP/PRINTER]';

        return [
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
    }

    /**
     * Get a setting value by key with a fallback to defaults.
     */
    public function get(string $key, ?string $default = null): mixed
    {
        $settings = $this->all();

        if (array_key_exists($key, $settings)) {
            return $settings[$key];
        }

        return $default ?? $this->defaults[$key] ?? null;
    }

    /**
     * Cached, typed settings keyed by setting key.
     *
     * Only plain scalar/array data is cached so values survive the cache
     * store's allowed_classes restrictions.
     *
     * @return array<string, mixed>
     */
    public function all(): array
    {
        return Cache::memo()->remember('techtalk.settings', now()->addMinutes(10), function (): array {
            return SystemSetting::query()
                ->get()
                ->mapWithKeys(fn (SystemSetting $setting) => [$setting->key => $setting->typedValue()])
                ->all();
        });
    }

    /**
     * Persist one or many settings and clear the cache.
     *
     * @param  array<string, mixed>  $values
     */
    public function set(array $values): void
    {
        foreach ($values as $key => $value) {
            $type = is_bool($value) ? 'boolean' : (is_int($value) ? 'integer' : (is_array($value) ? 'json' : 'string'));
            $stored = match ($type) {
                'boolean' => $value ? '1' : '0',
                'json' => json_encode($value),
                default => (string) $value,
            };

            SystemSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $stored, 'type' => $type, 'group' => 'general']
            );
        }

        if (array_key_exists('payment_methods', $values) && is_array($values['payment_methods'])) {
            $this->syncPaymentChannels($values['payment_methods']);
        }

        Cache::forget('techtalk.settings');
    }

    /**
     * Payment methods configured by the admin.
     *
     * Applicants may only pay via GCash.
     *
     * @return array<int, array{name: string, details: string}>
     */
    public function paymentMethods(): array
    {
        $methods = [];

        if (Schema::hasTable('payment_channels')) {
            $channels = PaymentChannel::query()->active()->ordered()->get();

            if ($channels->isNotEmpty()) {
                $methods = $channels
                    ->map(fn (PaymentChannel $channel): array => [
                        'name' => $channel->name,
                        'details' => (string) ($channel->details ?? ''),
                    ])
                    ->values()
                    ->all();
            }
        }

        if ($methods === []) {
            $configured = $this->get('payment_methods');

            if (is_string($configured)) {
                $decoded = json_decode($configured, true);
                $methods = is_array($decoded) ? $decoded : [];
            } elseif (is_array($configured)) {
                $methods = $configured;
            }
        }

        $gcash = collect($methods)
            ->filter(fn (mixed $method): bool => is_array($method)
                && strcasecmp((string) ($method['name'] ?? ''), Payment::METHOD_GCASH) === 0)
            ->map(fn (array $method): array => [
                'name' => Payment::METHOD_GCASH,
                'details' => (string) ($method['details'] ?? ''),
            ])
            ->values()
            ->all();

        if ($gcash !== []) {
            return $gcash;
        }

        return [[
            'name' => Payment::METHOD_GCASH,
            'details' => '0917-123-4567 · TechTalk Training Center',
        ]];
    }

    /**
     * Keep the normalized payment_channels table in sync with settings JSON.
     *
     * @param  array<int, array{name?: string, details?: string}|string>  $methods
     */
    public function syncPaymentChannels(array $methods): void
    {
        if (! Schema::hasTable('payment_channels')) {
            return;
        }

        $keptCodes = [];

        foreach (array_values($methods) as $index => $method) {
            $name = is_array($method) ? trim((string) ($method['name'] ?? '')) : trim((string) $method);
            $details = is_array($method) ? ($method['details'] ?? null) : null;

            if ($name === '') {
                continue;
            }

            $code = PaymentChannel::codeFromName($name);
            $keptCodes[] = $code;

            PaymentChannel::query()->updateOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'details' => $details,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }

        if ($keptCodes !== []) {
            PaymentChannel::query()
                ->whereNotIn('code', $keptCodes)
                ->update(['is_active' => false]);
        }
    }

    /**
     * Default values for seeding the settings table.
     *
     * @return array<string, string>
     */
    public function seedValues(): array
    {
        $values = [];

        foreach ($this->defaults as $key => $value) {
            $type = is_bool($value) ? 'boolean' : (is_array($value) ? 'json' : 'string');
            $values[$key] = [
                'value' => match ($type) {
                    'boolean' => $value ? '1' : '0',
                    'json' => json_encode($value),
                    default => (string) $value,
                },
                'type' => $type,
            ];
        }

        return $values;
    }
}
