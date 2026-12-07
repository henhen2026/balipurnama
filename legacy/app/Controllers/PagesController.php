<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\Flash;
use App\Core\HttpException;
use App\Core\Validator;
use App\Core\View;

final class PagesController
{
    public function routes(): void
    {
        $routes = Database::rows(
            'SELECT r.*, (SELECT MIN(t.price) FROM tariffs t WHERE t.route_id = r.id) AS min_price
             FROM routes r WHERE r.is_active = 1 ORDER BY r.sort_order, r.id'
        );
        $tariffs = Database::rows(
            'SELECT t.*, c.name AS class_name, c.slug AS class_slug, c.layout, c.seat_capacity,
                    c.description AS class_description, c.image AS class_image, c.facilities
             FROM tariffs t JOIN classes c ON c.id = t.class_id
             WHERE c.is_active = 1 ORDER BY t.route_id, c.sort_order'
        );
        $byRoute = [];
        foreach ($tariffs as $t) {
            $byRoute[(int) $t['route_id']][] = $t;
        }
        $schedules = Database::rows(
            'SELECT s.route_id, s.departure_time, c.name AS class_name
             FROM schedules s JOIN classes c ON c.id = s.class_id
             WHERE s.is_active = 1 ORDER BY s.route_id, s.departure_time'
        );
        $scheduleMap = [];
        foreach ($schedules as $s) {
            $scheduleMap[(int) $s['route_id']][] = $s['departure_time'];
        }

        View::render('pages.routes', [
            'title'           => 'Rute Travel — ' . setting('site_name'),
            'metaDescription' => 'Daftar rute travel Bali Purnama 99: Surabaya–Denpasar, Denpasar–Surabaya, Denpasar–Malang, dan Denpasar–Singaraja.',
            'activeNav'       => '/rute',
            'routes'          => $routes,
            'tariffsByRoute'  => $byRoute,
            'scheduleMap'     => $scheduleMap,
        ]);
    }

    public function tariffs(): void
    {
        $tariffs = Database::rows(
            'SELECT t.*, r.origin, r.destination, r.distance_km, c.name AS class_name, c.facilities, c.slug AS class_slug
             FROM tariffs t
             JOIN routes r ON r.id = t.route_id
             JOIN classes c ON c.id = t.class_id
             WHERE r.is_active = 1 AND c.is_active = 1
             ORDER BY r.sort_order, c.sort_order'
        );
        View::render('pages.tariffs', [
            'title'           => 'Tarif Travel & Paket — ' . setting('site_name'),
            'metaDescription' => 'Daftar tarif resmi travel Bali Purnama 99 untuk semua rute dan kelas. Harga transparan, sudah termasuk makan, snack, dan ferry.',
            'activeNav'       => '/tarif',
            'tariffs'         => $tariffs,
        ]);
    }

    public function about(): void
    {
        $classes = Database::rows('SELECT * FROM classes WHERE is_active = 1 ORDER BY sort_order');
        View::render('pages.about', [
            'title'           => 'Tentang Kami — ' . setting('site_name'),
            'metaDescription' => 'Mengenal PT Bali Purnama Sembilan Sembilan, penyedia travel antar provinsi sejak 2009 dengan izin trayek AJAP resmi.',
            'activeNav'       => '/tentang',
            'classes'         => $classes,
        ]);
    }

    public function faq(): void
    {
        $faqs = Database::rows('SELECT * FROM faqs WHERE is_active = 1 ORDER BY sort_order, id');
        View::render('pages.faq', [
            'title'           => 'Panduan & Pertanyaan — ' . setting('site_name'),
            'metaDescription' => 'Panduan pemesanan tiket, penjemputan, pembayaran, bagasi, dan kebijakan pembatalan Bali Purnama 99.',
            'activeNav'       => '/faq',
            'faqs'            => $faqs,
        ]);
    }

