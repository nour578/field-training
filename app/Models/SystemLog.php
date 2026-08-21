<?php

namespace App\Models;

use App\Core\Model;

class SystemLog extends Model
{
    protected string $table = 'system_logs';
    protected string $primaryKey = 'log_id';

    public function logAction(int $userId, string $action, string $ipAddress, string $details = ''): bool
    {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (user_id, action, ip_address, details) VALUES (:user_id, :action, :ip, :details)");
        return $stmt->execute([
            'user_id' => $userId,
            'action' => $action,
            'ip' => $ipAddress,
            'details' => $details
        ]);
    }
}