<?php

// user controller 
class myController
{
    private UserModel $user;
    private cartsModel $carts;
    private cartItemsModel $cartItems;
    private orderModel $order;
    private ProductModel $product;
    public function __construct()
    {
        Session::requireLogin();

        $this->user = new UserModel();
        $this->carts = new cartsModel();
        $this->cartItems = new cartItemsModel();
        $this->order = new orderModel();
        $this->product = new ProductModel();
    }

    public function get_index()
    {
        $user_id = Session::get('user_id');

        $userData = $this->user->findById($user_id);
        $cartData = $this->carts->getOpenCartsByUserId($user_id);
        $cartList = $this->cartItems->getAllItemOnActiveCart($user_id);
        $orders   = $this->order->getOrdersByUser($user_id);

        view('user/profile', [
            'pageTitle' => 'profilku',
            'userData' => $userData,
            'cartData' => $cartData,
            'cartList' => $cartList,
            'orders' => $orders
        ]);
    }

    public function get_transaction($id = 'index')
    {
        if ($id == 'index')
            view('user/transaction', ['pageTitle' => 'semua transaksi']);
        else {
            if (!filter_var($id, FILTER_VALIDATE_INT)) notFound();

            $user_id    = Session::get('user_id');
            $id = (int) $id;
            $order = $this->order->getOrderById($id);
            if (!$order) notFound();

            if ($order['user_id'] !== $user_id) notAllowed();

            $userData = $this->user->findById($user_id);
            $cart = $this->carts->getCartById($order['cart_id']);

            // show all product even its ont active.  
            $cartList = $this->cartItems->getItemsByCartId($order['cart_id'], false);

            view('user/transaction-detail', [
                'pageTitle' => 'transaksi #' . $id,
                'cart' => $cart,
                'order' => $order,
                'cartList' => $cartList,
                'userData' => $userData
            ]);
        }
    }

    public function post_transaction($subAction = 'index', $id = null)
    {
        if ($subAction == 'index')
            notFound();
        else if ($subAction == 'finish') {
            if (!filter_var($id, FILTER_VALIDATE_INT)) notFound();

            $user_id    = Session::get('user_id');

            $id = (int) $id;
            $order = $this->order->getOrderById($id);
            if (!$order) notFound();

            if ($order['user_id'] !== $user_id) notAllowed();

            $this->order->updateStatus($id, 'ended');
            header('Location: ' . BASE_URL . '/my/transaction/' . $id);
        } else if ($subAction == 'pay') {
            if (!filter_var($id, FILTER_VALIDATE_INT)) notFound();

            $user_id    = Session::get('user_id');

            $id = (int) $id;
            $order = $this->order->getOrderById($id);
            if (!$order) notFound();

            if ($order['user_id'] !== $user_id) notAllowed();

            $cartList = $this->cartItems->getItemsByCartId($order['cart_id']);

            $this->product->beginTransaction();

            foreach ($cartList as $item) {
                $product = $this->product->findById($item['product_id']);

                if (!$product) continue;
                if ($product['stock_qty'] < $item['quantity']) {
                    $this->product->rollBack();
                    Session::flash('error', 'stok produk tidak mencukupi.');
                    header('Location: ' . BASE_URL . '/my/transaction/' . $id);
                    exit;
                }

                $this->product->updateStock($item['product_id'], $product['stock_qty'] -  $item['quantity']);
            }

            $this->product->commit();

            $this->order->updatePaymentStatus($id, 'paid');

            header('Location: ' . BASE_URL . '/my/transaction/' . $id);
        }
    }

    public function get_checkout()
    {
        $user_id = Session::get('user_id');

        $userData = $this->user->findById($user_id);
        $cartData = $this->carts->getOpenCartsByUserId($user_id);
        $cartList = $this->cartItems->getAllItemOnActiveCart($user_id);
        view('user/chekout', [
            'pageTitle' => 'chekout',
            'userData' => $userData,
            'cartData' => $cartData,
            'cartList' => $cartList
        ]);
    }

    public function post_cart($mode = 'index', ?int $id = null)
    {
        $from = $_POST['_from'] ?? '/';

        switch ($mode) {
            case 'save':
                $user_id    = Session::get('user_id');
                $product_id = (int) $_POST['product_id'];
                $quantity   = (int) $_POST['quantity'];

                $product = $this->product->findById($product_id);
                if (!$product) {
                    Session::flash('error', 'product not found.');
                    header('Location: ' . BASE_URL . $from);
                    exit;
                }

                $open_cart = $this->carts->getOpenCartByUserId($user_id);
                if (!$open_cart) {
                    $open_cart_id = $this->carts->createCart($user_id);
                    $this->cartItems->addItem($open_cart_id, $product_id, $quantity, $product['price']);
                } else {
                    $checkForProduct = $this->cartItems->getItemOnActiveCart($product_id, $user_id);

                    if ($checkForProduct) $this->cartItems->updateQuantity($open_cart['id'], $product_id, $quantity);
                    else $this->cartItems->addItem($open_cart['id'], $product_id, $quantity, $product['price']);
                }

                Session::flash('success', 'Berhasil menyimpan!');
                break;

            case 'delete':
                $user_id    = Session::get('user_id');
                $product_id = (int) $_POST['product_id'];


                $this->cartItems->deleteFromActiveCart($product_id, $user_id);
                Session::flash('success', 'Berhasil menghapus dari keranjang');

                break;
            default:
                break;
        }
        header('Location: ' . BASE_URL . $from);
    }

    public function post_checkout()
    {
        $from = $_POST['_from'] ?? '/my';

        $user_id = Session::get('user_id');
        $shipping_address = trim($_POST['address'] ?? '');
        $payment = trim($_POST['payment'] ?? '');
        $notes = trim($_POST['notes'] ?? '');

        $open_cart = $this->carts->getOpenCartByUserId($user_id);
        if (!$open_cart || empty($open_cart)) {
            Session::flash('errors', 'keranjang kosong atau tidak ada.');
            header('Location: ' . BASE_URL . $from);
        }

        $cart_items = $this->cartItems->getAllItemOnActiveCart($user_id);

        if (count($cart_items) == 0) {
            Session::flash('errors', 'keranjang kosong atau tidak ada.');
            header('Location: ' . BASE_URL . $from);
        }

        $total = 0;

        foreach ($cart_items as $item) {
            $total += $item['quantity'] * $item['unit_price'];
        }

        $ppn = $total * 0.11;
        $grandTotal = $total + $ppn;

        $order_id = $this->order->createOrder($user_id, $open_cart['id'], $grandTotal, $payment, $notes, $shipping_address);
        $this->carts->updateStatus($open_cart['id'], 'checked_out');

        header('Location: ' . BASE_URL . '/my/transaction/' . $order_id);
    }
}
