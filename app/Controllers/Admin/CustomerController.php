<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\View;

final class CustomerController
{
    public function index(): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        $where = '1=1';
        $params = [];
        if ($q !== '') {
            $where = '(c.name LIKE ? OR c.phone LIKE ? OR c.email LIKE ?)';
            $like = '%' . $q . '%';
            $params = [$like, $like, $like];
        }
        $total = (int) Database::scalar("SELECT COUNT(*) FROM customers c WHERE {$where}", $params);
        $perPage = 25;
        $pages = max(1, (int) ceil($total / $perPage));
        $page = max(1, min($pages, (int) ($_GET['page'] ?? 1)));
        $offset = ($page - 1) * $perPage;

        $customers = Database::rows(
            "SELECT c.*,
                    COUNT(b.id) AS booking_count,
                    COALESCE(SUM(CASE WHEN b.status NOT IN ('cancelled','expired') THEN b.total ELSE 0 END), 0) AS total_spend,
                    MAX(b.travel_date) AS last_trip
             FROM customers c
             LEFT JOIN bookings b ON b.customer_id = c.id
             WHERE {$where}
             GROUP BY c.id
             ORDER BY c.id DESC
             LIMIT {$perPage} OFFSET {$offset}",
            $params
        );

        View::render('admin.customers.index', [
            'title'     => 'Pelanggan — ' . setting('site_name'),
            'customers' => $customers,
            'q'         => $q,
            'page'      => $page,
            'pages'     => $pages,
            'total'     => $total,
        ], 'layouts.admin');
    }
}
