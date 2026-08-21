<?php

namespace App\Models;

use App\Core\Model;

class SystemSetting extends Model
{
    protected string $table = 'system_settings';
    protected string $primaryKey = 'setting_id';

    public function getSetting(string $key, mixed $default = null): mixed
    {
        $stmt = $this->db->prepare("SELECT setting_value FROM {$this->table} WHERE setting_key = :key LIMIT 1");
        $stmt->execute(['key' => $key]);
        $result = $stmt->fetch();
        return $result ? $result['setting_value'] : $default;
    }
}