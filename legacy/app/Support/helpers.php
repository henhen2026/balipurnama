<?php
declare(strict_types=1);

use App\Core\Config;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\Flash;
use App\Core\Settings;
use App\Core\View;

if (!function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        $value = getenv($key);
        return $value === false ? $default : $value;
    }
}

if (!function_exists('config')) {
    function config(string $key, mixed $default = null): mixed
    {
        return Config::get($key, $default);
    }
}

if (!function_exists('base_path')) {
    function base_path(string $path = ''): string
    {
        return BASE_PATH . ($path ? '/' . ltrim($path, '/') : '');
    }
}

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('app_base_path')) {
    function app_base_path(): string
    {
        $configured = (string) config('app.url', '');
        if ($configured !== '') {
            $path = (string) (parse_url($configured, PHP_URL_PATH) ?: '');
            return rtrim($path, '/');
        }
        return '';
    }
}

if (!function_exists('request_path')) {
    function request_path(): string
    {
        $path = (string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
        $path = rawurldecode($path);
        $base = app_base_path();
        if ($base !== '' && str_starts_with($path, $base)) {
            $path = substr($path, strlen($base));
        }
        $path = '/' . trim((string) $path, '/');
        return $path === '' ? '/' : $path;
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        $base = (string) config('app.url', '');
        if ($base === '') {
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
            $base = $scheme . '://' . $host;
        }
        return rtrim($base, '/') . '/' . ltrim($path, '/');
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        $relative = ltrim($path, '/');
        $full = BASE_PATH . '/public/' . $relative;
        $version = is_file($full) ? '?v=' . filemtime($full) : '';
        return url($relative) . $version;
    }
}

if (!function_exists('upload_url')) {
    function upload_url(?string $path, string $fallback = 'assets/images/brand/placeholder.svg'): string
    {
        if (!$path) {
            return asset($fallback);
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }
        return url(ltrim($path, '/'));
    }
}

if (!function_exists('rupiah')) {
    function rupiah(mixed $amount, bool $prefix = true): string
    {
        return ($prefix ? 'Rp ' : '') . number_format((float) $amount, 0, ',', '.');
    }
}

if (!function_exists('tanggal')) {
    function tanggal(?string $date, bool $withDay = false): string
    {
        if (!$date) {
            return '-';
        }
        $time = strtotime($date);
        if ($time === false) {
            return '-';
        }
        $months = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $label = date('j', $time) . ' ' . $months[(int) date('n', $time)] . ' ' . date('Y', $time);
        if ($withDay) {
            $label = $days[(int) date('w', $time)] . ', ' . $label;
        }
        return $label;
    }
}

if (!function_exists('tanggal_waktu')) {
    function tanggal_waktu(?string $datetime): string
    {
        if (!$datetime) {
            return '-';
        }
        $time = strtotime($datetime);
        return $time ? tanggal(date('Y-m-d', $time)) . ' · ' . date('H:i', $time) : '-';
    }
}

if (!function_exists('now')) {
    function now(): string
    {
        return date('Y-m-d H:i:s');
    }
}

if (!function_exists('old')) {
    function old(string $key, mixed $default = ''): mixed
    {
        return $_SESSION['_old'][$key] ?? $default;
    }
}

if (!function_exists('flash_old')) {
    function flash_old(array $data): void
    {
        unset($data['_token'], $data['password'], $data['password_confirmation']);
        $_SESSION['_old'] = $data;
    }
}

if (!function_exists('errors')) {
    function errors(): array
    {
        return $_SESSION['_errors'] ?? [];
    }
}

if (!function_exists('error_for')) {
    function error_for(string $field): string
    {
        return (string) (errors()[$field] ?? '');
    }
}

if (!function_exists('flash_errors')) {
    function flash_errors(array $errors): void
    {
        $_SESSION['_errors'] = $errors;
        foreach ($errors as $error) {
            Flash::add('error', (string) $error);
        }
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return Csrf::field();
    }
}

if (!function_exists('redirect')) {
    function redirect(string $path, int $status = 302): never
    {
        $target = preg_match('#^https?://#i', $path) ? $path : url($path);
        header('Location: ' . $target, true, $status);
        exit;
    }
}

if (!function_exists('back')) {
    function back(): never
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '';
        if ($referer !== '') {
            $host = parse_url($referer, PHP_URL_HOST);
            if (!$host || $host === ($_SERVER['HTTP_HOST'] ?? '')) {
                header('Location: ' . $referer, true, 302);
                exit;
            }
        }
        redirect('/');
    }
}

