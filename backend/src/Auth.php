<?php

class Auth
{
    public static function user(): ?array
    {
        if (!isset($_SESSION['user_id'])) {
            return null;
        }

        $pdo = Database::getConnection();

        $stmt = $pdo->prepare(
            'SELECT u.id, u.email, u.name, r.name AS role
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE u.id = ?'
        );
        $stmt->execute([$_SESSION['user_id']]);

        return $stmt->fetch() ?: null;
    }

    public static function requireLogin(): array
    {
        $user = self::user();

        if (!$user) {
            http_response_code(401);
            echo json_encode(['error' => 'Not logged in']);
            exit;
        }

        return $user;
    }

    public static function requireAdmin(): array
    {
        $user = self::requireLogin();

        if ($user['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['error' => 'Admin access required']);
            exit;
        }

        return $user;
    }
}
