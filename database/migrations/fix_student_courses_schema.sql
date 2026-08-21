-- Align student_courses with admission module while keeping enrollment_id as PK.
-- Source dump PK: enrollment_id (NOT student_course_id)
-- Dump columns: enrollment_id, student_id, course_id, semester, enrollment_date, status

USE field_training_system;

-- Add semester_id for proper joins with semesters / course_offerings
SET @has_semester_id := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'student_courses'
    AND COLUMN_NAME = 'semester_id'
);
SET @sql := IF(@has_semester_id = 0,
  'ALTER TABLE student_courses ADD COLUMN semester_id INT(11) NULL AFTER course_id',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Grades used by admission records/grades screens
SET @has_final_grade := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'student_courses'
    AND COLUMN_NAME = 'final_grade'
);
SET @sql := IF(@has_final_grade = 0,
  'ALTER TABLE student_courses ADD COLUMN final_grade DECIMAL(5,2) NULL AFTER status',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has_grade_letter := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'student_courses'
    AND COLUMN_NAME = 'grade_letter'
);
SET @sql := IF(@has_grade_letter = 0,
  'ALTER TABLE student_courses ADD COLUMN grade_letter VARCHAR(5) NULL AFTER final_grade',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Backfill semester_id from numeric semester values (e.g. '1')
UPDATE student_courses
SET semester_id = CAST(semester AS UNSIGNED)
WHERE semester_id IS NULL
  AND semester REGEXP '^[0-9]+$'
  AND CAST(semester AS UNSIGNED) > 0;

-- Sync legacy semester text from semester_id when empty
UPDATE student_courses
SET semester = CAST(semester_id AS CHAR)
WHERE semester_id IS NOT NULL
  AND (semester IS NULL OR semester = '');

-- Helpful uniqueness for registration
SET @has_uk := (
  SELECT COUNT(*) FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'student_courses'
    AND INDEX_NAME = 'uk_student_course_semester'
);
SET @sql := IF(@has_uk = 0,
  'ALTER TABLE student_courses ADD UNIQUE KEY uk_student_course_semester (student_id, course_id, semester_id)',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
