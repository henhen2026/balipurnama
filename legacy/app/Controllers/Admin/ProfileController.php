<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Flash;
use App\Core\Validator;
use App\Core\View;

final class ProfileController
{
    public function index(): void
    {
        View::render('admin.profile', [
            'title' => 'Profil Saya — ' . setting('site_name'),
            'user'  => Auth::user(),
        ], 'layouts.admin');
    }

    public function update(): void
    {
        $user = Auth::user();
        $result = Validator::validate($_POST, [
            'name'  => ['label' => 'Nama', 'rules' => 'required|max:120'],
            'email' => ['label' => 'Email', 'rules' => 'required|email|max:160'],
        ]);
        if ($result['errors']) {
            flash_old($_POST);
            flash_errors($result['errors']);
            redirect('/admin/profil');
        }
        $exists = Database::scalar('SELECT COUNT(*) FROM admins WHERE email = ? AND id != ?', [$result['data']['email'], (int) $user['id']]);
        if ($exists) {
            Flash::add('error', 'Email tersebut sudah digunakan akun lain.');
            flash_old($_POST);
            redirect('/admin/profil');
        }
        Database::update('admins', (int) $user['id'], [
            'name'  => $result['data']['name'],
            'email' => strtolower((string) $result['data']['email']),
        ]);
        log_activity('profile_updated', 'Memperbarui profil admin');
        Flash::add('success', 'Profil berhasil diperbarui.');
        redirect('/admin/profil');
    }

    public function password(): void
    {
        $user = Auth::user();
        $current = (string) ($_POST['current_password'] ?? '');
        $new = (string) ($_POST['password'] ?? '');
        $confirmation = (string) ($_POST['password_confirmation'] ?? '');

        $stored = Database::row('SELECT password_hash FROM admins WHERE id = ?', [(int) $user['id']]);
        if (!$stored || !password_verify($current, (string) $stored['password_hash'])) {
            Flash::add('error', 'Kata sandi saat ini tidak sesuai.');
            redirect('/admin/profil');
        }
        if (strlen($new) < 8) {
            Flash::add('error', 'Kata sandi baru minimal 8 karakter.');
            redirect('/admin/profil');
        }
        if ($new !== $confirmation) {
            Flash::add('error', 'Konfirmasi kata sandi baru tidak cocok.');
            redirect('/admin/profil');
        }

        Database::update('admins', (int) $user['id'], [
            'password_hash' => password_hash($new, PASSWORD_DEFAULT),
        ]);
        log_activity('password_changed', 'Mengubah kata sandi admin');
        Flash::add('success', 'Kata sandi berhasil diperbarui.');
        redirect('/admin/profil');
    }
}
