<?php

namespace App\Models;

use App\Core\Model;

class PasswordResetToken extends Model
{
    protected string $table = 'password_resets';
    protected string $primaryKey = 'reset_id';

    public function getValidToken(string $token): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE token = :token AND used_at IS NULL AND expires_at > NOW() LIMIT 1");
        $stmt->execute(['token' => $token]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
}