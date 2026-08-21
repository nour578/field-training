<?php

namespace App\Models;

use App\Core\Model;

class Attachment extends Model
{
    protected string $table = 'attachments';
    protected string $primaryKey = 'attachment_id';

    public function getEntityAttachments(string $entityType, int $entityId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE entity_type = :type AND entity_id = :id ORDER BY uploaded_at DESC");
        $stmt->execute(['type' => $entityType, 'id' => $entityId]);
        return $stmt->fetchAll();
    }
}