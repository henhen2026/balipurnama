<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\Flash;
use App\Core\HttpException;
use App\Core\Validator;
use App\Core\View;

final class BookingController
{
    public function search(): void
    {
        $origins = array_column(Database::rows('SELECT DISTINCT origin FROM routes WHERE is_active = 1 ORDER BY origin'), 'origin');
        $destinations = array_column(Database::rows('SELECT DISTINCT destination FROM routes WHERE is_active = 1 ORDER BY destination'), 'destination');

        $origin = trim((string) ($_GET['origin'] ?? ''));
        $destination = trim((string) ($_GET['destination'] ?? ''));
        $classId = (int) ($_GET['class_id'] ?? 0);
        $passengers = max(1, min(10, (int) ($_GET['passengers'] ?? 1)));

        $date = (string) ($_GET['date'] ?? '');
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || strtotime($date) === false) {
            $date = date('Y-m-d', strtotime('+1 day'));
        }
        if ($date < date('Y-m-d')) {
            $date = date('Y-m-d');
        }

        $results = [];
        $searched = false;
        if ($origin !== '' && $destination !== '') {
            $searched = true;
            $sql = "SELECT s.id, s.route_id, s.class_id, s.fleet_id, s.departure_time, s.arrival_time,
                           r.origin, r.destination, r.duration_minutes, r.distance_km,
                           c.name AS class_name, c.slug AS class_slug, c.layout, c.image AS class_image,
                           c.facilities, c.seat_capacity AS class_capacity,
                           f.name AS fleet_name, f.plate_number, f.capacity, f.status AS fleet_status,
                           COALESCE(s.price_override, (SELECT t.price FROM tariffs t WHERE t.route_id = s.route_id AND t.class_id = s.class_id LIMIT 1), 0) AS price,
                           (SELECT COUNT(*) FROM booking_seats bs
                              JOIN bookings b ON b.id = bs.booking_id
                              WHERE bs.schedule_id = s.id AND bs.travel_date = ?
                                AND b.status NOT IN ('cancelled', 'expired')) AS booked_count
                    FROM schedules s
                    JOIN routes r ON r.id = s.route_id
                    JOIN classes c ON c.id = s.class_id
                    JOIN fleets f ON f.id = s.fleet_id
                    WHERE r.is_active = 1 AND c.is_active = 1 AND s.is_active = 1
                      AND f.status = 'active' AND r.origin = ? AND r.destination = ?";
            $params = [$date, $origin, $destination];
            if ($classId > 0) {
                $sql .= ' AND s.class_id = ?';
                $params[] = $classId;
            }
            $sql .= ' ORDER BY s.departure_time';

            foreach (Database::rows($sql, $params) as $row) {
                $row['remaining'] = max(0, (int) $row['capacity'] - (int) $row['booked_count']);
                $row['sold_out'] = $row['remaining'] < 1;
                $row['enough'] = $row['remaining'] >= $passengers;
                $results[] = $row;
            }
        }

