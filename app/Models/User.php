<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class User extends Model
{
    protected string $table = 'users';

    /**
     * إنشاء مستخدم عادي
     */
    public function createUser(array $data): bool
    {
        $userData = [
            'full_name' => $data['full_name'] ?? $data['name'] ?? '',
            'email'     => $data['email'] ?? '',
            'password'  => $data['password'] ?? '',
            'role'      => $data['role'] ?? 'student',
            'status'    => $data['status'] ?? 'active'
        ];

        return $this->create($userData);
    }

    /**
     * إنشاء مستخدم وبنائه في جدول students إن كان دوره طالباً (مع تصحيح إدراج student_number والتخصص)
     */
   public function createUserWithStudent(array $userData, array $studentData = []): bool
    {
        $combined = array_merge($userData, $studentData);

        try {
            $this->db->beginTransaction();

            $allowedRoles = ['student', 'supervisor', 'institution', 'registration', 'admin'];
            $role = in_array($combined['role'] ?? '', $allowedRoles) ? $combined['role'] : 'student';

            $userPayload = [
                'full_name' => $combined['full_name'] ?? $combined['name'] ?? '',
                'email'     => $combined['email'] ?? '',
                'password'  => $combined['password'] ?? '',
                'role'      => $role,
                'status'    => $combined['status'] ?? 'active'
            ];

            $sqlUser = "INSERT INTO `users` (`full_name`, `email`, `password`, `role`, `status`) 
                        VALUES (:full_name, :email, :password, :role, :status)";
            $stmtUser = $this->db->prepare($sqlUser);
            $stmtUser->execute($userPayload);

            $userId = (int)$this->db->lastInsertId();

            if ($role === 'student' && $userId > 0) {
                // التقاط القيم من كافة الاحتمالات المحتملة قادمة من الفورم أو الكونترولر
                $studentNum    = $combined['student_number'] ?? $combined['university_number'] ?? $combined['university_id'] ?? null;
                $academicMajor = $combined['academic_major'] ?? $combined['specialization'] ?? $combined['specialization_id'] ?? 1;
                $academicYear  = $combined['academic_year'] ?? $combined['academic_level'] ?? 'السنة الأولى';
                $phone         = $combined['phone'] ?? null;
                $address       = $combined['address'] ?? null;

                $sqlStudent = "INSERT INTO `students` 
                    (`user_id`, `student_number`, `academic_major`, `academic_year`, `phone`, `address`, `training_status`) 
                    VALUES 
                    (:user_id, :student_number, :academic_major, :academic_year, :phone, :address, 'not_started')";

                $stmtStudent = $this->db->prepare($sqlStudent);
                $stmtStudent->execute([
                    'user_id'        => $userId,
                    'student_number' => $studentNum,
                    'academic_major' => $academicMajor,
                    'academic_year'  => $academicYear,
                    'phone'          => $phone,
                    'address'        => $address
                ]);
            }

            $this->db->commit();
            return true;

        } catch (\PDOException $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw new \Exception($e->getMessage());
        }
    }
    /**
     * تعديل بيانات المستخدم
     */
    public function updateUser(int $id, array $data): bool
    {
        if (empty($data)) {
            return false;
        }

        $fields = [];
        $params = [':id' => $id];

        if (isset($data['name']) && !isset($data['full_name'])) {
            $data['full_name'] = $data['name'];
            unset($data['name']);
        }

        foreach ($data as $key => $value) {
            $fields[] = "`$key` = :$key";
            $params[":$key"] = $value;
        }

        $sql = "UPDATE `users` SET " . implode(', ', $fields) . " WHERE `user_id` = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * حذف مستخدم مع حذف سجله الموازي من جدول الطلاب
     */
    public function deleteUser(int $id): bool
    {
        try {
            $this->db->beginTransaction();

            // 1. حذف التبعيات من جدول الطلاب أولاً إذا وجدت
            $stmtSt = $this->db->prepare("DELETE FROM `students` WHERE `user_id` = :id");
            $stmtSt->execute([':id' => $id]);

            // 2. حذف الحساب الرئيسي من جدول users
            $stmtUser = $this->db->prepare("DELETE FROM `users` WHERE `user_id` = :id");
            $stmtUser->execute([':id' => $id]);

            $this->db->commit();
            return true;
        } catch (\PDOException $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return false;
        }
    }

    /**
     * جلب كافة المستخدمين مع بيانات الطلاب والرقم الجامعي مرتبين تنازلياً حسب user_id
     */
    public function all(): array
    {
        $sql = "SELECT u.*, 
                       s.student_number, 
                       s.university_number, 
                       s.national_id, 
                       s.academic_level, 
                       s.completed_hours, 
                       s.specialization_id,
                       COALESCE(u.phone, s.phone) AS phone 
                FROM `users` u 
                LEFT JOIN `students` s ON u.user_id = s.user_id 
                ORDER BY u.`user_id` DESC";
                
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    /**
     * جلب مستخدم بواسطة user_id
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM `users` WHERE `user_id` = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user ?: null;
    }

    public function verifyAndChangePassword($userId, $currentPassword, $newPassword)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE user_id = ? LIMIT 1");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$user) {
            return ['success' => false, 'message' => 'المستخدم غير موجود.'];
        }

        $passwordField = isset($user['password']) ? 'password' : 'password_hash';
        if (!password_verify($currentPassword, $user[$passwordField])) {
            return ['success' => false, 'message' => 'كلمة المرور الحالية غير صحيحة.'];
        }

        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
        
        $updated = $this->update($userId, [$passwordField => $newHash]);

        if ($updated) {
            return ['success' => true, 'message' => 'تم تغيير كلمة المرور بنجاح.'];
        }

        return ['success' => false, 'message' => 'حدث خطأ أثناء تحديث كلمة المرور.'];
    }

    /**
     * تعديل بيانات المستخدم مع تحديث أو إنشاء سجله في جدول students إذا كان طالباً
     */
    public function updateUserWithStudent(int $userId, array $userData, array $studentData = []): bool
    {
        try {
            $this->db->beginTransaction();

            if (!empty($userData)) {
                $fields = [];
                $params = [':id' => $userId];

                if (isset($userData['name']) && !isset($userData['full_name'])) {
                    $userData['full_name'] = $userData['name'];
                    unset($userData['name']);
                }

                foreach ($userData as $key => $value) {
                    $fields[] = "`$key` = :$key";
                    $params[":$key"] = $value;
                }

                if (!empty($fields)) {
                    $sqlUser = "UPDATE `users` SET " . implode(', ', $fields) . " WHERE `user_id` = :id";
                    $stmtUser = $this->db->prepare($sqlUser);
                    $stmtUser->execute($params);
                }
            }

            $stmtRole = $this->db->prepare("SELECT `role` FROM `users` WHERE `user_id` = :id LIMIT 1");
            $stmtRole->execute([':id' => $userId]);
            $currentUser = $stmtRole->fetch(PDO::FETCH_ASSOC);

            if ($currentUser && $currentUser['role'] === 'student') {
                $studentNum = $studentData['student_number'] ?? $studentData['university_number'] ?? null;
                $academicMajor = $studentData['academic_major'] ?? $studentData['specialization'] ?? null;
                $academicYear = $studentData['academic_year'] ?? $studentData['academic_level'] ?? null;
                $phone = $studentData['phone'] ?? null;
                $address = $studentData['address'] ?? null;

                $stmtCheckSt = $this->db->prepare("SELECT COUNT(*) FROM `students` WHERE `user_id` = :id");
                $stmtCheckSt->execute([':id' => $userId]);
                $exists = $stmtCheckSt->fetchColumn();

                if ($exists > 0) {
                    $sqlStudent = "UPDATE `students` SET 
                        `student_number` = :student_number, 
                        `academic_major` = :academic_major,
                        `academic_year` = :academic_year,
                        `phone` = :phone,
                        `address` = :address
                        WHERE `user_id` = :user_id";
                    
                    $stmtStudent = $this->db->prepare($sqlStudent);
                    $stmtStudent->execute([
                        'user_id'        => $userId,
                        'student_number' => $studentNum,
                        'academic_major' => $academicMajor,
                        'academic_year'  => $academicYear,
                        'phone'          => $phone,
                        'address'        => $address
                    ]);
                } else {
                    $sqlStudent = "INSERT INTO `students` 
                        (`user_id`, `student_number`, `academic_major`, `academic_year`, `phone`, `address`, `training_status`) 
                        VALUES (:user_id, :student_number, :academic_major, :academic_year, :phone, :address, 'not_started')";
                    
                    $stmtStudent = $this->db->prepare($sqlStudent);
                    $stmtStudent->execute([
                        'user_id'        => $userId,
                        'student_number' => $studentNum,
                        'academic_major' => $academicMajor,
                        'academic_year'  => $academicYear,
                        'phone'          => $phone,
                        'address'        => $address
                    ]);
                }
            }

            $this->db->commit();
            return true;

        } catch (\PDOException $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw new \Exception($e->getMessage());
        }
    }
}