<?php
declare(strict_types=1);

/**
 * End-to-end smoke test for Bali Purnama 99.
 *
 * Usage:
 *   php tests/smoke.php [base-url]
 *
 * Default base URL: http://localhost:8000
 * The test creates real records (a booking, a shipment, a message, a FAQ)
 * so run it against a staging database, not production.
 */

$BASE = rtrim($argv[1] ?? 'http://localhost:8000', '/');
$JAR = sys_get_temp_dir() . '/bp99-smoke-cookies-' . getmypid() . '.txt';
@unlink($JAR);

$pass = 0;
$fail = 0;
$failures = [];

function request(string $method, string $path, array|string|null $data = null, bool $multipart = false): array
{
    global $BASE, $JAR;

    $ch = curl_init($BASE . $path);
    $headers = [];
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_COOKIEJAR      => $JAR,
        CURLOPT_COOKIEFILE     => $JAR,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_HEADERFUNCTION => function ($ch, $line) use (&$headers): int {
            $trim = trim($line);
            if (str_contains($trim, ':')) {
                [$key, $value] = explode(':', $trim, 2);
                $headers[strtolower(trim($key))] = trim($value);
            }
            return strlen($line);
        },
    ]);
    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        if ($data !== null) {
            if ($multipart) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, $data); // array with CURLFile
            } else {
                curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
            }
        }
    }
    $body = (string) curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    return ['status' => $status, 'body' => $body, 'headers' => $headers, 'error' => $error];
}

function check(string $name, bool $condition, string $detail = ''): void
{
    global $pass, $fail, $failures;
    if ($condition) {
        $pass++;
        echo "  [PASS] {$name}\n";
        return;
    }
    $fail++;
    $failures[] = $name . ($detail !== '' ? ' — ' . $detail : '');
    echo "  [FAIL] {$name}" . ($detail !== '' ? " — {$detail}" : '') . "\n";
}

function token(string $html): string
{
    if (preg_match('/name="_token" value="([^"]+)"/', $html, $m)) {
        return $m[1];
    }
    return '';
}

function location(array $response): string
{
    return (string) ($response['headers']['location'] ?? '');
}

function pdo(): PDO
{
    $db = new PDO('sqlite:' . dirname(__DIR__) . '/storage/database.sqlite');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $db;
}

echo "Bali Purnama 99 smoke test\n";
echo "Base URL: {$BASE}\n\n";

// --------------------------------------------------------------- public pages
echo "Public pages\n";
$publicPages = [
    '/' => 'Bali Purnama',
    '/rute' => 'Rute',
    '/tarif' => 'Tarif',
    '/tentang' => 'Tentang',
    '/faq' => 'FAQ',
    '/galeri' => 'Galeri',
    '/kontak' => 'Kontak',
    '/blog' => 'Artikel',
    '/syarat-ketentuan' => 'Syarat',
    '/reservasi' => 'Reservasi',
    '/kirim-paket' => 'Paket',
    '/tracking' => 'Resi',
    '/konfirmasi-pembayaran' => 'Pembayaran',
    '/sitemap.xml' => 'urlset',
];
foreach ($publicPages as $path => $needle) {
    $r = request('GET', $path);
    check("GET {$path}", $r['status'] === 200 && stripos($r['body'], $needle) !== false, "status {$r['status']}");
}

// --------------------------------------------------------------- booking flow
echo "\nBooking flow\n";
$travelDate = date('Y-m-d', strtotime('+10 days'));
$search = request('GET', '/reservasi?' . http_build_query([
    'origin' => 'Surabaya',
    'destination' => 'Denpasar',
    'date' => $travelDate,
    'passengers' => 1,
]));
check('Schedule search returns results', $search['status'] === 200 && preg_match('/schedule_id=(\d+)/', $search['body'], $sm) === 1);
$scheduleId = isset($sm[1]) ? (int) $sm[1] : 1;

$seatsPage = request('GET', '/reservasi/kursi?' . http_build_query([
    'schedule_id' => $scheduleId,
    'date' => $travelDate,
    'passengers' => 1,
]));
check('Seat page loads', $seatsPage['status'] === 200 && str_contains($seatsPage['body'], 'data-seat'));

$freeSeat = null;
if (preg_match_all('/<button class="seat[^"]*"[^>]*data-seat="(\d+)"(?![^>]*disabled)/', $seatsPage['body'], $seatMatches)) {
    $freeSeat = (string) $seatMatches[1][0];
}
check('A free seat is available', $freeSeat !== null);
$freeSeat = $freeSeat ?? '1';

$formPage = request('GET', '/reservasi/data?' . http_build_query([
    'schedule_id' => $scheduleId,
    'date' => $travelDate,
    'seats' => $freeSeat,
]));
check('Passenger form loads with CSRF token', $formPage['status'] === 200 && token($formPage['body']) !== '');

