<?php
class orderModel extends BaseModel
{
    public function createOrder(
        int $user_id,
        int $cart_id,
        int $total_amount,
        string $payment_method,
        string $notes,
        string $shipping_address,
    ) {
        $this->query('INSERT INTO orders (user_id, cart_id, total_amount, payment_method, notes, shipping_address)
        VALUES (:user_id, :cart_id, :total_amount, :payment_method, :notes, :shipping_address)', [
            ':user_id' => $user_id,
            ':cart_id' => $cart_id,
            ':total_amount' => $total_amount,
            ':payment_method' => $payment_method,
            ':notes' => $notes,
            ':shipping_address' => $shipping_address
        ]);

        return (int) $this->db->lastInsertId();
    }
    public function getOrderById(int $id)
    {
        return $this->query('SELECT * FROM orders WHERE id=:id', [
            ':id' => $id
        ])->fetch();
    }

    public function getOrdersByUser(int $user_id)
    {
        return $this->query('SELECT * FROM orders WHERE user_id=:user_id', [
            ':user_id' => $user_id
        ])->fetch();
    }

    public function updateStatus(int $id, string $status)
    {
        if (!in_array($status, [
            'sended',
            'processed',
            'finished',
            'ended'
        ], true)) return false;

        $this->query('UPDATE orders SET status=:status WHERE id=:id', [
            ':id' => $id,
            ':status' => $status,
        ]);

        return true;
    }

    public function updatePaymentStatus(int $id, string $status)
    {
        if (!in_array($status, [
            'pending',
            'paid',
            'failed',
            'refunded'
        ], true)) return false;

        $this->query('UPDATE orders SET status=:status WHERE id=:id', [
            ':id' => $id,
            ':status' => $status,
        ]);

        return true;
    }

    public function getOrdersByStatus(string $status)
    {
        if (!in_array($status, [
            'sended',
            'processed',
            'finished',
            'ended'
        ], true)) return null;

        $this->query('SELECT * FROM orders WHERE status=:status', [
            ':status' => $status,
        ]);
    }

    public function getDetailOrder(int $id){
        return $this->query('SELECT
            o.id,
            o.status,
            o.total_amount,
            o.shipping_address,
            o.payment_method,
            o.notes,
            o.ordered_at,
            o.updated_at,
            u.id AS user_id,
            u.name AS customer_name,
            u.email,
            u.phone
        FROM orders o
        JOIN users u ON u.id = o.user_id
        WHERE o.id = :id
        LIMIT 1', [
            ':id' => $id
        ])->fetch();
    }
}
