<?php

namespace App\Models;

use App\Core\Model;

class Attendance extends Model
{
    protected string $table = 'attendance'; // تأكدي هل هو attendance أو attendances في قاعدة بياناتك

    public function createOrUpdate($data)
    {
        // التأكد من وجود البيانات الأساسية
        if (!isset($data['student_id']) || !isset($data['attendance_date'])) {
            return false;
        }

        $fields = array_keys($data);
        $placeholders = array_map(function($field) { return ":{$field}"; }, $fields);

        // تجهيز حقول التحديث في حال التكرار (استثناء المفتاح الفريد أو الطالب والتاريخ إذا لزم)
        $updates = [];
        foreach ($fields as $field) {
            if ($field !== 'student_id' && $field !== 'attendance_date') {
                $updates[] = "{$field} = VALUES({$field})";
            }
        }

        $sql = "INSERT INTO " . $this->table . " (" . implode(', ', $fields) . ") 
                VALUES (" . implode(', ', $placeholders) . ") 
                ON DUPLICATE KEY UPDATE " . implode(', ', $updates);

        // تنفيذ الاستعلام مباشرة باستخدام اتصال قاعدة البيانات الخاص بالـ Model
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
}