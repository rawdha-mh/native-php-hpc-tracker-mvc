<?php
namespace App\Core;
final class Csrf {
    public static function token(): string {
        if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
        return $_SESSION['csrf'];
    }
    public static function field(): string {
        $name = Env::get('CSRF_TOKEN_NAME', '_csrf');
        return '<input type="hidden" name="'.$name.'" value="'.htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8').'">';
    }
    public static function verify(): void {
        $name = Env::get('CSRF_TOKEN_NAME', '_csrf');
        $token = $_POST[$name] ?? '';
        if (!hash_equals($_SESSION['csrf'] ?? '', $token)) {
            http_response_code(403);
            exit('CSRF validation failed');
        }
    }
}
