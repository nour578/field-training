<?php

namespace App\Models;

use App\Core\Model;

class WeeklyReport extends Model
{
    protected string $table = 'weekly_reports';
    protected string $primaryKey = 'report_id';

    /**
     * جلب كافة التقارير الخاصة بتكليف معين
     */
    public function getStudentReports(int $assignmentId): array
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM {$this->table}
            WHERE assignment_id = :assignment_id
            ORDER BY week_number ASC
        ");

        $stmt->execute([
            'assignment_id' => $assignmentId
        ]);

        return $stmt->fetchAll() ?: [];
    }

    /**
     * جلب تقارير الطالب بواسطة student_id
     */
    public function getByStudentId($studentId): array
    {
        $studentId = (int) $studentId;

        if ($studentId <= 0) {
            return [];
        }

        try {

            $stmt = $this->db->prepare("
                SELECT *
                FROM {$this->table}
                WHERE student_id = :student_id
                ORDER BY week_number DESC
            ");

            $stmt->execute([
                'student_id' => $studentId
            ]);

            return $stmt->fetchAll(\PDO::FETCH_ASSOC) ?: [];

        } catch (\Throwable $e) {

            return [];
        }
    }

    /**
     * عدد تقارير الطالب
     */
    public function countByStudentId(int $studentId): int
    {
        if ($studentId <= 0) {
            return 0;
        }

        try {

            $stmt = $this->db->prepare("
                SELECT COUNT(*)
                FROM {$this->table}
                WHERE student_id = :student_id
            ");

            $stmt->execute([
                'student_id' => $studentId
            ]);

            return (int) $stmt->fetchColumn();

        } catch (\Throwable $e) {

            return 0;
        }
    }

    /**
     * جلب تقرير أسبوع محدد
     */
    public function getReportByWeek(int $assignmentId, int $weekNumber)
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM {$this->table}
            WHERE assignment_id = :assignment_id
            AND week_number = :week_number
            LIMIT 1
        ");

        $stmt->execute([
            'assignment_id' => $assignmentId,
            'week_number'    => $weekNumber
        ]);

        return $stmt->fetch();
    }

    /**
     * تحديث ملاحظات وحالة التقرير
     */
    public function updateFeedback(
        int $reportId,
        string $status,
        string $feedback
    ): bool {

        $stmt = $this->db->prepare("
            UPDATE {$this->table}
            SET status = :status,
                feedback = :feedback
            WHERE report_id = :id
               OR id = :id2
        ");

        return $stmt->execute([
            'status'   => $status,
            'feedback' => $feedback,
            'id'       => $reportId,
            'id2'      => $reportId
        ]);
    }
}