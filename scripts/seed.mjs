// Seed the Neon/Postgres database with Bali Purnama 99 data.
// Usage: npm run db:seed
import { readFileSync } from "node:fs";
import { fileURLToPath } from "node:url";
import { dirname, join } from "node:path";
import { neon } from "@neondatabase/serverless";
import bcrypt from "bcryptjs";

const __dirname = dirname(fileURLToPath(import.meta.url));
// DDL and bulk seeding run over the direct (non-pooled) connection when available.
const connectionString = process.env.DATABASE_URL_UNPOOLED || process.env.DATABASE_URL;
const sql = neon(connectionString);

const now = new Date().toISOString();

const SETTINGS = {
  site_name: "Bali Purnama 99",
  site_tagline: "Travel & Express Antar Provinsi",
  site_description:
    "Layanan travel premium Surabaya–Denpasar, Denpasar–Surabaya, Denpasar–Malang, dan Denpasar–Singaraja dengan antar jemput ke alamat Anda.",
  email: "bali.purnama99@gmail.com",
  phone_primary: "081236733290",
  phone_secondary: "081335010436",
  phone_office: "(0361) 433723",
  whatsapp: "6281236733290",
  address_denpasar: "Jln. HOS Cokroaminoto No.294, Ubung – Denpasar",
  address_surabaya:
    "Jln. Letjen Sutoyo No.80 (Dekat Pintu Masuk Terminal Bungurasih), Surabaya",
  maps_denpasar: "",
  maps_surabaya: "",
  facebook: "https://m.facebook.com/balipurnama99/",
  instagram: "https://instagram.com/balipurnama99",
  tiktok: "",
  youtube: "",
  bank_name: "BCA",
  bank_number: "4350254060",
  bank_holder: "ISJANI",
  bank2_name: "",
  bank2_number: "",
  bank2_holder: "",
  hero_eyebrow: "Sejak 2009 · Izin Trayek AJAP Resmi",
  hero_title: "Perjalanan lintas pulau,<br>senyaman di rumah.",
  hero_subtitle:
    "Antar jemput langsung dari alamat Anda. Armada premium, kru berpengalaman, dan jadwal yang bisa diandalkan.",
  hero_image: "assets/images/sliders/hero-comfort.jpg",
  about_title: "Lebih dari sekadar transportasi.",
  about_text:
    "PT. Bali Purnama Sembilan Sembilan adalah penyedia layanan transportasi antar provinsi yang berdiri sejak 2009. Kami melayani rute Bali–Surabaya, Surabaya–Bali, Denpasar–Malang, dan Denpasar–Singaraja dengan standar pelayanan yang konsisten.",
  about_text_2:
    "Berdasarkan Surat Keputusan Direktur Jenderal Perhubungan Darat nomor SK.516/AJ.204/DJPD/51010, kami dilengkapi Izin Trayek AJAP (Antar Jemput Antar Provinsi). Setiap unit kendaraan dilengkapi Kartu Pengawasan (KPS) dari Dirjen Perhubungan Darat serta asuransi penumpang.",
  operating_hours: "Layanan pemesanan 24 jam setiap hari",
  invoice_prefix: "BP",
  tracking_prefix: "BPE",
  payment_note:
    "Pembayaran dapat dilakukan melalui transfer bank. Setelah transfer, unggah bukti pembayaran melalui halaman Konfirmasi Pembayaran agar reservasi Anda segera diverifikasi.",
  booking_terms:
    "Penumpang harap siap dijemput 1 jam sebelum keberangkatan. Bagasi bebas bea 5 kg, selebihnya dikenakan biaya. Pembatalan H-3 mendapat pengembalian dana 100%, pembatalan pada hari H tidak mendapat pengembalian.",
  meta_keywords:
    "travel surabaya denpasar, travel bali surabaya, travel murah bali, kirim paket bali surabaya, bali purnama 99",
  footer_note: "PT. Bali Purnama Sembilan Sembilan — Izin Trayek AJAP Resmi.",
  maintenance: "0",
};

function slugify(text) {
  return text.toLowerCase().trim().replace(/[^a-z0-9]+/g, "-").replace(/^-+|-+$/g, "");
}

