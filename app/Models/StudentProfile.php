<?php

namespace App\Models;

use App\Core\Model;

class StudentProfile extends Model
{
    protected string $table = 'students';
    protected string $primaryKey = 'student_id';

    public function findByUserId(int $userId): ?array
    {
        $sql = "SELECT
                    sp.*,
                    u.full_name,
                    u.email
                FROM {$this->table} sp
                JOIN users u ON sp.user_id = u.user_id
                WHERE sp.user_id = :user_id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'user_id' => $userId
        ]);

        $result = $stmt->fetch();

        return $result ?: null;
    }


    /**
     * جلب بيانات الملف الشخصي للطالب
     */
    public function findProfileByUserId(int $userId): ?array
    {
        $student = $this->findByUserId($userId);

        if (!$student) {
            return null;
        }

        $studentId = (int) ($student['student_id'] ?? 0);

        $student['specialization'] =
            $this->resolveSpecialization($student);

        $training =
            $this->fetchTrainingContext($studentId);

        $student['supervisor_name'] =
            $training['supervisor_name']
            ?? null;

        $student['company_name'] =
            $training['company_name']
            ?? null;

        $student['start_date'] =
            $training['start_date']
            ?? ($student['start_date'] ?? null);

        $student['training_hours'] =
            $training['training_hours']
            ?? null;

        $student['opportunity_title'] =
            $training['opportunity_title']
            ?? null;

        return $student;
    }


    /**
     * تحديد تخصص الطالب
     */
    private function resolveSpecialization(array $student): string
    {
        $major = trim(
            (string) ($student['academic_major'] ?? '')
        );

        if ($major !== '') {
            return $major;
        }

        $specId =
            (int) ($student['specialization_id'] ?? 0);

        if ($specId <= 0) {
            return '';
        }

        try {

            $stmt = $this->db->prepare("
                SELECT specialization_name
                FROM specializations
                WHERE specialization_id = :id
                LIMIT 1
            ");

            $stmt->execute([
                'id' => $specId
            ]);

            $row = $stmt->fetch();

            $name = trim(
                (string) ($row['specialization_name'] ?? '')
            );

            if ($name !== '') {
                return $name;
            }

        } catch (\PDOException $e) {
            // في حال عدم وجود جدول specializations
        }

        $map = [
            1 => 'نظم المعلومات الإدارية',
            2 => 'ادارة الأعمال',
            3 => 'محاسبة',
        ];

        return $map[$specId] ?? '';
    }


    /**
     * جلب بيانات تدريب الطالب
     */
    private function fetchTrainingContext(int $studentId): array
    {
        if ($studentId <= 0) {
            return [];
        }


        /*
         * أولاً:
         * الجدول الجديد training_student_company
         */
        try {

            $sql = "
                SELECT
                    tsc.training_start_date AS start_date,
                    tsc.company_name,
                    tsc.opportunity_title,
                    tsc.training_hours,
                    u.full_name AS supervisor_name
                FROM training_student_company tsc
                LEFT JOIN supervisors s
                    ON tsc.supervisor_id = s.supervisor_id
                LEFT JOIN users u
                    ON s.user_id = u.user_id
                WHERE tsc.student_id = :student_id
                  AND tsc.status = 'active'
                ORDER BY tsc.id DESC
                LIMIT 1
            ";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                'student_id' => $studentId
            ]);

            $row = $stmt->fetch();

            if ($row) {
                return $row;
            }

        } catch (\PDOException $e) {
            // الانتقال للجدول القديم
        }


        /*
         * ثانياً:
         * training_assignments
         */
        try {

            $assignmentSql = "
                SELECT
                    ta.start_date,
                    COALESCE(c.company_name, c.name) AS company_name,
                    u_sup.full_name AS supervisor_name
                FROM training_assignments ta
                LEFT JOIN companies c
                    ON ta.company_id = c.company_id
                LEFT JOIN supervisors sup
                    ON ta.supervisor_id = sup.supervisor_id
                LEFT JOIN users u_sup
                    ON sup.user_id = u_sup.user_id
                WHERE ta.student_id = :student_id
                  AND ta.status IN (
                      'active',
                      'approved',
                      'pending'
                  )
                ORDER BY ta.assignment_id DESC
                LIMIT 1
            ";

            $stmt =
                $this->db->prepare($assignmentSql);

            $stmt->execute([
                'student_id' => $studentId
            ]);

            $row = $stmt->fetch();

            if ($row) {
                return $row;
            }

        } catch (\PDOException $e) {
            // الانتقال للجدول القديم training_requests
        }


        /*
         * ثالثاً:
         * training_requests القديم
         */
        try {

            $requestSql = "
                SELECT
                    tr.application_date AS start_date,
                    COALESCE(c.company_name, c.name) AS company_name,
                    u_sup.full_name AS supervisor_name
                FROM training_requests tr
                LEFT JOIN companies c
                    ON tr.company_id = c.company_id
                LEFT JOIN supervisors sup
                    ON tr.supervisor_id = sup.supervisor_id
                LEFT JOIN users u_sup
                    ON sup.user_id = u_sup.user_id
                WHERE tr.student_id = :student_id
                  AND tr.status IN (
                      'approved',
                      'pending',
                      'completed'
                  )
                ORDER BY tr.request_id DESC
                LIMIT 1
            ";

            $stmt =
                $this->db->prepare($requestSql);

            $stmt->execute([
                'student_id' => $studentId
            ]);

            $row = $stmt->fetch();

            return $row ?: [];

        } catch (\PDOException $e) {

            return [];
        }
    }


    /**
     * البحث بواسطة الرقم الجامعي
     */
    public function findByStudentNumber(
        string $studentNumber
    ): ?array {

        $stmt = $this->db->prepare("
            SELECT *
            FROM {$this->table}
            WHERE university_id = :sn
            LIMIT 1
        ");

        $stmt->execute([
            'sn' => $studentNumber
        ]);

        $result = $stmt->fetch();

        return $result ?: null;
    }


    /**
     * تحديث بيانات الطالب
     */
    public function updateByUserId(
        int $userId,
        array $data
    ): bool {

        /*
         * تحديث جدول students
         */
        $stmtStudent =
            $this->db->query("DESCRIBE `students`");

        $studentColumns =
            $stmtStudent->fetchAll(\PDO::FETCH_COLUMN);

        $studentMap = [

            'academic_major' =>
                $data['major'] ?? null,

            'gpa' =>
                $data['gpa'] ?? null,

            'phone' =>
                $data['phone'] ?? null,

            'address' =>
                $data['address'] ?? null
        ];

        $studentFields = [];

        $studentParams = [
            ':user_id' => $userId
        ];


        foreach ($studentMap as $column => $value) {

            if (
                $value !== null
                &&
                in_array($column, $studentColumns, true)
            ) {

                $studentFields[] =
                    "`$column` = :$column";

                $studentParams[":$column"] =
                    $value;
            }
        }


        if (!empty($studentFields)) {

            $sql = "
                UPDATE students
                SET " . implode(
                    ', ',
                    $studentFields
                ) . "
                WHERE user_id = :user_id
            ";

            $stmt =
                $this->db->prepare($sql);

            $stmt->execute($studentParams);
        }


        /*
         * تحديث جدول users
         */
        $stmtUsers =
            $this->db->query("DESCRIBE `users`");

        $userColumns =
            $stmtUsers->fetchAll(\PDO::FETCH_COLUMN);

        $userFields = [];

        $userParams = [
            ':user_id' => $userId
        ];


        if (!empty($data['full_name'])) {

            if (
                in_array(
                    'full_name',
                    $userColumns,
                    true
                )
            ) {

                $userFields[] =
                    "`full_name` = :full_name";

                $userParams[':full_name'] =
                    $data['full_name'];

            } elseif (
                in_array(
                    'name',
                    $userColumns,
                    true
                )
            ) {

                $userFields[] =
                    "`name` = :name";

                $userParams[':name'] =
                    $data['full_name'];
            }
        }


        if (
            !empty($data['email'])
            &&
            in_array(
                'email',
                $userColumns,
                true
            )
        ) {

            $userFields[] =
                "`email` = :email";

            $userParams[':email'] =
                $data['email'];
        }


        if (!empty($userFields)) {

            $sqlUser = "
                UPDATE users
                SET " . implode(
                    ', ',
                    $userFields
                ) . "
                WHERE user_id = :user_id
            ";

            $stmtUser =
                $this->db->prepare($sqlUser);

            $stmtUser->execute($userParams);
        }

        return true;
    }


    /**
     * تحديث صورة الطالب
     */
    public function updateAvatar(
        int $userId,
        string $avatarPath
    ): bool {

        try {

            $stmt =
                $this->db->query(
                    "DESCRIBE `students`"
                );

            $columns =
                $stmt->fetchAll(
                    \PDO::FETCH_COLUMN
                );


            /*
             * يدعم أكثر من اسم محتمل
             * لعمود الصورة
             */
            $avatarColumn = null;

            $possibleColumns = [
                'avatar',
                'avatar_path',
                'profile_image',
                'profile_picture',
                'image'
            ];


            foreach (
                $possibleColumns
                as $column
            ) {

                if (
                    in_array(
                        $column,
                        $columns,
                        true
                    )
                ) {

                    $avatarColumn =
                        $column;

                    break;
                }
            }


            /*
             * إذا لم يوجد عمود للصورة
             */
            if (!$avatarColumn) {

                return false;
            }


            $sql = "
                UPDATE students
                SET `$avatarColumn` = :avatar
                WHERE user_id = :user_id
            ";


            $stmt =
                $this->db->prepare($sql);


            return $stmt->execute([

                'avatar' =>
                    $avatarPath,

                'user_id' =>
                    $userId

            ]);

        } catch (\Throwable $e) {

            return false;
        }
    }
}