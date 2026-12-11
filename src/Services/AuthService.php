<?php

namespace App\Services;

use App\Repositories\UserRepository;

class AuthService
{
    public function __construct(
        private UserRepository $users
    ) {
    }

    public function authenticate(
        string $email,
        string $password
    ): ?array {
        $user = $this->users->findByEmail($email);

        if ($user === null) {
            return null;
        }

        if (!password_verify(
            $password,
            $user['password']
        )) {
            return null;
        }

        return $user;
    }
}