if (!function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        return Settings::get($key, $default);
    }
}

if (!function_exists('wa_link')) {
    function wa_link(string $message = '', ?string $number = null): string
    {
        $number = $number ?: (string) setting('whatsapp', config('whatsapp'));
        $digits = preg_replace('/\D+/', '', $number) ?: '';
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }
        return 'https://wa.me/' . $digits . ($message !== '' ? '?text=' . rawurlencode($message) : '');
    }
}

if (!function_exists('normalize_phone')) {
    function normalize_phone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?: '';
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }
        return $digits;
    }
}

if (!function_exists('slugify')) {
    function slugify(string $text): string
    {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?: '';
        return trim($text, '-') ?: 'item-' . substr(bin2hex(random_bytes(3)), 0, 6);
    }
}

if (!function_exists('excerpt_text')) {
    function excerpt_text(?string $html, int $limit = 140): string
    {
        $text = trim(preg_replace('/\s+/', ' ', strip_tags((string) $html)) ?: '');
        if (mb_strlen($text) <= $limit) {
            return $text;
        }
        return rtrim(mb_substr($text, 0, $limit)) . '…';
    }
}

if (!function_exists('status_badge')) {
    function status_badge(?string $status): string
    {
        $map = [
            'pending'          => ['Menunggu Pembayaran', 'warning'],
            'confirmed'        => ['Terkonfirmasi', 'info'],
            'completed'        => ['Selesai', 'success'],
            'cancelled'        => ['Dibatalkan', 'danger'],
            'expired'          => ['Kedaluwarsa', 'muted'],
            'unpaid'           => ['Belum Dibayar', 'warning'],
            'waiting'          => ['Menunggu Verifikasi', 'info'],
            'paid'             => ['Lunas', 'success'],
            'refunded'         => ['Dana Dikembalikan', 'muted'],
            'rejected'         => ['Ditolak', 'danger'],
            'received'         => ['Diterima di Kantor', 'info'],
            'in_transit'       => ['Dalam Perjalanan', 'info'],
            'arrived'          => ['Tiba di Tujuan', 'info'],
            'out_for_delivery' => ['Sedang Diantar', 'warning'],
            'delivered'        => ['Terkirim', 'success'],
            'active'           => ['Aktif', 'success'],
            'inactive'         => ['Nonaktif', 'muted'],
            'draft'            => ['Draft', 'muted'],
            'published'        => ['Terbit', 'success'],
            'new'              => ['Baru', 'warning'],
            'read'             => ['Dibaca', 'muted'],
            'replied'          => ['Dibalas', 'success'],
        ];
        [$label, $tone] = $map[$status ?? ''] ?? [ucfirst(str_replace('_', ' ', (string) $status)), 'muted'];
        return '<span class="badge badge--' . $tone . '">' . e($label) . '</span>';
    }
}

if (!function_exists('log_activity')) {
    function log_activity(string $action, string $details = '', ?int $adminId = null): void
    {
        try {
            if (!Database::tableExists('activity_logs')) {
                return;
            }
            Database::insert('activity_logs', [
                'admin_id'   => $adminId ?? ($_SESSION['admin_id'] ?? null),
                'action'     => $action,
                'details'    => $details,
                'ip'         => client_ip(),
                'created_at' => now(),
            ]);
        } catch (\Throwable) {
            // Logging must never break the request.
        }
    }
}

