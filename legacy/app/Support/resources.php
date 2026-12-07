<?php
declare(strict_types=1);

/**
 * Declarative admin resources handled by Admin\CrudController.
 * Each resource maps a URL slug to its table, list columns and form fields.
 */
return [
    'rute' => [
        'table' => 'routes',
        'title' => 'Rute',
        'singular' => 'Rute',
        'description' => 'Kelola rute asal–tujuan, jarak, dan estimasi durasi perjalanan.',
        'order' => 'sort_order ASC, id ASC',
        'search' => ['origin', 'destination'],
        'created_at' => false,
        'updated_at' => false,
        'list' => [
            ['key' => 'origin', 'label' => 'Asal'],
            ['key' => 'destination', 'label' => 'Tujuan'],
            ['key' => 'distance_km', 'label' => 'Jarak', 'format' => 'km'],
            ['key' => 'duration_minutes', 'label' => 'Durasi', 'format' => 'minutes'],
            ['key' => 'is_active', 'label' => 'Status', 'format' => 'bool'],
        ],
        'fields' => [
            'origin' => ['label' => 'Kota asal', 'type' => 'text', 'rules' => 'required|max:120'],
            'destination' => ['label' => 'Kota tujuan', 'type' => 'text', 'rules' => 'required|max:120'],
            'distance_km' => ['label' => 'Jarak (km)', 'type' => 'number', 'rules' => 'integer|min:0|max:5000'],
            'duration_minutes' => ['label' => 'Durasi (menit)', 'type' => 'number', 'rules' => 'integer|min:0|max:10000'],
            'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'max:500', 'rows' => 3],
            'is_active' => ['label' => 'Aktif', 'type' => 'checkbox', 'default' => 1],
            'sort_order' => ['label' => 'Urutan', 'type' => 'number', 'rules' => 'integer|min:0', 'default' => 0],
        ],
        'before_save' => function (array $data): array {
            $data['origin_slug'] = slugify((string) $data['origin']);
            $data['destination_slug'] = slugify((string) $data['destination']);
            return $data;
        },
    ],

    'kelas' => [
        'table' => 'classes',
        'title' => 'Kelas Armada',
        'singular' => 'Kelas',
        'description' => 'Atur kelas layanan, kapasitas kursi, dan fasilitas.',
        'order' => 'sort_order ASC, id ASC',
        'search' => ['name'],
        'created_at' => false,
        'updated_at' => false,
        'list' => [
            ['key' => 'image', 'label' => 'Foto', 'format' => 'image'],
            ['key' => 'name', 'label' => 'Nama kelas'],
            ['key' => 'seat_capacity', 'label' => 'Kapasitas'],
            ['key' => 'layout', 'label' => 'Layout'],
            ['key' => 'is_active', 'label' => 'Status', 'format' => 'bool'],
        ],
        'fields' => [
            'name' => ['label' => 'Nama kelas', 'type' => 'text', 'rules' => 'required|max:100'],
            'slug' => ['label' => 'Slug', 'type' => 'text', 'auto_from' => 'name', 'unique' => true, 'hint' => 'Kosongkan untuk dibuat otomatis.'],
            'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'max:1000', 'rows' => 3],
            'seat_capacity' => ['label' => 'Kapasitas kursi', 'type' => 'number', 'rules' => 'required|integer|min:1|max:60', 'default' => 9],
            'layout' => ['label' => 'Layout kursi', 'type' => 'select', 'options' => ['2-1' => '2 + 1', '2-2' => '2 + 2', '1-2' => '1 + 2', '1-1' => '1 + 1'], 'rules' => 'required|in:2-1,2-2,1-2,1-1', 'default' => '2-1'],
            'facilities' => ['label' => 'Fasilitas', 'type' => 'textarea', 'rules' => 'max:1000', 'rows' => 3, 'hint' => 'Pisahkan dengan koma.'],
            'image' => ['label' => 'Foto kelas', 'type' => 'image'],
            'is_active' => ['label' => 'Aktif', 'type' => 'checkbox', 'default' => 1],
            'sort_order' => ['label' => 'Urutan', 'type' => 'number', 'rules' => 'integer|min:0', 'default' => 0],
        ],
    ],

    'armada' => [
        'table' => 'fleets',
        'title' => 'Armada',
        'singular' => 'Armada',
        'description' => 'Kelola unit kendaraan, plat nomor, kapasitas, dan status operasional.',
        'order' => 'id DESC',
        'search' => ['name', 'plate_number'],
        'created_at' => true,
        'updated_at' => false,
        'list' => [
            ['key' => 'image', 'label' => 'Foto', 'format' => 'image'],
            ['key' => 'name', 'label' => 'Nama unit'],
            ['key' => 'plate_number', 'label' => 'Plat nomor'],
            ['key' => 'class_name', 'label' => 'Kelas'],
            ['key' => 'capacity', 'label' => 'Kapasitas'],
            ['key' => 'status', 'label' => 'Status', 'format' => 'badge'],
        ],
        'decorate' => function (array $row): array {
            static $classes = null;
            if ($classes === null) {
                $classes = db_classes_options();
            }
            $row['class_name'] = $classes[(int) $row['class_id']] ?? '-';
            return $row;
        },
        'fields' => [
            'name' => ['label' => 'Nama unit', 'type' => 'text', 'rules' => 'required|max:120'],
            'plate_number' => ['label' => 'Plat nomor', 'type' => 'text', 'rules' => 'required|max:20'],
            'class_id' => ['label' => 'Kelas', 'type' => 'select', 'options' => 'db_classes_options', 'rules' => 'required|integer'],
            'capacity' => ['label' => 'Kapasitas kursi', 'type' => 'number', 'rules' => 'required|integer|min:1|max:60', 'default' => 9],
            'layout' => ['label' => 'Layout kursi', 'type' => 'select', 'options' => ['2-1' => '2 + 1', '2-2' => '2 + 2', '1-2' => '1 + 2', '1-1' => '1 + 1'], 'rules' => 'required|in:2-1,2-2,1-2,1-1', 'default' => '2-1'],
            'image' => ['label' => 'Foto unit', 'type' => 'image'],
            'status' => ['label' => 'Status operasional', 'type' => 'select', 'options' => ['active' => 'Aktif', 'maintenance' => 'Perawatan', 'inactive' => 'Nonaktif'], 'rules' => 'required|in:active,maintenance,inactive', 'default' => 'active'],
            'notes' => ['label' => 'Catatan', 'type' => 'textarea', 'rules' => 'max:500', 'rows' => 2],
        ],
    ],

    'jadwal' => [
        'table' => 'schedules',
        'title' => 'Jadwal Keberangkatan',
        'singular' => 'Jadwal',
        'description' => 'Atur jadwal keberangkatan per rute, kelas, dan armada.',
        'order' => 'route_id ASC, departure_time ASC, id ASC',
        'search' => ['departure_time'],
        'created_at' => false,
        'updated_at' => false,
        'list' => [
            ['key' => 'route_label', 'label' => 'Rute'],
            ['key' => 'class_label', 'label' => 'Kelas'],
            ['key' => 'fleet_label', 'label' => 'Armada'],
            ['key' => 'departure_time', 'label' => 'Berangkat'],
            ['key' => 'arrival_time', 'label' => 'Tiba'],
            ['key' => 'price_override', 'label' => 'Harga khusus', 'format' => 'money'],
            ['key' => 'is_active', 'label' => 'Status', 'format' => 'bool'],
        ],
        'decorate' => function (array $row): array {
            static $routes = null;
            static $classes = null;
            static $fleets = null;
            if ($routes === null) {
                $routes = db_routes_options();
                $classes = db_classes_options();
                $fleets = db_fleets_options();
            }
            $row['route_label'] = $routes[(int) $row['route_id']] ?? '-';
            $row['class_label'] = $classes[(int) $row['class_id']] ?? '-';
            $row['fleet_label'] = $fleets[(int) $row['fleet_id']] ?? '-';
            return $row;
        },
        'fields' => [
            'route_id' => ['label' => 'Rute', 'type' => 'select', 'options' => 'db_routes_options', 'rules' => 'required|integer'],
            'class_id' => ['label' => 'Kelas', 'type' => 'select', 'options' => 'db_classes_options', 'rules' => 'required|integer'],
            'fleet_id' => ['label' => 'Armada', 'type' => 'select', 'options' => 'db_fleets_options', 'rules' => 'required|integer'],
            'departure_time' => ['label' => 'Jam berangkat', 'type' => 'time', 'rules' => 'required|time'],
            'arrival_time' => ['label' => 'Jam tiba (estimasi)', 'type' => 'time', 'rules' => 'time'],
            'price_override' => ['label' => 'Harga khusus (opsional)', 'type' => 'number', 'rules' => 'integer|min:0', 'hint' => 'Kosongkan untuk memakai tarif rute.'],
            'is_active' => ['label' => 'Aktif', 'type' => 'checkbox', 'default' => 1],
            'sort_order' => ['label' => 'Urutan', 'type' => 'number', 'rules' => 'integer|min:0', 'default' => 0],
            'notes' => ['label' => 'Catatan', 'type' => 'textarea', 'rules' => 'max:300', 'rows' => 2],
        ],
    ],

    'tarif' => [
        'table' => 'tariffs',
        'title' => 'Tarif Tiket',
        'singular' => 'Tarif',
        'description' => 'Atur harga tiket per kombinasi rute dan kelas.',
        'order' => 'route_id ASC, class_id ASC',
        'search' => [],
        'created_at' => false,
        'updated_at' => false,
        'list' => [
            ['key' => 'route_label', 'label' => 'Rute'],
            ['key' => 'class_label', 'label' => 'Kelas'],
            ['key' => 'price', 'label' => 'Tarif', 'format' => 'money'],
            ['key' => 'notes', 'label' => 'Catatan'],
        ],
        'decorate' => function (array $row): array {
            $routes = db_routes_options();
            $classes = db_classes_options();
            $row['route_label'] = $routes[(int) $row['route_id']] ?? '-';
            $row['class_label'] = $classes[(int) $row['class_id']] ?? '-';
            return $row;
        },
        'fields' => [
            'route_id' => ['label' => 'Rute', 'type' => 'select', 'options' => 'db_routes_options', 'rules' => 'required|integer'],
            'class_id' => ['label' => 'Kelas', 'type' => 'select', 'options' => 'db_classes_options', 'rules' => 'required|integer'],
            'price' => ['label' => 'Tarif (Rp)', 'type' => 'number', 'rules' => 'required|integer|min:0'],
            'notes' => ['label' => 'Catatan', 'type' => 'textarea', 'rules' => 'max:500', 'rows' => 2],
        ],
    ],

    'tarif-paket' => [
        'table' => 'package_rates',
        'title' => 'Tarif Paket',
        'singular' => 'Tarif Paket',
        'description' => 'Atur tarif dasar dan harga per kilogram pengiriman paket.',
        'order' => 'route_id ASC, id ASC',
        'search' => [],
        'created_at' => false,
        'updated_at' => false,
        'list' => [
            ['key' => 'route_label', 'label' => 'Rute'],
            ['key' => 'base_price', 'label' => 'Tarif dasar', 'format' => 'money'],
            ['key' => 'price_per_kg', 'label' => 'Per kg', 'format' => 'money'],
            ['key' => 'min_weight', 'label' => 'Min. berat', 'format' => 'kg'],
            ['key' => 'estimated_days', 'label' => 'Estimasi'],
            ['key' => 'is_active', 'label' => 'Status', 'format' => 'bool'],
        ],
        'decorate' => function (array $row): array {
            $routes = db_routes_options();
            $row['route_label'] = $routes[(int) $row['route_id']] ?? '-';
            return $row;
        },
        'fields' => [
            'route_id' => ['label' => 'Rute', 'type' => 'select', 'options' => 'db_routes_options', 'rules' => 'required|integer'],
            'base_price' => ['label' => 'Tarif dasar (Rp)', 'type' => 'number', 'rules' => 'required|integer|min:0'],
            'price_per_kg' => ['label' => 'Harga per kg (Rp)', 'type' => 'number', 'rules' => 'required|integer|min:0'],
            'min_weight' => ['label' => 'Berat minimum (kg)', 'type' => 'number', 'rules' => 'numeric|min:0', 'default' => 1],
            'estimated_days' => ['label' => 'Estimasi pengiriman', 'type' => 'text', 'rules' => 'required|max:50', 'default' => '1 hari'],
            'is_active' => ['label' => 'Aktif', 'type' => 'checkbox', 'default' => 1],
        ],
    ],

    'blog' => [
        'table' => 'posts',
        'title' => 'Artikel & Berita',
        'singular' => 'Artikel',
        'description' => 'Kelola berita, artikel, dan informasi layanan.',
        'order' => 'published_at DESC, id DESC',
        'search' => ['title', 'category'],
        'created_at' => true,
        'updated_at' => true,
        'list' => [
            ['key' => 'image', 'label' => 'Gambar', 'format' => 'image'],
            ['key' => 'title', 'label' => 'Judul'],
            ['key' => 'category', 'label' => 'Kategori'],
            ['key' => 'status', 'label' => 'Status', 'format' => 'badge'],
            ['key' => 'published_at', 'label' => 'Terbit', 'format' => 'datetime'],
        ],
        'fields' => [
            'title' => ['label' => 'Judul', 'type' => 'text', 'rules' => 'required|max:200'],
            'slug' => ['label' => 'Slug URL', 'type' => 'text', 'auto_from' => 'title', 'unique' => true, 'hint' => 'Kosongkan untuk dibuat otomatis.'],
            'category' => ['label' => 'Kategori', 'type' => 'text', 'rules' => 'max:80'],
            'author' => ['label' => 'Penulis', 'type' => 'text', 'rules' => 'max:80', 'default' => 'Admin'],
            'excerpt' => ['label' => 'Ringkasan', 'type' => 'textarea', 'rules' => 'max:600', 'rows' => 3],
            'content' => ['label' => 'Isi artikel', 'type' => 'textarea', 'rules' => 'required', 'rows' => 16, 'hint' => 'Mendukung HTML dasar seperti <p>, <strong>, <ul>, dan <a>.'],
            'image' => ['label' => 'Gambar utama', 'type' => 'image'],
            'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['draft' => 'Draft', 'published' => 'Terbit'], 'rules' => 'required|in:draft,published', 'default' => 'draft'],
            'published_at' => ['label' => 'Tanggal terbit', 'type' => 'datetime'],
        ],
        'before_save' => function (array $data): array {
            if (($data['status'] ?? '') === 'published' && empty($data['published_at'])) {
                $data['published_at'] = now();
            }
            return $data;
        },
    ],

    'galeri' => [
        'table' => 'gallery',
        'title' => 'Galeri',
        'singular' => 'Foto',
        'description' => 'Kelola foto armada, layanan, dan perjalanan.',
        'order' => 'sort_order ASC, id DESC',
        'search' => ['title', 'category'],
        'created_at' => true,
        'updated_at' => false,
        'list' => [
            ['key' => 'image', 'label' => 'Foto', 'format' => 'image'],
            ['key' => 'title', 'label' => 'Judul'],
            ['key' => 'category', 'label' => 'Kategori'],
            ['key' => 'sort_order', 'label' => 'Urutan'],
            ['key' => 'is_active', 'label' => 'Status', 'format' => 'bool'],
        ],
        'fields' => [
            'title' => ['label' => 'Judul foto', 'type' => 'text', 'rules' => 'required|max:160'],
            'image' => ['label' => 'Foto', 'type' => 'image', 'required_on_create' => true],
            'category' => ['label' => 'Kategori', 'type' => 'text', 'rules' => 'max:80'],
            'sort_order' => ['label' => 'Urutan', 'type' => 'number', 'rules' => 'integer|min:0', 'default' => 0],
            'is_active' => ['label' => 'Tampilkan', 'type' => 'checkbox', 'default' => 1],
        ],
    ],

    'faq' => [
        'table' => 'faqs',
        'title' => 'FAQ',
        'singular' => 'FAQ',
        'description' => 'Kelola pertanyaan yang sering diajukan.',
        'order' => 'sort_order ASC, id ASC',
        'search' => ['question', 'category'],
        'created_at' => false,
        'updated_at' => false,
        'list' => [
            ['key' => 'question', 'label' => 'Pertanyaan'],
            ['key' => 'category', 'label' => 'Kategori'],
            ['key' => 'sort_order', 'label' => 'Urutan'],
            ['key' => 'is_active', 'label' => 'Status', 'format' => 'bool'],
        ],
        'fields' => [
            'question' => ['label' => 'Pertanyaan', 'type' => 'text', 'rules' => 'required|max:250'],
            'answer' => ['label' => 'Jawaban', 'type' => 'textarea', 'rules' => 'required|max:3000', 'rows' => 4],
            'category' => ['label' => 'Kategori', 'type' => 'text', 'rules' => 'max:80'],
            'sort_order' => ['label' => 'Urutan', 'type' => 'number', 'rules' => 'integer|min:0', 'default' => 0],
            'is_active' => ['label' => 'Tampilkan', 'type' => 'checkbox', 'default' => 1],
        ],
    ],

    'testimoni' => [
        'table' => 'testimonials',
        'title' => 'Testimoni',
        'singular' => 'Testimoni',
        'description' => 'Kelola ulasan dan testimoni pelanggan.',
        'order' => 'sort_order ASC, id ASC',
        'search' => ['name'],
        'created_at' => false,
        'updated_at' => false,
        'list' => [
            ['key' => 'name', 'label' => 'Nama'],
            ['key' => 'role', 'label' => 'Keterangan'],
            ['key' => 'rating', 'label' => 'Rating', 'format' => 'rating'],
            ['key' => 'is_active', 'label' => 'Status', 'format' => 'bool'],
        ],
        'fields' => [
            'name' => ['label' => 'Nama pelanggan', 'type' => 'text', 'rules' => 'required|max:120'],
            'role' => ['label' => 'Keterangan', 'type' => 'text', 'rules' => 'max:120', 'hint' => 'Contoh: Penumpang Surabaya–Denpasar'],
            'content' => ['label' => 'Isi testimoni', 'type' => 'textarea', 'rules' => 'required|max:1000', 'rows' => 4],
            'rating' => ['label' => 'Rating (1–5)', 'type' => 'number', 'rules' => 'required|integer|min:1|max:5', 'default' => 5],
            'sort_order' => ['label' => 'Urutan', 'type' => 'number', 'rules' => 'integer|min:0', 'default' => 0],
            'is_active' => ['label' => 'Tampilkan', 'type' => 'checkbox', 'default' => 1],
        ],
    ],

    'akun' => [
        'table' => 'admins',
        'title' => 'Akun Admin',
        'singular' => 'Akun',
        'description' => 'Kelola akun yang dapat mengakses dashboard.',
        'order' => 'id ASC',
        'search' => ['name', 'email'],
        'created_at' => true,
        'updated_at' => false,
        'superadmin_only' => true,
        'list' => [
            ['key' => 'name', 'label' => 'Nama'],
            ['key' => 'email', 'label' => 'Email'],
            ['key' => 'role', 'label' => 'Peran'],
            ['key' => 'is_active', 'label' => 'Status', 'format' => 'bool'],
            ['key' => 'last_login_at', 'label' => 'Login terakhir', 'format' => 'datetime'],
        ],
        'fields' => [
            'name' => ['label' => 'Nama lengkap', 'type' => 'text', 'rules' => 'required|max:120'],
            'email' => ['label' => 'Email', 'type' => 'text', 'rules' => 'required|email|max:160', 'unique' => true, 'unique_suffix' => false],
            'password' => ['label' => 'Kata sandi', 'type' => 'password', 'required_on_create' => true, 'hint' => 'Minimal 8 karakter. Kosongkan saat edit jika tidak diubah.'],
            'role' => ['label' => 'Peran', 'type' => 'select', 'options' => ['admin' => 'Admin', 'superadmin' => 'Superadmin'], 'rules' => 'required|in:admin,superadmin', 'default' => 'admin'],
            'is_active' => ['label' => 'Aktif', 'type' => 'checkbox', 'default' => 1],
        ],
    ],
];
