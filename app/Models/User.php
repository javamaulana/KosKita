<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class User extends Model
{
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function allMembers(): array
    {
        $stmt = $this->db->query("SELECT * FROM users WHERE role = 'MEMBER' ORDER BY name ASC");
        return $stmt->fetchAll();
    }

    public function updatePhone(int $id, string $phone): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET phone_number = :phone WHERE id = :id');
        return $stmt->execute(['phone' => $phone, 'id' => $id]);
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }
}

