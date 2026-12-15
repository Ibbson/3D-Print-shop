<?php

class AuthController
{
    public function register(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (!is_array($data)) {
            $data = [];
        }

        $name = trim($data['name'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';

        $errors = [];

        if ($name === '') {
            $errors['name'] = 'Name is required';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'A valid email is required';
        }

        if (strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters';
        }

        if ($errors) {
            http_response_code(422);
            echo json_encode(['errors' => $errors]);
            return;
        }

        $pdo = Database::getConnection();

        $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$email]);

        if ($check->fetch()) {
            http_response_code(409);
            echo json_encode(['error' => 'Email is already registered']);
            return;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $insert = $pdo->prepare(
            'INSERT INTO users (email, password_hash, name) VALUES (?, ?, ?)'
        );
        $insert->execute([$email, $hash, $name]);

        http_response_code(201);
        echo json_encode([
            'id' => (int) $pdo->lastInsertId(),
            'email' => $email,
            'name' => $name,
        ]);
    }
}
