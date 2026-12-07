<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\View;

final class TrackingController
{
    public function index(): void
    {
        $code = strtoupper(trim((string) ($_GET['code'] ?? '')));
        $shipment = null;
        $events = [];
        $notFound = false;

        if ($code !== '') {
            $shipment = Database::row(
                'SELECT sh.*, r.origin, r.destination
                 FROM shipments sh LEFT JOIN routes r ON r.id = sh.route_id
                 WHERE sh.tracking_code = ?',
                [$code]
            );
            if ($shipment) {
                $events = Database::rows(
                    'SELECT * FROM shipment_events WHERE shipment_id = ? ORDER BY occurred_at DESC, id DESC',
                    [(int) $shipment['id']]
                );
            } else {
                $notFound = true;
            }
        }

        View::render('pages.tracking', [
            'title'           => 'Cek Resi — Bali Purnama Express',
            'metaDescription' => 'Lacak posisi dan status paket Anda dengan kode resi Bali Purnama Express.',
            'activeNav'       => '/tracking',
            'code'            => $code,
            'shipment'        => $shipment,
            'events'          => $events,
            'notFound'        => $notFound,
        ]);
    }
}
