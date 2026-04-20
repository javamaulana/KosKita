<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Transaction extends Model
{
    public function create(int $userId, int $periodId, float $amount, string $proofPath): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO transactions (user_id, period_id, amount, proof_image, status, created_at)
             VALUES (:user_id, :period_id, :amount, :proof_image, 'PENDING', NOW())"
        );
        return $stmt->execute([
            'user_id' => $userId,
            'period_id' => $periodId,
            'amount' => $amount,
            'proof_image' => $proofPath,
        ]);
    }

    public function pending(): array
    {
        $sql = "SELECT t.*, u.name AS user_name, u.email AS user_email, d.month, d.year
                FROM transactions t
                JOIN users u ON u.id = t.user_id
                JOIN due_periods d ON d.id = t.period_id
                WHERE t.status = 'PENDING'
                ORDER BY t.created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare('UPDATE transactions SET status = :status WHERE id = :id');
        return $stmt->execute(['status' => $status, 'id' => $id]);
    }

    public function verifiedTotal(): float
    {
        $stmt = $this->db->query("SELECT COALESCE(SUM(amount), 0) AS total FROM transactions WHERE status = 'VERIFIED'");
        return (float) $stmt->fetch()['total'];
    }

    public function verifiedList(): array
    {
        $sql = "SELECT t.*, u.name AS user_name, d.month, d.year
                FROM transactions t
                JOIN users u ON u.id = t.user_id
                JOIN due_periods d ON d.id = t.period_id
                WHERE t.status = 'VERIFIED'
                ORDER BY t.created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function latestVerified(int $limit = 5): array
    {
        $stmt = $this->db->prepare(
            "SELECT t.created_at, t.amount, u.name AS actor_name, 'INCOME' AS activity_type
             FROM transactions t
             JOIN users u ON u.id = t.user_id
             WHERE t.status = 'VERIFIED'
             ORDER BY t.created_at DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function forUser(int $userId): array
    {
        $sql = "SELECT t.*, d.month, d.year
                FROM transactions t
                JOIN due_periods d ON d.id = t.period_id
                WHERE t.user_id = :user_id
                ORDER BY t.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function forUserPeriod(int $userId, int $periodId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM transactions WHERE user_id = :user_id AND period_id = :period_id ORDER BY created_at DESC LIMIT 1'
        );
        $stmt->execute(['user_id' => $userId, 'period_id' => $periodId]);
        $data = $stmt->fetch();
        return $data ?: null;
    }
}

