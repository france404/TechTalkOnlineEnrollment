-- =============================================================================
-- DELETE specific selected data (run AFTER reviewing 01_select_specific_data.sql)
-- Database: techtalkonlineenrollment
--
-- SAFETY:
-- - Wrapped in a transaction — ROLLBACK if anything looks wrong
-- - Does NOT delete admin users (role = 'admin') even if listed
-- - Does NOT touch training_programs / system_settings / payment_channels
-- - Edit the INSERT INTO selected_* lists to match your SELECT preview
-- =============================================================================

START TRANSACTION;

-- ---------------------------------------------------------------------------
-- A) Same selection lists as in 01_select_specific_data.sql
-- ---------------------------------------------------------------------------
DROP TEMPORARY TABLE IF EXISTS selected_users;
CREATE TEMPORARY TABLE selected_users (
    id BIGINT UNSIGNED PRIMARY KEY
);

DROP TEMPORARY TABLE IF EXISTS selected_enrollments;
CREATE TEMPORARY TABLE selected_enrollments (
    id BIGINT UNSIGNED PRIMARY KEY
);

-- >>> EDIT THESE IDs (must match what you previewed) <<<
INSERT INTO selected_users (id) VALUES
    (2),
    (3),
    (4);

-- Optional: enrollment-only deletes (users kept)
-- INSERT INTO selected_enrollments (id) VALUES (1), (2);

INSERT IGNORE INTO selected_enrollments (id)
SELECT e.id
FROM enrollments e
INNER JOIN selected_users su ON su.id = e.user_id;

-- Guard: never delete admins
DELETE su
FROM selected_users su
INNER JOIN users u ON u.id = su.id
WHERE u.role = 'admin';

-- ---------------------------------------------------------------------------
-- B) Delete child rows first (explicit; cascades also exist on several FKs)
-- ---------------------------------------------------------------------------

-- Payments tied to selected enrollments
DELETE p
FROM payments p
INNER JOIN selected_enrollments se ON se.id = p.enrollment_id;

-- Enrollment requirements
DELETE er
FROM enrollment_requirements er
INNER JOIN selected_enrollments se ON se.id = er.enrollment_id;

-- Enrollments
DELETE e
FROM enrollments e
INNER JOIN selected_enrollments se ON se.id = e.id;

-- Activity logs for selected users
DELETE al
FROM activity_logs al
INNER JOIN selected_users su ON su.id = al.user_id;

-- Notifications for selected users (morphs / notifiable)
DELETE n
FROM notifications n
INNER JOIN selected_users su ON su.id = n.notifiable_id
WHERE n.notifiable_type LIKE '%User%';

-- User avatars (CASCADE from users also covers this)
DELETE ua
FROM user_avatars ua
INNER JOIN selected_users su ON su.id = ua.user_id;

-- Applicant profiles (CASCADE from users also covers this)
DELETE ap
FROM applicant_profiles ap
INNER JOIN selected_users su ON su.id = ap.user_id;

-- Sessions for those users
DELETE s
FROM sessions s
INNER JOIN selected_users su ON su.id = s.user_id;

-- Finally users (non-admin only)
DELETE u
FROM users u
INNER JOIN selected_users su ON su.id = u.id
WHERE u.role <> 'admin';

-- ---------------------------------------------------------------------------
-- C) Verify remaining counts
-- ---------------------------------------------------------------------------
SELECT 'users' AS table_name, COUNT(*) AS remaining FROM users
UNION ALL SELECT 'applicant_profiles', COUNT(*) FROM applicant_profiles
UNION ALL SELECT 'enrollments', COUNT(*) FROM enrollments
UNION ALL SELECT 'payments', COUNT(*) FROM payments
UNION ALL SELECT 'activity_logs', COUNT(*) FROM activity_logs;

-- Inspect remaining applicants/admins
SELECT id, role, email, first_name, last_name FROM users ORDER BY id;

-- ---------------------------------------------------------------------------
-- D) Commit or undo
-- ---------------------------------------------------------------------------
-- If counts look correct:
COMMIT;

-- If something is wrong, run this INSTEAD of COMMIT (comment COMMIT above):
-- ROLLBACK;
