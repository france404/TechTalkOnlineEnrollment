<?php

namespace App\Support;

class Breadcrumbs
{
    /**
     * Build a breadcrumb trail for the current request.
     *
     * @return list<array{label: string, url: string|null}>
     */
    public static function forRequest(?string $pageTitle = null): array
    {
        $routeName = request()->route()?->getName();

        if ($routeName === null) {
            return self::trail([], 'admin.dashboard', 'Dashboard', $pageTitle ?? 'Page');
        }

        if (str_starts_with($routeName, 'admin.')) {
            return self::resolveAdmin($routeName, $pageTitle);
        }

        if (str_starts_with($routeName, 'applicant.')) {
            return self::resolveApplicant($routeName, $pageTitle);
        }

        return [['label' => $pageTitle ?? 'Page', 'url' => null]];
    }

    /**
     * @return list<array{label: string, url: string|null}>
     */
    private static function resolveAdmin(string $routeName, ?string $pageTitle): array
    {
        $home = 'admin.dashboard';
        $homeLabel = 'Dashboard';
        $current = $pageTitle ?? self::adminDefaultTitles()[$routeName] ?? 'Page';

        if ($routeName === $home) {
            return [['label' => $current, 'url' => null]];
        }

        $parents = self::adminParents()[$routeName] ?? null;

        if ($parents === null) {
            return self::trail([], $home, $homeLabel, $current);
        }

        return self::trail($parents, $home, $homeLabel, $current);
    }

    /**
     * @return list<array{label: string, url: string|null}>
     */
    private static function resolveApplicant(string $routeName, ?string $pageTitle): array
    {
        $home = 'applicant.dashboard';
        $homeLabel = 'Home';
        $current = $pageTitle ?? self::applicantDefaultTitles()[$routeName] ?? 'Page';

        if ($routeName === $home) {
            return [['label' => $current, 'url' => null]];
        }

        $parents = self::applicantParents()[$routeName] ?? null;

        if ($parents === null) {
            return self::trail([], $home, $homeLabel, $current);
        }

        return self::trail($parents, $home, $homeLabel, $current);
    }

    /**
     * @param  list<array{0: string, 1: string}>  $parents  [label, routeName]
     * @return list<array{label: string, url: string|null}>
     */
    private static function trail(array $parents, string $homeRoute, string $homeLabel, string $currentLabel): array
    {
        $items = [
            ['label' => $homeLabel, 'url' => route($homeRoute)],
        ];

        foreach ($parents as [$label, $routeName]) {
            $items[] = [
                'label' => $label,
                'url' => route($routeName),
            ];
        }

        $items[] = ['label' => $currentLabel, 'url' => null];

        return $items;
    }

    /**
     * Parent crumbs after Dashboard (current page is appended separately).
     *
     * @return array<string, list<array{0: string, 1: string}>>
     */
    private static function adminParents(): array
    {
        return [
            'admin.notifications' => [],
            'admin.profile' => [],
            'admin.settings' => [],
            'admin.logs.index' => [],
            'admin.qr-codes.index' => [],
            'admin.tools.index' => [],
            'admin.tools.create' => [['Tools', 'admin.tools.index']],
            'admin.tools.edit' => [['Tools', 'admin.tools.index']],
            'admin.achievements.index' => [],
            'admin.reports.index' => [],

            'admin.applicants.index' => [],
            'admin.applicants.show' => [['Applicants', 'admin.applicants.index']],
            'admin.applicants.edit' => [['Applicants', 'admin.applicants.index']],

            'admin.enrollments.index' => [],
            'admin.enrollments.show' => [['Enrollments', 'admin.enrollments.index']],

            'admin.programs.index' => [],
            'admin.programs.create' => [['Training Programs', 'admin.programs.index']],
            'admin.programs.edit' => [['Training Programs', 'admin.programs.index']],

            'admin.batches.index' => [],
            'admin.batches.create' => [['Batches & Schedules', 'admin.batches.index']],
            'admin.batches.edit' => [['Batches & Schedules', 'admin.batches.index']],
            'admin.schedules.index' => [],

            'admin.batches-location.enrolled-students' => [],
            'admin.batches-location.locations.index' => [],
            'admin.batches-location.locations.create' => [['Location', 'admin.batches-location.locations.index']],
            'admin.batches-location.locations.edit' => [['Location', 'admin.batches-location.locations.index']],

            'admin.certificates.index' => [],
            'admin.certificates.create' => [['Certificates Training', 'admin.certificates.index']],
            'admin.certificates.show' => [['Certificates Training', 'admin.certificates.index']],

            'admin.testimonials.index' => [],
            'admin.announcements.index' => [],
            'admin.announcements.create' => [['Announcements', 'admin.announcements.index']],
            'admin.announcements.edit' => [['Announcements', 'admin.announcements.index']],

            'admin.users.index' => [],
            'admin.users.create' => [['Users', 'admin.users.index']],
            'admin.users.edit' => [['Users', 'admin.users.index']],

            'admin.testing.index' => [],
            'admin.testing.email-outbox' => [['Testing', 'admin.testing.index']],
            'admin.testing.mock-data' => [['Testing', 'admin.testing.index']],
        ];
    }

