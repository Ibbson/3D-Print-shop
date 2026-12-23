<?php

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

header('Content-Type: application/json');

require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/Router.php';
require_once __DIR__ . '/../src/Auth.php';
require_once __DIR__ . '/../src/Controllers/HealthController.php';
require_once __DIR__ . '/../src/Controllers/AuthController.php';
require_once __DIR__ . '/../src/Controllers/AdminController.php';
require_once __DIR__ . '/../src/Controllers/ProductController.php';

$router = new Router();

$health = new HealthController();
$router->add('GET', '/health', [$health, 'index']);
$router->add('GET', '/health/db', [$health, 'database']);

$auth = new AuthController();
$router->add('POST', '/register', [$auth, 'register']);
$router->add('POST', '/login', [$auth, 'login']);
$router->add('GET', '/me', [$auth, 'me']);
$router->add('POST', '/logout', [$auth, 'logout']);

$admin = new AdminController();
$router->add('GET', '/admin/ping', [$admin, 'ping']);

$products = new ProductController();
$router->add('GET', '/products', [$products, 'index']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);