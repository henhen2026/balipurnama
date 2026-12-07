<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\Flash;
use App\Core\HttpException;
use App\Core\Upload;
use App\Core\Validator;
use App\Core\View;

final class ShipmentController
{
    public function index(): void
    {
        $routes = Database::rows(
            'SELECT r.*, p.base_price, p.price_per_kg, p.min_weight, p.estimated_days
             FROM routes r
             JOIN package_rates p ON p.route_id = r.id AND p.is_active = 1
             WHERE r.is_active = 1
             ORDER BY r.sort_order, r.id'
        );

        View::render('packages.index', [
            'title'           => 'Kirim Paket — Bali Purnama Express',
            'metaDescription' => 'Kirim paket Surabaya–Denpasar, Denpasar–Surabaya, dan rute Bali lainnya dengan Bali Purnama Express. Estimasi 1 hari, harga bersaing, tracking online.',
            'activeNav'       => '/kirim-paket',
            'routes'          => $routes,
        ]);
    }

    public function store(): void
    {
        $result = Validator::validate($_POST, [
            'route_id'         => ['label' => 'Rute', 'rules' => 'required|integer'],
            'sender_name'      => ['label' => 'Nama pengirim', 'rules' => 'required|max:120'],
            'sender_phone'     => ['label' => 'Telepon pengirim', 'rules' => 'required|phone|max:30'],
            'sender_address'   => ['label' => 'Alamat pengirim', 'rules' => 'required|max:400'],
            'receiver_name'    => ['label' => 'Nama penerima', 'rules' => 'required|max:120'],
            'receiver_phone'   => ['label' => 'Telepon penerima', 'rules' => 'required|phone|max:30'],
            'receiver_address' => ['label' => 'Alamat penerima', 'rules' => 'required|max:400'],
            'item_description' => ['label' => 'Deskripsi barang', 'rules' => 'required|max:400'],
            'weight_kg'        => ['label' => 'Berat paket', 'rules' => 'required|numeric|min:0.1|max:100'],
            'service'          => ['label' => 'Layanan', 'rules' => 'required|in:reguler,express'],
            'declared_value'   => ['label' => 'Nilai barang', 'rules' => 'numeric|max:100000000'],
            'notes'            => ['label' => 'Catatan', 'rules' => 'max:500'],
        ]);

        if ($result['errors']) {
            flash_old($_POST);
            flash_errors($result['errors']);
            redirect('/kirim-paket');
        }

        $route = Database::row(
            'SELECT r.*, p.base_price, p.price_per_kg, p.min_weight, p.estimated_days
             FROM routes r JOIN package_rates p ON p.route_id = r.id AND p.is_active = 1
             WHERE r.id = ? AND r.is_active = 1',
            [(int) $result['data']['route_id']]
        );
        if (!$route) {
            Flash::add('error', 'Rute pengiriman tidak tersedia.');
            redirect('/kirim-paket');
        }

        $weight = max((float) $result['data']['weight_kg'], (float) $route['min_weight']);
        $multiplier = $result['data']['service'] === 'express' ? 1.5 : 1.0;
        $raw = ((float) $route['base_price'] + (float) $route['price_per_kg'] * $weight) * $multiplier;
        $cost = max(5000, (int) (ceil($raw / 500) * 500));

        $code = Database::transaction(function () use ($result, $route, $weight, $cost) {
            $code = generate_code((string) setting('tracking_prefix', 'BPE'), 'shipments', 'tracking_code');
            $shipmentId = Database::insert('shipments', [
                'tracking_code'    => $code,
                'route_id'         => (int) $route['id'],
                'sender_name'      => $result['data']['sender_name'],
                'sender_phone'     => normalize_phone((string) $result['data']['sender_phone']),
                'sender_address'   => $result['data']['sender_address'],
                'receiver_name'    => $result['data']['receiver_name'],
                'receiver_phone'   => normalize_phone((string) $result['data']['receiver_phone']),
                'receiver_address' => $result['data']['receiver_address'],
                'item_description' => $result['data']['item_description'],
                'weight_kg'        => $weight,
                'service'          => $result['data']['service'],
                'declared_value'   => (int) ($result['data']['declared_value'] ?: 0),
                'cost'             => $cost,
                'status'           => 'received',
                'payment_status'   => 'unpaid',
                'notes'            => $result['data']['notes'],
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);
            Database::insert('shipment_events', [
                'shipment_id' => $shipmentId,
                'status'      => 'received',
                'location'    => $route['origin'],
                'description' => 'Paket diterima di kantor ' . $route['origin'] . '. Paket akan segera diproses.',
                'occurred_at' => now(),
                'created_by'  => null,
                'created_at'  => now(),
            ]);
            return $code;
        });

        log_activity('shipment_created', 'Pengiriman baru ' . $code);
        redirect('/kirim-paket/sukses/' . urlencode($code));
    }

    public function success(string $code): void
    {
        $shipment = $this->findByCode($code);
        if (!$shipment) {
            throw new HttpException(404, 'Pengiriman tidak ditemukan.');
        }
        $waMessage = "Halo Bali Purnama Express, saya telah membuat pengiriman paket.\n\n"
            . "Resi: {$shipment['tracking_code']}\n"
            . "Pengirim: {$shipment['sender_name']}\n"
            . "Penerima: {$shipment['receiver_name']}\n"
            . "Rute: {$shipment['origin']} → {$shipment['destination']}\n"
            . 'Berat: ' . rtrim(rtrim(number_format((float) $shipment['weight_kg'], 2, ',', '.'), '0'), ',') . " kg\n"
            . 'Biaya: ' . rupiah($shipment['cost']) . "\n\n"
            . 'Mohon konfirmasi pengiriman saya. Terima kasih.';

        View::render('packages.success', [
            'title'           => 'Pengiriman Berhasil — Bali Purnama Express',
            'metaDescription' => 'Pengiriman paket Anda berhasil dibuat.',
            'activeNav'       => '/kirim-paket',
            'shipment'        => $shipment,
            'waMessage'       => $waMessage,
        ]);
    }

    private function findByCode(string $code): ?array
    {
        return Database::row(
            'SELECT sh.*, r.origin, r.destination, r.distance_km
             FROM shipments sh LEFT JOIN routes r ON r.id = sh.route_id
             WHERE sh.tracking_code = ?',
            [$code]
        );
    }
}
