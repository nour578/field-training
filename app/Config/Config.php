<?php

namespace App\Config;

class Config
{
    private static array $settings = [];

    public static function load(): void
    {
        self::$settings = [
            'app_name' => 'نظام إدارة التدريب الميداني الذكي',
            'university' => 'جامعة الأقصى',
            'faculty' => 'كلية الإدارة والتمويل',
            'department' => 'قسم نظم المعلومات الإدارية والتجارية المعاصرة',
            'app_url' => 'http://localhost/field-training-system',
            'timezone' => 'Asia/Gaza',
            'session_lifetime' => 7200, // 2 Hours in seconds
            'upload_dir' => __DIR__ . '/../../storage/uploads/',
            'allowed_upload_extensions' => ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'],
            'max_file_size' => 5242880, // 5MB in bytes
        ];

        date_default_timezone_set(self::$settings['timezone']);
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        if (empty(self::$settings)) {
            self::load();
        }

        return self::$settings[$key] ?? $default;
    }
}