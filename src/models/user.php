<?php
class UserModel extends BaseModel
{

    public function findByEmail(string $email): ?array
    {
        $row = $this->query('SELECT * FROM users WHERE email = :e', [':e' => $email])->fetch();
        return $row ?: null;
    }

    public function findById(int $id): ?array
    {
        $row = $this->query('SELECT * FROM users WHERE id = :id', [':id' => $id])->fetch();
        return $row ?: null;
    }

    public function emailExists(string $email): bool
    {
        return (int) $this->query('SELECT COUNT(*) FROM users WHERE email = :e', [':e' => $email])->fetchColumn() > 0;
    }

    public function create(string $name, string $email, string $phone, string $password, string $address, string $role = 'customer'): int
    {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $this->query(
            'INSERT INTO users (name, email, phone, address, password_hash, role) VALUES (:name, :email, :phone, :address, :hash, :role)',
            [':name' => $name, ':email' => $email, ':phone' => $phone, ':address' => $address, ':hash' => $hash, ':role' => $role]
        );
        return (int) $this->db->lastInsertId();
    }

    public function getAll(): array
    {
        return $this->query('SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC')->fetchAll();
    }

    public function updateRole(int $id, string $role): void
    {
        $this->query('UPDATE users SET role = :role WHERE id = :id', [':role' => $role, ':id' => $id]);
    }
}
