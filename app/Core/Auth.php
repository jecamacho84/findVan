<?php

declare(strict_types=1);

namespace App\Core;

use App\Repositories\UserRepository;

final class Auth
{
    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function attempt(string $login, string $password): bool
    {
        $user = (new UserRepository())->findByLogin($login);
        if (!$user || !$user['status'] || !password_verify($password, $user['password'])) {
            return false;
        }
        unset($user['password']);
        $_SESSION['user'] = $user;
        return true;
    }

    public static function logout(): void
    {
        unset($_SESSION['user']);
        session_regenerate_id(true);
    }

    public static function requireAuth(array $roles = []): void
    {
        if (!self::check()) {
            flash('error', 'Faça login para continuar.');
            redirect('/login');
        }
        if ($roles !== [] && !in_array(self::user()['role_name'], $roles, true)) {
            http_response_code(403);
            echo 'Acesso negado';
            exit;
        }
    }
}
