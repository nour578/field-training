-- Repair historical institution→company trainee links.
-- attendance.institution_id used to store institutions.institution_id.
-- After multi-tenant scoping, trainees must appear via training_requests / training_assignments.company_id.

INSERT INTO training_assignments (student_id, company_id, status, created_at)
SELECT DISTINCT a.student_id, c.company_id, 'active', NOW()
FROM attendance a
INNER JOIN institutions i ON i.institution_id = a.institution_id
INNER JOIN companies c ON c.user_id = i.user_id
WHERE a.institution_id IS NOT NULL
  AND a.student_id IS NOT NULL
  AND c.company_id IS NOT NULL
  AND NOT EXISTS (
      SELECT 1 FROM training_assignments ta
      WHERE ta.student_id = a.student_id AND ta.company_id = c.company_id
  )
  AND NOT EXISTS (
      SELECT 1 FROM training_requests tr
      WHERE tr.student_id = a.student_id AND tr.company_id = c.company_id
  );

INSERT INTO training_requests (student_id, company_id, opportunity_id, status, application_date, notes, created_at)
SELECT DISTINCT a.student_id, c.company_id, 0, 'approved', CURDATE(), 'ربط تاريخي من سجلات الحضور', NOW()
FROM attendance a
INNER JOIN institutions i ON i.institution_id = a.institution_id
INNER JOIN companies c ON c.user_id = i.user_id
WHERE a.institution_id IS NOT NULL
  AND NOT EXISTS (
      SELECT 1 FROM training_requests tr
      WHERE tr.student_id = a.student_id AND tr.company_id = c.company_id
  );