$bookingPost = request('POST', '/reservasi', [
    '_token' => token($formPage['body']),
    'schedule_id' => $scheduleId,
    'travel_date' => $travelDate,
    'seats' => $freeSeat,
    'passenger_name' => 'Smoke Test Passenger',
    'passenger_phone' => '081234567890',
    'passenger_email' => 'smoke@example.com',
    'pickup_address' => 'Jl. Uji Coba No. 1, Surabaya',
    'dropoff_address' => 'Jl. Uji Coba No. 2, Denpasar',
    'notes' => 'Dibuat oleh tests/smoke.php',
    'agree' => '1',
]);
$bookingLocation = location($bookingPost);
check('Booking POST redirects to success page', $bookingPost['status'] === 302 && str_contains($bookingLocation, '/reservasi/sukses/'), "status {$bookingPost['status']} location {$bookingLocation}");
preg_match('#/reservasi/sukses/([^/?]+)#', $bookingLocation, $bm);
$bookingCode = isset($bm[1]) ? urldecode($bm[1]) : '';

$bookingSuccess = request('GET', '/reservasi/sukses/' . rawurlencode($bookingCode));
check('Booking success page shows code', $bookingCode !== '' && $bookingSuccess['status'] === 200 && str_contains($bookingSuccess['body'], $bookingCode));

