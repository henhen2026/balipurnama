<?php
declare(strict_types=1);

namespace App\Core;

final class Auth
{
    private static ?array $cachedUser = null;
    private static bool $resolved = false;

    public static function check(): bool
    {
        if (empty($_SESSION['admin_id'])) {
            return false;
        }
        $lifetime = (int) Config::get('session.lifetime', 7200);
        $last = (int) ($_SESSION['last_activity'] ?? 0);
        if ($last > 0 && (time() - $last) > $lifetime) {
            self::logout();
            return false;
        }
        $_SESSION['last_activity'] = time();

        if (!self::$resolved) {
            self::$resolved = true;
            self::$cachedUser = Database::row(
                'SELECT id, name, email, role, is_active, last_login_at, created_at FROM admins WHERE id = ?',
                [(int) $_SESSION['admin_id']]
            );
        }
        if (!self::$cachedUser || (int) self::$cachedUser['is_active'] !== 1) {
            self::logout();
            return false;
        }
        return true;
    }

    public static function user(): ?array
    {
        return self::check() ? self::$cachedUser : null;
    }

    public static function id(): ?int
    {
        $user = self::user();
        return $user ? (int) $user['id'] : null;
    }

    /**
     * @return array{ok:bool,error:string}
     */
    public static function attempt(string $email, string $password): array
    {
        $email = strtolower(trim($email));
        $ip = client_ip();

        if (Database::tableExists('login_attempts')) {
            $cutoff = date('Y-m-d H:i:s', time() - 900);
            $failures = (int) Database::scalar(
                'SELECT COUNT(*) FROM login_attempts WHERE (ip = ? OR email = ?) AND success = 0 AND attempted_at >= ?',
                [$ip, $email, $cutoff]
            );
            if ($failures >= 6) {
                return ['ok' => false, 'error' => 'Terlalu banyak percobaan masuk. Silakan coba lagi dalam 15 menit.'];
            }
        }

        $admin = Database::row('SELECT * FROM admins WHERE email = ?', [$email]);
        $ok = $admin && (int) $admin['is_active'] === 1 && password_verify($password, (string) $admin['password_hash']);

        if (Database::tableExists('login_attempts')) {
            Database::insert('login_attempts', [
                'ip'           => $ip,
                'email'        => $email,
                'success'      => $ok ? 1 : 0,
                'attempted_at' => now(),
            ]);
        }

        if (!$ok) {
            return ['ok' => false, 'error' => 'Email atau kata sandi tidak sesuai.'];
        }

        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int) $admin['id'];
        $_SESSION['last_activity'] = time();
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        self::$resolved = true;
        self::$cachedUser = $admin;
        unset(self::$cachedUser['password_hash']);

        Database::update('admins', (int) $admin['id'], ['last_login_at' => now()]);
        log_activity('login', 'Admin masuk ke dashboard', (int) $admin['id']);
        return ['ok' => true, 'error' => ''];
    }

    public static function logout(): void
    {
        unset($_SESSION['admin_id'], $_SESSION['last_activity'], $_SESSION['_csrf']);
        self::$cachedUser = null;
        self::$resolved = false;
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            $next = request_path();
            redirect('/admin/login?next=' . urlencode($next));
        }
    }

    public static function requireRole(string $role): void
    {
        self::requireLogin();
        $user = self::user();
        if (!$user || $user['role'] !== $role) {
            throw new HttpException(403, 'Anda tidak memiliki akses ke halaman ini.');
        }
    }

    public static function guestOnly(): void
    {
        if (self::check()) {
            redirect('/admin');
        }
    }
}
