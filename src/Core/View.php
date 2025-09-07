<?php
namespace App\Core;
final class View {
    public static function render(string $template, array $vars=[]): string {
        extract($vars);
        ob_start();
        include __DIR__ . '/../View/' . $template . '.php';
        return ob_get_clean();
    }
    public static function e(string $v): string {
        return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
    }
}
