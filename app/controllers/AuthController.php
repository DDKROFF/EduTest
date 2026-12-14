<?php
class AuthController {
    public function home() {
        if (Auth::check()) redirect(url(Auth::role()));
        include __DIR__ . '/../../views/home.php';
    }

    public static function captchaCode() {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $code = '';
        for ($i = 0; $i < 4; $i++) $code .= $chars[random_int(0, strlen($chars) - 1)];
        $_SESSION['captcha_code'] = $code;
        return $code;
    }

    public function loginForm() {
        if (Auth::check()) redirect(url(Auth::role()));
        $captcha = self::captchaCode();
        include __DIR__ . '/../../views/auth/login.php';
    }

    public function login() {
        check_csrf();
        $stored = strtoupper($_SESSION['captcha_code'] ?? '');
        $_SESSION['captcha_code'] = null;
        $given  = strtoupper(trim((string)($_POST['captcha'] ?? '')));
        if ($stored === '' || !hash_equals($stored, $given)) {
            flash_error('Неверная капча');
            redirect(url('login'));
        }
        $login = trim($_POST['login'] ?? '');
        $pwd   = $_POST['password'] ?? '';
        $stmt  = Database::get()->prepare('SELECT * FROM users WHERE login = ?');
        $stmt->execute([$login]);
        $u = $stmt->fetch();
        if ($u && password_verify($pwd, $u['password_hash'])) {
            if (isset($u['is_active']) && !$u['is_active']) {
                flash_error('Учётная запись заблокирована администратором');
                redirect(url('login'));
            }
            Auth::login($u);
            redirect(url($u['role']));
        }
        flash_error('Неверный логин или пароль');
        redirect(url('login'));
    }

    public function logout() {
        Auth::logout();
        redirect(url('home'));
    }

    public function photo() {
        if (!Auth::check()) { http_response_code(403); die('Forbidden'); }
        $id   = (int)($_GET['id'] ?? 0);
        $me   = (int)Auth::id();
        $role = Auth::role();

        if ($role === 'student' && $id !== $me) { http_response_code(403); die('Forbidden'); }

        if ($id <= 0) { http_response_code(404); die('Not found'); }

        $stmt = Database::get()->prepare("SELECT photo, photo_mime FROM users WHERE id=?");
        $stmt->execute([$id]);
        $u = $stmt->fetch();

        if (!$u || !$u['photo']) {
            header('Content-Type: image/svg+xml');
            header('Cache-Control: public, max-age=86400');
            echo '<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100">'
                . '<rect width="100" height="100" fill="#eff4ff"/>'
                . '<circle cx="50" cy="40" r="18" fill="#94a3b8"/>'
                . '<path d="M18 92 Q50 62 82 92" fill="#94a3b8"/>'
                . '</svg>';
            exit;
        }

        header('Content-Type: ' . $u['photo_mime']);
        if (!empty($_GET['v'])) header('Cache-Control: public, max-age=31536000, immutable');
        else                   header('Cache-Control: no-cache, must-revalidate');
        header('Content-Length: ' . strlen($u['photo']));
        echo $u['photo'];
        exit;
    }
}