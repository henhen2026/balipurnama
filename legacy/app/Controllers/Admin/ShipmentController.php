<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\Flash;
use App\Core\HttpException;
use App\Core\Validator;
use App\Core\View;

final class ShipmentController
{
    private const STATUSES = ['received', 'in_transit', 'arrived', 'out_for_delivery', 'delivered', 'cancelled'];

    public function index(): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        $status = (string) ($_GET['status'] ?? '');
        $payment = (string) ($_GET['payment'] ?? '');
        $where = ['1=1'];
        $params = [];
        if ($q !== '') {
            $where[] = '(sh.tracking_code LIKE ? OR sh.sender_name LIKE ? OR sh.receiver_name LIKE ? OR sh.receiver_phone LIKE ?)';
            $like = '%' . $q . '%';
            array_push($params, $like, $like, $like, $like);
        }
        if (in_array($status, self::STATUSES, true)) {
            $where[] = 'sh.status = ?';
            $params[] = $status;
        }
        if (in_array($payment, ['unpaid', 'waiting', 'paid'], true)) {
            $where[] = 'sh.payment_status = ?';
            $params[] = $payment;
        }
        $whereSql = implode(' AND ', $where);
        $total = (int) Database::scalar("SELECT COUNT(*) FROM shipments sh WHERE {$whereSql}", $params);
        $perPage = 20;
        $pages = max(1, (int) ceil($total / $perPage));
        $page = max(1, min($pages, (int) ($_GET['page'] ?? 1)));
        $offset = ($page - 1) * $perPage;

        $shipments = Database::rows(
            "SELECT sh.*, r.origin, r.destination FROM shipments sh
             LEFT JOIN routes r ON r.id = sh.route_id
             WHERE {$whereSql} ORDER BY sh.id DESC LIMIT {$perPage} OFFSET {$offset}",
            $params
        );

        View::render('admin.shipments.index', [
            'title'     => 'Pengiriman — ' . setting('site_name'),
            'shipments' => $shipments,
            'q'         => $q,
            'status'    => $status,
            'payment'   => $payment,
            'page'      => $page,
            'pages'     => $pages,
            'total'     => $total,
        ], 'layouts.admin');
    }

    public function show(string $id): void
    {
        $shipment = Database::row(
            'SELECT sh.*, r.origin, r.destination FROM shipments sh LEFT JOIN routes r ON r.id = sh.route_id WHERE sh.id = ?',
            [(int) $id]
        );
        if (!$shipment) {
            throw new HttpException(404, 'Pengiriman tidak ditemukan.');
        }
        $events = Database::rows(
            'SELECT e.*, a.name AS admin_name FROM shipment_events e LEFT JOIN admins a ON a.id = e.created_by
             WHERE e.shipment_id = ? ORDER BY e.occurred_at DESC, e.id DESC',
            [(int) $id]
        );
        $payments = Database::rows(
            'SELECT * FROM payments WHERE reference_type = \'shipment\' AND reference_id = ? ORDER BY id DESC',
            [(int) $id]
        );
        $waMessage = "Halo {$shipment['receiver_name']}, kami dari Bali Purnama Express.\n\n"
            . "Resi: {$shipment['tracking_code']}\n"
            . "Status: " . strip_tags(status_badge($shipment['status'])) . "\n"
            . (!empty($shipment['origin']) ? "Rute: {$shipment['origin']} → {$shipment['destination']}\n" : '')
            . "\nTerima kasih.";

        View::render('admin.shipments.show', [
            'title'    => 'Pengiriman ' . $shipment['tracking_code'] . ' — ' . setting('site_name'),
            'shipment' => $shipment,
            'events'   => $events,
            'payments' => $payments,
            'statuses' => self::STATUSES,
            'waMessage'=> $waMessage,
        ], 'layouts.admin');
    }

    public function addEvent(string $id): void
    {
        $shipment = Database::row('SELECT * FROM shipments WHERE id = ?', [(int) $id]);
        if (!$shipment) {
            throw new HttpException(404, 'Pengiriman tidak ditemukan.');
        }
        $result = Validator::validate($_POST, [
            'status'      => ['label' => 'Status', 'rules' => 'required|in:' . implode(',', self::STATUSES)],
            'location'    => ['label' => 'Lokasi', 'rules' => 'max:160'],
            'description' => ['label' => 'Keterangan', 'rules' => 'required|max:500'],
            'occurred_at' => ['label' => 'Waktu', 'rules' => 'max:30'],
        ]);
        if ($result['errors']) {
            flash_old($_POST);
            flash_errors($result['errors']);
            redirect('/admin/pengiriman/' . (int) $id);
        }
        $occurred = (string) ($result['data']['occurred_at'] ?? '');
        if ($occurred !== '') {
            $occurred = str_replace('T', ' ', $occurred);
            if (strlen($occurred) === 16) {
                $occurred .= ':00';
            }
        } else {
            $occurred = now();
        }

        Database::transaction(function () use ($shipment, $result, $occurred) {
            Database::insert('shipment_events', [
                'shipment_id' => (int) $shipment['id'],
                'status'      => $result['data']['status'],
                'location'    => $result['data']['location'],
                'description' => $result['data']['description'],
                'occurred_at' => $occurred,
                'created_by'  => \App\Core\Auth::id(),
                'created_at'  => now(),
            ]);
            Database::update('shipments', (int) $shipment['id'], [
                'status'     => $result['data']['status'],
                'updated_at' => now(),
            ]);
        });

        log_activity('shipment_event', 'Update status ' . $shipment['tracking_code'] . ' → ' . $result['data']['status']);
        Flash::add('success', 'Status pengiriman berhasil diperbarui.');
        redirect('/admin/pengiriman/' . (int) $id);
    }

    public function update(string $id): void
    {
        $shipment = Database::row('SELECT * FROM shipments WHERE id = ?', [(int) $id]);
        if (!$shipment) {
            throw new HttpException(404, 'Pengiriman tidak ditemukan.');
        }
        $result = Validator::validate($_POST, [
            'receiver_name'    => ['label' => 'Nama penerima', 'rules' => 'required|max:120'],
            'receiver_phone'   => ['label' => 'Telepon penerima', 'rules' => 'required|phone|max:30'],
            'receiver_address' => ['label' => 'Alamat penerima', 'rules' => 'required|max:400'],
            'item_description' => ['label' => 'Deskripsi barang', 'rules' => 'required|max:400'],
            'weight_kg'        => ['label' => 'Berat', 'rules' => 'required|numeric|min:0.1|max:100'],
            'cost'             => ['label' => 'Biaya', 'rules' => 'required|numeric|min:0'],
            'notes'            => ['label' => 'Catatan', 'rules' => 'max:500'],
        ]);
        if ($result['errors']) {
            flash_old($_POST);
            flash_errors($result['errors']);
            redirect('/admin/pengiriman/' . (int) $id);
        }
        Database::update('shipments', (int) $id, [
            'receiver_name'    => $result['data']['receiver_name'],
            'receiver_phone'   => normalize_phone((string) $result['data']['receiver_phone']),
            'receiver_address' => $result['data']['receiver_address'],
            'item_description' => $result['data']['item_description'],
            'weight_kg'        => $result['data']['weight_kg'],
            'cost'             => (int) $result['data']['cost'],
            'notes'            => $result['data']['notes'],
            'updated_at'       => now(),
        ]);
        log_activity('shipment_updated', 'Memperbarui pengiriman ' . $shipment['tracking_code']);
        Flash::add('success', 'Data pengiriman berhasil diperbarui.');
        redirect('/admin/pengiriman/' . (int) $id);
    }
}
