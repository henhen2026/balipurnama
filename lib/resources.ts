// Declarative admin resources handled by the generic CRUD pages.
export interface ResourceField {
  key: string;
  label: string;
  type:
    | "text"
    | "textarea"
    | "number"
    | "select"
    | "checkbox"
    | "image"
    | "password"
    | "time"
    | "datetime";
  options?: Record<string, string>;
  optionsSource?: "routes" | "classes" | "fleets";
  rows?: number;
  hint?: string;
  required?: boolean;
  requiredOnCreate?: boolean;
  autoFrom?: string;
  unique?: boolean;
  default?: string | number;
}

export interface ResourceColumn {
  key: string;
  label: string;
  format?: "text" | "image" | "bool" | "badge" | "money" | "km" | "minutes" | "kg" | "datetime" | "rating";
}

export interface ResourceConfig {
  table: string;
  title: string;
  singular: string;
  description: string;
  order: string;
  search: string[];
  createdAt?: boolean;
  updatedAt?: boolean;
  superadminOnly?: boolean;
  list: ResourceColumn[];
  fields: ResourceField[];
}

export const RESOURCES: Record<string, ResourceConfig> = {
  rute: {
    table: "routes",
    title: "Rute",
    singular: "Rute",
    description: "Kelola rute asal–tujuan, jarak, dan estimasi durasi perjalanan.",
    order: "sort_order ASC, id ASC",
    search: ["origin", "destination"],
    list: [
      { key: "origin", label: "Asal" },
      { key: "destination", label: "Tujuan" },
      { key: "distance_km", label: "Jarak", format: "km" },
      { key: "duration_minutes", label: "Durasi", format: "minutes" },
      { key: "is_active", label: "Status", format: "bool" },
    ],
    fields: [
      { key: "origin", label: "Kota asal", type: "text", required: true },
      { key: "destination", label: "Kota tujuan", type: "text", required: true },
      { key: "distance_km", label: "Jarak (km)", type: "number" },
      { key: "duration_minutes", label: "Durasi (menit)", type: "number" },
      { key: "description", label: "Deskripsi", type: "textarea", rows: 3 },
      { key: "is_active", label: "Aktif", type: "checkbox", default: 1 },
      { key: "sort_order", label: "Urutan", type: "number", default: 0 },
    ],
  },
  kelas: {
    table: "classes",
    title: "Kelas Armada",
    singular: "Kelas",
    description: "Atur kelas layanan, kapasitas kursi, dan fasilitas.",
    order: "sort_order ASC, id ASC",
    search: ["name"],
    list: [
      { key: "image", label: "Foto", format: "image" },
      { key: "name", label: "Nama kelas" },
      { key: "seat_capacity", label: "Kapasitas" },
      { key: "layout", label: "Layout" },
      { key: "is_active", label: "Status", format: "bool" },
    ],
    fields: [
      { key: "name", label: "Nama kelas", type: "text", required: true },
      { key: "slug", label: "Slug", type: "text", autoFrom: "name", unique: true, hint: "Kosongkan untuk dibuat otomatis." },
      { key: "description", label: "Deskripsi", type: "textarea", rows: 3 },
      { key: "seat_capacity", label: "Kapasitas kursi", type: "number", required: true, default: 9 },
      {
        key: "layout",
        label: "Layout kursi",
        type: "select",
        required: true,
        default: "2-1",
        options: { "2-1": "2 + 1", "2-2": "2 + 2", "1-2": "1 + 2", "1-1": "1 + 1" },
      },
      { key: "facilities", label: "Fasilitas", type: "textarea", rows: 3, hint: "Pisahkan dengan koma." },
      { key: "image", label: "Foto kelas", type: "image" },
      { key: "is_active", label: "Aktif", type: "checkbox", default: 1 },
      { key: "sort_order", label: "Urutan", type: "number", default: 0 },
    ],
  },
  armada: {
    table: "fleets",
    title: "Armada",
    singular: "Armada",
    description: "Kelola unit kendaraan, plat nomor, kapasitas, dan status operasional.",
    order: "id DESC",
    search: ["name", "plate_number"],
    createdAt: true,
    list: [
      { key: "image", label: "Foto", format: "image" },
      { key: "name", label: "Nama unit" },
      { key: "plate_number", label: "Plat nomor" },
      { key: "class_label", label: "Kelas" },
      { key: "capacity", label: "Kapasitas" },
      { key: "status", label: "Status", format: "badge" },
    ],
    fields: [
      { key: "name", label: "Nama unit", type: "text", required: true },
      { key: "plate_number", label: "Plat nomor", type: "text", required: true },
      { key: "class_id", label: "Kelas", type: "select", optionsSource: "classes", required: true },
      { key: "capacity", label: "Kapasitas kursi", type: "number", required: true, default: 9 },
      {
        key: "layout",
        label: "Layout kursi",
        type: "select",
        required: true,
        default: "2-1",
        options: { "2-1": "2 + 1", "2-2": "2 + 2", "1-2": "1 + 2", "1-1": "1 + 1" },
      },
      { key: "image", label: "Foto unit", type: "image" },
      {
        key: "status",
        label: "Status operasional",
        type: "select",
        required: true,
        default: "active",
        options: { active: "Aktif", maintenance: "Perawatan", inactive: "Nonaktif" },
      },
      { key: "notes", label: "Catatan", type: "textarea", rows: 2 },
    ],
  },
  jadwal: {
    table: "schedules",
    title: "Jadwal Keberangkatan",
    singular: "Jadwal",
    description: "Atur jadwal keberangkatan per rute, kelas, dan armada.",
    order: "route_id ASC, departure_time ASC, id ASC",
    search: ["departure_time"],
    list: [
      { key: "route_label", label: "Rute" },
      { key: "class_label", label: "Kelas" },
      { key: "fleet_label", label: "Armada" },
      { key: "departure_time", label: "Berangkat" },
      { key: "arrival_time", label: "Tiba" },
      { key: "price_override", label: "Harga khusus", format: "money" },
      { key: "is_active", label: "Status", format: "bool" },
    ],
    fields: [
      { key: "route_id", label: "Rute", type: "select", optionsSource: "routes", required: true },
      { key: "class_id", label: "Kelas", type: "select", optionsSource: "classes", required: true },
      { key: "fleet_id", label: "Armada", type: "select", optionsSource: "fleets", required: true },
      { key: "departure_time", label: "Jam berangkat", type: "time", required: true },
      { key: "arrival_time", label: "Jam tiba (estimasi)", type: "time" },
      { key: "price_override", label: "Harga khusus (opsional)", type: "number", hint: "Kosongkan untuk memakai tarif rute." },
      { key: "is_active", label: "Aktif", type: "checkbox", default: 1 },
      { key: "sort_order", label: "Urutan", type: "number", default: 0 },
      { key: "notes", label: "Catatan", type: "textarea", rows: 2 },
    ],
  },
  tarif: {
    table: "tariffs",
    title: "Tarif Tiket",
    singular: "Tarif",
    description: "Atur harga tiket per kombinasi rute dan kelas.",
    order: "route_id ASC, class_id ASC",
    search: [],
    list: [
      { key: "route_label", label: "Rute" },
      { key: "class_label", label: "Kelas" },
      { key: "price", label: "Tarif", format: "money" },
      { key: "notes", label: "Catatan" },
    ],
    fields: [
      { key: "route_id", label: "Rute", type: "select", optionsSource: "routes", required: true },
      { key: "class_id", label: "Kelas", type: "select", optionsSource: "classes", required: true },
      { key: "price", label: "Tarif (Rp)", type: "number", required: true },
      { key: "notes", label: "Catatan", type: "textarea", rows: 2 },
    ],
  },
  "tarif-paket": {
    table: "package_rates",
    title: "Tarif Paket",
    singular: "Tarif Paket",
    description: "Atur tarif dasar dan harga per kilogram pengiriman paket.",
    order: "route_id ASC, id ASC",
    search: [],
    list: [
      { key: "route_label", label: "Rute" },
      { key: "base_price", label: "Tarif dasar", format: "money" },
      { key: "price_per_kg", label: "Per kg", format: "money" },
      { key: "min_weight", label: "Min. berat", format: "kg" },
      { key: "estimated_days", label: "Estimasi" },
      { key: "is_active", label: "Status", format: "bool" },
    ],
    fields: [
      { key: "route_id", label: "Rute", type: "select", optionsSource: "routes", required: true },
      { key: "base_price", label: "Tarif dasar (Rp)", type: "number", required: true },
      { key: "price_per_kg", label: "Harga per kg (Rp)", type: "number", required: true },
      { key: "min_weight", label: "Berat minimum (kg)", type: "number", default: 1 },
      { key: "estimated_days", label: "Estimasi pengiriman", type: "text", required: true, default: "1 hari" },
      { key: "is_active", label: "Aktif", type: "checkbox", default: 1 },
    ],
  },
  blog: {
    table: "posts",
    title: "Artikel & Berita",
    singular: "Artikel",
    description: "Kelola berita, artikel, dan informasi layanan.",
    order: "published_at DESC, id DESC",
    search: ["title", "category"],
    createdAt: true,
    updatedAt: true,
    list: [
      { key: "image", label: "Gambar", format: "image" },
      { key: "title", label: "Judul" },
      { key: "category", label: "Kategori" },
      { key: "status", label: "Status", format: "badge" },
      { key: "published_at", label: "Terbit", format: "datetime" },
    ],
    fields: [
      { key: "title", label: "Judul", type: "text", required: true },
      { key: "slug", label: "Slug URL", type: "text", autoFrom: "title", unique: true, hint: "Kosongkan untuk dibuat otomatis." },
      { key: "category", label: "Kategori", type: "text" },
      { key: "author", label: "Penulis", type: "text", default: "Admin" },
      { key: "excerpt", label: "Ringkasan", type: "textarea", rows: 3 },
      { key: "content", label: "Isi artikel", type: "textarea", rows: 16, required: true, hint: "Mendukung HTML dasar seperti <p>, <strong>, <ul>, dan <a>." },
      { key: "image", label: "Gambar utama", type: "image" },
      {
        key: "status",
        label: "Status",
        type: "select",
        required: true,
        default: "draft",
        options: { draft: "Draft", published: "Terbit" },
      },
      { key: "published_at", label: "Tanggal terbit", type: "datetime" },
    ],
  },
  galeri: {
    table: "gallery",
    title: "Galeri",
    singular: "Foto",
    description: "Kelola foto armada, layanan, dan perjalanan.",
    order: "sort_order ASC, id DESC",
    search: ["title", "category"],
    createdAt: true,
    list: [
      { key: "image", label: "Foto", format: "image" },
      { key: "title", label: "Judul" },
      { key: "category", label: "Kategori" },
      { key: "sort_order", label: "Urutan" },
      { key: "is_active", label: "Status", format: "bool" },
    ],
    fields: [
      { key: "title", label: "Judul foto", type: "text", required: true },
      { key: "image", label: "Foto", type: "image", requiredOnCreate: true },
      { key: "category", label: "Kategori", type: "text" },
      { key: "sort_order", label: "Urutan", type: "number", default: 0 },
      { key: "is_active", label: "Tampilkan", type: "checkbox", default: 1 },
    ],
  },
  faq: {
    table: "faqs",
    title: "FAQ",
    singular: "FAQ",
    description: "Kelola pertanyaan yang sering diajukan.",
    order: "sort_order ASC, id ASC",
    search: ["question", "category"],
    list: [
      { key: "question", label: "Pertanyaan" },
      { key: "category", label: "Kategori" },
      { key: "sort_order", label: "Urutan" },
      { key: "is_active", label: "Status", format: "bool" },
    ],
    fields: [
      { key: "question", label: "Pertanyaan", type: "text", required: true },
      { key: "answer", label: "Jawaban", type: "textarea", rows: 4, required: true },
      { key: "category", label: "Kategori", type: "text" },
      { key: "sort_order", label: "Urutan", type: "number", default: 0 },
      { key: "is_active", label: "Tampilkan", type: "checkbox", default: 1 },
    ],
  },
  testimoni: {
    table: "testimonials",
    title: "Testimoni",
    singular: "Testimoni",
    description: "Kelola ulasan dan testimoni pelanggan.",
    order: "sort_order ASC, id ASC",
    search: ["name"],
    list: [
      { key: "name", label: "Nama" },
      { key: "role", label: "Keterangan" },
      { key: "rating", label: "Rating", format: "rating" },
      { key: "is_active", label: "Status", format: "bool" },
    ],
    fields: [
      { key: "name", label: "Nama pelanggan", type: "text", required: true },
      { key: "role", label: "Keterangan", type: "text", hint: "Contoh: Penumpang Surabaya–Denpasar" },
      { key: "content", label: "Isi testimoni", type: "textarea", rows: 4, required: true },
      { key: "rating", label: "Rating (1–5)", type: "number", required: true, default: 5 },
      { key: "sort_order", label: "Urutan", type: "number", default: 0 },
      { key: "is_active", label: "Tampilkan", type: "checkbox", default: 1 },
    ],
  },
  akun: {
    table: "admins",
    title: "Akun Admin",
    singular: "Akun",
    description: "Kelola akun yang dapat mengakses dashboard.",
    order: "id ASC",
    search: ["name", "email"],
    createdAt: true,
    superadminOnly: true,
    list: [
      { key: "name", label: "Nama" },
      { key: "email", label: "Email" },
      { key: "role", label: "Peran" },
      { key: "is_active", label: "Status", format: "bool" },
      { key: "last_login_at", label: "Login terakhir", format: "datetime" },
    ],
    fields: [
      { key: "name", label: "Nama lengkap", type: "text", required: true },
      { key: "email", label: "Email", type: "text", required: true, unique: true },
      { key: "password", label: "Kata sandi", type: "password", requiredOnCreate: true, hint: "Minimal 8 karakter. Kosongkan saat edit jika tidak diubah." },
      {
        key: "role",
        label: "Peran",
        type: "select",
        required: true,
        default: "admin",
        options: { admin: "Admin", superadmin: "Superadmin" },
      },
      { key: "is_active", label: "Aktif", type: "checkbox", default: 1 },
    ],
  },
};

export const RESOURCE_KEYS = Object.keys(RESOURCES);

export function isResource(key: string): key is keyof typeof RESOURCES {
  return Object.prototype.hasOwnProperty.call(RESOURCES, key);
}
