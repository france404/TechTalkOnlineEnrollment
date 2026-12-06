-- =============================================================================
-- DELETE ALL application data (keeps table structure + migrations)
-- Database: TechTalkOnlineEnrollment
--
-- How to use:
-- 1. Backup first if you need any of the current rows
-- 2. Run this whole file in MySQL / HeidiSQL / TablePlus / phpMyAdmin
-- 3. Re-seed baseline data:
--      php artisan db:seed
--
-- SAFETY:
-- - Does NOT drop tables
-- - Does NOT delete rows from `migrations`
-- - Does NOT touch phpMyAdmin (`pma__*`) tables
-- - TRUNCATE resets AUTO_INCREMENT to 1
-- =============================================================================

SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------------
-- A) Transactional / user-generated data
-- ---------------------------------------------------------------------------
TRUNCATE TABLE `activity_logs`;
TRUNCATE TABLE `announcements`;
TRUNCATE TABLE `applicant_profiles`;
TRUNCATE TABLE `enrollment_requirements`;
TRUNCATE TABLE `enrollments`;
TRUNCATE TABLE `notifications`;
TRUNCATE TABLE `password_reset_tokens`;
TRUNCATE TABLE `payments`;
TRUNCATE TABLE `sessions`;
TRUNCATE TABLE `uploaded_files`;
TRUNCATE TABLE `user_avatars`;
TRUNCATE TABLE `users`;

-- ---------------------------------------------------------------------------
-- B) Training / catalog data
-- ---------------------------------------------------------------------------
TRUNCATE TABLE `course_modules`;
TRUNCATE TABLE `training_batches`;
TRUNCATE TABLE `training_locations`;
TRUNCATE TABLE `training_programs`;
TRUNCATE TABLE `achievements`;
TRUNCATE TABLE `sponsors`;
TRUNCATE TABLE `payment_channels`;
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

SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------------
-- D) Verify remaining counts (expect 0 on data tables; migrations kept)
-- ---------------------------------------------------------------------------
SELECT 'users' AS table_name, COUNT(*) AS remaining FROM users
UNION ALL SELECT 'applicant_profiles', COUNT(*) FROM applicant_profiles
UNION ALL SELECT 'enrollments', COUNT(*) FROM enrollments
UNION ALL SELECT 'payments', COUNT(*) FROM payments
UNION ALL SELECT 'activity_logs', COUNT(*) FROM activity_logs
UNION ALL SELECT 'sessions', COUNT(*) FROM sessions
UNION ALL SELECT 'system_settings', COUNT(*) FROM system_settings
UNION ALL SELECT 'sponsors', COUNT(*) FROM sponsors
UNION ALL SELECT 'migrations', COUNT(*) FROM migrations;

-- ---------------------------------------------------------------------------
-- E) After this script
-- ---------------------------------------------------------------------------
-- Restore admin + defaults:
--   php artisan db:seed
--
-- Or seed only the admin:
--   php artisan db:seed --class=AdminUserSeeder
