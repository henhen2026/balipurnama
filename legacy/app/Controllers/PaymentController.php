<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\Flash;
use App\Core\Upload;
use App\Core\Validator;
use App\Core\View;

final class PaymentController
{
    public function form(): void
    {
        $code = strtoupper(trim((string) ($_GET['code'] ?? '')));
        $reference = $code !== '' ? $this->findReference($code) : null;
        View::render('pages.payment', [
            'title'           => 'Konfirmasi Pembayaran — ' . setting('site_name'),
            'metaDescription' => 'Konfirmasi pembayaran reservasi tiket atau pengiriman paket Bali Purnama 99.',
            'activeNav'       => '/konfirmasi-pembayaran',
            'code'            => $code,
            'reference'       => $reference,
        ]);
    }

    public function store(): void
    {
        $result = Validator::validate($_POST, [
            'payer_name'  => ['label' => 'Nama pemilik rekening', 'rules' => 'required|max:120'],
            'payer_phone' => ['label' => 'Nomor telepon', 'rules' => 'required|phone|max:30'],
            'code'        => ['label' => 'Kode reservasi / resi', 'rules' => 'required|max:40'],
            'amount'      => ['label' => 'Jumlah transfer', 'rules' => 'required|numeric|min:1|max:100000000'],
            'method'      => ['label' => 'Metode pembayaran', 'rules' => 'required|in:transfer,ewallet,cash'],
            'note'        => ['label' => 'Catatan', 'rules' => 'max:500'],
        ]);

        $code = strtoupper(trim((string) ($_POST['code'] ?? '')));
        $reference = $code !== '' ? $this->findReference($code) : null;

        if ($result['errors']) {
            flash_old($_POST);
            flash_errors($result['errors']);
            redirect('/konfirmasi-pembayaran?code=' . urlencode($code));
        }
        if (!$reference) {
            flash_old($_POST);
            flash_errors(['code' => 'Kode reservasi atau resi tidak ditemukan. Periksa kembali kode Anda.']);
            redirect('/konfirmasi-pembayaran?code=' . urlencode($code));
        }

        $pending = Database::scalar(
            "SELECT COUNT(*) FROM payments WHERE reference_type = ? AND reference_id = ? AND status = 'waiting'",
            [$reference['type'], $reference['id']]
        );
        if ($pending) {
            Flash::add('info', 'Pembayaran untuk kode ' . e($code) . ' sudah kami terima dan sedang menunggu verifikasi admin.');
            redirect('/konfirmasi-pembayaran/sukses?code=' . urlencode($code));
        }

        $method = (string) $result['data']['method'];
        $proofPath = null;
        if ($method !== 'cash' || !empty($_FILES['proof']['name'])) {
            $upload = Upload::save($_FILES['proof'] ?? null, 'proofs', 'document');
            if (!$upload['ok']) {
                flash_old($_POST);
                flash_errors(['proof' => $upload['error'] ?? 'Bukti pembayaran wajib diunggah.']);
                redirect('/konfirmasi-pembayaran?code=' . urlencode($code));
            }
            $proofPath = $upload['path'];
        }

        Database::transaction(function () use ($result, $reference, $proofPath, $method) {
            Database::insert('payments', [
                'reference_type' => $reference['type'],
                'reference_id'   => $reference['id'],
                'reference_code' => $reference['code'],
                'payer_name'     => $result['data']['payer_name'],
                'payer_phone'    => normalize_phone((string) $result['data']['payer_phone']),
                'amount'         => (int) $result['data']['amount'],
                'method'         => $method,
                'proof_file'     => $proofPath,
                'status'         => 'waiting',
                'admin_note'     => $result['data']['note'],
                'created_at'     => now(),
            ]);
            if ($reference['type'] === 'booking') {
                Database::update('bookings', $reference['id'], [
                    'payment_status' => 'waiting',
                    'updated_at'     => now(),
                ]);
            } else {
                Database::update('shipments', $reference['id'], [
                    'payment_status' => 'waiting',
                    'updated_at'     => now(),
                ]);
            }
        });

        log_activity('payment_submitted', 'Konfirmasi pembayaran untuk ' . $reference['code']);
        redirect('/konfirmasi-pembayaran/sukses?code=' . urlencode($reference['code']));
    }

    public function success(): void
    {
        $code = strtoupper(trim((string) ($_GET['code'] ?? '')));
        View::render('pages.payment-success', [
            'title'           => 'Konfirmasi Terkirim — ' . setting('site_name'),
            'metaDescription' => 'Konfirmasi pembayaran Anda telah kami terima.',
            'activeNav'       => '/konfirmasi-pembayaran',
            'code'            => $code,
        ]);
    }

    /**
     * @return array{type:string,id:int,code:string,total:int,label:string}|null
     */
    private function findReference(string $code): ?array
    {
        $booking = Database::row('SELECT * FROM bookings WHERE code = ?', [$code]);
        if ($booking) {
            return [
                'type'  => 'booking',
                'id'    => (int) $booking['id'],
                'code'  => $booking['code'],
                'total' => (int) $booking['total'],
                'label' => 'Reservasi tiket ' . $booking['code'],
            ];
        }
        $shipment = Database::row('SELECT * FROM shipments WHERE tracking_code = ?', [$code]);
        if ($shipment) {
            return [
                'type'  => 'shipment',
                'id'    => (int) $shipment['id'],
                'code'  => $shipment['tracking_code'],
                'total' => (int) $shipment['cost'],
                'label' => 'Pengiriman paket ' . $shipment['tracking_code'],
            ];
        }
        return null;
    }
}
