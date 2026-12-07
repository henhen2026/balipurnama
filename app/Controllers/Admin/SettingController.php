<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Settings;
use App\Core\Flash;
use App\Core\Upload;
use App\Core\View;

final class SettingController
{
    public function index(): void
    {
        View::render('admin.settings', [
            'title'    => 'Pengaturan Website — ' . setting('site_name'),
            'settings' => Settings::all(),
        ], 'layouts.admin');
    }

    public function update(): void
    {
        $defaults = Settings::defaults();
        $values = [];

        foreach (array_keys($defaults) as $key) {
            if ($key === 'maintenance') {
                $values[$key] = isset($_POST['maintenance']) ? '1' : '0';
                continue;
            }
            if (array_key_exists($key, $_POST)) {
                $value = $_POST[$key];
                $values[$key] = is_string($value) ? trim($value) : (string) $value;
            }
        }

        if (!empty($values['email']) && !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
            Flash::add('error', 'Format email tidak valid.');
            redirect('/admin/pengaturan');
        }
        if (isset($values['whatsapp'])) {
            $values['whatsapp'] = preg_replace('/\D+/', '', $values['whatsapp']) ?: '';
        }

        if (!empty($_FILES['hero_image_file']['name'])) {
            $upload = Upload::save($_FILES['hero_image_file'], 'content', 'image');
            if (!$upload['ok']) {
                Flash::add('error', 'Gambar hero gagal diunggah: ' . ($upload['error'] ?? ''));
                redirect('/admin/pengaturan');
            }
            $values['hero_image'] = $upload['path'];
        }

        Settings::setMany($values);
        log_activity('settings_updated', 'Memperbarui pengaturan website');
        Flash::add('success', 'Pengaturan website berhasil disimpan.');
        redirect('/admin/pengaturan');
    }
}
