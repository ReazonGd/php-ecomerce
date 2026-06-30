<?php

class AuthController
{
    private UserModel $users;
    public function __construct()
    {
        $this->users = new UserModel();
    }

    public function get_login()
    {
        view('login', ['pageTitle' => 'Masukke ' . APP_NAME]);
    }

    public function get_logout()
    {
        Session::destroy();
        header('Location: ' . BASE_URL . '/auth/login');
    }

    public function post_login(): void
    {
        $from = $_POST['_from'];
        $email = trim($_POST['email']    ?? '');
        $pass  =     $_POST['password']  ?? '';

        $user  = $this->users->findByEmail($email);

        if (!$user || !password_verify($pass, $user['password_hash'])) {
            Session::flash('error', 'Email atau password salah.');
            header('Location: ' . BASE_URL . '/auth/login?from=' . $from);
            exit;
        }

        Session::set('user_id',   $user['id']);
        Session::set('user_name', $user['name']);
        Session::set('role',      $user['role']);

        if (!$from) {
            if ($user['role'] === 'admin') {
                header('Location: ' . BASE_URL . '/admin');
            } else {
                header('Location: ' . BASE_URL . '/my');
            }
        } else {
            header('Location: ' . BASE_URL . $from);
        }
        exit;
    }

    public function get_register()
    {
        view('register', ['pageTitle' => 'Daftar. ' . APP_NAME]);
    }

    public function post_register()
    {
        $from       = $_POST['_from'];
        $name       = trim($_POST['name']     ?? '');
        $email      = trim($_POST['email']    ?? '');
        $phone      = trim($_POST['phone']    ?? '');
        $address    = trim($_POST['address']  ?? '');
        $pass       = $_POST['password']      ?? '';
        $conf       = $_POST['confirm-password']   ?? '';

        $errors = [];
        if (!$name)                                         $errors[] = 'Nama wajib diisi';
        if (!$address)                                      $errors[] = 'Alamat wajib diisi';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL))     $errors[] = 'Format email tidak valid';
        if (!preg_match('/^(62)[0-9]{8,13}$/', $phone))     $errors[] = 'Format Nomor telepon tidak valid';
        if (strlen($pass) < 6)                              $errors[] = 'Password minimal 6 karakter';
        if ($pass !== $conf)                                $errors[] = 'Konfirmasi password tidak cocok';
        if ($this->users->emailExists($email))              $errors[] = 'Email sudah terdaftar';

        if ($errors) {
            Session::flash('error', implode(', ', $errors));
            header('Location: ' . BASE_URL . '/auth/register?from=' . $from);
            exit;
        }

        $this->users->create($name, $email, $phone, $pass, $address);
        Session::flash('success', 'Registrasi berhasil! Silakan login.');
        header('Location: ' . BASE_URL . '/auth/login?from=' . $from);
        exit;
    }
}
