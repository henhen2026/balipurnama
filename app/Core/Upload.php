<?php
declare(strict_types=1);

namespace App\Core;

final class Upload
{
    /**
     * Securely store an uploaded file inside public/uploads.
     *
     * @param array<string,mixed>|null $file
     * @return array{ok:bool,path?:string,error?:string}
     */
    public static function save(?array $file, string $folder, string $kind = 'image'): array
    {
        if (!$file || !isset($file['tmp_name']) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return ['ok' => false, 'error' => 'Tidak ada berkas yang diunggah.'];
        }
        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'Berkas gagal diunggah. Silakan coba lagi.'];
        }
        $max = (int) Config::get('uploads.max_size', 5242880);
        if ((int) $file['size'] > $max) {
            return ['ok' => false, 'error' => 'Ukuran berkas melebihi ' . round($max / 1048576, 1) . ' MB.'];
        }

        $allowed = $kind === 'document'
            ? (array) Config::get('uploads.documents', [])
            : (array) Config::get('uploads.images', []);

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']) ?: '';
        $map = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
            'image/gif'  => 'gif',
            'application/pdf' => 'pdf',
        ];
        if (!isset($map[$mime])) {
            return ['ok' => false, 'error' => 'Format berkas tidak diizinkan.'];
        }
        $extension = $map[$mime];
        if (!in_array($extension, $allowed, true)) {
            return ['ok' => false, 'error' => 'Format .' . $extension . ' tidak diizinkan untuk unggahan ini.'];
        }

        $folder = trim(str_replace(['..', '\\'], '', $folder), '/');
        $targetDir = BASE_PATH . '/public/uploads/' . $folder;
        if (!is_dir($targetDir) && !mkdir($targetDir, 0775, true) && !is_dir($targetDir)) {
            return ['ok' => false, 'error' => 'Folder unggahan tidak dapat dibuat.'];
        }

        $name = date('Ymd') . '-' . bin2hex(random_bytes(12)) . '.' . $extension;
        $target = $targetDir . '/' . $name;
        if (!move_uploaded_file($file['tmp_name'], $target)) {
            return ['ok' => false, 'error' => 'Berkas gagal disimpan di server.'];
        }
        @chmod($target, 0644);

        return ['ok' => true, 'path' => 'uploads/' . $folder . '/' . $name];
    }

    public static function delete(?string $relativePath): void
    {
        if (!$relativePath || !str_starts_with($relativePath, 'uploads/')) {
            return;
        }
        $full = BASE_PATH . '/public/' . $relativePath;
        if (is_file($full)) {
            @unlink($full);
        }
    }
}
