<?php

// user controller 
class MyController
{

    public function get_index()
    {
        view('user-profile', ['pageTitle' => 'profilku']);
    }
    public function get_cart()
    {
        // view('user', ['pageTitle' => 'profilku']);
    }

    public function get_transaction()
    {
        view('transaction', ['pageTitle' => 'profilku']);
    }
    public function get_checkout()
    {
        view('chekout-view', ['pageTitle' => 'chekout']);
    }

    public function post_transaction() {}
}
