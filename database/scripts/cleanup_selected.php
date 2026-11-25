<?php

/**
 * Interactive / CLI cleanup for specific DB rows.
 *
 * Usage (from project root):
 *   php database/scripts/cleanup_selected.php --list
 *   php database/scripts/cleanup_selected.php --user-ids=2,3,4
 *   php database/scripts/cleanup_selected.php --enrollment-ids=1,2
 *   php database/scripts/cleanup_selected.php --user-ids=2,3 --force
 *
 * Default is dry-run (SELECT/preview only). Pass --force to delete.
 */

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$options = getopt('', ['list', 'user-ids:', 'enrollment-ids:', 'force', 'help']);

if (isset($options['help']) || ($argc === 1)) {
    echo <<<TXT
Cleanup selected TechTalk enrollment data

  --list                     Show users / enrollments / payments
  --user-ids=2,3,4           Select users (and their enrollments/payments)
  --enrollment-ids=1,2       Select enrollments only (users kept)
  --force                    Actually DELETE (otherwise dry-run)
  --help                     Show this help

Examples:
  php database/scripts/cleanup_selected.php --list
  php database/scripts/cleanup_selected.php --user-ids=2,3,4
  php database/scripts/cleanup_selected.php --user-ids=2,3,4 --force

TXT;
    exit(0);
}

if (isset($options['list'])) {
    echo "=== USERS ===\n";
    foreach (DB::table('users')->orderBy('id')->get(['id', 'role', 'email', 'first_name', 'last_name']) as $u) {
        echo "{$u->id}\t{$u->role}\t{$u->email}\t{$u->first_name} {$u->last_name}\n";
    }

    echo "\n=== ENROLLMENTS ===\n";
    foreach (DB::table('enrollments')->orderBy('id')->get(['id', 'user_id', 'reference_number', 'status', 'payment_status']) as $e) {
        echo "{$e->id}\tuser:{$e->user_id}\t{$e->reference_number}\t{$e->status}\t{$e->payment_status}\n";
    }

    echo "\n=== PAYMENTS ===\n";
    foreach (DB::table('payments')->orderBy('id')->get(['id', 'enrollment_id', 'amount', 'status']) as $p) {
        echo "{$p->id}\tenrollment:{$p->enrollment_id}\t{$p->amount}\t{$p->status}\n";
    }

    exit(0);
}

$userIds = parseIds($options['user-ids'] ?? '');
$enrollmentIds = parseIds($options['enrollment-ids'] ?? '');
$force = isset($options['force']);

if ($userIds === [] && $enrollmentIds === []) {
    fwrite(STDERR, "Provide --user-ids and/or --enrollment-ids (or use --list).\n");
    exit(1);
}

// Never allow admin deletion
$adminIds = DB::table('users')->where('role', 'admin')->pluck('id')->all();
$userIds = array_values(array_diff($userIds, $adminIds));

if ($userIds !== []) {
    $fromUsers = DB::table('enrollments')->whereIn('user_id', $userIds)->pluck('id')->all();
    $enrollmentIds = array_values(array_unique(array_merge($enrollmentIds, $fromUsers)));
}

$preview = [
    'users' => $userIds === [] ? 0 : DB::table('users')->whereIn('id', $userIds)->where('role', '<>', 'admin')->count(),
    'applicant_profiles' => $userIds === [] ? 0 : DB::table('applicant_profiles')->whereIn('user_id', $userIds)->count(),
    'enrollments' => $enrollmentIds === [] ? 0 : DB::table('enrollments')->whereIn('id', $enrollmentIds)->count(),
    'payments' => $enrollmentIds === [] ? 0 : DB::table('payments')->whereIn('enrollment_id', $enrollmentIds)->count(),
    'enrollment_requirements' => $enrollmentIds === [] ? 0 : DB::table('enrollment_requirements')->whereIn('enrollment_id', $enrollmentIds)->count(),
    'activity_logs' => $userIds === [] ? 0 : DB::table('activity_logs')->whereIn('user_id', $userIds)->count(),
];

echo ($force ? "DELETE MODE\n" : "DRY-RUN (pass --force to delete)\n");
echo 'Selected user IDs: '.($userIds === [] ? '(none)' : implode(',', $userIds)).PHP_EOL;
echo 'Selected enrollment IDs: '.($enrollmentIds === [] ? '(none)' : implode(',', $enrollmentIds)).PHP_EOL;
echo "\nRows that would be affected:\n";
foreach ($preview as $table => $count) {
    echo "  {$table}: {$count}\n";
}

if ($userIds !== []) {
    echo "\nUsers:\n";
    foreach (DB::table('users')->whereIn('id', $userIds)->get(['id', 'role', 'email']) as $u) {
        echo "  #{$u->id} [{$u->role}] {$u->email}\n";
    }
}

if ($enrollmentIds !== []) {
    echo "\nEnrollments:\n";
    foreach (DB::table('enrollments')->whereIn('id', $enrollmentIds)->get(['id', 'user_id', 'reference_number', 'status']) as $e) {
        echo "  #{$e->id} user:{$e->user_id} {$e->reference_number} ({$e->status})\n";
    }
}

if (! $force) {
    echo "\nNo rows deleted. Re-run with --force to apply.\n";
    exit(0);
}

DB::transaction(function () use ($userIds, $enrollmentIds): void {
    if ($enrollmentIds !== []) {
        DB::table('payments')->whereIn('enrollment_id', $enrollmentIds)->delete();
        DB::table('enrollment_requirements')->whereIn('enrollment_id', $enrollmentIds)->delete();
        DB::table('enrollments')->whereIn('id', $enrollmentIds)->delete();
    }

    if ($userIds !== []) {
        DB::table('activity_logs')->whereIn('user_id', $userIds)->delete();
        DB::table('notifications')
            ->whereIn('notifiable_id', $userIds)
            ->where('notifiable_type', 'like', '%User%')
            ->delete();
        DB::table('user_avatars')->whereIn('user_id', $userIds)->delete();
        DB::table('applicant_profiles')->whereIn('user_id', $userIds)->delete();
        DB::table('sessions')->whereIn('user_id', $userIds)->delete();
        DB::table('users')->whereIn('id', $userIds)->where('role', '<>', 'admin')->delete();
    }
});

echo "\nDeleted successfully.\n";

/**
 * @return list<int>
 */
function parseIds(string $raw): array
{
    if (trim($raw) === '') {
        return [];
    }

    $ids = [];
    foreach (explode(',', $raw) as $part) {
        $part = trim($part);
        if ($part !== '' && ctype_digit($part)) {
            $ids[] = (int) $part;
        }
    }

    return array_values(array_unique($ids));
}
