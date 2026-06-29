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


        view('user/profile', [
            'pageTitle' => 'profilku',
            'userData' => $userData,
            'cartData' => $cartData,
            'cartList' => $cartList
        ]);
    }
    public function get_cart()
    {
        // view('user', ['pageTitle' => 'profilku']);
    }

    public function get_transaction($id)
    {
        if ($id)
            view('user/transaction-detail', ['pageTitle' => 'transaksi #' . $id]);
        else
            view('user/transaction', ['pageTitle' => 'semua transaksi']);
    }
    public function get_checkout()
    {
        view('user/chekout', ['pageTitle' => 'chekout']);
    }
    public function get_payment()
    {
        view('user/payment', ['pageTitle' => 'chekout']);
    }

    public function post_transaction() {}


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
}
