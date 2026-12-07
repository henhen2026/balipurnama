<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\View;

final class HomeController
{
    public function index(): void
    {
        $routes = Database::rows(
            'SELECT r.*, (SELECT MIN(t.price) FROM tariffs t WHERE t.route_id = r.id) AS min_price,
                    (SELECT COUNT(*) FROM schedules s WHERE s.route_id = r.id AND s.is_active = 1) AS schedule_count
             FROM routes r
             WHERE r.is_active = 1
             ORDER BY r.sort_order, r.id'
        );
        $classes = Database::rows('SELECT * FROM classes WHERE is_active = 1 ORDER BY sort_order, id');
        $posts = Database::rows(
            "SELECT * FROM posts WHERE status = 'published' ORDER BY published_at DESC LIMIT 3"
        );
        $testimonials = Database::rows('SELECT * FROM testimonials WHERE is_active = 1 ORDER BY sort_order LIMIT 6');
        $faqs = Database::rows('SELECT * FROM faqs WHERE is_active = 1 ORDER BY sort_order LIMIT 6');
        $origins = Database::rows('SELECT DISTINCT origin FROM routes WHERE is_active = 1 ORDER BY origin');
        $destinations = Database::rows('SELECT DISTINCT destination FROM routes WHERE is_active = 1 ORDER BY destination');
        $facilities = [
            ['24jam.png', 'Layanan Online 24 Jam'],
            ['mobil.png', 'Armada Terbaru'],
            ['reclining.png', 'Reclining Seat'],
            ['ac.png', 'AC Ducting per Seat'],
            ['led.png', 'LED TV'],
            ['bantal.png', 'Bantal & Selimut'],
            ['makan.png', 'Makan Malam Prasmanan'],
            ['snack.png', 'Snack Box'],
        ];

        View::render('pages.home', [
            'title'        => setting('site_name') . ' — ' . setting('site_tagline'),
            'metaDescription' => setting('site_description'),
            'activeNav'    => '/',
            'routes'       => $routes,
            'classes'      => $classes,
            'posts'        => $posts,
            'testimonials' => $testimonials,
            'faqs'         => $faqs,
            'origins'      => array_column($origins, 'origin'),
            'destinations' => array_column($destinations, 'destination'),
            'facilities'   => $facilities,
        ]);
    }
}
