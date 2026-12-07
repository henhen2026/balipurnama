<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Flash;
use App\Core\View;

final class AuthController
{
    public function login(): void
    {
        Auth::guestOnly();
        View::render('admin.login', [
            'title' => 'Masuk Dashboard — ' . setting('site_name'),
        ], 'layouts.auth');
    }

    public function attempt(): void
    {
        Auth::guestOnly();
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            Flash::add('error', 'Email dan kata sandi wajib diisi.');
            flash_old(['email' => $email]);
            redirect('/admin/login');
        }

        $result = Auth::attempt($email, $password);
        if (!$result['ok']) {
            Flash::add('error', $result['error']);
            flash_old(['email' => $email]);
            redirect('/admin/login');
        }

        $next = (string) ($_POST['next'] ?? '');
        if ($next === '' || !str_starts_with($next, '/admin')) {
            $next = '/admin';
        }
        Flash::add('success', 'Selamat datang kembali, ' . (Auth::user()['name'] ?? 'Admin') . '.');
        redirect($next);
    }

    public function logout(): void
    {
        log_activity('logout', 'Admin keluar dari dashboard');
        Auth::logout();
        Flash::add('success', 'Anda telah keluar dari dashboard.');
        redirect('/admin/login');
    }
}
