<?php
declare(strict_types=1);

namespace App\Core;

final class View
{
    public static function render(string $view, array $data = [], string $layout = 'layouts/public'): void
    {
        $data['content'] = self::capture($view, $data);
        echo self::capture($layout, $data);
    }

    public static function partial(string $view, array $data = []): void
    {
        echo self::capture($view, $data);
    }

    public static function capture(string $view, array $data = []): string
    {
        $file = BASE_PATH . '/resources/views/' . str_replace('.', '/', $view) . '.php';
        if (!is_file($file)) {
            throw new \RuntimeException('View not found: ' . $view);
        }
        extract($data, EXTR_SKIP);
        ob_start();
        try {
            include $file;
            return (string) ob_get_clean();
        } catch (\Throwable $e) {
            ob_end_clean();
            throw $e;
        }
    }
}
