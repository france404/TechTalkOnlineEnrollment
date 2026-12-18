-- =============================================================================
-- DELETE ALL application data except the admin account(s)
-- Database: techtalkonlineenrollment
-- Engine: MariaDB (XAMPP)
--
-- HOW TO RUN (pick one):
-- A) Double-click / run: Accounts\DatabaseScript\run_delete_all_data.bat
-- B) DBeaver: reconnect localhost first (allowMultiQueries is now enabled),
--    select database techtalkonlineenrollment, then press Alt+X
--    or Ctrl+Enter after reconnect.
--    Ctrl+Enter WITHOUT allowMultiQueries fails with 1064 near the 2nd statement.
-- C) After wipe, restore seeder defaults:
--      php artisan db:seed
--
-- SAFETY:
-- - Does NOT drop tables
-- - Does NOT delete rows from `migrations`
-- - Does NOT delete users with role = 'admin'
-- - Keeps each remaining admin's avatar file rows, if any
-- - Does NOT touch phpMyAdmin (`phpmyadmin` database)
-- - Does NOT touch `techtalkonlineenrollment_testing`
-- - TRUNCATE resets AUTO_INCREMENT to 1 on wiped tables
--
-- Seeder tables wiped here (refill with php artisan db:seed):
-- - system_settings      (SystemSettingsSeeder)
-- - payment_channels     (PaymentChannelSeeder)
-- - training_programs    (TrainingProgramSeeder)
-- - course_modules       (TrainingProgramSeeder)
-- - training_batches     (TrainingProgramSeeder)
-- - announcements        (AnnouncementSeeder)
-- - achievements         (AchievementSeeder)
-- AdminUserSeeder keeps / restores the admin via updateOrCreate
-- =============================================================================

-- Select database techtalkonlineenrollment in the DBeaver dropdown before running.
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------------
-- A) Transactional / user-generated data
-- ---------------------------------------------------------------------------
TRUNCATE TABLE `activity_logs`;
TRUNCATE TABLE `announcements`;
TRUNCATE TABLE `applicant_profiles`;
TRUNCATE TABLE `certificates`;
TRUNCATE TABLE `certificate_batches`;
TRUNCATE TABLE `testimonials`;
TRUNCATE TABLE `enrollment_requirements`;
TRUNCATE TABLE `enrollments`;
TRUNCATE TABLE `notifications`;
TRUNCATE TABLE `password_reset_tokens`;
TRUNCATE TABLE `payments`;
TRUNCATE TABLE `sessions`;

-- Keep admin profile photos; drop every other avatar / uploaded file
DELETE ua
FROM `user_avatars` ua
LEFT JOIN `users` u ON u.id = ua.user_id AND u.role = 'admin'
WHERE u.id IS NULL;

DELETE uf
FROM `uploaded_files` uf
LEFT JOIN `user_avatars` ua ON ua.uploaded_file_id = uf.id
WHERE ua.id IS NULL;

-- Keep every admin account; remove applicants and any other non-admin users
DELETE FROM `users`
WHERE `role` <> 'admin';

-- Next new user id continues after the remaining admin row(s)
SET @next_user_id := (
    SELECT IFNULL(MAX(`id`), 0) + 1
    FROM `users`
);
EXECUTE IMMEDIATE CONCAT('ALTER TABLE `users` AUTO_INCREMENT = ', @next_user_id);

-- ---------------------------------------------------------------------------
-- B) Catalog / settings wiped so php artisan db:seed can refill them
-- ---------------------------------------------------------------------------
TRUNCATE TABLE `course_modules`;
TRUNCATE TABLE `training_batches`;
TRUNCATE TABLE `training_locations`;
TRUNCATE TABLE `training_programs`;
TRUNCATE TABLE `achievements`;
TRUNCATE TABLE `sponsors`;
TRUNCATE TABLE `payment_channels`;
TRUNCATE TABLE `tools`;
TRUNCATE TABLE `system_settings`;

-- ---------------------------------------------------------------------------
-- C) Framework / queue / cache helpers (safe to clear)
-- ---------------------------------------------------------------------------
TRUNCATE TABLE `cache`;
TRUNCATE TABLE `cache_locks`;
TRUNCATE TABLE `jobs`;
TRUNCATE TABLE `job_batches`;
TRUNCATE TABLE `failed_jobs`;

-- Kept on purpose:
-- TRUNCATE TABLE `migrations`;
-- users with role = 'admin'

SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------------
-- D) Verify remaining counts (one result set; no per-table red markers)
--    Expect: users = admin only; seeder/data tables = 0; migrations kept
-- ---------------------------------------------------------------------------
SELECT
    t.TABLE_NAME AS table_name,
    t.TABLE_ROWS AS approx_remaining
FROM information_schema.TABLES t
WHERE t.TABLE_SCHEMA = 'techtalkonlineenrollment'
  AND t.TABLE_NAME IN (
      'users',
      'applicant_profiles',
      'enrollments',
      'payments',
      'certificates',
      'certificate_batches',
      'testimonials',
      'activity_logs',
      'sessions',
      'announcements',
      'achievements',
      'payment_channels',
      'training_programs',
      'course_modules',
      'training_batches',
      'training_locations',
      'tools',
      'system_settings',
      'sponsors',
      'migrations'
  )
ORDER BY t.TABLE_NAME;

SELECT COUNT(*) AS admin_users
FROM `users`
WHERE `role` = 'admin';

SELECT `id`, `email`, `role`, `status`
FROM `users`
ORDER BY `id`;

-- ---------------------------------------------------------------------------
-- E) After this script
-- ---------------------------------------------------------------------------
-- Admin login is unchanged (email + current password are kept).
--
-- Restore catalog / settings / defaults from seeders:
--   php artisan db:seed
--
-- That runs:
--   AdminUserSeeder, SystemSettingsSeeder, PaymentChannelSeeder,
--   TrainingProgramSeeder, AnnouncementSeeder, AchievementSeeder
--
-- Note: AdminUserSeeder uses updateOrCreate, so re-seeding will also
-- reset the default admin password back to TechTalk@2026.
