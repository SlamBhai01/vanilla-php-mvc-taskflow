<?php
/** @var \App\Core\Router $router */
use App\Controllers\TaskController;

$router->get('/', [TaskController::class, 'index']);
$router->post('/store', [TaskController::class, 'store']);
$router->post('/toggle', [TaskController::class, 'toggle']);
$router->post('/delete', [TaskController::class, 'delete']);