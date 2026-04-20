<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller
{
    public function loginForm(): void
    {
        if (Auth::check()) {
            redirect('/dashboard');
        }
        $this->view('auth/login', ['title' => 'Login']);
    }

    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        if ($email === '') {
            set_flash('error', 'Email wajib diisi.');
            redirect('/login');
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);
        if (!$user) {
            set_flash('error', 'Email tidak terdaftar.');
            redirect('/login');
        }

        Auth::login([
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
            'phone_number' => $user['phone_number'],
        ]);

        redirect('/dashboard');
    }

    public function logout(): void
    {
        Auth::logout();
        redirect('/login');
    }
}

