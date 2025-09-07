<?php
declare(strict_types=1);

use App\Core\{Env, ErrorHandler, Router};
ob_start();
require __DIR__ . '/../vendor/autoload.php';

session_name('hpc_tracker');
session_start();

Env::load(__DIR__ . '/../.env');
ErrorHandler::register();

$router = new Router();
require __DIR__ . '/../config/routes.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if ($uri === '/index.php') { $uri = '/'; }
echo $router->dispatch($method, $uri);
ob_end_flush(); 