<?php
namespace App\Core;
final class Env {
    private static array $vars = [];
    public static function load(string $path): void {
        if (!is_file($path)) return;
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
        foreach ($lines as $line) {
            if (str_starts_with(trim($line), '#')) continue;
            if (!str_contains($line, '=')) continue;
            [$k,$v] = array_map('trim', explode('=', $line, 2));
            self::$vars[$k] = $v;
        }
    }
    public static function get(string $key, ?string $default=null): ?string {
        return self::$vars[$key] ?? $default;
    }
}
