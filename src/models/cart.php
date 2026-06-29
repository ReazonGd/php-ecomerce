<?php
class cartsModel extends BaseModel
{
    function createCart(int $userId)
    {
        $this->query('INSERT INTO carts (user_id)
        VALUES (:user_id)', [':user_id' => $userId]);

        return (int) $this->db->lastInsertId();
    }

    function getOpenCartByUserId(int $userId)
    {
        return $this->query('SELECT * FROM carts WHERE user_id = :user_id AND status=:status', [
            ':user_id' => $userId,
            ':status'  => 'open'
        ])->fetch() ?: null;
    }

    function getCartById(int $id)
    {
        return $this->query('SELECT * FROM carts WHERE id=:id', [
            ':id' => $id
        ])->fetch() ?: null;
    }

    function getOpenCartsByUserId(int $userId)
    {
        return $this->query('SELECT * FROM carts WHERE user_id = :user_id AND status=\'open\'', [
            ':user_id' => $userId
        ])->fetch();
    }

    function updateStatus(int $id, string $status)
    {
        if (!in_array($status, ['open', 'checked_out', 'abandoned'], true)) return false;

        $this->query('UPDATE carts SET status=:status WHERE id=:id', [
            ':id' => $id,
            ':status' => $status,
        ]);

        return true;
    }
}
