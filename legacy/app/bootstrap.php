<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file = BASE_PATH . '/app/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

App\Core\Env::load(BASE_PATH . '/.env');
require BASE_PATH . '/app/Support/helpers.php';
require BASE_PATH . '/app/Support/icons.php';
App\Core\Config::load(BASE_PATH . '/app/config.php');

date_default_timezone_set((string) config('app.timezone', 'Asia/Makassar'));

if ((bool) config('app.debug')) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    ini_set('error_log', BASE_PATH . '/storage/logs/php-error.log');
}

// Security headers
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com data:; script-src 'self' 'unsafe-inline'; connect-src 'self'; frame-ancestors 'self'; base-uri 'self'; form-action 'self' https://wa.me");
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}

// Session
if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_name((string) config('session.name', 'bp99_session'));
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Handle maintenance mode for public pages (admin stays available).
if ((string) setting('maintenance', '0') === '1'
    && !str_starts_with(request_path(), '/admin')
    && !App\Core\Auth::check()
) {
    http_response_code(503);
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Sedang Dalam Pemeliharaan</title><style>body{margin:0;min-height:100vh;display:grid;place-items:center;font-family:system-ui,sans-serif;background:#0b1f33;color:#fff;text-align:center;padding:24px}h1{font-size:28px;margin:0 0 12px}p{opacity:.75;max-width:420px;line-height:1.6}a{color:#d9a441}</style></head><body><div><h1>Kami sedang melakukan pemeliharaan</h1><p>Website akan segera kembali. Untuk pemesanan mendesak, silakan hubungi WhatsApp kami.</p><p><a href="https://wa.me/' . e(preg_replace('/\D+/', '', (string) setting('whatsapp'))) . '">Hubungi WhatsApp</a></p></div></body></html>';
    exit;
}
