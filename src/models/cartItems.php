<?php
class cartItemsModel extends BaseModel
{

    public function addItem(
        int $cart_id,
        int $product_id,
        int $quantity,
        int $unit_price
    ) {
        $this->query('INSERT INTO cart_items (cart_id, product_id, quantity, unit_price)
        VALUES (:cart_id, :product_id, :quantity, :unit_price)', [
            ':cart_id' => $cart_id,
            ':product_id' => $product_id,
            ':quantity' => $quantity,
            ':unit_price' => $unit_price,
        ]);
    }

    public function updateQuantity(
        int $cart_id,
        int $product_id,
        int $quantity,
    ) {
        $this->query('UPDATE cart_items SET quantity=:quantity 
        WHERE cart_id=:cart_id AND product_id=:product_id', [
            ':quantity' => $quantity,
            ':cart_id' => $cart_id,
            ':product_id' => $product_id
        ]);
    }

    public function removeItem(
        int $cart_id,
        int $product_id,
    ) {
        $this->query('DELETE FROM cart_items 
        WHERE cart_id=:cart_id AND product_id=:product_id', [
            ':cart_id' => $cart_id,
            ':product_id' => $product_id
        ]);
    }

    // public function getItemsByCartId(int $cart_id)
    // {
    //     return $this->query('SELECT * FROM cart_items WHERE cart_id=:cart_id', [
    //         ':cart_id' => $cart_id
    //     ])->fetchAll();
    // }

    public function deleteInactiveItems(int $cart_id)
    {
        return $this->query('DELETE ci
        FROM cart_items ci
        JOIN products p ON p.id = ci.product_id
        WHERE ci.cart_id = :cart_id
        AND p.is_active = 0', [
            ':cart_id' => $cart_id
        ]);
    }

    public function deleteAllInactiveItems()
    {
        return $this->query('DELETE ci
        FROM cart_items ci
        JOIN products p ON p.id = ci.product_id
        p.is_active = 0');
    }

    public function getAllItemOnActiveCart(int $user_id)
    {
        return $this->query(
            "SELECT
            ci.id,
            ci.cart_id,
            ci.product_id,
            ci.quantity,
            ci.unit_price,

            p.name,
            p.description,
            p.image_url,
            p.price,
            p.stock_qty,
            p.sku,

            c.id AS cart_id
        FROM carts c
        INNER JOIN cart_items ci
            ON c.id = ci.cart_id
        INNER JOIN products p
            ON p.id = ci.product_id
        WHERE
            c.status = 'open'
            AND c.user_id = :user_id",
            [
                ':user_id' => $user_id
            ]
        )->fetchAll();
    }

    public function getItemById(int $id)
    {
        return $this->query('SELECT * FROM cart_items WHERE id=:id', [
            ':id' => $id
        ])->fetchAll();
    }



    public function getItemsByCartId(int $cart_id, $onlyActiveProduct = true)
    {
        $optional_condition = $onlyActiveProduct ? " AND p.is_active = 1" : "";
        return $this->query(
            "SELECT
            ci.id,
            ci.cart_id,
            ci.product_id,
            ci.quantity,
            ci.unit_price,

            p.name,
            p.description,
            p.image_url,
            p.price,
            p.stock_qty,
            p.sku,

            c.id AS cart_id
        FROM carts c
        INNER JOIN cart_items ci
            ON c.id = ci.cart_id
        INNER JOIN products p
            ON p.id = ci.product_id
        WHERE
            c.id = :id {$optional_condition}",
            [
                ':id' => $cart_id,
            ]
        )->fetchAll();
    }

    public function getItemOnActiveCart(int $product_id, int $user_id)
    {
        return $this->query('SELECT * from carts c 
         join cart_items ci on c.id=ci.cart_id 
         where c.status=\'open\' AND ci.product_id=:product_id AND c.user_id=:user_id', [
            ':user_id' => $user_id,
            ':product_id' => $product_id
        ])->fetch();
    }

    public function deleteFromActiveCart(int $product_id, int $user_id)
    {
        return $this->query('DELETE ci
        FROM cart_items ci
        INNER JOIN carts c
            ON c.id = ci.cart_id
        WHERE
            c.user_id = :user_id
            AND c.status = \'open\'
            AND ci.product_id = :product_id', [
            ':product_id' => $product_id,
            ':user_id' => $user_id
        ]);
    }

    // public function findItem() {}
    // public function clearCart() {}
    // public function calculateTotal() {}
    // public function countItems() {}
}