    /**
     * @return array<string, list<array{0: string, 1: string}>>
     */
    private static function applicantParents(): array
    {
        return [
            'applicant.notifications' => [],
            'applicant.programs' => [],
            'applicant.schedules' => [],
            'applicant.certificates' => [],
            'applicant.testimonial' => [],
            'applicant.certificates.show' => [['Certificates', 'applicant.certificates']],
            'applicant.profile' => [],
            'applicant.password' => [['My Profile', 'applicant.profile']],

            'applicant.enrollments.index' => [],
            'applicant.enrollments.show' => [['My Enrollment', 'applicant.enrollments.index']],
            'applicant.enrollments.confirmation' => [['My Enrollment', 'applicant.enrollments.index']],

            'applicant.enrollment.start' => [],
            'applicant.enrollment.create' => [['Enrollment', 'applicant.enrollment.start']],
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function adminDefaultTitles(): array
    {
        return [
            'admin.dashboard' => 'Dashboard',
            'admin.notifications' => 'Notifications',
            'admin.profile' => 'Profile',
            'admin.settings' => 'Website Settings',
            'admin.logs.index' => 'Activity Logs',
            'admin.qr-codes.index' => 'QR Code Generator',
            'admin.tools.index' => 'Tools',
            'admin.tools.create' => 'New Tool',
            'admin.achievements.index' => 'Achievements Carousel',
            'admin.reports.index' => 'Reports',
            'admin.applicants.index' => 'Applicants',
            'admin.enrollments.index' => 'Enrollments',
            'admin.programs.index' => 'Training Programs',
            'admin.programs.create' => 'New Training Program',
            'admin.batches.index' => 'Batches & Schedules',
            'admin.batches.create' => 'New Batch',
            'admin.schedules.index' => 'Batches & Schedules',
            'admin.batches-location.enrolled-students' => 'Enrolled Students',
            'admin.batches-location.locations.index' => 'Location',
            'admin.batches-location.locations.create' => 'New Location',
            'admin.certificates.index' => 'Certificates Training',
            'admin.certificates.create' => 'New Certificate Batch',
            'admin.testimonials.index' => 'Testimonials',
            'admin.announcements.index' => 'Announcements',
            'admin.announcements.create' => 'New Announcement',
            'admin.users.index' => 'Users',
            'admin.users.create' => 'New User',
            'admin.testing.index' => 'Testing',
            'admin.testing.email-outbox' => 'Email outbox',
            'admin.testing.mock-data' => 'Mock data',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function applicantDefaultTitles(): array
    {
        return [
            'applicant.dashboard' => 'Dashboard',
            'applicant.notifications' => 'Notifications',
            'applicant.programs' => 'Training Programs',
            'applicant.schedules' => 'My Schedule',
            'applicant.certificates' => 'Certificates',
            'applicant.testimonial' => 'Testimonial',
            'applicant.profile' => 'My Profile',
            'applicant.password' => 'Change Password',
            'applicant.enrollments.index' => 'My Enrollment',
            'applicant.enrollments.confirmation' => 'Application Submitted',
            'applicant.enrollment.start' => 'Enrollment',
            'applicant.enrollment.create' => 'Enrollment',
        ];
    }
}
