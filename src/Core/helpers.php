<?php
declare(strict_types=1);

if (!function_exists('render')) {
    function render(string $view, array $data = []): void {
        // Try both, but prefer singular since your error shows /view/
        $candidates = [
            dirname(__DIR__, 2) . '/src/View',
            dirname(__DIR__, 2) . '/src/Views',
        ];
        foreach ($candidates as $base) {
            $file = $base . '/' . ltrim($view, '/') . '.php';
            if (is_file($file)) {
                extract($data, EXTR_SKIP);
                require $file;
                return;
            }
        }
        http_response_code(500);
        echo "View not found. Looked in:\n - " .
             implode("\n - ", array_map(fn($b) => $b . '/' . ltrim($view,'/') . '.php', $candidates));
    }
}
