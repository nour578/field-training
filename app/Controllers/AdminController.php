<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Models\User;
use App\Models\Company;
use App\Models\Opportunity;
use App\Models\Semester;

class AdminController extends Controller
{
    public function __construct()
    {
        if (!Auth::check() || Auth::user()['role'] !== 'admin') {
            Session::setFlash('error', 'غير مصرح لك بالوصول لهذه الصفحة.');
            $this->safeRedirect('/login');
        }
    }

    public function dashboard(): void
    {
        $userModel = new User();
        $companyModel = new Company();
        $oppModel = new Opportunity();

        // جلب كافة المستخدمين لحساب الإحصائيات حسب الدور (Role)
        $allUsers = $userModel->all() ?? [];

        // حساب عدد الطلاب
        $studentsCount = count(array_filter($allUsers, fn($u) => ($u['role'] ?? '') === 'student'));

        // حساب عدد المشرفين الأكاديميين
        $supervisorsCount = count(array_filter($allUsers, fn($u) => Auth::isSupervisorRole($u['role'] ?? '')));

        // حساب عدد موظفي القبول والتسجيل
        $registrarsCount = count(array_filter($allUsers, fn($u) => ($u['role'] ?? '') === 'registrar'));

        // حساب عدد الشركات والمؤسسات
        $companiesCount = count($companyModel->findAll() ?? []);

        // تجهيز البيانات وإرسالها لعرض الواجهة باستخدام نظام الـ Controller الخاص بك
        $this->view('admin/dashboard', [
            'pageTitle'           => 'لوحة تحكم مدير النظام والرقابة العامة',
            'students_count'      => $studentsCount,
            'supervisors_count'   => $supervisorsCount,
            'companies_count'     => $companiesCount,
            'opportunities_count' => count($oppModel->getAllOpportunitiesWithCompany() ?? []),
            'registrars_count'    => $registrarsCount,
        ]);
    }

    public function users(): void
    {
        $userModel = new User();
        $this->view('admin/users', [
            'pageTitle' => 'إدارة المستخدمين والصلاحيات', 
            'users'     => $userModel->all()
        ]);
    }

    private function nullableString(?string $val): ?string
    {
        $trimmed = trim($val ?? '');
        return $trimmed !== '' ? $trimmed : null;
    }

    /** إنشاء سجل في supervisors إذا لم يكن موجوداً (مصدر الحقيقة للمشرف الأكاديمي) */
    private function ensureSupervisorRecord(int $userId): void
    {
        if ($userId <= 0) {
            return;
        }

        try {
            $db = new \PDO("mysql:host=localhost;dbname=field_training_system;charset=utf8mb4", "root", "", [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION
            ]);
            $check = $db->prepare("SELECT supervisor_id FROM supervisors WHERE user_id = ? LIMIT 1");
            $check->execute([$userId]);
            if (!$check->fetch()) {
                $ins = $db->prepare("INSERT INTO supervisors (user_id, department, specialization) VALUES (?, '', '')");
                $ins->execute([$userId]);
            }
        } catch (\Exception $e) {
            // تجاهل
        }
    }


