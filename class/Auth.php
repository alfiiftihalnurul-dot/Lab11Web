<?php

class Auth
{
    public static function check()
    {
        return isset($_SESSION['user']) && is_array($_SESSION['user']);
    }

    public static function user()
    {
        return $_SESSION['user'] ?? null;
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            header('Location: /lab10lanjutan/auth/login');
            exit;
        }
    }

    public static function requireRole($role)
    {
        self::requireLogin();
        if ((self::user()['role'] ?? '') !== $role) {
            http_response_code(403);
            exit('403 - Anda tidak memiliki hak akses.');
        }
    }
}
