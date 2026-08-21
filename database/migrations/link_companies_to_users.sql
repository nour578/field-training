-- Link company accounts (users.role=institution) to companies.company_id
USE field_training_system;

SET @has_user_id := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'companies'
    AND COLUMN_NAME = 'user_id'
);
SET @sql := IF(@has_user_id = 0,
  'ALTER TABLE companies ADD COLUMN user_id INT(11) NULL UNIQUE AFTER company_id',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Link by matching company email to user email
UPDATE companies c
INNER JOIN users u ON LOWER(u.email) = LOWER(c.email)
SET c.user_id = u.user_id
WHERE c.user_id IS NULL
  AND u.role IN ('institution', 'company');

-- Ensure every institution profile has a matching company row (for training_requests.company_id)
INSERT INTO companies (company_name, field, address, phone, email, status, user_id, created_at)
SELECT
  i.institution_name,
  i.institution_type,
  i.address,
  i.phone,
  i.email,
  'active',
  i.user_id,
  NOW()
FROM institutions i
WHERE i.user_id IS NOT NULL
  AND NOT EXISTS (
    SELECT 1 FROM companies c
    WHERE c.user_id = i.user_id
       OR (c.email IS NOT NULL AND LOWER(c.email) = LOWER(i.email))
  );

-- Link existing companies to institution users by email if still unlinked
UPDATE companies c
INNER JOIN institutions i ON LOWER(i.email) = LOWER(c.email)
SET c.user_id = i.user_id
WHERE c.user_id IS NULL
  AND i.user_id IS NOT NULL;

-- Orphan institution-role users without institution/company profile
INSERT INTO companies (company_name, email, status, user_id, created_at)
SELECT
  COALESCE(NULLIF(u.full_name, ''), CONCAT('شركة-', u.user_id)),
  u.email,
  'active',
  u.user_id,
  NOW()
FROM users u
WHERE u.role IN ('institution', 'company')
  AND NOT EXISTS (SELECT 1 FROM companies c WHERE c.user_id = u.user_id);