        View::render('booking.search', [
            'title'           => 'Reservasi Tiket — ' . setting('site_name'),
            'metaDescription' => 'Pesan tiket travel Bali Purnama 99 secara online. Pilih rute, jadwal, dan kursi favorit Anda.',
            'activeNav'       => '/reservasi',
            'origins'         => $origins,
            'destinations'    => $destinations,
            'classes'         => Database::rows('SELECT * FROM classes WHERE is_active = 1 ORDER BY sort_order'),
            'origin'          => $origin,
            'destination'     => $destination,
            'classId'         => $classId,
            'date'            => $date,
            'passengers'      => $passengers,
            'results'         => $results,
            'searched'        => $searched,
        ]);
    }

    public function seats(): void
    {
        $scheduleId = (int) ($_GET['schedule_id'] ?? 0);
        $date = (string) ($_GET['date'] ?? '');
        $passengers = max(1, min(10, (int) ($_GET['passengers'] ?? 1)));

        $schedule = $this->findSchedule($scheduleId);
        if (!$schedule) {
            Flash::add('error', 'Jadwal yang Anda pilih tidak tersedia.');
            redirect('/reservasi');
        }
        if (!$this->isValidTravelDate($date)) {
            Flash::add('error', 'Tanggal perjalanan tidak valid.');
            redirect('/reservasi');
        }

        $booked = Database::rows(
            "SELECT bs.seat_number FROM booking_seats bs
             JOIN bookings b ON b.id = bs.booking_id
             WHERE bs.schedule_id = ? AND bs.travel_date = ? AND b.status NOT IN ('cancelled', 'expired')",
            [$scheduleId, $date]
        );
        $bookedSeats = array_column($booked, 'seat_number');
        $remaining = max(0, (int) $schedule['capacity'] - count($bookedSeats));

        if ($passengers > $remaining) {
            Flash::add('error', 'Kursi tersisa hanya ' . $remaining . ' untuk tanggal tersebut.');
            redirect('/reservasi?' . http_build_query([
                'origin' => $schedule['origin'], 'destination' => $schedule['destination'],
                'date' => $date, 'class_id' => $schedule['class_id'], 'passengers' => $passengers,
            ]));
        }

        View::render('booking.seats', [
            'title'           => 'Pilih Kursi — ' . setting('site_name'),
            'metaDescription' => 'Pilih nomor kursi travel Bali Purnama 99.',
            'activeNav'       => '/reservasi',
            'schedule'        => $schedule,
            'date'            => $date,
            'passengers'      => $passengers,
            'bookedSeats'     => $bookedSeats,
            'remaining'       => $remaining,
            'seatGroups'      => seat_groups((string) $schedule['layout'], (int) $schedule['capacity']),
        ]);
    }

    public function form(): void
    {
        $scheduleId = (int) ($_GET['schedule_id'] ?? 0);
        $date = (string) ($_GET['date'] ?? '');
        $seats = $this->parseSeats((string) ($_GET['seats'] ?? ''));

        $schedule = $this->findSchedule($scheduleId);
        if (!$schedule || !$this->isValidTravelDate($date) || $seats === []) {
            Flash::add('error', 'Silakan pilih jadwal dan kursi terlebih dahulu.');
            redirect('/reservasi');
        }
        if (count($seats) > 10) {
            Flash::add('error', 'Maksimal 10 kursi dalam satu pemesanan.');
            redirect('/reservasi/kursi?' . http_build_query(['schedule_id' => $scheduleId, 'date' => $date, 'passengers' => 1]));
        }
        foreach ($seats as $seat) {
            if ((int) $seat < 1 || (int) $seat > (int) $schedule['capacity']) {
                Flash::add('error', 'Nomor kursi tidak valid.');
                redirect('/reservasi/kursi?' . http_build_query(['schedule_id' => $scheduleId, 'date' => $date, 'passengers' => count($seats)]));
            }
        }
        $placeholders = implode(',', array_fill(0, count($seats), '?'));
        $taken = Database::rows(
            "SELECT bs.seat_number FROM booking_seats bs
             JOIN bookings b ON b.id = bs.booking_id
             WHERE bs.schedule_id = ? AND bs.travel_date = ? AND bs.seat_number IN ({$placeholders})
               AND b.status NOT IN ('cancelled', 'expired')",
            array_merge([$scheduleId, $date], $seats)
        );
        if ($taken) {
            Flash::add('error', 'Kursi ' . implode(', ', array_column($taken, 'seat_number')) . ' baru saja dipesan orang lain. Silakan pilih kursi lain.');
            redirect('/reservasi/kursi?' . http_build_query(['schedule_id' => $scheduleId, 'date' => $date, 'passengers' => count($seats)]));
        }

        $total = (int) $schedule['price'] * count($seats);
        View::render('booking.form', [
            'title'           => 'Data Penumpang — ' . setting('site_name'),
            'metaDescription' => 'Lengkapi data penumpang untuk menyelesaikan reservasi.',
            'activeNav'       => '/reservasi',
            'schedule'        => $schedule,
            'date'            => $date,
            'seats'           => $seats,
            'total'           => $total,
        ]);
    }

    public function store(): void
    {
        $scheduleId = (int) ($_POST['schedule_id'] ?? 0);
        $date = (string) ($_POST['travel_date'] ?? '');
        $seats = $this->parseSeats((string) ($_POST['seats'] ?? ''));

        $schedule = $this->findSchedule($scheduleId);
        if (!$schedule || !$this->isValidTravelDate($date) || $seats === []) {
            Flash::add('error', 'Data pemesanan tidak valid atau sudah kedaluwarsa.');
            redirect('/reservasi');
        }

        $result = Validator::validate($_POST, [
            'passenger_name'  => ['label' => 'Nama penumpang', 'rules' => 'required|max:120'],
            'passenger_phone' => ['label' => 'Nomor WhatsApp', 'rules' => 'required|phone|max:30'],
            'passenger_email' => ['label' => 'Email', 'rules' => 'email|max:160'],
            'pickup_address'  => ['label' => 'Alamat penjemputan', 'rules' => 'required|max:400'],
            'dropoff_address' => ['label' => 'Alamat pengantaran', 'rules' => 'required|max:400'],
            'notes'           => ['label' => 'Catatan', 'rules' => 'max:500'],
        ]);

        if ($result['errors']) {
            $result['errors']['agree'] = isset($_POST['agree']) ? '' : 'Anda harus menyetujui syarat dan ketentuan.';
            $result['errors'] = array_filter($result['errors']);
            flash_old($_POST);
            flash_errors($result['errors']);
            redirect('/reservasi/data?' . http_build_query(['schedule_id' => $scheduleId, 'date' => $date, 'seats' => implode(',', $seats)]));
        }
        if (!isset($_POST['agree'])) {
            flash_old($_POST);
            flash_errors(['agree' => 'Anda harus menyetujui syarat dan ketentuan.']);
            redirect('/reservasi/data?' . http_build_query(['schedule_id' => $scheduleId, 'date' => $date, 'seats' => implode(',', $seats)]));
        }

        $seatCount = count($seats);
        $price = (int) $schedule['price'];
        $total = $price * $seatCount;

        try {
            $code = Database::transaction(function () use ($scheduleId, $date, $seats, $schedule, $price, $total, $seatCount, $result) {
                $fresh = $this->findSchedule($scheduleId);
                if (!$fresh) {
                    throw new \DomainException('Jadwal tidak lagi tersedia.');
                }
                foreach ($seats as $seat) {
                    if ((int) $seat < 1 || (int) $seat > (int) $fresh['capacity']) {
                        throw new \DomainException('Nomor kursi tidak valid.');
                    }
                }
                $placeholders = implode(',', array_fill(0, count($seats), '?'));
                $taken = Database::rows(
                    "SELECT bs.seat_number FROM booking_seats bs
                     JOIN bookings b ON b.id = bs.booking_id
                     WHERE bs.schedule_id = ? AND bs.travel_date = ? AND bs.seat_number IN ({$placeholders})
                       AND b.status NOT IN ('cancelled', 'expired')",
                    array_merge([$scheduleId, $date], $seats)
                );
                if ($taken) {
                    throw new \DomainException('Kursi ' . implode(', ', array_column($taken, 'seat_number')) . ' baru saja dipesan. Silakan pilih kursi lain.');
                }

                $phone = normalize_phone((string) $result['data']['passenger_phone']);
                $customer = Database::row('SELECT * FROM customers WHERE phone = ?', [$phone]);
                if ($customer) {
                    Database::update('customers', (int) $customer['id'], [
                        'name'    => $result['data']['passenger_name'],
                        'email'   => $result['data']['passenger_email'] ?: $customer['email'],
                        'address' => $result['data']['pickup_address'],
                    ]);
                    $customerId = (int) $customer['id'];
                } else {
                    $customerId = Database::insert('customers', [
                        'name'       => $result['data']['passenger_name'],
                        'phone'      => $phone,
                        'email'      => $result['data']['passenger_email'],
                        'address'    => $result['data']['pickup_address'],
                        'created_at' => now(),
                    ]);
                }

                $code = generate_code((string) setting('invoice_prefix', 'BP'), 'bookings', 'code');
                $bookingId = Database::insert('bookings', [
                    'code'            => $code,
                    'customer_id'     => $customerId,
                    'schedule_id'     => $scheduleId,
                    'travel_date'     => $date,
                    'passenger_name'  => $result['data']['passenger_name'],
                    'passenger_phone' => $phone,
                    'passenger_email' => $result['data']['passenger_email'],
                    'pickup_address'  => $result['data']['pickup_address'],
                    'dropoff_address' => $result['data']['dropoff_address'],
                    'seats_count'     => $seatCount,
                    'seat_numbers'    => implode(',', $seats),
                    'price_per_seat'  => $price,
                    'subtotal'        => $total,
                    'total'           => $total,
                    'status'          => 'pending',
                    'payment_status'  => 'unpaid',
                    'notes'           => $result['data']['notes'],
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]);

                foreach ($seats as $seat) {
                    Database::insert('booking_seats', [
                        'booking_id'  => $bookingId,
                        'schedule_id' => $scheduleId,
                        'travel_date' => $date,
                        'seat_number' => $seat,
                    ]);
                }
                return $code;
            });
        } catch (\DomainException $e) {
            flash_old($_POST);
            Flash::add('error', $e->getMessage());
            redirect('/reservasi/kursi?' . http_build_query(['schedule_id' => $scheduleId, 'date' => $date, 'passengers' => $seatCount]));
        } catch (\PDOException $e) {
            error_log('[BP99 booking] ' . $e->getMessage());
            Flash::add('error', 'Kursi yang Anda pilih baru saja dipesan. Silakan pilih kursi lain.');
            redirect('/reservasi/kursi?' . http_build_query(['schedule_id' => $scheduleId, 'date' => $date, 'passengers' => $seatCount]));
        }

        log_activity('booking_created', 'Reservasi baru ' . $code);
        redirect('/reservasi/sukses/' . urlencode($code));
    }

    public function success(string $code): void
    {
        $booking = $this->findBookingByCode($code);
        if (!$booking) {
            throw new HttpException(404, 'Reservasi tidak ditemukan.');
        }
        $waMessage = "Halo Bali Purnama 99, saya telah melakukan reservasi tiket.\n\n"
            . "Kode: {$booking['code']}\n"
            . "Nama: {$booking['passenger_name']}\n"
            . "Rute: {$booking['origin']} → {$booking['destination']}\n"
            . "Tanggal: " . tanggal($booking['travel_date'], true) . "\n"
            . "Jam: {$booking['departure_time']}\n"
            . "Kursi: {$booking['seat_numbers']}\n"
            . "Total: " . rupiah($booking['total']) . "\n\n"
            . 'Mohon konfirmasi reservasi saya. Terima kasih.';

        View::render('booking.success', [
            'title'           => 'Reservasi Berhasil — ' . setting('site_name'),
            'metaDescription' => 'Reservasi tiket Anda berhasil dibuat.',
            'activeNav'       => '/reservasi',
            'booking'         => $booking,
            'waMessage'       => $waMessage,
        ]);
    }

    public function track(): void
    {
        $code = trim((string) ($_GET['code'] ?? ''));
        $booking = null;
        $notFound = false;
        if ($code !== '') {
            $booking = $this->findBookingByCode($code);
            $notFound = $booking === null;
        }
        View::render('booking.track', [
            'title'           => 'Lacak Reservasi — ' . setting('site_name'),
            'metaDescription' => 'Lacak status reservasi tiket Bali Purnama 99 menggunakan kode reservasi.',
            'activeNav'       => '/lacak',
            'code'            => $code,
            'booking'         => $booking,
            'notFound'        => $notFound,
        ]);
    }

    private function findSchedule(int $id): ?array
    {
        return Database::row(
            "SELECT s.id, s.route_id, s.class_id, s.fleet_id, s.departure_time, s.arrival_time,
                    r.origin, r.destination, r.duration_minutes, r.distance_km,
                    c.name AS class_name, c.slug AS class_slug, c.layout, c.image AS class_image,
                    c.facilities, c.description AS class_description,
                    f.name AS fleet_name, f.plate_number, f.capacity, f.status AS fleet_status,
                    COALESCE(s.price_override, (SELECT t.price FROM tariffs t WHERE t.route_id = s.route_id AND t.class_id = s.class_id LIMIT 1), 0) AS price
             FROM schedules s
             JOIN routes r ON r.id = s.route_id
             JOIN classes c ON c.id = s.class_id
             JOIN fleets f ON f.id = s.fleet_id
             WHERE s.id = ? AND s.is_active = 1 AND r.is_active = 1 AND c.is_active = 1 AND f.status = 'active'",
            [$id]
        );
    }

    private function findBookingByCode(string $code): ?array
    {
        return Database::row(
            'SELECT b.*, s.departure_time, s.arrival_time, r.origin, r.destination, r.duration_minutes,
                    c.name AS class_name, f.name AS fleet_name, f.plate_number,
                    p.id AS payment_id, p.status AS payment_verify_status, p.proof_file, p.created_at AS payment_created_at
             FROM bookings b
             JOIN schedules s ON s.id = b.schedule_id
             JOIN routes r ON r.id = s.route_id
             JOIN classes c ON c.id = s.class_id
             JOIN fleets f ON f.id = s.fleet_id
             LEFT JOIN payments p ON p.reference_type = \'booking\' AND p.reference_id = b.id
             WHERE b.code = ?
             ORDER BY p.id DESC LIMIT 1',
            [$code]
        );
    }

    private function isValidTravelDate(string $date): bool
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return false;
        }
        $dt = \DateTime::createFromFormat('Y-m-d', $date);
        return $dt !== false && $dt->format('Y-m-d') === $date && $date >= date('Y-m-d');
    }

    /** @return array<int,string> */
    private function parseSeats(string $seats): array
    {
        $parts = array_filter(array_map('trim', explode(',', $seats)), fn ($v) => $v !== '');
        $clean = [];
        foreach ($parts as $part) {
            if (!ctype_digit($part)) {
                continue;
            }
            $clean[] = (string) (int) $part;
        }
        $clean = array_values(array_unique($clean));
        sort($clean, SORT_NUMERIC);
        return $clean;
    }
}
