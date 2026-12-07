<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('This installer can only be run from the command line.');
}

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\Database;
use App\Core\Settings;

$force = in_array('--force', $argv ?? [], true);
$driver = Database::driver();

echo "Bali Purnama 99 — Installer\n";
echo "Driver: {$driver}\n";

if (Database::tableExists('admins') && Database::scalar('SELECT COUNT(*) FROM admins') > 0 && !$force) {
    echo "Database sudah terpasang. Gunakan --force untuk mengatur ulang seluruh data.\n";
    exit(0);
}

$schemaFile = BASE_PATH . '/database/schema.' . ($driver === 'mysql' ? 'mysql' : 'sqlite') . '.sql';
$sql = file_get_contents($schemaFile);
if ($sql === false) {
    fwrite(STDERR, "Schema file tidak ditemukan: {$schemaFile}\n");
    exit(1);
}

Database::pdo()->exec($sql);
echo "Skema dibuat.\n";

// ---------------------------------------------------------------- settings
Settings::setMany(Settings::defaults());
echo "Pengaturan awal disimpan.\n";

// ---------------------------------------------------------------- admin
$adminEmail = (string) env('ADMIN_EMAIL', 'admin@balipurnama99.com');
$adminPassword = (string) env('ADMIN_PASSWORD', 'Admin#Bali99');
Database::insert('admins', [
    'name'          => 'Administrator',
    'email'         => strtolower($adminEmail),
    'password_hash' => password_hash($adminPassword, PASSWORD_DEFAULT),
    'role'          => 'superadmin',
    'is_active'     => 1,
    'created_at'    => now(),
]);

// ---------------------------------------------------------------- routes
$routes = [
    ['Surabaya', 'Denpasar', 415, 900, 'Perjalanan malam lintas Jawa–Bali dengan penyeberangan ferry.', 1],
    ['Denpasar', 'Surabaya', 415, 900, 'Antar jemput dari alamat Anda di Bali menuju Surabaya.', 2],
    ['Denpasar', 'Malang', 380, 840, 'Rute favorit menuju Malang dengan armada nyaman.', 3],
    ['Malang', 'Denpasar', 380, 840, 'Perjalanan malam dari Malang menuju Denpasar.', 4],
    ['Denpasar', 'Singaraja', 80, 180, 'Perjalanan singkat di Bali utara dengan Signature Class.', 5],
    ['Singaraja', 'Denpasar', 80, 180, 'Antar jemput harian Singaraja–Denpasar.', 6],
];
foreach ($routes as [$origin, $destination, $km, $minutes, $desc, $sort]) {
    Database::insert('routes', [
        'origin'           => $origin,
        'destination'      => $destination,
        'origin_slug'      => slugify($origin),
        'destination_slug' => slugify($destination),
        'distance_km'      => $km,
        'duration_minutes' => $minutes,
        'description'      => $desc,
        'is_active'        => 1,
        'sort_order'       => $sort,
    ]);
}

// ---------------------------------------------------------------- classes
$classes = [
    ['Royal Class', 'royal-class', 'Armada terbaru dengan Toyota Hiace Premio. 9 kursi lega, reclining seat, dan kabin senyap untuk perjalanan bisnis maupun keluarga.', 9, '2-1', 'Reclining seat, AC ducting, LED TV, selimut & bantal, makan malam, snack, air mineral', 'assets/images/fleet/royal.jpg', 1],
    ['Comfort Class', 'comfort-class', 'Kelas reguler dengan Isuzu Elf Jumbo. 15 kursi nyaman, lega, dan ekonomis untuk perjalanan lintas provinsi.', 15, '2-2', 'Reclining seat, AC ducting, LED TV, selimut & bantal, makan malam, snack', 'assets/images/fleet/comfort.jpg', 2],
    ['Signature Class', 'signature-class', 'Layanan premium untuk rute Bali Utara dengan Hiace terbaru, jadwal fleksibel, dan antar jemput door-to-door.', 14, '2-2', 'Reclining seat, AC, USB charger, air mineral, antar jemput', 'assets/images/fleet/hero-signature.jpg', 3],
];
foreach ($classes as $i => $c) {
    Database::insert('classes', [
        'name'          => $c[0],
        'slug'          => $c[1],
        'description'   => $c[2],
        'seat_capacity' => $c[3],
        'layout'        => $c[4],
        'facilities'    => $c[5],
        'image'         => $c[6],
        'is_active'     => 1,
        'sort_order'    => $c[7],
    ]);
}

