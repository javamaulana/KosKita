<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\User;

class ProfileController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $this->view('profile/index', ['title' => 'Profil']);
    }

    public function updatePhone(): void
    {
        Auth::requireLogin();
        $phone = trim($_POST['phone_number'] ?? '');
        if ($phone === '') {
            set_flash('error', 'Nomor HP tidak boleh kosong.');
            redirect('/profile');
        }

        $user = Auth::user();
        $userModel = new User();
        $userModel->updatePhone((int) $user['id'], $phone);

        $updated = $userModel->findById((int) $user['id']);
        Auth::login([
            'id' => (int) $updated['id'],
            'name' => $updated['name'],
            'email' => $updated['email'],
            'role' => $updated['role'],
            'phone_number' => $updated['phone_number'],
        ]);

        set_flash('success', 'Nomor HP berhasil diperbarui.');
        redirect('/profile');
    }
}

