<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Auth;
use App\Validator;

final class AuthController
{
    public function showLogin(): void
    {
        if (is_logged_in()) {
            redirect('/dashboard');
        }
        render('auth/login', [
            'title'  => 'Sign in — PanipOne',
            'active' => 'login',
        ], null);
    }

    public function login(): void
    {
        require_csrf();

        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $v = new Validator(['email' => $email, 'password' => $password]);
        if (!$v->validate(['email' => 'required|email|max:190', 'password' => 'required|min:3|max:255'])) {
            keep_old(['email' => $email]);
            flash('error', $v->firstError() ?? 'Invalid credentials.');
            redirect('/login');
        }

        $user = Auth::attempt($email, $password);
        if ($user === null) {
            keep_old(['email' => $email]);
            flash('error', 'Invalid email or security key.');
            redirect('/login');
        }

        redirect('/dashboard');
    }

    public function logout(): void
    {
        require_csrf();
        Auth::logout();
        redirect('/login');
    }
}
