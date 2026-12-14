<?php
class Auth
{
    public static function user()
    {
        return $_SESSION['user'] ?? null;
    }
    public static function id()
    {
        return $_SESSION['user']['id'] ?? null;
    }
    public static function role()
    {
        return $_SESSION['user']['role'] ?? null;
    }
    public static function check()
    {
        return isset($_SESSION['user']);
    }

    public static function requireRole(string $role)
    {
        if (!self::check()) redirect(url('login'));
        if (self::role() !== $role) {
            http_response_code(403);
            die('Forbidden');
        }

        try {
            $stmt = Database::get()->prepare("SELECT is_active FROM users WHERE id=?");
            $stmt->execute([self::id()]);
            $active = $stmt->fetchColumn();
            if ($active !== false && !$active) {
                self::logout();
                redirect(url('login'));
            }
        } catch (Exception $e) {
        }
    }
    public static function login(array $u)
    {
        $_SESSION['user'] = [
            'id' => $u['id'],
            'login' => $u['login'],
            'full_name' => $u['full_name'],
            'role' => $u['role'],
            'group_id' => $u['group_id'],
        ];
    }
    public static function logout()
    {
        unset($_SESSION['user']);
    }
}
