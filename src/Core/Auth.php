<?php
namespace App\Core;
final class Auth {
    public static function check(): bool { return isset($_SESSION['user_id']); }
    public static function id(): ?int { return $_SESSION['user_id'] ?? null; }
}