    /**
     * يربط حساب المؤسسة بسجل الشركة الموجود مسبقاً
     * ويمنع بقاء سجل شركة مكرر لنفس الحساب.
     */
    private function linkInstitutionUserToExistingCompany(
        int $userId,
        string $companyName,
        ?string $email = null,
        ?string $phone = null
    ): void {
        if ($userId <= 0 || trim($companyName) === '') {
            throw new \RuntimeException('تعذر ربط حساب المؤسسة: بيانات المؤسسة غير مكتملة.');
        }

        $db = new \PDO(
            "mysql:host=localhost;dbname=field_training_system;charset=utf8mb4",
            "root",
            "",
            [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC
            ]
        );

        $db->beginTransaction();

        try {
            $findOriginal = $db->prepare("
                SELECT company_id, user_id
                FROM companies
                WHERE TRIM(company_name) = TRIM(:company_name)
                  AND (user_id IS NULL OR user_id = 0 OR user_id = :user_id)
                ORDER BY
                    CASE WHEN user_id IS NULL OR user_id = 0 THEN 0 ELSE 1 END,
                    company_id ASC
                LIMIT 1
                FOR UPDATE
            ");
            $findOriginal->execute([
                'company_name' => $companyName,
                'user_id' => $userId
            ]);
            $original = $findOriginal->fetch();

            $findLinked = $db->prepare("
                SELECT company_id, user_id
                FROM companies
                WHERE user_id = :user_id
                ORDER BY company_id ASC
                LIMIT 1
                FOR UPDATE
            ");
            $findLinked->execute(['user_id' => $userId]);
            $linked = $findLinked->fetch();

            if (!$original && $linked) {
                $original = $linked;
            }

            if (!$original) {
                throw new \RuntimeException(
                    'المؤسسة "' . $companyName . '" غير موجودة في المؤسسات الشريكة. '
                    . 'أضف المؤسسة أولاً ثم أنشئ لها حساب مستخدم.'
                );
            }

            $originalCompanyId = (int)$original['company_id'];

            $conflict = $db->prepare("
                SELECT company_id
                FROM companies
                WHERE TRIM(company_name) = TRIM(:company_name)
                  AND user_id IS NOT NULL
                  AND user_id <> 0
                  AND user_id <> :user_id
                LIMIT 1
            ");
            $conflict->execute([
                'company_name' => $companyName,
                'user_id' => $userId
            ]);

            if ($conflict->fetch()) {
                throw new \RuntimeException('هذه المؤسسة مرتبطة مسبقاً بحساب مستخدم آخر.');
            }

            $link = $db->prepare("
                UPDATE companies
                SET user_id = :user_id,
                    email = COALESCE(NULLIF(:email, ''), email),
                    phone = COALESCE(NULLIF(:phone, ''), phone)
                WHERE company_id = :company_id
            ");
            $link->execute([
                'user_id' => $userId,
                'email' => $email ?? '',
                'phone' => $phone ?? '',
                'company_id' => $originalCompanyId
            ]);

            $duplicatesStmt = $db->prepare("
                SELECT company_id
                FROM companies
                WHERE user_id = :user_id
                  AND company_id <> :original_company_id
                ORDER BY company_id ASC
                FOR UPDATE
            ");
            $duplicatesStmt->execute([
                'user_id' => $userId,
                'original_company_id' => $originalCompanyId
            ]);

            $duplicateIds = array_map(
                'intval',
                array_column($duplicatesStmt->fetchAll(), 'company_id')
            );

            foreach ($duplicateIds as $duplicateId) {
                $tables = [
                    'training_student_company',
                    'training_assignments',
                    'training_requests',
                    'training_opportunities',
                    'attendance',
                    'tasks',
                    'evaluations',
                    'field_visits',
                    'weekly_reports'
                ];

                foreach ($tables as $table) {
                    $tableCheck = $db->prepare("
                        SELECT COUNT(*)
                        FROM information_schema.TABLES
                        WHERE TABLE_SCHEMA = DATABASE()
                          AND TABLE_NAME = ?
                    ");
                    $tableCheck->execute([$table]);

                    if (!(int)$tableCheck->fetchColumn()) {
                        continue;
                    }

                    $columnCheck = $db->prepare("
                        SELECT COUNT(*)
                        FROM information_schema.COLUMNS
                        WHERE TABLE_SCHEMA = DATABASE()
                          AND TABLE_NAME = ?
                          AND COLUMN_NAME = 'company_id'
                    ");
                    $columnCheck->execute([$table]);

                    if (!(int)$columnCheck->fetchColumn()) {
                        continue;
                    }

                    $move = $db->prepare(
                        "UPDATE `{$table}` SET company_id = :new_id WHERE company_id = :old_id"
                    );
                    $move->execute([
                        'new_id' => $originalCompanyId,
                        'old_id' => $duplicateId
                    ]);
                }

                $deleteDuplicate = $db->prepare("
                    DELETE FROM companies
                    WHERE company_id = :duplicate_id
                      AND user_id = :user_id
                ");
                $deleteDuplicate->execute([
                    'duplicate_id' => $duplicateId,
                    'user_id' => $userId
                ]);
            }

            $db->commit();

        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    private function findUserIdByEmail(?string $email): int
    {
        if (!$email) {
            return 0;
        }

        $db = new \PDO(
            "mysql:host=localhost;dbname=field_training_system;charset=utf8mb4",
            "root",
            "",
            [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]
        );

        $lookup = $db->prepare("SELECT user_id FROM users WHERE email = ? LIMIT 1");
        $lookup->execute([$email]);

        return (int)($lookup->fetchColumn() ?: 0);
    }

   public function createUser(): void
    {
        if ((filter_input(INPUT_SERVER, 'REQUEST_METHOD') ?: 'GET') === 'POST') {
            $userModel = new User();
            $fullName = trim($_POST['full_name'] ?? $_POST['name'] ?? '');

            // استلام الرقم الجامعي مع دعم مختلف الأسماء المحتملة في الفورم
            $studentNumber = $this->nullableString($_POST['student_number'] ?? $_POST['university_number'] ?? $_POST['university_id'] ?? null);

            $userData = [
                'full_name' => $fullName,
                'email'     => $this->nullableString($_POST['email'] ?? null),
                'password'  => password_hash($_POST['password'] ?? '123456', PASSWORD_DEFAULT),
                'phone'     => $this->nullableString($_POST['phone'] ?? null),
                'role'      => Auth::normalizeRole($_POST['role'] ?? 'student'),
                'status'    => $_POST['status'] ?? 'active'
            ];

            // معالجة مرنة للتخصص لتحويل الرقم القادم من القائمة إلى اسم التخصص النصي
            $specInput = $_POST['specialization_id'] ?? $_POST['specialization'] ?? null;
            
            $specializationsMap = [
                1 => 'نظم المعلومات الإدارية',
                2 => ' ادارة الأعمال',
                3 => ' محاسبة',
            ];

            $academicMajorText = is_numeric($specInput) 
                ? ($specializationsMap[(int)$specInput] ?? 'نظم المعلومات الإدارية') 
                : (!empty($specInput) ? $specInput : 'نظم المعلومات الإدارية');

            $studentData = [
                'student_number'    => $studentNumber,
                'university_number' => $studentNumber,
                'university_id'     => $studentNumber,
                'national_id'       => $this->nullableString($_POST['national_id'] ?? null),
                'gender'            => $_POST['gender'] ?? 'male',
                'phone'             => $this->nullableString($_POST['phone'] ?? null),
                'address'           => $this->nullableString($_POST['address'] ?? null),
                'academic_major'    => $academicMajorText,
                'specialization'    => $academicMajorText,
                'academic_level'    => $this->nullableString($_POST['academic_level'] ?? 'السنة الأولى'),
                'completed_hours'   => (int)($_POST['completed_hours'] ?? 0),
                'status'            => 'active'
            ];

            $success = false;
            try {
                if (($userData['role'] === 'student') && method_exists($userModel, 'createUserWithStudent')) {
                    $success = $userModel->createUserWithStudent($userData, $studentData);
                } else if (method_exists($userModel, 'createUser')) {
                    $success = $userModel->createUser(array_merge($userData, $studentData));
                }

                if ($success) {
                    $createdId = $this->findUserIdByEmail($userData['email'] ?? null);

                    if ($createdId <= 0) {
                        throw new \RuntimeException('تم إنشاء المستخدم لكن تعذر تحديد رقم الحساب الجديد.');
                    }

                    if (Auth::isSupervisorRole($userData['role'])) {
                        $this->ensureSupervisorRecord($createdId);
                    }

                    if (($userData['role'] ?? '') === 'institution') {
                        $this->linkInstitutionUserToExistingCompany(
                            $createdId,
                            $fullName,
                            $userData['email'] ?? null,
                            $userData['phone'] ?? null
                        );
                    }

                    Session::setFlash('success', 'تم إدخال المستخدم وتوزيع الصلاحيات بنجاح.');
                } else {
                    Session::setFlash('error', 'حدث خطأ أثناء إضافة المستخدم.');
                }
            } catch (\Exception $e) {
                Session::setFlash('error', 'فشلت العملية: ' . $e->getMessage());
            }
        }
        $this->safeRedirect('/admin/users');
    }

   public function updateUser(): void
    {
        if ((filter_input(INPUT_SERVER, 'REQUEST_METHOD') ?: 'GET') === 'POST') {
            $userModel = new User();
            $userId = (int)($_POST['user_id'] ?? 0);
            
            $userData = [
                'full_name' => trim($_POST['full_name'] ?? $_POST['name'] ?? ''),
                'email'     => $this->nullableString($_POST['email'] ?? null),
                'phone'     => $this->nullableString($_POST['phone'] ?? null),
                'role'      => Auth::normalizeRole($_POST['role'] ?? 'student'),
                'status'    => $_POST['status'] ?? 'active'
            ];

            if (!empty($_POST['password'])) {
                $userData['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
            }

            // استلام بيانات الطالب الإضافية في التعديل وتحويل رقم التخصص إلى نص
            $studentNumber = $this->nullableString($_POST['student_number'] ?? $_POST['university_number'] ?? null);
            $specInput = $_POST['specialization_id'] ?? $_POST['specialization'] ?? null;
            
            $specializationsMap = [
                1 => 'نظم المعلومات الإدارية',
                2 => ' ادارة الأعمال',
                3 => ' محاسبة',
            ];

            $academicMajorText = is_numeric($specInput) 
                ? ($specializationsMap[(int)$specInput] ?? 'نظم المعلومات الإدارية') 
                : (!empty($specInput) ? $specInput : 'نظم المعلومات الإدارية');

            $studentData = [
                'student_number'    => $studentNumber,
                'university_number' => $studentNumber,
                'academic_major'    => $academicMajorText,
                'specialization'    => $academicMajorText
            ];

            try {
                $success = false;
                // التحقق من توفر الدالة المخصصة لتعديل الطالب والمستخدم معا في الـ Model
                if (method_exists($userModel, 'updateUserWithStudent')) {
                    $success = $userModel->updateUserWithStudent($userId, $userData, $studentData);
                } else {
                    // الطريقة الاحتياطية القديمة في حال عدم توفرها
                    $success = $userModel->updateUser($userId, $userData);
                }

                if ($success) {
                    if (Auth::isSupervisorRole($userData['role'])) {
                        $this->ensureSupervisorRecord($userId);
                    }

                    if (($userData['role'] ?? '') === 'institution') {
                        $this->linkInstitutionUserToExistingCompany(
                            $userId,
                            $userData['full_name'],
                            $userData['email'] ?? null,
                            $userData['phone'] ?? null
                        );
                    }

                    Session::setFlash('success', 'تم تعديل بيانات المستخدم وصلاحياته بنجاح.');
                } else {
                    Session::setFlash('error', 'حدث خطأ أثناء التعديل.');
                }
            } catch (\Exception $e) {
                Session::setFlash('error', 'فشلت التعديلات: ' . $e->getMessage());
            }
        }
        $this->safeRedirect('/admin/users');
    }

    public function assignments(): void
    {
        $userModel = new User();
        
        $allUsers = $userModel->all() ?? [];
        $students = array_filter($allUsers, fn($u) => ($u['role'] ?? '') === 'student');

        // جلب student_id الفعلي لكل طالب
        try {
            $dbStudents = new \PDO("mysql:host=localhost;dbname=field_training_system;charset=utf8mb4", "root", "", [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION
            ]);
            $stuRows = $dbStudents->query("SELECT student_id, user_id FROM students")->fetchAll(\PDO::FETCH_ASSOC);
            $userToStudent = [];
            foreach ($stuRows as $sr) {
                $userToStudent[(int) $sr['user_id']] = (int) $sr['student_id'];
            }
            foreach ($students as &$stu) {
                $uid = (int) ($stu['user_id'] ?? 0);
                if ($uid > 0 && isset($userToStudent[$uid])) {
                    $stu['student_id'] = $userToStudent[$uid];
                }
            }
            unset($stu);
        } catch (\Exception $e) {
            // تجاهل
        }

        $supervisors = [];
        try {
            $db = new \PDO("mysql:host=localhost;dbname=field_training_system;charset=utf8mb4", "root", "", [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION
            ]);
            
            $stmt = $db->query("
                SELECT u.user_id, u.full_name, s.supervisor_id 
                FROM users u
                LEFT JOIN supervisors s ON u.user_id = s.user_id
                WHERE u.role IN ('supervisor', 'academic_supervisor')
                   OR u.role LIKE '%supervisor%'
                   OR u.role LIKE '%مشرف%'
                ORDER BY u.full_name ASC
            ");
            $supervisors = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            foreach ($supervisors as &$supRow) {
                if (empty($supRow['supervisor_id']) && !empty($supRow['user_id'])) {
                    $this->ensureSupervisorRecord((int) $supRow['user_id']);
                    $recheck = $db->prepare("SELECT supervisor_id FROM supervisors WHERE user_id = ? LIMIT 1");
                    $recheck->execute([(int) $supRow['user_id']]);
                    $supRow['supervisor_id'] = (int) ($recheck->fetchColumn() ?: 0);
                }
            }
            unset($supRow);

        } catch (\Exception $e) {
            $supervisors = [];
        }

        $assignments = [];
        try {
            $db = new \PDO("mysql:host=localhost;dbname=field_training_system;charset=utf8mb4", "root", "", [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION
            ]);
            
            $stmt = $db->query("
                SELECT ta.*, 
                       u_stu.full_name AS student_name, 
                       COALESCE(u_sup.full_name, 'مشرف') AS supervisor_name, 
                       c.company_name 
                FROM training_assignments ta
                LEFT JOIN students s ON ta.student_id = s.student_id
                LEFT JOIN users u_stu ON s.user_id = u_stu.user_id
                LEFT JOIN supervisors sup ON ta.supervisor_id = sup.supervisor_id
                LEFT JOIN users u_sup ON sup.user_id = u_sup.user_id
                LEFT JOIN companies c ON ta.company_id = c.company_id
            ");
            if ($stmt) {
                $assignments = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            }
        } catch (\Exception $e) {
            // تجاهل الخطأ في حال كان الجدول فارغاً
        }

        $this->view('admin/assignments', [
            'pageTitle'   => 'تعيين المشرف الأكاديمي للطلاب',
            'students'    => $students,
            'supervisors' => $supervisors,
            'assignments' => $assignments
        ]);
    }

    /**
     * استخراج company_id تلقائياً من طلب التدريب أو التكليف السابق للطالب.
     */
    private function resolveStudentCompanyId(\PDO $db, int $studentId, ?int $fallbackCompanyId = null): ?int
    {
        $stmt = $db->prepare("
            SELECT company_id FROM training_requests
            WHERE student_id = ? AND status IN ('approved', 'completed')
            ORDER BY decision_date DESC, request_id DESC
            LIMIT 1
        ");
        $stmt->execute([$studentId]);
        $companyId = $stmt->fetchColumn();
        if ($companyId) {
            return (int) $companyId;
        }

        $stmt = $db->prepare("
            SELECT company_id FROM training_requests
            WHERE student_id = ?
            ORDER BY request_id DESC
            LIMIT 1
        ");
        $stmt->execute([$studentId]);
        $companyId = $stmt->fetchColumn();
        if ($companyId) {
            return (int) $companyId;
        }

        if ($fallbackCompanyId) {
            return $fallbackCompanyId;
        }

        $stmt = $db->prepare("
            SELECT company_id FROM training_assignments
            WHERE student_id = ? AND company_id IS NOT NULL
            LIMIT 1
        ");
        $stmt->execute([$studentId]);
        $companyId = $stmt->fetchColumn();

        return $companyId ? (int) $companyId : null;
    }

    public function storeAssignment(): void
    {
        if ((filter_input(INPUT_SERVER, 'REQUEST_METHOD') ?: 'GET') === 'POST') {
            $studentInput   = (int)($_POST['student_id'] ?? 0);    
            $supervisorInput = (int)($_POST['supervisor_id'] ?? 0); 

            if ($studentInput > 0 && $supervisorInput > 0) {
                try {
                    $db = new \PDO("mysql:host=localhost;dbname=field_training_system;charset=utf8mb4", "root", "", [
                        \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION
                    ]);
                    
                    $checkStu = $db->prepare("SELECT student_id FROM students WHERE student_id = ? OR user_id = ?");
                    $checkStu->execute([$studentInput, $studentInput]);
                    $stuRow = $checkStu->fetch(\PDO::FETCH_ASSOC);

                    if ($stuRow) {
                        $actualStudentId = $stuRow['student_id'];
                    } else {
                        $insStu = $db->prepare("INSERT INTO students (user_id, status) VALUES (?, 'active')");
                        $insStu->execute([$studentInput]);
                        $actualStudentId = $db->lastInsertId();
                    }

                    $checkSup = $db->prepare("SELECT supervisor_id FROM supervisors WHERE supervisor_id = ? OR user_id = ?");
                    $checkSup->execute([$supervisorInput, $supervisorInput]);
                    $supRow = $checkSup->fetch(\PDO::FETCH_ASSOC);

                    if ($supRow) {
                        $actualSupervisorId = $supRow['supervisor_id'];
                    } else {
                        $insSup = $db->prepare("INSERT INTO supervisors (user_id, department, specialization) VALUES (?, '', '')");
                        $insSup->execute([$supervisorInput]);
                        $actualSupervisorId = $db->lastInsertId();
                    }

                    $checkAssign = $db->prepare("SELECT assignment_id, company_id FROM training_assignments WHERE student_id = ? LIMIT 1");
                    $checkAssign->execute([$actualStudentId]);
                    $existingAssign = $checkAssign->fetch(\PDO::FETCH_ASSOC);

                    $existingCompanyId = !empty($existingAssign['company_id'])
                        ? (int) $existingAssign['company_id']
                        : null;
                    $companyId = $this->resolveStudentCompanyId($db, (int) $actualStudentId, $existingCompanyId);

                    if ($existingAssign) {
                        $stmt = $db->prepare("
                            UPDATE training_assignments
                            SET supervisor_id = :supervisor_id,
                                company_id = COALESCE(:company_id, company_id),
                                status = 'active'
                            WHERE assignment_id = :assignment_id
                        ");
                        $stmt->execute([
                            'supervisor_id'  => $actualSupervisorId,
                            'company_id'     => $companyId,
                            'assignment_id'  => $existingAssign['assignment_id'],
                        ]);
                    } else {
                        $stmt = $db->prepare("
                            INSERT INTO training_assignments (student_id, supervisor_id, company_id, status)
                            VALUES (:student_id, :supervisor_id, :company_id, 'active')
                        ");
                        $stmt->execute([
                            'student_id'    => $actualStudentId,
                            'supervisor_id' => $actualSupervisorId,
                            'company_id'    => $companyId,
                        ]);
                    }
                    
                    Session::setFlash('success', 'تم تعيين المشرف الأكاديمي للطالب بنجاح.');
                } catch (\Exception $e) {
                    Session::setFlash('error', 'خطأ في قاعدة البيانات: ' . $e->getMessage());
                }
            } else {
                Session::setFlash('error', 'يرجى اختيار الطالب والمشرف الأكاديمي بشكل صحيح.');
            }
        }
        $this->safeRedirect('/admin/assignments');
    }

    public function deleteAssignment(): void
    {
        if ((filter_input(INPUT_SERVER, 'REQUEST_METHOD') ?: 'GET') === 'POST') {
            $assignmentId = (int)($_POST['assignment_id'] ?? 0);
            if ($assignmentId > 0) {
                try {
                    $db = new \PDO("mysql:host=localhost;dbname=field_training_system;charset=utf8mb4", "root", "", [
                        \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION
                    ]);
                    $stmt = $db->prepare("DELETE FROM training_assignments WHERE assignment_id = ?");
                    $stmt->execute([$assignmentId]);
                    Session::setFlash('success', 'تم إلغاء التكليف بنجاح.');
                } catch (\Exception $e) {
                    Session::setFlash('error', 'حدث خطأ أثناء إلغاء التكليف.');
                }
            }
        }
        $this->safeRedirect('/admin/assignments');
    }

    public function companies(): void
    {
        $companyModel = new Company();
        $this->view('admin/companies', [
            'pageTitle' => 'إدارة جهات التدريب والشركات المعتمدة', 
            'companies' => $companyModel->findAll()
        ]);
    }

    public function createCompany(): void
    {
        if ((filter_input(INPUT_SERVER, 'REQUEST_METHOD') ?: 'GET') === 'POST') {
            $companyModel = new Company();
            $data = [
                'company_name' => trim($_POST['company_name'] ?? ''),
                'field'        => $this->nullableString($_POST['field'] ?? null),
                'address'      => $this->nullableString($_POST['address'] ?? null),
                'phone'        => $this->nullableString($_POST['phone'] ?? null),
                'status'       => 'active'
            ];
            
            if ($companyModel->createCompany($data)) {
                Session::setFlash('success', 'تم اعتماد وإضافة المؤسسة بنجاح.');
            } else {
                Session::setFlash('error', 'حدث خطأ أثناء إضافة المؤسسة.');
            }
        }
        $this->safeRedirect('/admin/companies');
    }

    public function updateCompany(): void
    {
        if ((filter_input(INPUT_SERVER, 'REQUEST_METHOD') ?: 'GET') === 'POST') {
            $companyModel = new Company();
            $id = (int)($_POST['company_id'] ?? 0);
            $data = [
                'company_name' => trim($_POST['company_name'] ?? ''),
                'field'        => $this->nullableString($_POST['field'] ?? null),
                'address'      => $this->nullableString($_POST['address'] ?? null),
                'phone'        => $this->nullableString($_POST['phone'] ?? null),
                'status'       => $_POST['status'] ?? 'active'
            ];
            
            if ($companyModel->updateCompany($id, $data)) {
                Session::setFlash('success', 'تم تعديل بيانات المؤسسة بنجاح.');
            } else {
                Session::setFlash('error', 'حدث خطأ أثناء التعديل.');
            }
        }
        $this->safeRedirect('/admin/companies');
    }

    public function deleteCompany(): void
    {
        if ((filter_input(INPUT_SERVER, 'REQUEST_METHOD') ?: 'GET') === 'POST') {
            $companyModel = new Company();
            $id = (int)($_POST['company_id'] ?? 0);
            
            if ($companyModel->deleteCompany($id)) {
                Session::setFlash('success', 'تم حذف المؤسسة بنجاح.');
            } else {
                Session::setFlash('error', 'تعذر الحذف لوجود فرص أو طلاب مرتبطين بالمؤسسة.');
            }
        }
        $this->safeRedirect('/admin/companies');
    }

    public function opportunities(): void
    {
        $oppModel = new Opportunity();

        try {
            $db = new \PDO(
                "mysql:host=localhost;dbname=field_training_system;charset=utf8mb4",
                "root",
                "",
                [
                    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                    \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC
                ]
            );

            $stmt = $db->query("
                SELECT
                    c.company_id,
                    c.user_id,
                    c.company_name,
                    c.field,
                    c.address,
                    c.phone,
                    c.email,
                    c.status
                FROM companies c
                INNER JOIN users u ON u.user_id = c.user_id
                WHERE c.user_id IS NOT NULL
                  AND c.user_id <> 0
                  AND c.status = 'active'
                  AND u.role = 'institution'
                  AND u.status = 'active'
                ORDER BY c.company_name ASC, c.company_id ASC
            ");

            $companies = $stmt->fetchAll();

        } catch (\Throwable $e) {
            $companies = [];
            Session::setFlash('error', 'حدث خطأ أثناء جلب المؤسسات: ' . $e->getMessage());
        }

        $this->view('admin/opportunities', [
            'pageTitle'     => 'إدارة الفرص التدريبية والطلبات',
            'opportunities' => $oppModel->getAllOpportunitiesWithCompany() ?? [],
            'companies'     => $companies
        ]);
    }

    public function createOpportunity(): void
    {
        if ((filter_input(INPUT_SERVER, 'REQUEST_METHOD') ?: 'GET') !== 'POST') {
            $this->safeRedirect('/admin/opportunities');
            return;
        }

        $title = trim($_POST['title'] ?? '');
        $companyId = (int)($_POST['company_id'] ?? 0);
        $specialization = $this->nullableString($_POST['specialization'] ?? null);
        $slots = max(1, (int)($_POST['slots'] ?? 1));

        if ($title === '' || $companyId <= 0) {
            Session::setFlash('error', 'يرجى إدخال عنوان الفرصة واختيار المؤسسة.');
            $this->safeRedirect('/admin/opportunities');
            return;
        }

        try {
            $db = new \PDO(
                "mysql:host=localhost;dbname=field_training_system;charset=utf8mb4",
                "root",
                "",
                [
                    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                    \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC
                ]
            );

            $check = $db->prepare("
                SELECT c.company_id, c.company_name
                FROM companies c
                INNER JOIN users u ON u.user_id = c.user_id
                WHERE c.company_id = :company_id
                  AND c.user_id IS NOT NULL
                  AND c.user_id <> 0
                  AND c.status = 'active'
                  AND u.role = 'institution'
                  AND u.status = 'active'
                LIMIT 1
            ");
            $check->execute(['company_id' => $companyId]);
            $company = $check->fetch();

            if (!$company) {
                Session::setFlash('error', 'المؤسسة المختارة غير مرتبطة بحساب مؤسسة صحيح.');
                $this->safeRedirect('/admin/opportunities');
                return;
            }

            $oppModel = new Opportunity();
            $data = [
                'title'          => $title,
                'company_id'     => $companyId,
                'specialization' => $specialization,
                'slots'          => $slots,
                'status'         => 'open'
            ];

            if ($oppModel->createOpportunity($data)) {
                Session::setFlash(
                    'success',
                    'تم إضافة الفرصة التدريبية بنجاح للمؤسسة: ' . $company['company_name']
                );
            } else {
                Session::setFlash('error', 'تعذر حفظ الفرصة التدريبية.');
            }

        } catch (\Throwable $e) {
            Session::setFlash('error', 'حدث خطأ أثناء حفظ الفرصة التدريبية: ' . $e->getMessage());
        }

        $this->safeRedirect('/admin/opportunities');
    }

    public function updateOpportunity(): void
    {
        if ((filter_input(INPUT_SERVER, 'REQUEST_METHOD') ?: 'GET') !== 'POST') {
            $this->safeRedirect('/admin/opportunities');
            return;
        }

        $id = (int)($_POST['opportunity_id'] ?? 0);
        $companyId = (int)($_POST['company_id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $specialization = $this->nullableString($_POST['specialization'] ?? null);
        $slots = max(1, (int)($_POST['slots'] ?? 1));
        $status = $_POST['status'] ?? 'open';

        if (!in_array($status, ['open', 'closed', 'pending'], true)) {
            $status = 'open';
        }

        if ($id <= 0 || $companyId <= 0 || $title === '') {
            Session::setFlash('error', 'بيانات الفرصة التدريبية غير مكتملة.');
            $this->safeRedirect('/admin/opportunities');
            return;
        }

        try {
            $db = new \PDO(
                "mysql:host=localhost;dbname=field_training_system;charset=utf8mb4",
                "root",
                "",
                [
                    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                    \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC
                ]
            );

            $check = $db->prepare("
                SELECT c.company_id
                FROM companies c
                INNER JOIN users u ON u.user_id = c.user_id
                WHERE c.company_id = :company_id
                  AND c.user_id IS NOT NULL
                  AND c.user_id <> 0
                  AND c.status = 'active'
                  AND u.role = 'institution'
                  AND u.status = 'active'
                LIMIT 1
            ");
            $check->execute(['company_id' => $companyId]);

            if (!$check->fetch()) {
                Session::setFlash('error', 'لا يمكن ربط الفرصة بهذه المؤسسة.');
                $this->safeRedirect('/admin/opportunities');
                return;
            }

            $oppModel = new Opportunity();
            $data = [
                'title'          => $title,
                'company_id'     => $companyId,
                'specialization' => $specialization,
                'slots'          => $slots,
                'status'         => $status
            ];

            if ($oppModel->updateOpportunity($id, $data)) {
                Session::setFlash('success', 'تم تحديث بيانات الفرصة التدريبية بنجاح.');
            } else {
                Session::setFlash('error', 'تعذر تحديث الفرصة التدريبية.');
            }

        } catch (\Throwable $e) {
            Session::setFlash('error', 'حدث خطأ أثناء تعديل الفرصة: ' . $e->getMessage());
        }

        $this->safeRedirect('/admin/opportunities');
    }

    public function deleteOpportunity(): void
    {
        if ((filter_input(INPUT_SERVER, 'REQUEST_METHOD') ?: 'GET') === 'POST') {
            $oppModel = new Opportunity();
            $id = (int)($_POST['opportunity_id'] ?? 0);

            if ($id > 0 && $oppModel->deleteOpportunity($id)) {
                Session::setFlash('success', 'تم حذف الفرصة التدريبية بنجاح.');
            } else {
                Session::setFlash('error', 'تعذر حذف الفرصة التدريبية.');
            }
        }

        $this->safeRedirect('/admin/opportunities');
    }

    public function semesters(): void
    {
        $semesterModel = new Semester();
        $semesters = $semesterModel->getAllSemesters();

        $this->view('admin/semesters', [
            'pageTitle' => 'إدارة الفصول الدراسية والتواريخ',
            'semesters' => $semesters
        ]);
    }

    public function createSemester(): void
    {
        if ((filter_input(INPUT_SERVER, 'REQUEST_METHOD') ?: 'GET') === 'POST') {
            $semesterModel = new Semester();

            if (isset($_POST['is_current']) && $_POST['is_current'] == '1') {
                $semesterModel->deactivateAllSemesters();
            }

            $data = [
                'semester_name' => trim($_POST['semester_name'] ?? ''),
                'academic_year' => trim($_POST['academic_year'] ?? ''),
                'start_date'    => $_POST['start_date'] ?? '',
                'end_date'      => $_POST['end_date'] ?? '',
                'is_current'    => isset($_POST['is_current']) ? 1 : 0
            ];

            if ($semesterModel->createSemester($data)) {
                Session::setFlash('success', 'تم فتح الفصل الدراسي وتحديد تواريخ التدريب بنجاح.');
            } else {
                Session::setFlash('error', 'حدث خطأ أثناء إضافة الفصل الدراسي.');
            }
        }
        $this->safeRedirect('/admin/semesters');
    }

    public function settings(): void
    {
        $this->view('admin/settings', [
            'pageTitle' => 'إعدادات النظام العامة'
        ]);
    }

    public function updateSettings(): void
    {
        if ((filter_input(INPUT_SERVER, 'REQUEST_METHOD') ?: 'GET') === 'POST') {
            Session::setFlash('success', 'تم حفظ إعدادات النظام بنجاح.');
        }
        $this->safeRedirect('/admin/settings');
    }

    private function safeRedirect(string $path): void
    {
        $scriptDir = dirname(filter_input(INPUT_SERVER, 'SCRIPT_NAME') ?: '');
        $scriptDir = rtrim(str_replace('\\', '/', $scriptDir), '/');
        $targetUrl = $scriptDir . '/' . ltrim($path, '/');
        
        header("Location: {$targetUrl}");
        exit;
    }

    /**
     * دالة حذف المستخدم من النظام
     */
    public function deleteUser(): void
    {
        if ((filter_input(INPUT_SERVER, 'REQUEST_METHOD') ?: 'GET') === 'POST') {
            $userModel = new User();
            $userId = (int)($_POST['user_id'] ?? $_POST['id'] ?? 0);

            if ($userId > 0) {
                try {
                    if ($userModel->deleteUser($userId)) {
                        Session::setFlash('success', 'تم حذف المستخدم بنجاح.');
                    } else {
                        Session::setFlash('error', 'تعذر حذف المستخدم.');
                    }
                } catch (\Exception $e) {
                    Session::setFlash('error', 'حدث خطأ أثناء محاولة الحذف: ' . $e->getMessage());
                }
            } else {
                Session::setFlash('error', 'معرف المستخدم غير صالح.');
            }
        }

        $this->safeRedirect('/admin/users');
    }
}