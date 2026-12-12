<?php

class HealthController
{
    public function index(): void
    {
        echo json_encode(['status' => 'ok']);
    }

    public function database(): void
    {
        try {
            $pdo = Database::getConnection();
            $count = $pdo->query('SELECT COUNT(*) FROM roles')->fetchColumn();

            echo json_encode(['status' => 'ok', 'roles' => (int) $count]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
        }
    }
}
