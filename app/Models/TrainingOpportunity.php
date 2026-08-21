<?php

namespace App\Models;

use App\Core\Model;

class TrainingOpportunity extends Model
{
    protected string $table = 'training_opportunities';
    protected string $primaryKey = 'opportunity_id';

    public function getAvailableOpportunities(int $semesterId): array
    {
        $sql = "SELECT o.*, c.company_name, c.city, s.specialization_name 
                FROM {$this->table} o
                JOIN companies c ON o.company_id = c.company_id
                LEFT JOIN specializations s ON o.specialization_id = s.specialization_id
                WHERE o.semester_id = :semester_id AND o.status = 'open' AND o.available_slots > 0
                ORDER BY o.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['semester_id' => $semesterId]);
        return $stmt->fetchAll();
    }

    public function decrementSlots(int $opportunityId): bool
    {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET available_slots = available_slots - 1 WHERE opportunity_id = :id AND available_slots > 0");
        return $stmt->execute(['id' => $opportunityId]);
    }
}