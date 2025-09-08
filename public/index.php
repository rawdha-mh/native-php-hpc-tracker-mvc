<?php
declare(strict_types=1);

ini_set('display_errors','1');
error_reporting(E_ALL);

require __DIR__ . '/../vendor/autoload.php';

// Comment these out during debugging
// use App\Core\{Env, ErrorHandler, Router};
use App\Core\Router;

// If you need env vars, you can keep Env::load; but ErrorHandler can hide details
// Env::load(__DIR__ . '/../.env');
// ErrorHandler::register();

session_name('hpc_tracker');
session_start();

$router = new Router();
require __DIR__ . '/../config/routes.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if ($uri === '/index.php') { $uri = '/'; }

try {
  $out = $router->dispatch($method, $uri);
  echo $out;
} catch (Throwable $e) {
  http_response_code(500);
  header('Content-Type: text/plain');
  echo "FATAL: ".$e->getMessage()."\n".$e->getFile().":".$e->getLine()."\n\n".$e->getTraceAsString();
}
