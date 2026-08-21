<?php
namespace App\Models;

use App\Core\Model;

class TrainingRequest extends Model
{
    protected string $table = 'training_requests';

    // دالة لجلب طلب التدريب الخاص بالطالب
    public function getLatestByStudentId($studentId)
    {
        $requests = $this->where('student_id', $studentId);
        return !empty($requests) ? end($requests) : null;
    }
}