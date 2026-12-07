# Bali Purnama 99

Website resmi **Bali Purnama 99 / Bali Purnama Express** — travel antar provinsi dan pengiriman paket. Aplikasi ini mencakup situs publik, reservasi tiket, pengiriman paket, pelacakan resi, konfirmasi pembayaran, integrasi WhatsApp, dan dashboard admin lengkap.

Dibangun dengan **PHP 8.2+ murni (tanpa framework, tanpa Composer, tanpa build step)**, SQLite sebagai database default, dan siap dipindahkan ke MySQL.

---

## Fitur

### Publik
- Beranda premium dengan hero, rute unggulan, kelas armada, testimoni, dan FAQ.
- Halaman rute, tarif tiket & paket, tentang, galeri, artikel/blog, kontak, dan syarat & ketentuan.
- **Reservasi tiket**: cari jadwal, pilih kursi visual, isi data penumpang, kode reservasi unik, dan halaman sukses.
- **Kirim paket**: pilih rute, hitung biaya otomatis berdasarkan berat dan layanan, resi unik.
- **Lacak reservasi** dan **lacak resi paket** secara online.
- **Konfirmasi pembayaran** dengan unggah bukti transfer (gambar/PDF).
- Tombol WhatsApp di seluruh halaman dengan pesan yang sudah terisi otomatis.
- Sitemap XML, robots.txt, meta SEO, dan favicon.

### Admin (`/admin`)
- Dashboard statistik: reservasi hari ini, pembayaran menunggu, pengiriman aktif, pendapatan bulan ini, grafik 6 bulan.
- Reservasi: filter status/pembayaran/tanggal, detail, konfirmasi, tandai lunas, selesai, batal, kedaluwarsa, refund.
- Pembayaran: tinjau bukti, verifikasi, atau tolak dengan catatan.
- Pengiriman: detail paket, tambah riwayat perjalanan, ubah status, edit data penerima dan biaya.
- Pelanggan dan pesan masuk dari formulir kontak.
- CRUD: rute, kelas armada, armada, jadwal, tarif tiket, tarif paket, artikel, galeri, FAQ, testimoni, akun admin.
- Pengaturan situs: identitas, kontak, alamat, media sosial, konten hero/tentang, rekening bank, prefix kode, dan mode perawatan.
- Profil admin dan ganti kata sandi.
- Seluruh form memakai CSRF token; login dibatasi percobaan (rate limit); upload divalidasi tipe dan ukuran.

---

## Kebutuhan Server

- PHP **8.2 atau lebih baru** (diuji pada PHP 8.3).
- Ekstensi: `pdo`, `pdo_sqlite` (default) atau `pdo_mysql`, `sqlite3`, `fileinfo`, `mbstring`, `curl` (untuk tes).
- Web server: Apache, Nginx, atau PHP built-in server untuk pengembangan.
- Tidak perlu Composer, Node.js, atau proses build.

---

## Instalasi Cepat (SQLite)

1. Salin konfigurasi:
   ```bash
   cp .env.example .env
   ```
   Di Windows:
   ```powershell
   Copy-Item .env.example .env
   ```

2. Sesuaikan `.env`:
   ```env
   APP_ENV=local
   APP_DEBUG=true
   APP_URL=http://localhost:8000
   DB_DRIVER=sqlite
   DB_SQLITE_PATH=storage/database.sqlite
   ```

3. Jalankan installer (membuat skema, pengaturan awal, akun admin, dan data contoh):
   ```bash
   php database/install.php
   ```
   Untuk mengatur ulang seluruh data:
   ```bash
   php database/install.php --force
   ```

4. Jalankan server pengembangan:
   ```bash
   php -S localhost:8000 -t public public/router.php
   ```

5. Buka:
   - Website: <http://localhost:8000>
   - Admin: <http://localhost:8000/admin/login>

### Akun admin awal

| Email | Kata sandi |
|---|---|
| `admin@balipurnama99.com` | `Admin#Bali99` |

> **Segera ganti kata sandi** melalui menu **Profil Saya** setelah login pertama. Anda juga dapat mengatur `ADMIN_EMAIL` dan `ADMIN_PASSWORD` di `.env` sebelum menjalankan installer.

---

## Menggunakan MySQL

