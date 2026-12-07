<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\Flash;
use App\Core\HttpException;
use App\Core\View;

final class BookingController
{
    public function index(): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        $status = (string) ($_GET['status'] ?? '');
        $payment = (string) ($_GET['payment'] ?? '');
        $date = (string) ($_GET['date'] ?? '');

        $where = ['1=1'];
        $params = [];
        if ($q !== '') {
            $where[] = '(b.code LIKE ? OR b.passenger_name LIKE ? OR b.passenger_phone LIKE ?)';
            $like = '%' . $q . '%';
            array_push($params, $like, $like, $like);
        }
        if ($status !== '' && in_array($status, ['pending', 'confirmed', 'completed', 'cancelled', 'expired'], true)) {
            $where[] = 'b.status = ?';
            $params[] = $status;
        }
        if ($payment !== '' && in_array($payment, ['unpaid', 'waiting', 'paid', 'refunded'], true)) {
            $where[] = 'b.payment_status = ?';
            $params[] = $payment;
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $where[] = 'b.travel_date = ?';
            $params[] = $date;
        }

        $whereSql = implode(' AND ', $where);
        $count = (int) Database::scalar("SELECT COUNT(*) FROM bookings b WHERE {$whereSql}", $params);
        $perPage = 20;
        $pages = max(1, (int) ceil($count / $perPage));
        $page = max(1, min($pages, (int) ($_GET['page'] ?? 1)));
        $offset = ($page - 1) * $perPage;

        $bookings = Database::rows(
            "SELECT b.*, r.origin, r.destination, c.name AS class_name, s.departure_time, f.name AS fleet_name
             FROM bookings b
             JOIN schedules s ON s.id = b.schedule_id
             JOIN routes r ON r.id = s.route_id
             JOIN classes c ON c.id = s.class_id
             JOIN fleets f ON f.id = s.fleet_id
             WHERE {$whereSql}
             ORDER BY b.id DESC LIMIT {$perPage} OFFSET {$offset}",
            $params
        );

        View::render('admin.bookings.index', [
            'title'    => 'Reservasi — ' . setting('site_name'),
            'bookings' => $bookings,
            'q'        => $q,
            'status'   => $status,
            'payment'  => $payment,
            'date'     => $date,
            'page'     => $page,
            'pages'    => $pages,
            'total'    => $count,
        ], 'layouts.admin');
    }

    public function show(string $id): void
    {
        $booking = Database::row(
            'SELECT b.*, s.departure_time, s.arrival_time, r.origin, r.destination, r.distance_km,
                    c.name AS class_name, f.name AS fleet_name, f.plate_number, cu.created_at AS customer_since
             FROM bookings b
             JOIN schedules s ON s.id = b.schedule_id
             JOIN routes r ON r.id = s.route_id
             JOIN classes c ON c.id = s.class_id
             JOIN fleets f ON f.id = s.fleet_id
             LEFT JOIN customers cu ON cu.id = b.customer_id
             WHERE b.id = ?',
            [(int) $id]
        );
        if (!$booking) {
            throw new HttpException(404, 'Reservasi tidak ditemukan.');
        }
        $payments = Database::rows(
            'SELECT p.*, a.name AS verifier FROM payments p LEFT JOIN admins a ON a.id = p.verified_by
             WHERE p.reference_type = \'booking\' AND p.reference_id = ? ORDER BY p.id DESC',
            [(int) $id]
        );
        $waMessage = "Halo {$booking['passenger_name']}, kami dari Bali Purnama 99.\n\n"
            . "Kode reservasi: {$booking['code']}\n"
            . "Rute: {$booking['origin']} → {$booking['destination']}\n"
            . 'Tanggal: ' . tanggal($booking['travel_date'], true) . ' pukul ' . $booking['departure_time'] . "\n"
            . "Kursi: {$booking['seat_numbers']}\n"
            . 'Total: ' . rupiah($booking['total']) . "\n\n"
            . 'Terima kasih.';

        View::render('admin.bookings.show', [
            'title'    => 'Reservasi ' . $booking['code'] . ' — ' . setting('site_name'),
            'booking'  => $booking,
            'payments' => $payments,
            'waMessage'=> $waMessage,
        ], 'layouts.admin');
    }

    public function updateStatus(string $id): void
    {
        $booking = Database::row('SELECT * FROM bookings WHERE id = ?', [(int) $id]);
        if (!$booking) {
            throw new HttpException(404, 'Reservasi tidak ditemukan.');
        }
        $action = (string) ($_POST['action'] ?? '');
        $update = ['updated_at' => now()];
        $message = '';

        switch ($action) {
            case 'confirm':
                $update['status'] = 'confirmed';
                $message = 'Reservasi berhasil dikonfirmasi.';
                break;
            case 'mark_paid':
                $update['status'] = 'confirmed';
                $update['payment_status'] = 'paid';
                $message = 'Reservasi ditandai sudah dibayar.';
                break;
            case 'complete':
                $update['status'] = 'completed';
                $message = 'Reservasi ditandai selesai.';
                break;
            case 'cancel':
                $update['status'] = 'cancelled';
                $message = 'Reservasi dibatalkan dan kursi dilepas.';
                Database::transaction(function () use ($id, $update) {
                    Database::update('bookings', (int) $id, $update);
                    $stmt = Database::pdo()->prepare('DELETE FROM booking_seats WHERE booking_id = ?');
                    $stmt->execute([(int) $id]);
                });
                log_activity('booking_cancelled', 'Reservasi ' . $booking['code'] . ' dibatalkan');
                Flash::add('success', $message);
                redirect('/admin/reservasi/' . (int) $id);
            case 'refund':
                $update['status'] = 'cancelled';
                $update['payment_status'] = 'refunded';
                $message = 'Reservasi dibatalkan dengan status dana dikembalikan.';
                Database::transaction(function () use ($id, $update) {
                    Database::update('bookings', (int) $id, $update);
                    $stmt = Database::pdo()->prepare('DELETE FROM booking_seats WHERE booking_id = ?');
                    $stmt->execute([(int) $id]);
                });
                log_activity('booking_refunded', 'Reservasi ' . $booking['code'] . ' direfund');
                Flash::add('success', $message);
                redirect('/admin/reservasi/' . (int) $id);
            case 'expire':
                $update['status'] = 'expired';
                $message = 'Reservasi ditandai kedaluwarsa.';
                Database::transaction(function () use ($id, $update) {
                    Database::update('bookings', (int) $id, $update);
                    $stmt = Database::pdo()->prepare('DELETE FROM booking_seats WHERE booking_id = ?');
                    $stmt->execute([(int) $id]);
                });
                log_activity('booking_expired', 'Reservasi ' . $booking['code'] . ' kedaluwarsa');
                Flash::add('success', $message);
                redirect('/admin/reservasi/' . (int) $id);
            default:
                Flash::add('error', 'Aksi tidak dikenali.');
                redirect('/admin/reservasi/' . (int) $id);
        }

        Database::update('bookings', (int) $id, $update);
        log_activity('booking_' . $action, 'Reservasi ' . $booking['code']);
        Flash::add('success', $message);
        redirect('/admin/reservasi/' . (int) $id);
    }
}