$db = pdo();
$stmt = $db->prepare('SELECT * FROM bookings WHERE code = ?');
$stmt->execute([$bookingCode]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
check('Booking stored in database', $booking !== null && $booking['status'] === 'pending' && $booking['payment_status'] === 'unpaid');

// confirm the seat is now taken on the seat map
$seatsAfter = request('GET', '/reservasi/kursi?' . http_build_query([
    'schedule_id' => $scheduleId,
    'date' => $travelDate,
    'passengers' => 1,
]));
$seatPattern = '/<button class="seat[^"]*is-booked[^"]*"[^>]*data-seat="' . preg_quote($freeSeat, '/') . '"/';
check('Booked seat is marked unavailable', $seatsAfter['status'] === 200 && preg_match($seatPattern, $seatsAfter['body']) === 1);

// double-booking must be rejected by the server
$takenPost = request('POST', '/reservasi', [
    '_token' => token($formPage['body']),
    'schedule_id' => $scheduleId,
    'travel_date' => $travelDate,
    'seats' => $freeSeat,
    'passenger_name' => 'Duplicate Attempt',
    'passenger_phone' => '081200000001',
    'pickup_address' => 'Test',
    'dropoff_address' => 'Test',
    'agree' => '1',
]);
check('Duplicate seat booking is rejected', $takenPost['status'] === 302 && str_contains(location($takenPost), '/reservasi/kursi'), "location " . location($takenPost));

// --------------------------------------------------------------- payment flow
echo "\nPayment confirmation\n";
$paymentForm = request('GET', '/konfirmasi-pembayaran?code=' . rawurlencode($bookingCode));
check('Payment form loads for booking', $paymentForm['status'] === 200 && token($paymentForm['body']) !== '');

$proofFile = sys_get_temp_dir() . '/bp99-proof-' . getmypid() . '.png';
file_put_contents($proofFile, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=='));

$paymentPost = request('POST', '/konfirmasi-pembayaran', [
    '_token' => token($paymentForm['body']),
    'code' => $bookingCode,
    'payer_name' => 'Smoke Test Passenger',
    'payer_phone' => '081234567890',
    'amount' => (string) ($booking['total'] ?? 100000),
    'method' => 'transfer',
    'note' => 'Bukti uji otomatis',
    'proof' => new CURLFile($proofFile, 'image/png', 'proof.png'),
], true);
check('Payment POST redirects to success', $paymentPost['status'] === 302 && str_contains(location($paymentPost), '/konfirmasi-pembayaran/sukses'), "status {$paymentPost['status']} location " . location($paymentPost));
$db = pdo(); // fresh connection sees the server's committed WAL data
$db->prepare("SELECT * FROM payments WHERE reference_code = ? ORDER BY id DESC LIMIT 1")->execute([$bookingCode]);
$payment = $db->query("SELECT * FROM payments WHERE reference_code = " . $db->quote($bookingCode) . " ORDER BY id DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC) ?: null;
check('Payment stored with waiting status and proof', $payment !== null && $payment['status'] === 'waiting' && !empty($payment['proof_file']));

// --------------------------------------------------------------- shipment flow
echo "\nPackage shipment\n";
$packagePage = request('GET', '/kirim-paket');
check('Package page loads', $packagePage['status'] === 200 && token($packagePage['body']) !== '');
$routeId = (int) ($db->query('SELECT id FROM routes ORDER BY id LIMIT 1')->fetchColumn() ?: 1);

$shipmentPost = request('POST', '/kirim-paket', [
    '_token' => token($packagePage['body']),
    'route_id' => $routeId,
    'sender_name' => 'Smoke Sender',
    'sender_phone' => '081234567891',
    'sender_address' => 'Jl. Pengirim No. 3, Surabaya',
    'receiver_name' => 'Smoke Receiver',
    'receiver_phone' => '081234567892',
    'receiver_address' => 'Jl. Penerima No. 4, Denpasar',
    'item_description' => 'Dokumen uji coba',
    'weight_kg' => '2',
    'service' => 'reguler',
    'declared_value' => '100000',
    'notes' => 'Dibuat oleh tests/smoke.php',
]);
check('Shipment POST redirects to success', $shipmentPost['status'] === 302 && str_contains(location($shipmentPost), '/kirim-paket/sukses/'), "status {$shipmentPost['status']} location " . location($shipmentPost));
preg_match('#/kirim-paket/sukses/([^/?]+)#', location($shipmentPost), $shm);
$trackingCode = isset($shm[1]) ? urldecode($shm[1]) : '';

$shipmentSuccess = request('GET', '/kirim-paket/sukses/' . rawurlencode($trackingCode));
check('Shipment success page shows resi', $trackingCode !== '' && $shipmentSuccess['status'] === 200 && str_contains($shipmentSuccess['body'], $trackingCode));

$track = request('GET', '/tracking?code=' . rawurlencode($trackingCode));
check('Public tracking finds the resi', $track['status'] === 200 && str_contains($track['body'], $trackingCode) && stripos($track['body'], 'Diterima') !== false);

$db = pdo();
$db->prepare('SELECT * FROM shipments WHERE tracking_code = ?')->execute([$trackingCode]);
$shipment = $db->query('SELECT * FROM shipments WHERE tracking_code = ' . $db->quote($trackingCode))->fetch(PDO::FETCH_ASSOC) ?: null;
check('Shipment stored in database', $shipment !== null && $shipment['status'] === 'received');

// --------------------------------------------------------------- contact form
echo "\nContact form\n";
$contactPage = request('GET', '/kontak');
$contactPost = request('POST', '/kontak', [
    '_token' => token($contactPage['body']),
    'name' => 'Smoke Contact',
    'email' => 'contact@example.com',
    'phone' => '081234567893',
    'subject' => 'Uji coba kontak',
    'message' => 'Pesan otomatis dari tests/smoke.php',
    'website' => '',
]);
check('Contact POST accepted', $contactPost['status'] === 302 && str_contains(location($contactPost), '/kontak'));
$db = pdo();
$msgCount = (int) $db->query("SELECT COUNT(*) FROM messages WHERE subject = 'Uji coba kontak'")->fetchColumn();
check('Contact message stored', $msgCount >= 1);

// --------------------------------------------------------------- admin
echo "\nAdmin authentication\n";
$loginPage = request('GET', '/admin/login');
check('Admin login page loads', $loginPage['status'] === 200 && token($loginPage['body']) !== '');
$loginPost = request('POST', '/admin/login', [
    '_token' => token($loginPage['body']),
    'email' => 'admin@balipurnama99.com',
    'password' => 'Admin#Bali99',
]);
check('Admin login succeeds', $loginPost['status'] === 302 && str_contains(location($loginPost), '/admin'), "status {$loginPost['status']} location " . location($loginPost));

$dashboard = request('GET', '/admin');
check('Admin dashboard loads when authenticated', $dashboard['status'] === 200 && str_contains($dashboard['body'], 'Ringkasan'));

echo "\nAdmin modules\n";
$adminPages = [
    '/admin/reservasi', '/admin/pembayaran', '/admin/pengiriman', '/admin/pelanggan', '/admin/pesan',
    '/admin/rute', '/admin/kelas', '/admin/armada', '/admin/jadwal', '/admin/tarif', '/admin/tarif-paket',
    '/admin/blog', '/admin/galeri', '/admin/faq', '/admin/testimoni', '/admin/akun',
    '/admin/pengaturan', '/admin/profil',
    '/admin/rute/baru', '/admin/blog/baru', '/admin/rute/1/edit', '/admin/blog/1/edit', '/admin/akun/1/edit',
];
foreach ($adminPages as $path) {
    $r = request('GET', $path);
    check("GET {$path}", $r['status'] === 200, "status {$r['status']}");
}

// verify payment
echo "\nAdmin verification & shipment update\n";
if ($payment) {
    $paymentShow = request('GET', '/admin/pembayaran/' . (int) $payment['id']);
    check('Admin payment detail loads', $paymentShow['status'] === 200 && token($paymentShow['body']) !== '');
    $verify = request('POST', '/admin/pembayaran/' . (int) $payment['id'] . '/verifikasi', [
        '_token' => token($paymentShow['body']),
        'redirect' => '/admin/pembayaran/' . (int) $payment['id'],
    ]);
    check('Payment verification accepted', $verify['status'] === 302);
    $db = pdo();
    $paymentStatus = (string) $db->query('SELECT status FROM payments WHERE id = ' . (int) $payment['id'])->fetchColumn();
    $bookingStatus = (string) $db->query('SELECT payment_status FROM bookings WHERE id = ' . (int) $booking['id'])->fetchColumn();
    check('Payment marked verified', $paymentStatus === 'verified', $paymentStatus);
    check('Booking marked paid', $bookingStatus === 'paid', $bookingStatus);
}

if ($shipment) {
    $shipmentShow = request('GET', '/admin/pengiriman/' . (int) $shipment['id']);
    check('Admin shipment detail loads', $shipmentShow['status'] === 200 && token($shipmentShow['body']) !== '');
    $eventPost = request('POST', '/admin/pengiriman/' . (int) $shipment['id'] . '/event', [
        '_token' => token($shipmentShow['body']),
        'status' => 'in_transit',
        'location' => 'Terminal Purabaya',
        'description' => 'Paket dalam perjalanan menuju Bali.',
        'occurred_at' => date('Y-m-d\TH:i'),
    ]);
    check('Shipment event accepted', $eventPost['status'] === 302);
    $db = pdo();
    $shipStatus = (string) $db->query('SELECT status FROM shipments WHERE id = ' . (int) $shipment['id'])->fetchColumn();
    check('Shipment status updated', $shipStatus === 'in_transit', $shipStatus);
}

// settings save
$settingsPage = request('GET', '/admin/pengaturan');
$settingsRows = $db->query('SELECT "key", "value" FROM settings')->fetchAll(PDO::FETCH_KEY_PAIR);
$settingsPost = ['_token' => token($settingsPage['body'])] + $settingsRows;
unset($settingsPost['maintenance']);
$settingsSave = request('POST', '/admin/pengaturan', $settingsPost);
check('Settings save accepted', $settingsSave['status'] === 302 && str_contains(location($settingsSave), '/admin/pengaturan'));

// CRUD create/delete FAQ
echo "\nAdmin CRUD create & delete\n";
$faqNew = request('GET', '/admin/faq/baru');
check('FAQ create form loads', $faqNew['status'] === 200 && token($faqNew['body']) !== '');
check('FAQ create form posts to /simpan', preg_match('#<form[^>]+action="[^"]*/admin/faq/simpan"#', $faqNew['body']) === 1);
$uniqueQuestion = 'Pertanyaan uji otomatis ' . date('His');
$faqPost = request('POST', '/admin/faq/simpan', [
    '_token' => token($faqNew['body']),
    'question' => $uniqueQuestion,
    'answer' => 'Jawaban uji otomatis.',
    'category' => 'Uji',
    'sort_order' => '99',
    'is_active' => '1',
]);
check('FAQ create redirects to list', $faqPost['status'] === 302 && str_contains(location($faqPost), '/admin/faq'));
$db = pdo();
$db->prepare('SELECT id FROM faqs WHERE question = ?')->execute([$uniqueQuestion]);
$faqId = (int) ($db->query('SELECT id FROM faqs WHERE question = ' . $db->quote($uniqueQuestion))->fetchColumn() ?: 0);
check('FAQ stored', $faqId > 0);

if ($faqId > 0) {
    $faqList = request('GET', '/admin/faq');
    $delete = request('POST', '/admin/faq/' . $faqId . '/hapus', ['_token' => token($faqList['body'])]);
    check('FAQ delete accepted', $delete['status'] === 302);
    $db = pdo();
    $stillThere = (int) $db->query('SELECT COUNT(*) FROM faqs WHERE id = ' . $faqId)->fetchColumn();
    check('FAQ deleted from database', $stillThere === 0);
}

// logout
$logout = request('POST', '/admin/logout', ['_token' => token($dashboard['body'])]);
check('Admin logout accepted', $logout['status'] === 302);
$afterLogout = request('GET', '/admin');
check('Admin area protected after logout', $afterLogout['status'] === 302 && str_contains(location($afterLogout), '/admin/login'));

@unlink($proofFile);
@unlink($JAR);

echo "\n----------------------------------------\n";
echo "Passed: {$pass}  Failed: {$fail}\n";
if ($fail > 0) {
    echo "Failures:\n";
    foreach ($failures as $failure) {
        echo "  - {$failure}\n";
    }
    exit(1);
}
echo "All smoke tests passed.\n";
