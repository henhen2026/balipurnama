<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Flash;
use App\Core\HttpException;
use App\Core\View;

final class PaymentController
{
    public function index(): void
    {
        $status = (string) ($_GET['status'] ?? '');
        $q = trim((string) ($_GET['q'] ?? ''));
        $where = ['1=1'];
        $params = [];
        if ($status !== '' && in_array($status, ['waiting', 'verified', 'rejected'], true)) {
            $where[] = 'p.status = ?';
            $params[] = $status;
        }
        if ($q !== '') {
            $where[] = '(p.reference_code LIKE ? OR p.payer_name LIKE ? OR p.payer_phone LIKE ?)';
            $like = '%' . $q . '%';
            array_push($params, $like, $like, $like);
        }
        $whereSql = implode(' AND ', $where);
        $count = (int) Database::scalar("SELECT COUNT(*) FROM payments p WHERE {$whereSql}", $params);
        $perPage = 20;
        $pages = max(1, (int) ceil($count / $perPage));
        $page = max(1, min($pages, (int) ($_GET['page'] ?? 1)));
        $offset = ($page - 1) * $perPage;

        $payments = Database::rows(
            "SELECT p.*, a.name AS verifier FROM payments p LEFT JOIN admins a ON a.id = p.verified_by
             WHERE {$whereSql} ORDER BY p.id DESC LIMIT {$perPage} OFFSET {$offset}",
            $params
        );

        View::render('admin.payments.index', [
            'title'    => 'Pembayaran — ' . setting('site_name'),
            'payments' => $payments,
            'status'   => $status,
            'q'        => $q,
            'page'     => $page,
            'pages'    => $pages,
            'total'    => $count,
        ], 'layouts.admin');
    }

    public function show(string $id): void
    {
        $payment = Database::row(
            'SELECT p.*, a.name AS verifier FROM payments p LEFT JOIN admins a ON a.id = p.verified_by WHERE p.id = ?',
            [(int) $id]
        );
        if (!$payment) {
            throw new HttpException(404, 'Pembayaran tidak ditemukan.');
        }
        $reference = null;
        if ($payment['reference_type'] === 'booking') {
            $reference = Database::row(
                'SELECT b.*, r.origin, r.destination, s.departure_time, c.name AS class_name
                 FROM bookings b JOIN schedules s ON s.id = b.schedule_id
                 JOIN routes r ON r.id = s.route_id JOIN classes c ON c.id = s.class_id
                 WHERE b.id = ?',
                [(int) $payment['reference_id']]
            );
        } else {
            $reference = Database::row(
                'SELECT sh.*, r.origin, r.destination FROM shipments sh LEFT JOIN routes r ON r.id = sh.route_id WHERE sh.id = ?',
                [(int) $payment['reference_id']]
            );
        }

        View::render('admin.payments.show', [
            'title'     => 'Pembayaran ' . $payment['reference_code'] . ' — ' . setting('site_name'),
            'payment'   => $payment,
            'reference' => $reference,
        ], 'layouts.admin');
    }

    public function verify(string $id): void
    {
        $payment = Database::row('SELECT * FROM payments WHERE id = ?', [(int) $id]);
        if (!$payment) {
            throw new HttpException(404, 'Pembayaran tidak ditemukan.');
        }
        if ($payment['status'] === 'verified') {
            Flash::add('info', 'Pembayaran ini sudah diverifikasi.');
            $this->backTo($payment);
        }

        Database::transaction(function () use ($payment) {
            Database::update('payments', (int) $payment['id'], [
                'status'      => 'verified',
                'verified_by' => Auth::id(),
                'verified_at' => now(),
            ]);
            if ($payment['reference_type'] === 'booking') {
                Database::update('bookings', (int) $payment['reference_id'], [
                    'payment_status' => 'paid',
                    'status'         => 'confirmed',
                    'updated_at'     => now(),
                ]);
            } else {
                Database::update('shipments', (int) $payment['reference_id'], [
                    'payment_status' => 'paid',
                    'updated_at'     => now(),
                ]);
            }
        });

        log_activity('payment_verified', 'Pembayaran ' . $payment['reference_code'] . ' diverifikasi');
        Flash::add('success', 'Pembayaran ' . $payment['reference_code'] . ' berhasil diverifikasi.');
        $this->backTo($payment);
    }

    public function reject(string $id): void
    {
        $payment = Database::row('SELECT * FROM payments WHERE id = ?', [(int) $id]);
        if (!$payment) {
            throw new HttpException(404, 'Pembayaran tidak ditemukan.');
        }
        $note = trim((string) ($_POST['admin_note'] ?? ''));

        Database::transaction(function () use ($payment, $note) {
            Database::update('payments', (int) $payment['id'], [
                'status'      => 'rejected',
                'verified_by' => Auth::id(),
                'verified_at' => now(),
                'admin_note'  => $note !== '' ? $note : 'Bukti pembayaran tidak valid.',
            ]);
            if ($payment['reference_type'] === 'booking') {
                Database::update('bookings', (int) $payment['reference_id'], [
                    'payment_status' => 'unpaid',
                    'updated_at'     => now(),
                ]);
            } else {
                Database::update('shipments', (int) $payment['reference_id'], [
                    'payment_status' => 'unpaid',
                    'updated_at'     => now(),
                ]);
            }
        });

        log_activity('payment_rejected', 'Pembayaran ' . $payment['reference_code'] . ' ditolak');
        Flash::add('success', 'Pembayaran ditolak. Pelanggan dapat mengunggah bukti baru.');
        $this->backTo($payment);
    }

    private function backTo(array $payment): never
    {
        $redirect = (string) ($_POST['redirect'] ?? '');
        if ($redirect === '' || !str_starts_with($redirect, '/admin')) {
            $redirect = '/admin/pembayaran/' . (int) $payment['id'];
        }
        redirect($redirect);
    }
}