// ---------------------------------------------------------------- fleets
$fleets = [
    ['Royal Premio 01', 'DK 9001 BP', 1, 9, '2-1', 'assets/images/fleet/royal.jpg', 'active', 'Toyota Hiace Premio 2024'],
    ['Royal Premio 02', 'DK 9002 BP', 1, 9, '2-1', 'assets/images/fleet/royal.jpg', 'active', 'Toyota Hiace Premio 2024'],
    ['Comfort Elf 01', 'DK 9003 BP', 2, 15, '2-2', 'assets/images/fleet/comfort.jpg', 'active', 'Isuzu Elf Jumbo long chassis'],
    ['Comfort Elf 02', 'DK 9004 BP', 2, 15, '2-2', 'assets/images/fleet/comfort.jpg', 'active', 'Isuzu Elf Jumbo long chassis'],
    ['Signature Hiace 01', 'DK 9005 BP', 3, 14, '2-2', 'assets/images/fleet/nyaman.jpg', 'active', 'Toyota Hiace Commuter'],
    ['Signature Hiace 02', 'DK 9006 BP', 3, 14, '2-2', 'assets/images/fleet/nyaman.jpg', 'active', 'Toyota Hiace Commuter'],
];
foreach ($fleets as $f) {
    Database::insert('fleets', [
        'name'         => $f[0],
        'plate_number' => $f[1],
        'class_id'     => $f[2],
        'capacity'     => $f[3],
        'layout'       => $f[4],
        'image'        => $f[5],
        'status'       => $f[6],
        'notes'        => $f[7],
        'created_at'   => now(),
    ]);
}

// ---------------------------------------------------------------- schedules
$schedules = [
    [1, 3, 2, '16:00', '08:00', null, 1],
    [1, 1, 1, '17:00', '09:00', null, 2],
    [2, 4, 2, '16:00', '08:00', null, 1],
    [2, 2, 1, '17:00', '09:00', null, 2],
    [3, 3, 2, '17:00', '08:00', null, 1],
    [3, 1, 1, '18:00', '09:00', null, 2],
    [4, 4, 2, '16:00', '07:00', null, 1],
    [4, 2, 1, '17:00', '08:00', null, 2],
    [5, 5, 3, '07:00', '12:00', null, 1],
    [5, 6, 3, '13:00', '18:00', null, 2],
    [6, 5, 3, '07:00', '12:00', null, 1],
    [6, 6, 3, '13:00', '18:00', null, 2],
];
foreach ($schedules as $s) {
    Database::insert('schedules', [
        'route_id'       => $s[0],
        'fleet_id'       => $s[1],
        'class_id'       => $s[2],
        'departure_time' => $s[3],
        'arrival_time'   => $s[4],
        'price_override' => $s[5],
        'is_active'      => 1,
        'sort_order'     => $s[6],
        'notes'          => null,
    ]);
}

// ---------------------------------------------------------------- tariffs
$tariffs = [
    [1, 1, 450000], [1, 2, 300000],
    [2, 1, 450000], [2, 2, 300000],
    [3, 1, 350000], [3, 2, 270000],
    [4, 1, 350000], [4, 2, 270000],
    [5, 3, 150000], [6, 3, 150000],
];
foreach ($tariffs as $t) {
    Database::insert('tariffs', ['route_id' => $t[0], 'class_id' => $t[1], 'price' => $t[2], 'notes' => 'Termasuk makan malam, snack, dan biaya ferry.']);
}

// ---------------------------------------------------------------- package rates
$packages = [
    [1, 50000, 15000, '1 hari'], [2, 50000, 15000, '1 hari'],
    [3, 40000, 12000, '1 hari'], [4, 40000, 12000, '1 hari'],
    [5, 25000, 8000, 'Same day'], [6, 25000, 8000, 'Same day'],
];
foreach ($packages as $p) {
    Database::insert('package_rates', [
        'route_id' => $p[0], 'base_price' => $p[1], 'price_per_kg' => $p[2],
        'min_weight' => 1, 'estimated_days' => $p[3], 'is_active' => 1,
    ]);
}