    public function gallery(): void
    {
        $images = Database::rows('SELECT * FROM gallery WHERE is_active = 1 ORDER BY category, sort_order, id');
        $categories = array_values(array_unique(array_filter(array_column($images, 'category'))));
        View::render('pages.gallery', [
            'title'           => 'Galeri — ' . setting('site_name'),
            'metaDescription' => 'Galeri armada, layanan, dan perjalanan Bali Purnama 99.',
            'activeNav'       => '/galeri',
            'images'          => $images,
            'categories'      => $categories,
        ]);
    }

    public function contact(): void
    {
        View::render('pages.contact', [
            'title'           => 'Hubungi Kami — ' . setting('site_name'),
            'metaDescription' => 'Hubungi Bali Purnama 99 untuk pemesanan tiket, charter, dan pengiriman paket. Layanan 24 jam.',
            'activeNav'       => '/kontak',
        ]);
    }

    public function contactStore(): void
    {
        if (!empty($_POST['website'] ?? '')) {
            Flash::add('success', 'Pesan Anda telah kami terima.');
            redirect('/kontak');
        }

        $result = Validator::validate($_POST, [
            'name'    => ['label' => 'Nama', 'rules' => 'required|max:120'],
            'email'   => ['label' => 'Email', 'rules' => 'required|email|max:160'],
            'phone'   => ['label' => 'Telepon', 'rules' => 'required|phone|max:30'],
            'subject' => ['label' => 'Subjek', 'rules' => 'required|max:180'],
            'message' => ['label' => 'Pesan', 'rules' => 'required|max:3000'],
        ]);

        if ($result['errors']) {
            flash_old($_POST);
            flash_errors($result['errors']);
            redirect('/kontak');
        }

        Database::insert('messages', [
            'name'       => $result['data']['name'],
            'email'      => $result['data']['email'],
            'phone'      => $result['data']['phone'],
            'subject'    => $result['data']['subject'],
            'message'    => $result['data']['message'],
            'status'     => 'new',
            'created_at' => now(),
        ]);

        Flash::add('success', 'Terima kasih! Pesan Anda sudah terkirim. Tim kami akan menghubungi Anda segera.');
        redirect('/kontak');
    }

    public function blog(): void
    {
        $perPage = (int) config('pagination', 9);
        $count = (int) Database::scalar("SELECT COUNT(*) FROM posts WHERE status = 'published'");
        $pages = max(1, (int) ceil($count / $perPage));
        $page = max(1, min($pages, (int) ($_GET['page'] ?? 1)));
        $offset = ($page - 1) * $perPage;
        $posts = Database::rows(
            "SELECT * FROM posts WHERE status = 'published' ORDER BY published_at DESC LIMIT {$perPage} OFFSET {$offset}"
        );

        View::render('blog.index', [
            'title'           => 'Berita & Artikel — ' . setting('site_name'),
            'metaDescription' => 'Berita, informasi layanan, dan artikel perjalanan dari Bali Purnama 99.',
            'activeNav'       => '/blog',
            'posts'           => $posts,
            'page'            => $page,
            'pages'           => $pages,
        ]);
    }

    public function post(string $slug): void
    {
        $post = Database::row("SELECT * FROM posts WHERE slug = ? AND status = 'published'", [$slug]);
        if (!$post) {
            throw new HttpException(404, 'Artikel tidak ditemukan.');
        }
        $related = Database::rows(
            "SELECT * FROM posts WHERE status = 'published' AND id != ? ORDER BY published_at DESC LIMIT 3",
            [(int) $post['id']]
        );
        View::render('blog.show', [
            'title'           => $post['title'] . ' — ' . setting('site_name'),
            'metaDescription' => $post['excerpt'] ?: excerpt_text($post['content'], 160),
            'activeNav'       => '/blog',
            'post'            => $post,
            'related'         => $related,
        ]);
    }

    public function terms(): void
    {
        View::render('pages.terms', [
            'title'           => 'Syarat & Ketentuan — ' . setting('site_name'),
            'metaDescription' => 'Syarat, ketentuan, dan kebijakan pembatalan layanan Bali Purnama 99.',
            'activeNav'       => '',
        ]);
    }
}
