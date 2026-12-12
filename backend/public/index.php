<?php
header('Content-Type: application/json');

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

echo json_encode([
    'message' => 'API is running',
    'path' => $path,
]);
