<?php
class Auth {
    public static function login($user) {
        $_SESSION['user'] = $user;
        $_SESSION['logged_in'] = true;
    }
    
    public static function logout() {
        unset($_SESSION['user']);
        unset($_SESSION['logged_in']);
        session_destroy();
    }
    
    public static function check() {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }
    
    public static function user() {
        return $_SESSION['user'] ?? null;
    }
    
    public static function isAdmin() {
        $user = self::user();
        return $user && $user['role'] === 'admin';
    }
    
    public static function requireAuth() {
        if (!self::check()) {
            header('Location: /login');
            exit;
        }
    }
    
    public static function requireAdmin() {
        self::requireAuth();
        if (!self::isAdmin()) {
            header('Location: /');
            exit;
        }
    }
}
?>
