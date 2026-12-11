<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\AuthService;

class AuthController
{
    public function __construct(
        private AuthService $authService
    ) {}

    public function login(string $email, string $password): bool
    {
        $user = $this->authService->authenticate($email, $password);

        if ($user === null) {
            return false;
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }

        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'firstname' => (string) $user['firstname'],
            'lastname' => (string) $user['lastname'],
            'email' => (string) $user['email'],
            'role' => (string) $user['role'],
        ];

        return true;
    }

    public function logout(): void
    {
        $_SESSION = [];

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }
}