if (!function_exists('client_ip')) {
    function client_ip(): string
    {
        return (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
    }
}

if (!function_exists('seat_groups')) {
    /**
     * Build a visual seat layout grouped into left/right blocks per row.
     * @return array<int,array{left:array<int,string>,right:array<int,string>}>
     */
    function seat_groups(string $layout, int $capacity): array
    {
        $layout = in_array($layout, ['2-1', '2-2', '1-2', '1-1'], true) ? $layout : '2-1';
        [$leftCount, $rightCount] = array_map('intval', explode('-', $layout));
        $perRow = max(1, $leftCount + $rightCount);
        $groups = [];
        $seat = 1;
        while ($seat <= $capacity) {
            $left = [];
            $right = [];
            for ($i = 0; $i < $leftCount && $seat <= $capacity; $i++) {
                $left[] = (string) $seat++;
            }
            for ($i = 0; $i < $rightCount && $seat <= $capacity; $i++) {
                $right[] = (string) $seat++;
            }
            $groups[] = ['left' => $left, 'right' => $right];
        }
        return $groups;
    }
}

if (!function_exists('db_routes_options')) {
    function db_routes_options(): array
    {
        try {
            $rows = Database::rows('SELECT id, origin, destination FROM routes ORDER BY sort_order, id');
            $options = [];
            foreach ($rows as $row) {
                $options[(int) $row['id']] = $row['origin'] . ' → ' . $row['destination'];
            }
            return $options;
        } catch (\Throwable) {
            return [];
        }
    }
}

if (!function_exists('db_classes_options')) {
    function db_classes_options(): array
    {
        try {
            $rows = Database::rows('SELECT id, name FROM classes ORDER BY sort_order, id');
            $options = [];
            foreach ($rows as $row) {
                $options[(int) $row['id']] = $row['name'];
            }
            return $options;
        } catch (\Throwable) {
            return [];
        }
    }
}

if (!function_exists('db_fleets_options')) {
    function db_fleets_options(): array
    {
        try {
            $rows = Database::rows('SELECT id, name, plate_number FROM fleets ORDER BY name');
            $options = [];
            foreach ($rows as $row) {
                $options[(int) $row['id']] = $row['name'] . ' (' . $row['plate_number'] . ')';
            }
            return $options;
        } catch (\Throwable) {
            return [];
        }
    }
}

if (!function_exists('db_schedules_options')) {
    function db_schedules_options(): array
    {
        try {
            $rows = Database::rows(
                'SELECT s.id, s.departure_time, r.origin, r.destination, c.name AS class_name
                 FROM schedules s
                 JOIN routes r ON r.id = s.route_id
                 JOIN classes c ON c.id = s.class_id
                 ORDER BY r.sort_order, s.departure_time'
            );
            $options = [];
            foreach ($rows as $row) {
                $options[(int) $row['id']] = $row['origin'] . ' → ' . $row['destination'] . ' · ' . $row['class_name'] . ' · ' . $row['departure_time'];
            }
            return $options;
        } catch (\Throwable) {
            return [];
        }
    }
}

if (!function_exists('generate_code')) {
    function generate_code(string $prefix, string $table, string $column): string
    {
        for ($attempt = 0; $attempt < 12; $attempt++) {
            $code = strtoupper($prefix) . '-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
            $exists = Database::scalar("SELECT COUNT(*) FROM {$table} WHERE {$column} = ?", [$code]);
            if (!$exists) {
                return $code;
            }
        }
        throw new \RuntimeException('Unable to generate a unique code.');
    }
}

if (!function_exists('paginate')) {
    /**
     * @return array{items:array<int,array<string,mixed>>,page:int,pages:int,total:int,offset:int}
     */
    function paginate(string $sql, array $params, int $perPage, string $countSql): array
    {
        $total = (int) Database::scalar($countSql, $params);
        $pages = max(1, (int) ceil($total / max(1, $perPage)));
        $page = max(1, min($pages, (int) ($_GET['page'] ?? 1)));
        $offset = ($page - 1) * $perPage;
        $items = Database::rows($sql . ' LIMIT ' . $perPage . ' OFFSET ' . $offset, $params);
        return ['items' => $items, 'page' => $page, 'pages' => $pages, 'total' => $total, 'offset' => $offset];
    }
}

if (!function_exists('page_url')) {
    function page_url(int $page): string
    {
        $query = $_GET;
        $query['page'] = $page;
        return request_path() . '?' . http_build_query($query);
    }
}

if (!function_exists('active_nav')) {
    function active_nav(string $prefix): string
    {
        $path = request_path();
        if ($prefix === '/') {
            return $path === '/' ? 'is-active' : '';
        }
        return str_starts_with($path, $prefix) ? 'is-active' : '';
    }
}

if (!function_exists('body_class')) {
    function body_class(): string
    {
        return trim((string) (config('app.name') ? '' : ''));
    }
}

if (!function_exists('team_whatsapp_message')) {
    function team_whatsapp_message(string $context = ''): string
    {
        return 'Halo Bali Purnama 99, saya ingin bertanya' . ($context ? ' mengenai ' . $context : '') . '.';
    }
}
