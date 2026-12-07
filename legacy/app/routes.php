<?php
declare(strict_types=1);

use App\Controllers\Admin\AuthController as AdminAuthController;
use App\Controllers\Admin\BookingController as AdminBookingController;
use App\Controllers\Admin\CrudController;
use App\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\MessageController as AdminMessageController;
use App\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Controllers\Admin\ProfileController;
use App\Controllers\Admin\SettingController;
use App\Controllers\Admin\ShipmentController as AdminShipmentController;
use App\Controllers\BookingController;
use App\Controllers\HomeController;
use App\Controllers\PagesController;
use App\Controllers\PaymentController;
use App\Controllers\ShipmentController;
use App\Controllers\TrackingController;
use App\Core\Database;
use App\Core\Router;

return function (Router $router): void {
    // ------------------------------------------------------------ public
    $router->get('/', [HomeController::class, 'index']);
    $router->get('/rute', [PagesController::class, 'routes']);
    $router->get('/tarif', [PagesController::class, 'tariffs']);
    $router->get('/tentang', [PagesController::class, 'about']);
    $router->get('/faq', [PagesController::class, 'faq']);
    $router->get('/galeri', [PagesController::class, 'gallery']);
    $router->get('/kontak', [PagesController::class, 'contact']);
    $router->post('/kontak', [PagesController::class, 'contactStore']);
    $router->get('/blog', [PagesController::class, 'blog']);
    $router->get('/blog/{slug}', [PagesController::class, 'post']);
    $router->get('/syarat-ketentuan', [PagesController::class, 'terms']);

    $router->get('/reservasi', [BookingController::class, 'search']);
    $router->get('/reservasi/kursi', [BookingController::class, 'seats']);
    $router->get('/reservasi/data', [BookingController::class, 'form']);
    $router->post('/reservasi', [BookingController::class, 'store']);
    $router->get('/reservasi/sukses/{code}', [BookingController::class, 'success']);
    $router->get('/lacak', [BookingController::class, 'track']);

    $router->get('/kirim-paket', [ShipmentController::class, 'index']);
    $router->post('/kirim-paket', [ShipmentController::class, 'store']);
    $router->get('/kirim-paket/sukses/{code}', [ShipmentController::class, 'success']);
    $router->get('/tracking', [TrackingController::class, 'index']);

    $router->get('/konfirmasi-pembayaran', [PaymentController::class, 'form']);
    $router->post('/konfirmasi-pembayaran', [PaymentController::class, 'store']);
    $router->get('/konfirmasi-pembayaran/sukses', [PaymentController::class, 'success']);

    // ------------------------------------------------------------ admin auth
    $router->get('/admin/login', [AdminAuthController::class, 'login'], ['guest']);
    $router->post('/admin/login', [AdminAuthController::class, 'attempt'], ['guest']);
    $router->post('/admin/logout', [AdminAuthController::class, 'logout'], ['auth']);

    // ------------------------------------------------------------ admin dashboard
    $router->get('/admin', [DashboardController::class, 'index'], ['auth']);

    // ------------------------------------------------------------ admin operations
    $router->get('/admin/reservasi', [AdminBookingController::class, 'index'], ['auth']);
    $router->get('/admin/reservasi/{id}', [AdminBookingController::class, 'show'], ['auth']);
    $router->post('/admin/reservasi/{id}/status', [AdminBookingController::class, 'updateStatus'], ['auth']);

    $router->get('/admin/pelanggan', [AdminCustomerController::class, 'index'], ['auth']);

    $router->get('/admin/pembayaran', [AdminPaymentController::class, 'index'], ['auth']);
    $router->get('/admin/pembayaran/{id}', [AdminPaymentController::class, 'show'], ['auth']);
    $router->post('/admin/pembayaran/{id}/verifikasi', [AdminPaymentController::class, 'verify'], ['auth']);
    $router->post('/admin/pembayaran/{id}/tolak', [AdminPaymentController::class, 'reject'], ['auth']);

    $router->get('/admin/pengiriman', [AdminShipmentController::class, 'index'], ['auth']);
    $router->get('/admin/pengiriman/{id}', [AdminShipmentController::class, 'show'], ['auth']);
    $router->post('/admin/pengiriman/{id}/event', [AdminShipmentController::class, 'addEvent'], ['auth']);
    $router->post('/admin/pengiriman/{id}/update', [AdminShipmentController::class, 'update'], ['auth']);

    $router->get('/admin/pesan', [AdminMessageController::class, 'index'], ['auth']);
    $router->get('/admin/pesan/{id}', [AdminMessageController::class, 'show'], ['auth']);
    $router->post('/admin/pesan/{id}/balas', [AdminMessageController::class, 'markReplied'], ['auth']);
    $router->post('/admin/pesan/{id}/hapus', [AdminMessageController::class, 'destroy'], ['auth']);

    $router->get('/admin/pengaturan', [SettingController::class, 'index'], ['auth']);
    $router->post('/admin/pengaturan', [SettingController::class, 'update'], ['auth']);

    $router->get('/admin/profil', [ProfileController::class, 'index'], ['auth']);
    $router->post('/admin/profil', [ProfileController::class, 'update'], ['auth']);
    $router->post('/admin/profil/password', [ProfileController::class, 'password'], ['auth']);

    // ------------------------------------------------------------ generic CRUD
    foreach (array_keys(require BASE_PATH . '/app/Support/resources.php') as $resource) {
        $router->get('/admin/' . $resource, [CrudController::class, 'index', $resource], ['auth']);
        $router->get('/admin/' . $resource . '/baru', [CrudController::class, 'create', $resource], ['auth']);
        $router->post('/admin/' . $resource . '/simpan', [CrudController::class, 'store', $resource], ['auth']);
        $router->get('/admin/' . $resource . '/{id}/edit', [CrudController::class, 'edit', $resource], ['auth']);
        $router->post('/admin/' . $resource . '/{id}', [CrudController::class, 'update', $resource], ['auth']);
        $router->post('/admin/' . $resource . '/{id}/hapus', [CrudController::class, 'destroy', $resource], ['auth']);
    }

    // ------------------------------------------------------------ meta
    $router->get('/sitemap.xml', function (): void {
        header('Content-Type: application/xml; charset=UTF-8');
        $urls = [
            ['loc' => url('/'), 'priority' => '1.0'],
            ['loc' => url('/reservasi'), 'priority' => '0.9'],
            ['loc' => url('/rute'), 'priority' => '0.8'],
            ['loc' => url('/tarif'), 'priority' => '0.8'],
            ['loc' => url('/kirim-paket'), 'priority' => '0.8'],
            ['loc' => url('/tracking'), 'priority' => '0.6'],
            ['loc' => url('/tentang'), 'priority' => '0.6'],
            ['loc' => url('/faq'), 'priority' => '0.6'],
            ['loc' => url('/galeri'), 'priority' => '0.5'],
            ['loc' => url('/kontak'), 'priority' => '0.5'],
            ['loc' => url('/blog'), 'priority' => '0.7'],
        ];
        foreach (Database::rows("SELECT slug FROM posts WHERE status = 'published' ORDER BY published_at DESC") as $post) {
            $urls[] = ['loc' => url('/blog/' . $post['slug']), 'priority' => '0.6'];
        }
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $entry) {
            echo '  <url><loc>' . htmlspecialchars($entry['loc'], ENT_XML1) . '</loc><priority>' . $entry['priority'] . '</priority></url>' . "\n";
        }
        echo '</urlset>';
    });

    $router->get('/robots.txt', function (): void {
        header('Content-Type: text/plain; charset=UTF-8');
        echo "User-agent: *\nAllow: /\nDisallow: /admin\nSitemap: " . url('/sitemap.xml') . "\n";
    });
};