async function run() {
  if (!process.env.DATABASE_URL) {
    throw new Error("DATABASE_URL is not set.");
  }

  console.log("Bali Purnama 99 — Seeding database");
  const schema = readFileSync(join(__dirname, "schema.sql"), "utf8");
  const statements = schema
    .split(";")
    .map((s) => s.replace(/^\s*--.*$/gm, "").trim())
    .filter(Boolean);
  for (const statement of statements) {
    await sql.query(statement);
  }
  console.log(`Skema dibuat (${statements.length} pernyataan).`);

  for (const [key, value] of Object.entries(SETTINGS)) {
    await sql.query('INSERT INTO settings ("key", "value") VALUES ($1,$2)', [key, value]);
  }
  console.log("Pengaturan awal disimpan.");

  const adminEmail = (process.env.ADMIN_EMAIL || "admin@balipurnama99.com").toLowerCase();
  const adminPassword = process.env.ADMIN_PASSWORD || "Admin#Bali99";
  const hash = await bcrypt.hash(adminPassword, 10);
  await sql.query(
    `INSERT INTO admins (name, email, password_hash, role, is_active, created_at)
     VALUES ($1,$2,$3,$4,TRUE,$5)`,
    ["Administrator", adminEmail, hash, "superadmin", now]
  );

  const routes = [
    ["Surabaya", "Denpasar", 415, 900, "Perjalanan malam lintas Jawa–Bali dengan penyeberangan ferry.", 1],
    ["Denpasar", "Surabaya", 415, 900, "Antar jemput dari alamat Anda di Bali menuju Surabaya.", 2],
    ["Denpasar", "Malang", 380, 840, "Rute favorit menuju Malang dengan armada nyaman.", 3],
    ["Malang", "Denpasar", 380, 840, "Perjalanan malam dari Malang menuju Denpasar.", 4],
    ["Denpasar", "Singaraja", 80, 180, "Perjalanan singkat di Bali utara dengan Signature Class.", 5],
    ["Singaraja", "Denpasar", 80, 180, "Antar jemput harian Singaraja–Denpasar.", 6],
  ];
  for (const [origin, destination, km, minutes, desc, sort] of routes) {
    await sql.query(
      `INSERT INTO routes (origin, destination, origin_slug, destination_slug, distance_km, duration_minutes, description, is_active, sort_order)
       VALUES ($1,$2,$3,$4,$5,$6,$7,TRUE,$8)`,
      [origin, destination, slugify(origin), slugify(destination), km, minutes, desc, sort]
    );
  }

  const classes = [
    ["Royal Class", "royal-class", "Armada terbaru dengan Toyota Hiace Premio. 9 kursi lega, reclining seat, dan kabin senyap untuk perjalanan bisnis maupun keluarga.", 9, "2-1", "Reclining seat, AC ducting, LED TV, selimut & bantal, makan malam, snack, air mineral", "assets/images/fleet/royal.jpg", 1],
    ["Comfort Class", "comfort-class", "Kelas reguler dengan Isuzu Elf Jumbo. 15 kursi nyaman, lega, dan ekonomis untuk perjalanan lintas provinsi.", 15, "2-2", "Reclining seat, AC ducting, LED TV, selimut & bantal, makan malam, snack", "assets/images/fleet/comfort.jpg", 2],
    ["Signature Class", "signature-class", "Layanan premium untuk rute Bali Utara dengan Hiace terbaru, jadwal fleksibel, dan antar jemput door-to-door.", 14, "2-2", "Reclining seat, AC, USB charger, air mineral, antar jemput", "assets/images/fleet/hero-signature.jpg", 3],
  ];
  for (const [name, slug, description, capacity, layout, facilities, image, sort] of classes) {
    await sql.query(
      `INSERT INTO classes (name, slug, description, seat_capacity, layout, facilities, image, is_active, sort_order)
       VALUES ($1,$2,$3,$4,$5,$6,$7,TRUE,$8)`,
      [name, slug, description, capacity, layout, facilities, image, sort]
    );
  }

  const fleets = [
    ["Royal Premio 01", "DK 9001 BP", 1, 9, "2-1", "assets/images/fleet/royal.jpg", "active", "Toyota Hiace Premio 2024"],
    ["Royal Premio 02", "DK 9002 BP", 1, 9, "2-1", "assets/images/fleet/royal.jpg", "active", "Toyota Hiace Premio 2024"],
    ["Comfort Elf 01", "DK 9003 BP", 2, 15, "2-2", "assets/images/fleet/comfort.jpg", "active", "Isuzu Elf Jumbo long chassis"],
    ["Comfort Elf 02", "DK 9004 BP", 2, 15, "2-2", "assets/images/fleet/comfort.jpg", "active", "Isuzu Elf Jumbo long chassis"],
    ["Signature Hiace 01", "DK 9005 BP", 3, 14, "2-2", "assets/images/fleet/nyaman.jpg", "active", "Toyota Hiace Commuter"],
    ["Signature Hiace 02", "DK 9006 BP", 3, 14, "2-2", "assets/images/fleet/nyaman.jpg", "active", "Toyota Hiace Commuter"],
  ];
  for (const [name, plate, classId, capacity, layout, image, status, notes] of fleets) {
    await sql.query(
      `INSERT INTO fleets (name, plate_number, class_id, capacity, layout, image, status, notes, created_at)
       VALUES ($1,$2,$3,$4,$5,$6,$7,$8,$9)`,
      [name, plate, classId, capacity, layout, image, status, notes, now]
    );
  }

  const schedules = [
    [1, 3, 2, "16:00", "08:00", 1],
    [1, 1, 1, "17:00", "09:00", 2],
    [2, 4, 2, "16:00", "08:00", 1],
    [2, 2, 1, "17:00", "09:00", 2],
    [3, 3, 2, "17:00", "08:00", 1],
    [3, 1, 1, "18:00", "09:00", 2],
    [4, 4, 2, "16:00", "07:00", 1],
    [4, 2, 1, "17:00", "08:00", 2],
    [5, 5, 3, "07:00", "12:00", 1],
    [5, 6, 3, "13:00", "18:00", 2],
    [6, 5, 3, "07:00", "12:00", 1],
    [6, 6, 3, "13:00", "18:00", 2],
  ];
  for (const [routeId, fleetId, classId, departure, arrival, sort] of schedules) {
    await sql.query(
      `INSERT INTO schedules (route_id, fleet_id, class_id, departure_time, arrival_time, price_override, is_active, sort_order, notes)
       VALUES ($1,$2,$3,$4,$5,NULL,TRUE,$6,NULL)`,
      [routeId, fleetId, classId, departure, arrival, sort]
    );
  }

  const tariffs = [
    [1, 1, 450000], [1, 2, 300000],
    [2, 1, 450000], [2, 2, 300000],
    [3, 1, 350000], [3, 2, 270000],
    [4, 1, 350000], [4, 2, 270000],
    [5, 3, 150000], [6, 3, 150000],
  ];
  for (const [routeId, classId, price] of tariffs) {
    await sql.query(
      `INSERT INTO tariffs (route_id, class_id, price, notes)
       VALUES ($1,$2,$3,$4)`,
      [routeId, classId, price, "Termasuk makan malam, snack, dan biaya ferry."]
    );
  }

  const packages = [
    [1, 50000, 15000, "1 hari"], [2, 50000, 15000, "1 hari"],
    [3, 40000, 12000, "1 hari"], [4, 40000, 12000, "1 hari"],
    [5, 25000, 8000, "Same day"], [6, 25000, 8000, "Same day"],
  ];
  for (const [routeId, base, perKg, eta] of packages) {
    await sql.query(
      `INSERT INTO package_rates (route_id, base_price, price_per_kg, min_weight, estimated_days, is_active)
       VALUES ($1,$2,$3,1,$4,TRUE)`,
      [routeId, base, perKg, eta]
    );
  }

  const posts = [
    [
      "Bali Purnama 99 Luncurkan Kelas VIP dalam Pelayanan Surabaya–Denpasar PP",
      "vip-class",
      "Royal Class hadir dengan Toyota Hiace Premio: 9 kursi lega, kabin senyap, dan kenyamanan kelas premium untuk perjalanan lintas pulau.",
      "<p>Seiring perkembangan pelayanan, Bali Purnama 99 menghadirkan <strong>Royal Class</strong> untuk rute Surabaya–Denpasar dan Denpasar–Surabaya. Armada Toyota Hiace Premio terbaru ini hanya mengangkut 9 penumpang sehingga ruang kaki dan bagasi menjadi jauh lebih lega.</p><p>Setiap kursi menggunakan reclining seat dengan AC ducting per seat, LED TV, selimut, bantal, makan malam prasmanan, serta snack box. Penumpang tetap mendapatkan layanan antar jemput door-to-door seperti kelas lainnya.</p><p>Royal Class cocok untuk perjalanan bisnis, keluarga, maupun tamu yang menginginkan privasi lebih. Tarif Royal Class Surabaya–Denpasar mulai Rp 450.000 dan sudah termasuk biaya penyeberangan ferry.</p>",
      "assets/images/blog/vip-class.jpg", "Berita", "Admin", "published", "2026-04-07 09:00:00",
    ],
    [
      "Audensi DPD Organda Provinsi Bali ke Komisi II DPRD Provinsi Bali",
      "audensi-organda",
      "Menerima permohonan audensi DPD Organda Provinsi Bali untuk membahas iklim usaha angkutan antar jemput antar provinsi.",
      "<p>Manajemen Bali Purnama 99 turut serta dalam audensi DPD Organda Provinsi Bali dengan Komisi II DPRD Provinsi Bali. Pertemuan membahas kondisi iklim usaha angkutan jalan, khususnya layanan antar jemput antar provinsi (AJAP).</p><p>Kami mendukung terciptanya iklim usaha yang sehat, transparan, dan berkeadilan bagi seluruh operator resmi yang memiliki izin trayek. Keselamatan dan kenyamanan penumpang tetap menjadi prioritas utama.</p>",
      "assets/images/blog/organda.jpg", "Perusahaan", "Admin", "published", "2025-08-12 10:30:00",
    ],
    [
      "Tidak Semua Negara Punya Sistem Transportasi Selengkap Indonesia",
      "sistem-transportasi-indonesia",
      "Indonesia memiliki ekosistem transportasi darat, laut, dan udara yang saling terhubung — termasuk layanan travel antar provinsi yang efisien.",
      "<p>Indonesia memiliki keunikan tersendiri dalam sistem transportasi. Kombinasi jalan tol, penyeberangan ferry, dan jaringan jalan nasional memungkinkan perjalanan lintas pulau yang efisien.</p><p>Layanan travel antar jemput antar provinsi menjadi salah satu solusi favorit masyarakat. Penumpang tidak perlu berpindah-pindah terminal karena dijemput dan diantar langsung ke alamat tujuan.</p><p>Bali Purnama 99 berkomitmen menjaga standar keselamatan, ketepatan waktu, dan kenyamanan armada agar pengalaman perjalanan lintas pulau tetap menyenangkan.</p>",
      "assets/images/blog/transportasi.jpg", "Inspirasi", "Admin", "published", "2025-08-01 08:15:00",
    ],
  ];
  for (const [title, slug, excerpt, content, image, category, author, status, published] of posts) {
    await sql.query(
      `INSERT INTO posts (title, slug, excerpt, content, image, category, author, status, published_at, created_at, updated_at)
       VALUES ($1,$2,$3,$4,$5,$6,$7,$8,$9,$9,$10)`,
      [title, slug, excerpt, content, image, category, author, status, published, now]
    );
  }

  const gallery = [
    ["Royal Class — Toyota Hiace Premio", "assets/images/fleet/royal.jpg", "Armada"],
    ["Comfort Class — Isuzu Elf Jumbo", "assets/images/fleet/comfort.jpg", "Armada"],
    ["Bali Purnama Express", "assets/images/fleet/express.jpg", "Layanan"],
    ["Perjalanan Lintas Pulau", "assets/images/sliders/hero-travel.jpg", "Perjalanan"],
    ["Kabin Nyaman", "assets/images/sliders/hero-comfort.jpg", "Armada"],
    ["Pengiriman Paket Kilat", "assets/images/fleet/express-banner.jpg", "Layanan"],
  ];
  for (let i = 0; i < gallery.length; i++) {
    const [title, image, category] = gallery[i];
    await sql.query(
      `INSERT INTO gallery (title, image, category, sort_order, is_active, created_at)
       VALUES ($1,$2,$3,$4,TRUE,$5)`,
      [title, image, category, i + 1, now]
    );
  }

  const faqs = [
    ["Bagaimana cara memesan tiket travel?", "Tiket dapat dipesan melalui halaman Reservasi di website, melalui WhatsApp admin, atau telepon. Pilih rute, tanggal, jadwal, dan kursi, lalu lengkapi data penumpang.", "Pemesanan", 1],
    ["Apakah penumpang dijemput di rumah?", "Ya. Untuk penumpang reguler, kami menjemput di alamat penjemputan yang Anda isi. Sopir akan mengonfirmasi melalui telepon sebelum penjemputan. Pastikan nomor telepon aktif.", "Penjemputan", 2],
    ["Bagaimana cara membayar?", "Pembayaran melalui transfer bank BCA ke rekening yang tertera di halaman konfirmasi. Setelah transfer, unggah bukti pembayaran melalui halaman Konfirmasi Pembayaran.", "Pembayaran", 3],
    ["Berapa biaya bagasi?", "Bagasi bebas bea 5 kg per penumpang. Kelebihan bagasi dikenakan biaya sesuai ketentuan yang berlaku di kantor kami.", "Bagasi", 4],
    ["Apakah bisa mengirim paket?", "Bisa. Bali Purnama Express melayani pengiriman paket Surabaya–Denpasar dan sebaliknya dengan estimasi 1 hari. Buat pengiriman melalui halaman Kirim Paket dan lacak resi secara online.", "Pengiriman", 5],
    ["Bagaimana kebijakan pembatalan?", "Pembatalan maksimal H-3 sebelum keberangkatan mendapat pengembalian dana 100%. Pembatalan pada hari keberangkatan tidak mendapat pengembalian dana.", "Pembatalan", 6],
    ["Apakah armada sudah berizin resmi?", "Ya. Kami memiliki Izin Trayek AJAP dari Dirjen Perhubungan Darat dan setiap unit dilengkapi Kartu Pengawasan (KPS) serta asuransi penumpang.", "Keamanan", 7],
  ];
  for (const [question, answer, category, sort] of faqs) {
    await sql.query(
      `INSERT INTO faqs (question, answer, category, sort_order, is_active)
       VALUES ($1,$2,$3,$4,TRUE)`,
      [question, answer, category, sort]
    );
  }

  const testimonials = [
    ["Nurman Riyadi Rahman", "Penumpang Surabaya–Denpasar", "Sempat lihat review di maps, namun setelah merasakan sendiri saya sangat puas. Diberi snack sebelum berangkat dan makan pas berangkat. Cara supir mengemudi juga bagus, cepat dan halus.", 5],
    ["Eko Fitrianto", "Penumpang Denpasar–Surabaya", "Travel yang nyaman dan fasilitasnya lumayan. Driver ramah, tepat waktu drop dan pick up. Cocok untuk keluarga yang membawa anak kecil.", 5],
    ["Amsulistiani Laambo", "Penumpang Surabaya–Bali", "Saya gunakan dari Surabaya ke Bali. Sangat nyaman. Di Surabaya dijemput langsung ke rumah, di Bali diantar ke hotel tujuan. Jadi tidak pusing.", 5],
    ["Ines Novitasari", "Penumpang Denpasar–Malang", "Sopirnya ramah, penjemputan on time. Pengalaman pertama naik travel, overall memuaskan.", 5],
    ["Mahaditya Putra Hamzah", "Penumpang Royal Class", "Pelayanan bagus, tepat waktu, dan kendaraan nyaman. Semoga fasilitasnya terus ditingkatkan.", 5],
    ["Atik Kenzie", "Penumpang Surabaya–Denpasar", "Harganya murah, pelayanan juga enak, tidak ugal-ugalan. Free makan, snack box, air mineral, dan selimut.", 5],
  ];
  for (let i = 0; i < testimonials.length; i++) {
    const [name, role, content, rating] = testimonials[i];
    await sql.query(
      `INSERT INTO testimonials (name, role, content, rating, is_active, sort_order)
       VALUES ($1,$2,$3,$4,TRUE,$5)`,
      [name, role, content, rating, i + 1]
    );
  }

  console.log("Data awal berhasil diisi.");
  console.log("----------------------------------------");
  console.log("Admin URL      : /admin/login");
  console.log("Admin email    :", adminEmail);
  console.log("Admin password :", adminPassword);
  console.log("----------------------------------------");
}

run().catch((error) => {
  console.error(error);
  process.exit(1);
});