1. Buat database (contoh `balipurnama99`) dengan charset `utf8mb4`.
2. Ubah `.env`:
   ```env
   DB_DRIVER=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=balipurnama99
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Jalankan:
   ```bash
   php database/install.php
   ```

Skema MySQL tersedia di `database/schema.mysql.sql`; skema SQLite di `database/schema.sqlite.sql`.

---

## Struktur Proyek

```
app/
  Controllers/          Controller publik dan admin
  Core/                 Router, Database, Auth, CSRF, Validator, Upload, Settings, dll.
  Support/              Helper, ikon, konfigurasi resource CRUD
  bootstrap.php         Bootstrap aplikasi
  config.php            Konfigurasi dari .env
  routes.php            Semua definisi rute
database/
  install.php           Installer CLI
  schema.sqlite.sql     Skema SQLite
  schema.mysql.sql      Skema MySQL
public/
  index.php             Front controller
  router.php            Router untuk PHP built-in server
  assets/               CSS, JS, gambar brand
  uploads/              Bukti pembayaran dan gambar konten
resources/views/        Layout, partial, halaman publik dan admin
storage/                Database SQLite dan log
tests/smoke.php         Tes end-to-end
```

---

## Pengujian

Dengan server berjalan di `http://localhost:8000`:

```bash
php tests/smoke.php
```

Tes membuat data nyata (reservasi, pembayaran, pengiriman, pesan kontak, dan FAQ), lalu memverifikasi alur publik, login admin, verifikasi pembayaran, update status pengiriman, CRUD, dan logout. Jalankan pada database staging, bukan produksi.

Untuk mengganti URL:

```bash
php tests/smoke.php http://localhost:8080
```

---

## Deployment Produksi

### Apache

Arahkan **DocumentRoot** ke folder `public/`, bukan ke root proyek. Contoh virtual host:

```apache
<VirtualHost *:80>
    ServerName balipurnama99.com
    DocumentRoot /var/www/balipurnama99/public

    <Directory /var/www/balipurnama99/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/balipurnama99-error.log
    CustomLog ${APACHE_LOG_DIR}/balipurnama99-access.log combined
</VirtualHost>
```

Pastikan `mod_rewrite` aktif dan file `.htaccess` di `public/` tersedia. Jika hosting tidak mengizinkan DocumentRoot kustom, gunakan aturan rewrite ke `public/index.php` dan blokir akses langsung ke `app/`, `resources/`, `storage/`, `database/`, dan file `.env`.

### Nginx

```nginx
server {
    listen 80;
    server_name balipurnama99.com;
    root /var/www/balipurnama99/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }

    location ~ /\.(?!well-known) {
        deny all;
    }
}
```

### Checklist produksi

- Set `APP_ENV=production` dan `APP_DEBUG=false`.
- Set `APP_URL=https://balipurnama99.com` (HTTPS).
- Ganti kata sandi admin awal dan hapus akun yang tidak diperlukan.
- Pastikan `storage/` dan `public/uploads/` dapat ditulis oleh user web server.
- Backup rutin `storage/database.sqlite` (atau database MySQL) dan folder `public/uploads/`.
- Jangan menaruh `.env` di dalam DocumentRoot.
- Aktifkan HTTPS dan pertimbangkan HSTS (sudah otomatis dikirim saat HTTPS aktif).
- Batasi akses langsung ke folder `storage/` dan `database/`.

---

## Keamanan

- Password disimpan dengan `password_hash()` (bcrypt).
- Semua request POST divalidasi dengan CSRF token.
- Login admin dibatasi percobaan untuk mencegah brute force.
- Query database menggunakan prepared statement.
- Output di-escape dengan `e()`; konten artikel admin dibatasi sebagai HTML tepercaya.
- Upload divalidasi ekstensi, MIME, dan ukuran; file PHP di folder uploads diblokir melalui `.htaccess`.
- Session memakai cookie `HttpOnly`, `SameSite=Lax`, dan `Secure` saat HTTPS.
- Header keamanan: CSP, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`.

> Catatan: `.htaccess` pada folder uploads hanya berlaku di Apache. Pada Nginx, tambahkan aturan untuk menolak eksekusi PHP di `/uploads/`.

---

## Lisensi & Kepemilikan

Seluruh konten, merek, tarif, dan data operasional adalah milik **PT. Bali Purnama Sembilan Sembilan**. Kode aplikasi dibuat khusus untuk Bali Purnama 99.
