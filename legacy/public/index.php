<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\Auth;
use App\Core\HttpException;
use App\Core\Router;
use App\Core\View;

$router = new Router();
(require dirname(__DIR__) . '/app/routes.php')($router);

$isAdmin = str_starts_with(request_path(), '/admin');

try {
    $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', request_path());
} catch (HttpException $e) {
    http_response_code($e->status);
    $message = $e->getMessage();
    if ($e->status === 404) {
        $message = 'Halaman yang Anda cari tidak tersedia atau telah dipindahkan.';
    } elseif ($e->status === 419) {
        $message = 'Sesi formulir telah kedaluwarsa. Silakan muat ulang halaman lalu coba kembali.';
    } elseif ($e->status === 403) {
        $message = $e->getMessage();
    }
    $layout = $isAdmin && Auth::check() ? 'layouts/admin' : 'layouts/public';
    View::render('pages.error', [
        'title'      => $e->status . ' — ' . ($e->status === 404 ? 'Tidak Ditemukan' : 'Terjadi Kesalahan'),
        'statusCode' => $e->status,
        'message'    => $message,
        'activeNav'  => '',
    ], $layout);
} catch (Throwable $e) {
    error_log('[BP99] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine() . "\n" . $e->getTraceAsString());
    http_response_code(500);
    View::render('pages.error', [
        'title'      => '500 — Terjadi Kesalahan',
        'statusCode' => 500,
        'message'    => (bool) config('app.debug') ? $e->getMessage() : 'Terjadi kesalahan pada server. Silakan coba beberapa saat lagi.',
        'activeNav'  => '',
    ], 'layouts/public');
} finally {
    unset($_SESSION['_old'], $_SESSION['_errors']);
}
