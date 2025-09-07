<?php
namespace App\Controller;
use App\Core\{View, Csrf};
use App\Model\User;

final class AuthController {
    private User $users;
    public function __construct() { $this->users = new User(); }

    public function loginForm(): string {
        return View::render('auth/login', ['csrf' => Csrf::field(), 'error' => null]);
    }
    public function login(): string {
        Csrf::verify();
        $email = trim($_POST['email'] ?? '');
        $pw = $_POST['password'] ?? '';
        $userId = $this->users->verifyCredentials($email, $pw);
        if ($userId !== null) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $userId;
            header('Location: /jobs');
            return '';
        }
        return View::render('auth/login', ['csrf' => Csrf::field(), 'error' => 'Login fehlgeschlagen']);
    }
    public function logout(): string {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time()-42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        header('Location: /');
        return '';
    }
}
