<?php

// user controller 
class MyController
{

    public function get_index()
    {
        view('my/profile', ['pageTitle' => 'profilku']);
    }
    public function get_cart()
    {
        // view('user', ['pageTitle' => 'profilku']);
    }

    public function get_transaction($id)
    {
        if ($id)
            view('my/transaction-detail', ['pageTitle' => 'transaksi #' . $id]);
        else
            view('my/transaction', ['pageTitle' => 'semua transaksi']);
    }
    public function get_checkout()
    {
        view('my/chekout', ['pageTitle' => 'chekout']);
    }
    public function get_payment()
    {
        view('my/payment', ['pageTitle' => 'chekout']);
    }

    public function post_transaction() {}
}
