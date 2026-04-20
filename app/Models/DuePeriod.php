<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class DuePeriod extends Model
{
    public function all(): array
    {
        $stmt = $this->db->query('SELECT * FROM due_periods ORDER BY year DESC, month DESC');
        return $stmt->fetchAll();
    }

    public function create(int $month, int $year, float $total, string $dueDate): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO due_periods (month, year, total_amount, due_date, status, created_at)
             VALUES (:month, :year, :total, :due_date, 'OPEN', NOW())"
        );
        return $stmt->execute([
            'month' => $month,
            'year' => $year,
            'total' => $total,
            'due_date' => $dueDate,
        ]);
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM due_periods WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $period = $stmt->fetch();
        return $period ?: null;
    }
}

