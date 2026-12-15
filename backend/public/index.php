<?php

header('Content-Type: application/json');

require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/Router.php';
require_once __DIR__ . '/../src/Controllers/HealthController.php';
require_once __DIR__ . '/../src/Controllers/AuthController.php';

$router = new Router();

$health = new HealthController();
$router->add('GET', '/health', [$health, 'index']);
$router->add('GET', '/health/db', [$health, 'database']);

$auth = new AuthController();
$router->add('POST', '/register', [$auth, 'register']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
