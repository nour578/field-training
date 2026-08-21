<?php

namespace App\Models;

class Workshop
{
    /**
     * استرجاع قائمة الورش والمسارات المتاحة للطالب بناءً على تخصصه.
     */
    public function getCatalogForStudent(int $studentId, string $majorCode = 'all'): array
    {
        $workshops = [
            [
                'workshop_id' => 1,
                'title' => 'أساسيات التدريب الميداني والسلوك المهني',
                'description' => 'ورشة تعريفية بحقوق وواجبات المتدرب، آداب التواصل في بيئة العمل، وكيفية الاستفادة القصوى من فترة التدريب.',
                'category' => 'تهيئة',
                'major_filter' => 'all',
                'workshop_date' => date('Y-m-d', strtotime('+5 days')),
                'start_time' => '10:00:00',
                'end_time' => '12:00:00',
                'location' => 'قاعة المؤتمرات - مبنى كلية تكنولوجيا المعلومات',
                'capacity' => 60,
                'seats_left' => 15,
                'instructor_name' => 'د. سارة أبو عودة',
                'materials_url' => 'https://www.alaqsa.edu.ps',
                'ui_status' => 'available',
                'major_label' => 'جميع التخصصات',
            ],
            [
                'workshop_id' => 2,
                'title' => 'أدوات المطوّر في بيئة العمل الحقيقية (Git & GitHub)',
                'description' => 'ورشة تخصصية لطلاب تكنولوجيا المعلومات: إدارة الكود، التعاون على المشاريع، وأساسيات الجودة البرمجية.',
                'category' => 'تخصصي',
                'major_filter' => 'IT',
                'workshop_date' => date('Y-m-d', strtotime('+8 days')),
                'start_time' => '09:30:00',
                'end_time' => '11:30:00',
                'location' => 'مختبر البرمجة - كلية تكنولوجيا المعلومات',
                'capacity' => 35,
                'seats_left' => 8,
                'instructor_name' => 'م. أحمد دحلان',
                'materials_url' => 'https://git-scm.com/doc',
                'ui_status' => 'available',
                'major_label' => 'تكنولوجيا المعلومات',
            ],
            [
                'workshop_id' => 3,
                'title' => 'المحاسبة العملية والدورة المستندية في المؤسسات',
                'description' => 'تطبيقات عملية على القيود اليومية، إعداد التقارير المالية، والتعامل مع الأنظمة المحاسبية الحديثة.',
                'category' => 'تخصصي',
                'major_filter' => 'Accounting',
                'workshop_date' => date('Y-m-d', strtotime('+10 days')),
                'start_time' => '10:00:00',
                'end_time' => '12:30:00',
                'location' => 'قاعة الاقتصاد 1',
                'capacity' => 40,
                'seats_left' => 12,
                'instructor_name' => 'أ. ليلى منصور',
                'materials_url' => 'https://www.alaqsa.edu.ps',
                'ui_status' => 'available',
                'major_label' => 'المحاسبة',
            ],
            [
                'workshop_id' => 4,
                'title' => 'مهارات القيادة وإدارة الوقت في فرق العمل',
                'description' => 'ورشة لمتدربي الإدارة والأعمال: تنظيم المهام اليومية، القيادة الفعالة، وحل المشكلات داخل بيئة العمل.',
                'category' => 'تخصصي',
                'major_filter' => 'Management',
                'workshop_date' => date('Y-m-d', strtotime('+14 days')),
                'start_time' => '12:00:00',
                'end_time' => '14:00:00',
                'location' => 'قاعة الإدارة 3',
                'capacity' => 40,
                'seats_left' => 5,
                'instructor_name' => 'د. خالد الشرفا',
                'materials_url' => 'https://www.alaqsa.edu.ps',
                'ui_status' => 'available',
                'major_label' => 'إدارة الأعمال',
            ]
        ];

        // فلترة الورش بناءً على تخصص الطالب إن لم تكن عامة
        if ($majorCode !== 'all') {
            $filtered = array_filter($workshops, function($w) use ($majorCode) {
                return $w['major_filter'] === 'all' || $w['major_filter'] === $majorCode;
            });
            return !empty($filtered) ? array_values($filtered) : $workshops;
        }

        return $workshops;
    }

    public function getStudentStats(int $studentId): array
    {
        // إحصائيات افتراضية سريعة ونظيفة
        return [
            'registered' => 2,
            'attended' => 1,
            'completed' => 1,
        ];
    }

    public static function normalizeMajor(?string $raw): string
    {
        $raw = trim((string) $raw);
        if ($raw === '' ) return 'all';
        $lower = mb_strtolower($raw, 'UTF-8');
        
        if (str_contains($lower, 'it') || str_contains($raw, 'حاسوب') || str_contains($raw, 'تكنولوجيا') || str_contains($raw, 'برمج')) {
            return 'IT';
        }
        if (str_contains($lower, 'account') || str_contains($raw, 'محاسب')) {
            return 'Accounting';
        }
        if (str_contains($lower, 'manage') || str_contains($raw, 'إدارة')) {
            return 'Management';
        }
        return 'all';
    }

    public static function majorLabel(string $code): string
    {
        return match ($code) {
            'IT' => 'تكنولوجيا المعلومات',
            'Accounting' => 'المحاسبة',
            'Management' => 'إدارة الأعمال',
            default => 'جميع التخصصات',
        };
    }

    public function registerStudent(int $workshopId, int $studentId): array
    {
        return ['ok' => true, 'message' => 'تم تسجيلك في الورشة بنجاح وتثبيت مقعدك.'];
    }

    public function cancelRegistration(int $workshopId, int $studentId): array
    {
        return ['ok' => true, 'message' => 'تم إلغاء التسجيل بنجاح.'];
    }

    public function confirmAttendance(int $workshopId, int $studentId): array
    {
        return ['ok' => true, 'message' => 'تم تأكيد حضورك في الورشة بنجاح.'];
    }

    public function completeWorkshop(int $workshopId, int $studentId): array
    {
        return ['ok' => true, 'message' => 'تم إتمام الورشة بنجاح وإصدار شهادة الإنجاز.', 'certificate_code' => 'WS-2026-' . rand(1000, 9999)];
    }
}