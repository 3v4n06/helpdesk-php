<?php

namespace App\Controllers;

use App\Services\AuthService;

class AuthController
{
    public function __construct(
        private AuthService $authService
    ) {
    }


    public function login(string $email, string $password): bool
    {
        $user = $this->authService->authenticate($email, $password);

        if ($user === null) {
            return false;
        }

        session_regenerate_id(true);


        $_SESSION['user'] = [
            'id' => $user['id'],
            'firstname' => $user['firstname'],
            'lastname' => $user['lastname'],
            'email' => $user['email'],
            'role' => $user['role']
        ];

        return true;
    }

    public function logout(): void
    {
        $_SESSION = [];

        session_destroy();
    }
}