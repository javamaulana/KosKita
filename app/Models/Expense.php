<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Expense extends Model
{
    public function create(string $description, float $amount, string $proofPath, int $recordedBy): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO expenses (description, amount, proof_image, recorded_by, created_at)
             VALUES (:description, :amount, :proof_image, :recorded_by, NOW())"
        );
        return $stmt->execute([
            'description' => $description,
            'amount' => $amount,
            'proof_image' => $proofPath,
            'recorded_by' => $recordedBy,
        ]);
    }

    public function total(): float
    {
        $stmt = $this->db->query('SELECT COALESCE(SUM(amount), 0) AS total FROM expenses');
        return (float) $stmt->fetch()['total'];
    }

    public function all(): array
    {
        $sql = "SELECT e.*, u.name AS recorder_name
                FROM expenses e
                JOIN users u ON u.id = e.recorded_by
                ORDER BY e.created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function latest(int $limit = 5): array
    {
        $stmt = $this->db->prepare(
            "SELECT e.created_at, e.amount, e.description, u.name AS actor_name, 'EXPENSE' AS activity_type
             FROM expenses e
             JOIN users u ON u.id = e.recorded_by
             ORDER BY e.created_at DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}

