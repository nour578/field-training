<?php

namespace App\Models;

use App\Core\Model;

class Semester extends Model
{
    protected string $table = 'semesters';

    public function getAllSemesters(): array
    {
        $stmt = $this->db->prepare("SELECT * FROM semesters ORDER BY start_date DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // إلغاء تفعيل جميع الفصول لتحديد فصل نشط واحد فقط
    public function deactivateAllSemesters(): void
    {
        $stmt = $this->db->prepare("UPDATE semesters SET is_current = 0");
        $stmt->execute();
    }

    public function createSemester(array $data): bool
    {
        return $this->create($data);
    }

    public function updateSemester(int $id, array $data): bool
    {
        $fields = [];
        $params = [':id' => $id];

        foreach ($data as $key => $value) {
            $fields[] = "`$key` = :$key";
            $params[":$key"] = $value;
        }

        $sql = "UPDATE `semesters` SET " . implode(', ', $fields) . " WHERE `semester_id` = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function deleteSemester(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM `semesters` WHERE `semester_id` = :id");
        return $stmt->execute([':id' => $id]);
    }
}