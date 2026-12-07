<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\View;

final class DashboardController
{
    public function index(): void
    {
        $today = date('Y-m-d');
        $monthStart = date('Y-m-01 00:00:00');

        $stats = [
            'today_bookings'  => (int) Database::scalar('SELECT COUNT(*) FROM bookings WHERE travel_date = ?', [$today]),
            'pending_payments'=> (int) Database::scalar("SELECT COUNT(*) FROM payments WHERE status = 'waiting'"),
            'active_shipments'=> (int) Database::scalar("SELECT COUNT(*) FROM shipments WHERE status NOT IN ('delivered','cancelled')"),
            'revenue_month'   => (int) Database::scalar("SELECT COALESCE(SUM(total),0) FROM bookings WHERE payment_status = 'paid' AND created_at >= ?", [$monthStart]),
            'customers'       => (int) Database::scalar('SELECT COUNT(*) FROM customers'),
            'new_messages'    => (int) Database::scalar("SELECT COUNT(*) FROM messages WHERE status = 'new'"),
            'total_bookings'  => (int) Database::scalar('SELECT COUNT(*) FROM bookings'),
            'total_shipments' => (int) Database::scalar('SELECT COUNT(*) FROM shipments'),
        ];

        $recentBookings = Database::rows(
            'SELECT b.*, r.origin, r.destination, c.name AS class_name, s.departure_time
             FROM bookings b
             JOIN schedules s ON s.id = b.schedule_id
             JOIN routes r ON r.id = s.route_id
             JOIN classes c ON c.id = s.class_id
             ORDER BY b.id DESC LIMIT 8'
        );

        $pendingPayments = Database::rows(
            "SELECT * FROM payments WHERE status = 'waiting' ORDER BY id DESC LIMIT 6"
        );

        $activeShipments = Database::rows(
            "SELECT sh.*, r.origin, r.destination FROM shipments sh
             LEFT JOIN routes r ON r.id = sh.route_id
             WHERE sh.status NOT IN ('delivered','cancelled')
             ORDER BY sh.id DESC LIMIT 6"
        );

        $chart = [];
        for ($i = 5; $i >= 0; $i--) {
            $key = date('Y-m', strtotime("-{$i} months"));
            $chart[$key] = ['label' => date('M Y', strtotime($key . '-01')), 'value' => 0];
        }
        $rows = Database::rows(
            "SELECT substr(created_at, 1, 7) AS ym, COALESCE(SUM(total),0) AS total
             FROM bookings WHERE payment_status = 'paid' GROUP BY substr(created_at, 1, 7)"
        );
        foreach ($rows as $row) {
            if (isset($chart[$row['ym']])) {
                $chart[$row['ym']]['value'] = (int) $row['total'];
            }
        }
        $maxRevenue = max(1, max(array_column($chart, 'value')));

        View::render('admin.dashboard', [
            'title'           => 'Dashboard — ' . setting('site_name'),
            'stats'           => $stats,
            'recentBookings'  => $recentBookings,
            'pendingPayments' => $pendingPayments,
            'activeShipments' => $activeShipments,
            'chart'           => $chart,
            'maxRevenue'      => $maxRevenue,
        ], 'layouts.admin');
    }
}
