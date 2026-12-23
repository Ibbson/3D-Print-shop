<?php

class ProductController
{
    public function index(): void
    {
        $pdo = Database::getConnection();

        $stmt = $pdo->query(
            'SELECT id, name, description, price_cents, stock, image_url
             FROM products
             ORDER BY id'
        );

        echo json_encode($stmt->fetchAll());
    }
}