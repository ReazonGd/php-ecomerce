<?php
class Session
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
    }

    public static function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function get(string $key): mixed
    {
        return $_SESSION[$key] ?? null;
    }

    public static function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }

    public static function destroy(): void
    {
        session_destroy();
    }

    public static function isLogged(): bool
    {
        return self::has('user_id');
    }

    // Kalau belum login → tendang ke /login
    public static function requireLogin(): void
    {
        if (!self::isLogged()) {
            header('Location: ' . BASE_URL . '/auth/login?from=' . $_SERVER['REQUEST_URI']);
            exit;
        }
    }

    public static function requireAdmin(): void
    {
        self::requireLogin();
        if (self::get('role') !== 'admin') {
            http_response_code(403);
            view('403');
            exit;
        }
    }

    // Simpan pesan sekali tampil (notifikasi setelah redirect)
    public static function flash(string $key, string|array $msg): void
    {
        $_SESSION['flash'][$key] = $msg;
    }

    public static function getFlash(string $key): string|array|null
    {
        $msg = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
}
