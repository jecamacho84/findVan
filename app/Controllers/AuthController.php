<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;

class AuthController extends BaseController
{
    public function loginForm(): void
    {
        $this->view('auth/login', ['title' => 'Login'], 'layouts/guest');
    }

    public function login(): void
    {
        verify_csrf();
        $login = (string) Request::input('login');
        $password = (string) Request::input('password');
        if (!Auth::attempt($login, $password)) {
            flash('error', 'Credenciais inválidas.');
            redirect('/login');
        }
        $this->logger->log('login', 'auth');
        redirect('/dashboard');
    }

    public function logout(): void
    {
        Auth::logout();
        redirect('/login');
    }
}
