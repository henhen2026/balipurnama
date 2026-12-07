<?php
declare(strict_types=1);

namespace App\Core;

final class Settings
{
    private static ?array $cache = null;

    public static function defaults(): array
    {
        return [
            'site_name'          => 'Bali Purnama 99',
            'site_tagline'       => 'Travel & Express Antar Provinsi',
            'site_description'   => 'Layanan travel premium Surabaya–Denpasar, Denpasar–Surabaya, Denpasar–Malang, dan Denpasar–Singaraja dengan antar jemput ke alamat Anda.',
            'email'              => 'bali.purnama99@gmail.com',
            'phone_primary'      => '081236733290',
            'phone_secondary'    => '081335010436',
            'phone_office'       => '(0361) 433723',
            'whatsapp'           => '6281236733290',
            'address_denpasar'   => 'Jln. HOS Cokroaminoto No.294, Ubung – Denpasar',
            'address_surabaya'   => 'Jln. Letjen Sutoyo No.80 (Dekat Pintu Masuk Terminal Bungurasih), Surabaya',
            'maps_denpasar'      => '',
            'maps_surabaya'      => '',
            'facebook'           => 'https://m.facebook.com/balipurnama99/',
            'instagram'          => 'https://instagram.com/balipurnama99',
            'tiktok'             => '',
            'youtube'            => '',
            'bank_name'          => 'BCA',
            'bank_number'        => '4350254060',
            'bank_holder'        => 'ISJANI',
            'bank2_name'         => '',
            'bank2_number'       => '',
            'bank2_holder'       => '',
            'hero_eyebrow'       => 'Sejak 2009 · Izin Trayek AJAP Resmi',
            'hero_title'         => 'Perjalanan lintas pulau,<br>senyaman di rumah.',
            'hero_subtitle'      => 'Antar jemput langsung dari alamat Anda. Armada premium, kru berpengalaman, dan jadwal yang bisa diandalkan.',
            'hero_image'         => 'assets/images/sliders/hero-comfort.jpg',
            'about_title'        => 'Lebih dari sekadar transportasi.',
            'about_text'         => 'PT. Bali Purnama Sembilan Sembilan adalah penyedia layanan transportasi antar provinsi yang berdiri sejak 2009. Kami melayani rute Bali–Surabaya, Surabaya–Bali, Denpasar–Malang, dan Denpasar–Singaraja dengan standar pelayanan yang konsisten.',
            'about_text_2'       => 'Berdasarkan Surat Keputusan Direktur Jenderal Perhubungan Darat nomor SK.516/AJ.204/DJPD/51010, kami dilengkapi Izin Trayek AJAP (Antar Jemput Antar Provinsi). Setiap unit kendaraan dilengkapi Kartu Pengawasan (KPS) dari Dirjen Perhubungan Darat serta asuransi penumpang.',
            'operating_hours'    => 'Layanan pemesanan 24 jam setiap hari',
            'invoice_prefix'     => 'BP',
            'tracking_prefix'    => 'BPE',
            'payment_note'       => 'Pembayaran dapat dilakukan melalui transfer bank. Setelah transfer, unggah bukti pembayaran melalui halaman Konfirmasi Pembayaran agar reservasi Anda segera diverifikasi.',
            'booking_terms'      => 'Penumpang harap siap dijemput 1 jam sebelum keberangkatan. Bagasi bebas bea 5 kg, selebihnya dikenakan biaya. Pembatalan H-3 mendapat pengembalian dana 100%, pembatalan pada hari H tidak mendapat pengembalian.',
            'meta_keywords'      => 'travel surabaya denpasar, travel bali surabaya, travel murah bali, kirim paket bali surabaya, bali purnama 99',
            'footer_note'        => 'PT. Bali Purnama Sembilan Sembilan — Izin Trayek AJAP Resmi.',
            'maintenance'        => '0',
        ];
    }

    public static function all(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }
        $defaults = self::defaults();
        if (!Database::tableExists('settings')) {
            return self::$cache = $defaults;
        }
        $rows = Database::rows('SELECT "key", "value" FROM settings');
        $stored = [];
        foreach ($rows as $row) {
            $stored[$row['key']] = $row['value'];
        }
        return self::$cache = array_merge($defaults, $stored);
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $all = self::all();
        return $all[$key] ?? $default;
    }

    public static function set(string $key, string $value): void
    {
        $exists = Database::scalar('SELECT COUNT(*) FROM settings WHERE "key" = ?', [$key]);
        if ($exists) {
            $stmt = Database::pdo()->prepare('UPDATE settings SET "value" = ? WHERE "key" = ?');
            $stmt->execute([$value, $key]);
        } else {
            $stmt = Database::pdo()->prepare('INSERT INTO settings ("key", "value") VALUES (?, ?)');
            $stmt->execute([$key, $value]);
        }
        self::$cache = null;
    }

    public static function setMany(array $values): void
    {
        Database::transaction(function () use ($values) {
            foreach ($values as $key => $value) {
                self::set((string) $key, (string) $value);
            }
        });
    }

    public static function flush(): void
    {
        self::$cache = null;
    }
}
