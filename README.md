# Bali Purnama 99 — Travel & Express

Website resmi Bali Purnama 99: pemesanan tiket travel antar provinsi, pengiriman paket
(Bali Purnama Express), pelacakan resi, konfirmasi pembayaran, blog, dan dashboard admin.

Dibangun ulang dari aplikasi PHP lama menjadi **Next.js 16 (App Router) + TypeScript** dengan
**Neon Postgres**, siap dideploy ke **Vercel**.

## Fitur

- Beranda premium dengan hero, rute, armada, testimoni, dan FAQ.
- Rute & tarif per kelas (Royal, Comfort, Signature).
- Reservasi 4 langkah: cari jadwal → pilih kursi → data penumpang → selesai.
- Peta kursi interaktif dengan validasi ketersediaan real-time.
- Pengiriman paket dengan kalkulator tarif dan pembuatan resi.
- Lacak reservasi (`/lacak`) dan lacak paket (`/tracking`).
- Konfirmasi pembayaran dengan unggah bukti transfer.
- Blog, galeri, tentang, kontak, dan syarat & ketentuan.
- Dashboard admin: reservasi, verifikasi pembayaran, pengiriman + riwayat status,
  pelanggan, pesan masuk, CRUD rute/kelas/armada/jadwal/tarif/paket/artikel/galeri/FAQ/
  testimoni/akun admin, pengaturan situs, dan profil.
- Mode perawatan (admin tetap bisa masuk).
- Login admin memakai cookie JWT (HttpOnly) dan password bcrypt.

## Teknologi

- Next.js 16 + React 19 + TypeScript
- Neon Postgres (`@neondatabase/serverless`)
- `jose` (JWT), `bcryptjs`
- Vercel Blob untuk bukti pembayaran bila `BLOB_READ_WRITE_TOKEN` tersedia; jika tidak,
  file disimpan sebagai data URL di database agar tetap berjalan tanpa storage tambahan.

## Menjalankan secara lokal

```bash
npm install
cp .env.example .env.local   # isi DATABASE_URL dan AUTH_SECRET
npm run db:seed              # membuat skema + data awal
npm run dev
```

Buka `http://localhost:3000`.

### Environment

| Variabel | Wajib | Keterangan |
| --- | --- | --- |
| `DATABASE_URL` | ya | Connection string Neon/Postgres (pooled), dipakai aplikasi saat runtime. |
| `DATABASE_URL_UNPOOLED` | tidak | Koneksi langsung untuk migrasi/DDL; dipakai `npm run db:seed` bila tersedia. |
| `AUTH_SECRET` | ya | String acak panjang untuk menandatangani sesi admin. |
| `BLOB_READ_WRITE_TOKEN` | tidak | Aktifkan upload ke Vercel Blob. |
| `ADMIN_EMAIL` / `ADMIN_PASSWORD` | tidak | Kredensial admin saat seeding. |

`npm run db:seed` **menghapus dan membuat ulang seluruh tabel**. Jangan jalankan pada database
produksi yang sudah berisi data.

### Akun admin awal

- Email: `admin@balipurnama99.com`
- Password: `Admin#Bali99`

Segera ganti password melalui menu **Profil Saya** setelah login pertama.

## Deploy ke Vercel

1. Import repository ini ke Vercel (framework terdeteksi otomatis: Next.js).
2. Tambahkan environment variable `DATABASE_URL` dan `AUTH_SECRET`.
3. (Opsional) Buat Blob store di Vercel dan hubungkan ke project untuk upload bukti bayar.
4. Deploy.
5. Jalankan seeding sekali dari mesin lokal yang mengarah ke database produksi:

   ```bash
   DATABASE_URL="postgresql://..." npm run db:seed
   ```

## Struktur

```
app/
  (public)/            halaman publik
  admin/login/         halaman login admin
  admin/(panel)/       dashboard admin (terproteksi)
  actions/             server actions publik & admin
components/            komponen UI bersama + admin
lib/                   db, auth, data, settings, upload, resource config
public/assets/         aset desain asli (CSS, JS, gambar)
scripts/               schema.sql + seed.mjs
legacy/                aplikasi PHP lama (referensi)
```

## Catatan

- Semua tanggal disimpan sebagai `TEXT` agar kompatibel dengan data lama.
- Status boolean (`is_active`, `success`) memakai `BOOLEAN` PostgreSQL.
- Halaman publik memakai render dinamis (`force-dynamic`) karena membaca data dari database.
