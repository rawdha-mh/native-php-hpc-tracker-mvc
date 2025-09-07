<?php

use App\Controller\{HomeController, AuthController, JobController};

$router->get('/', [HomeController::class, 'index']);
$router->get('/index.php', [HomeController::class, 'index']);
$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);

$router->get('/jobs', [JobController::class, 'index']);
$router->get('/jobs/create', [JobController::class, 'createForm']);
$router->post('/jobs', [JobController::class, 'store']);
$router->get('/jobs/{id}', [JobController::class, 'show']);
$router->post('/jobs/{id}/upload', [JobController::class, 'uploadResult']);

$router->get('/api/jobs', [JobController::class, 'apiList']);
