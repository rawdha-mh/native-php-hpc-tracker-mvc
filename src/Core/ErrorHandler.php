<?php
namespace App\Core;
final class ErrorHandler {
    public static function register(): void {
        set_error_handler(function($severity, $message, $file, $line) {
            self::log("ERROR [$severity] $message in $file:$line");
            http_response_code(500);
            echo "Internal Server Error";
            return true;
        });
        set_exception_handler(function($e) {
            self::log('EXCEPTION ' . $e->getMessage());
            http_response_code(500);
            echo "Internal Server Error";
        });
    }
    public static function log(string $msg): void {
        $logFile = Env::get('LOG_FILE', __DIR__ . '/../../storage/logs/app.log');
        @mkdir(dirname($logFile), 0777, true);
        @file_put_contents($logFile, "[" . date('c') . "] " . $msg . PHP_EOL, FILE_APPEND);
    }
}