// ---------------------------------------------------------------- posts
$posts = [
    [
        'Bali Purnama 99 Luncurkan Kelas VIP dalam Pelayanan Surabaya–Denpasar PP',
        'vip-class',
        'Royal Class hadir dengan Toyota Hiace Premio: 9 kursi lega, kabin senyap, dan kenyamanan kelas premium untuk perjalanan lintas pulau.',
        '<p>Seiring perkembangan pelayanan, Bali Purnama 99 menghadirkan <strong>Royal Class</strong> untuk rute Surabaya–Denpasar dan Denpasar–Surabaya. Armada Toyota Hiace Premio terbaru ini hanya mengangkut 9 penumpang sehingga ruang kaki dan bagasi menjadi jauh lebih lega.</p><p>Setiap kursi menggunakan reclining seat dengan AC ducting per seat, LED TV, selimut, bantal, makan malam prasmanan, serta snack box. Penumpang tetap mendapatkan layanan antar jemput door-to-door seperti kelas lainnya.</p><p>Royal Class cocok untuk perjalanan bisnis, keluarga, maupun tamu yang menginginkan privasi lebih. Tarif Royal Class Surabaya–Denpasar mulai Rp 450.000 dan sudah termasuk biaya penyeberangan ferry.</p>',
        'assets/images/blog/vip-class.jpg', 'Berita', 'Admin', 'published', '2026-04-07 09:00:00',
    ],
    [
        'Audensi DPD Organda Provinsi Bali ke Komisi II DPRD Provinsi Bali',
        'audensi-organda',
        'Menerima permohonan audensi DPD Organda Provinsi Bali untuk membahas iklim usaha angkutan antar jemput antar provinsi.',
        '<p>Manajemen Bali Purnama 99 turut serta dalam audensi DPD Organda Provinsi Bali dengan Komisi II DPRD Provinsi Bali. Pertemuan membahas kondisi iklim usaha angkutan jalan, khususnya layanan antar jemput antar provinsi (AJAP).</p><p>Kami mendukung terciptanya iklim usaha yang sehat, transparan, dan berkeadilan bagi seluruh operator resmi yang memiliki izin trayek. Keselamatan dan kenyamanan penumpang tetap menjadi prioritas utama.</p>',
        'assets/images/blog/organda.jpg', 'Perusahaan', 'Admin', 'published', '2025-08-12 10:30:00',
    ],
    [
        'Tidak Semua Negara Punya Sistem Transportasi Selengkap Indonesia',
        'sistem-transportasi-indonesia',
        'Indonesia memiliki ekosistem transportasi darat, laut, dan udara yang saling terhubung — termasuk layanan travel antar provinsi yang efisien.',
        '<p>Indonesia memiliki keunikan tersendiri dalam sistem transportasi. Kombinasi jalan tol, penyeberangan ferry, dan jaringan jalan nasional memungkinkan perjalanan lintas pulau yang efisien.</p><p>Layanan travel antar jemput antar provinsi menjadi salah satu solusi favorit masyarakat. Penumpang tidak perlu berpindah-pindah terminal karena dijemput dan diantar langsung ke alamat tujuan.</p><p>Bali Purnama 99 berkomitmen menjaga standar keselamatan, ketepatan waktu, dan kenyamanan armada agar pengalaman perjalanan lintas pulau tetap menyenangkan.</p>',
        'assets/images/blog/transportasi.jpg', 'Inspirasi', 'Admin', 'published', '2025-08-01 08:15:00',
    ],
];
foreach ($posts as $p) {
    Database::insert('posts', [
        'title' => $p[0], 'slug' => $p[1], 'excerpt' => $p[2], 'content' => $p[3],
        'image' => $p[4], 'category' => $p[5], 'author' => $p[6], 'status' => $p[7],
        'published_at' => $p[8], 'created_at' => $p[8], 'updated_at' => now(),
    ]);
}

// ---------------------------------------------------------------- gallery
$gallery = [
    ['Royal Class — Toyota Hiace Premio', 'assets/images/fleet/royal.jpg', 'Armada'],
    ['Comfort Class — Isuzu Elf Jumbo', 'assets/images/fleet/comfort.jpg', 'Armada'],
    ['Bali Purnama Express', 'assets/images/fleet/express.jpg', 'Layanan'],
    ['Perjalanan Lintas Pulau', 'assets/images/sliders/hero-travel.jpg', 'Perjalanan'],
    ['Kabin Nyaman', 'assets/images/sliders/hero-comfort.jpg', 'Armada'],
    ['Pengiriman Paket Kilat', 'assets/images/fleet/express-banner.jpg', 'Layanan'],
];
foreach ($gallery as $i => $g) {
    Database::insert('gallery', [
        'title' => $g[0], 'image' => $g[1], 'category' => $g[2],
        'sort_order' => $i + 1, 'is_active' => 1, 'created_at' => now(),
    ]);
}

