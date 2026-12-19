<?php

class AdminController
{
    public function ping(): void
    {
        $user = Auth::requireAdmin();

        echo json_encode([
            'message' => 'Welcome to the admin area',
            'admin' => $user['name'],
        ]);
    }
}
