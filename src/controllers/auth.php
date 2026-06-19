<?php

class AuthController
{
    public function get_login()
    {
        view('login', ['pageTitle' => 'Masukke ' . APP_NAME]);
    }

    public function get_logout() {}

    public function get_register()
    {
        view('register', ['pageTitle' => 'Daftar. ' . APP_NAME]);
    }
}