// ---------------------------------------------------------------- faqs
$faqs = [
    ['Bagaimana cara memesan tiket travel?', 'Tiket dapat dipesan melalui halaman Reservasi di website, melalui WhatsApp admin, atau telepon. Pilih rute, tanggal, jadwal, dan kursi, lalu lengkapi data penumpang.', 'Pemesanan', 1],
    ['Apakah penumpang dijemput di rumah?', 'Ya. Untuk penumpang reguler, kami menjemput di alamat penjemputan yang Anda isi. Sopir akan mengonfirmasi melalui telepon sebelum penjemputan. Pastikan nomor telepon aktif.', 'Penjemputan', 2],
    ['Bagaimana cara membayar?', 'Pembayaran melalui transfer bank BCA ke rekening yang tertera di halaman konfirmasi. Setelah transfer, unggah bukti pembayaran melalui halaman Konfirmasi Pembayaran.', 'Pembayaran', 3],
    ['Berapa biaya bagasi?', 'Bagasi bebas bea 5 kg per penumpang. Kelebihan bagasi dikenakan biaya sesuai ketentuan yang berlaku di kantor kami.', 'Bagasi', 4],
    ['Apakah bisa mengirim paket?', 'Bisa. Bali Purnama Express melayani pengiriman paket Surabaya–Denpasar dan sebaliknya dengan estimasi 1 hari. Buat pengiriman melalui halaman Kirim Paket dan lacak resi secara online.', 'Pengiriman', 5],
    ['Bagaimana kebijakan pembatalan?', 'Pembatalan maksimal H-3 sebelum keberangkatan mendapat pengembalian dana 100%. Pembatalan pada hari keberangkatan tidak mendapat pengembalian dana.', 'Pembatalan', 6],
    ['Apakah armada sudah berizin resmi?', 'Ya. Kami memiliki Izin Trayek AJAP dari Dirjen Perhubungan Darat dan setiap unit dilengkapi Kartu Pengawasan (KPS) serta asuransi penumpang.', 'Keamanan', 7],
];
foreach ($faqs as $f) {
    Database::insert('faqs', [
        'question' => $f[0], 'answer' => $f[1], 'category' => $f[2],
        'sort_order' => $f[3], 'is_active' => 1,
    ]);
}

// ---------------------------------------------------------------- testimonials
$testimonials = [
    ['Nurman Riyadi Rahman', 'Penumpang Surabaya–Denpasar', 'Sempat lihat review di maps, namun setelah merasakan sendiri saya sangat puas. Diberi snack sebelum berangkat dan makan pas berangkat. Cara supir mengemudi juga bagus, cepat dan halus.', 5],
    ['Eko Fitrianto', 'Penumpang Denpasar–Surabaya', 'Travel yang nyaman dan fasilitasnya lumayan. Driver ramah, tepat waktu drop dan pick up. Cocok untuk keluarga yang membawa anak kecil.', 5],
    ['Amsulistiani Laambo', 'Penumpang Surabaya–Bali', 'Saya gunakan dari Surabaya ke Bali. Sangat nyaman. Di Surabaya dijemput langsung ke rumah, di Bali diantar ke hotel tujuan. Jadi tidak pusing.', 5],
    ['Ines Novitasari', 'Penumpang Denpasar–Malang', 'Sopirnya ramah, penjemputan on time. Pengalaman pertama naik travel, overall memuaskan.', 5],
    ['Mahaditya Putra Hamzah', 'Penumpang Royal Class', 'Pelayanan bagus, tepat waktu, dan kendaraan nyaman. Semoga fasilitasnya terus ditingkatkan.', 5],
    ['Atik Kenzie', 'Penumpang Surabaya–Denpasar', 'Harganya murah, pelayanan juga enak, tidak ugal-ugalan. Free makan, snack box, air mineral, dan selimut.', 5],
];
foreach ($testimonials as $i => $t) {
    Database::insert('testimonials', [
        'name' => $t[0], 'role' => $t[1], 'content' => $t[2], 'rating' => $t[3],
        'is_active' => 1, 'sort_order' => $i + 1,
    ]);
}

echo "Data awal berhasil diisi.\n";
echo "----------------------------------------\n";
echo "Admin URL      : /admin/login\n";
echo "Admin email    : {$adminEmail}\n";
echo "Admin password : {$adminPassword}\n";
echo "----------------------------------------\n";
echo "Segera ubah kata sandi setelah masuk pertama kali.\n";
