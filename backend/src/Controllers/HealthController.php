<?php

class HealthController
{
    public function index(): void
    {
        echo json_encode(['status' => 'ok']);
    }
}
