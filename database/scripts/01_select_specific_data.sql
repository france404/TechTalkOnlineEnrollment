-- =============================================================================
-- SELECT preview: specific rows you may want to delete
-- Database: techtalkonlineenrollment
--
-- How to use:
-- 1. Edit the INSERT INTO selected_* VALUES (...) lists below
-- 2. Run this whole file in MySQL / HeidiSQL / TablePlus / phpMyAdmin
-- 3. Review the result sets BEFORE running 02_delete_specific_data.sql
-- =============================================================================

-- ---------------------------------------------------------------------------
-- A) Choose what to target (edit these ID lists)
-- ---------------------------------------------------------------------------
DROP TEMPORARY TABLE IF EXISTS selected_users;
CREATE TEMPORARY TABLE selected_users (
    id BIGINT UNSIGNED PRIMARY KEY
);

DROP TEMPORARY TABLE IF EXISTS selected_enrollments;
CREATE TEMPORARY TABLE selected_enrollments (
    id BIGINT UNSIGNED PRIMARY KEY
);

-- Example: delete applicants with IDs 2,3,4  (keep admin id=1)
INSERT INTO selected_users (id) VALUES
    (2),
    (3),
    (4);
-- Add more: (5), (6), (7), (8);

-- Example: OR target specific enrollments (leave empty if using users only)
-- INSERT INTO selected_enrollments (id) VALUES (1), (2);

-- Expand: if you selected users, also mark their enrollments
INSERT IGNORE INTO selected_enrollments (id)
SELECT e.id
FROM enrollments e
INNER JOIN selected_users su ON su.id = e.user_id;

-- ---------------------------------------------------------------------------
-- B) Preview selected users
-- ---------------------------------------------------------------------------
SELECT
    u.id,
    u.role,
    u.email,
    u.first_name,
    u.last_name,
    u.created_at
FROM users u
INNER JOIN selected_users su ON su.id = u.id
ORDER BY u.id;

-- ---------------------------------------------------------------------------
-- C) Preview related applicant profiles
-- ---------------------------------------------------------------------------
SELECT
    ap.id AS profile_id,
    ap.user_id,
    u.email,
    ap.region,
    ap.created_at
FROM applicant_profiles ap
INNER JOIN selected_users su ON su.id = ap.user_id
LEFT JOIN users u ON u.id = ap.user_id
ORDER BY ap.id;

-- ---------------------------------------------------------------------------
-- D) Preview enrollments that will be removed
-- ---------------------------------------------------------------------------
SELECT
    e.id AS enrollment_id,
    e.user_id,
    u.email,
    e.reference_number,
    e.status,
    e.payment_status,
    e.training_program_id,
    e.created_at
FROM enrollments e
INNER JOIN selected_enrollments se ON se.id = e.id
LEFT JOIN users u ON u.id = e.user_id
ORDER BY e.id;

-- ---------------------------------------------------------------------------
-- E) Preview payments that will be removed
-- ---------------------------------------------------------------------------
SELECT
    p.id AS payment_id,
    p.enrollment_id,
    e.reference_number,
    p.amount,
    p.status,
    p.created_at
FROM payments p
INNER JOIN selected_enrollments se ON se.id = p.enrollment_id
LEFT JOIN enrollments e ON e.id = p.enrollment_id
ORDER BY p.id;

-- ---------------------------------------------------------------------------
-- F) Preview enrollment requirements / uploaded files linked to those enrollments
-- ---------------------------------------------------------------------------
SELECT
    er.id AS requirement_id,
    er.enrollment_id,
    er.requirement_type,
    er.uploaded_file_id,
    er.created_at
FROM enrollment_requirements er
INNER JOIN selected_enrollments se ON se.id = er.enrollment_id
ORDER BY er.id;

-- ---------------------------------------------------------------------------
-- G) Preview activity logs for selected users
-- ---------------------------------------------------------------------------
SELECT
    al.id,
    al.user_id,
    al.action,
    al.subject_type,
    al.subject_id,
    al.created_at
FROM activity_logs al
INNER JOIN selected_users su ON su.id = al.user_id
ORDER BY al.id;

-- ---------------------------------------------------------------------------
-- H) Row-count summary (what would be affected)
-- ---------------------------------------------------------------------------
SELECT 'users' AS table_name, COUNT(*) AS rows_to_delete FROM selected_users
UNION ALL
SELECT 'applicant_profiles', COUNT(*)
FROM applicant_profiles ap INNER JOIN selected_users su ON su.id = ap.user_id
UNION ALL
SELECT 'enrollments', COUNT(*) FROM selected_enrollments
UNION ALL
SELECT 'payments', COUNT(*)
FROM payments p INNER JOIN selected_enrollments se ON se.id = p.enrollment_id
UNION ALL
SELECT 'enrollment_requirements', COUNT(*)
FROM enrollment_requirements er INNER JOIN selected_enrollments se ON se.id = er.enrollment_id
UNION ALL
SELECT 'activity_logs (by user)', COUNT(*)
FROM activity_logs al INNER JOIN selected_users su ON su.id = al.user_id;

-- ---------------------------------------------------------------------------
-- I) Helper selects (optional filters — uncomment one block to explore)
-- ---------------------------------------------------------------------------

-- All applicants (no admin):
-- SELECT id, email, first_name, last_name, created_at
-- FROM users
-- WHERE role = 'applicant'
-- ORDER BY id;

-- Enrollments by status:
-- SELECT id, user_id, reference_number, status, payment_status
-- FROM enrollments
-- WHERE status = 'under_review'
-- ORDER BY id;

-- Enrollments by reference number:
-- SELECT id, user_id, reference_number, status
-- FROM enrollments
-- WHERE reference_number IN ('TT-MOCK-V4SGNTAV', 'TT-MOCK-HWABCTSN');

-- Users by email:
-- SELECT id, role, email, first_name, last_name
-- FROM users
-- WHERE email IN (
--     'fstehr@example.net',
--     'franceybanez288@gmail.com'
-- );
