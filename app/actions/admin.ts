"use server";

import { redirect } from "next/navigation";
import bcrypt from "bcryptjs";
import { insert, one, q, scalar, update } from "@/lib/db";
import {
  clearSessionCookie,
  requireAdmin,
  setSessionCookie,
  signSession,
} from "@/lib/auth";
import { saveUpload } from "@/lib/upload";
import { SETTINGS_DEFAULTS } from "@/lib/settings";
import { RESOURCES } from "@/lib/resources";
import { slugify } from "@/lib/utils";

function nowISO(): string {
  return new Date().toISOString();
}

function back(path: string, message: string, type: "ok" | "err" = "ok"): never {
  const sep = path.includes("?") ? "&" : "?";
  redirect(`${path}${sep}${type}=${encodeURIComponent(message)}`);
}

async function log(action: string, details: string): Promise<void> {
  try {
    await q("INSERT INTO activity_logs (action, details, created_at) VALUES ($1,$2,$3)", [
      action,
      details,
      nowISO(),
    ]);
  } catch {
    // Logging must never break the request.
  }
}

function str(fd: FormData, key: string): string {
  return String(fd.get(key) ?? "").trim();
}

/* ------------------------------------------------------------------ auth */
export async function loginAction(fd: FormData): Promise<void> {
  const email = str(fd, "email").toLowerCase();
  const password = String(fd.get("password") ?? "");
  const next = str(fd, "next");

  if (!email || !password) {
    back("/admin/login", "Email dan kata sandi wajib diisi.", "err");
  }

  const admin = await one<any>("SELECT * FROM admins WHERE email = $1", [email]);
  const valid = admin && admin.is_active ? await bcrypt.compare(password, String(admin.password_hash)) : false;

  await q("INSERT INTO login_attempts (ip, email, success, attempted_at) VALUES ($1,$2,$3,$4)", [
    "web",
    email,
    Boolean(valid),
    nowISO(),
  ]).catch(() => {});

  if (!valid) {
    back("/admin/login", "Email atau kata sandi tidak sesuai.", "err");
  }

  await update("admins", Number(admin.id), { last_login_at: nowISO() });
  const token = await signSession({
    id: Number(admin.id),
    name: String(admin.name),
    email: String(admin.email),
    role: String(admin.role),
  });
  await setSessionCookie(token);
  await log("login", `Admin ${admin.email} masuk dashboard`);
  redirect(next.startsWith("/admin") ? next : "/admin");
}

export async function logoutAction(): Promise<void> {
  const session = await requireAdmin();
  await log("logout", `Admin ${session.email} keluar dashboard`);
  await clearSessionCookie();
  redirect("/admin/login");
}

/* ------------------------------------------------------------------ bookings */
export async function bookingStatusAction(fd: FormData): Promise<void> {
  await requireAdmin();
  const id = Number(fd.get("id") || 0);
  const action = str(fd, "action");
  const path = `/admin/reservasi/${id}`;
  const booking = await one<any>("SELECT * FROM bookings WHERE id = $1", [id]);
  if (!booking) back("/admin/reservasi", "Reservasi tidak ditemukan.", "err");

  const data: Record<string, any> = { updated_at: nowISO() };
  let message = "";
  switch (action) {
    case "confirm":
      data.status = "confirmed";
      message = "Reservasi berhasil dikonfirmasi.";
      break;
    case "mark_paid":
      data.status = "confirmed";
      data.payment_status = "paid";
      message = "Reservasi ditandai sudah dibayar.";
      break;
    case "complete":
      data.status = "completed";
      message = "Reservasi ditandai selesai.";
      break;
    case "cancel":
      data.status = "cancelled";
      message = "Reservasi dibatalkan dan kursi dilepas.";
      break;
    case "refund":
      data.status = "cancelled";
      data.payment_status = "refunded";
      message = "Reservasi dibatalkan dengan status dana dikembalikan.";
      break;
    case "expire":
      data.status = "expired";
      message = "Reservasi ditandai kedaluwarsa.";
      break;
    default:
      back(path, "Aksi tidak dikenali.", "err");
  }

  await update("bookings", id, data);
  if (["cancel", "refund", "expire"].includes(action)) {
    await q("DELETE FROM booking_seats WHERE booking_id = $1", [id]);
  }
  await log("booking_" + action, `Reservasi ${booking.code}`);
  back(path, message);
}

/* ------------------------------------------------------------------ payments */
export async function paymentVerifyAction(fd: FormData): Promise<void> {
  const session = await requireAdmin();
  const id = Number(fd.get("id") || 0);
  const path = `/admin/pembayaran/${id}`;
  const payment = await one<any>("SELECT * FROM payments WHERE id = $1", [id]);
  if (!payment) back("/admin/pembayaran", "Pembayaran tidak ditemukan.", "err");
  if (payment.status === "verified") back(path, "Pembayaran ini sudah diverifikasi.", "ok");

  await update("payments", id, {
    status: "verified",
    verified_by: session.id,
    verified_at: nowISO(),
  });
  if (payment.reference_type === "booking") {
    await update("bookings", Number(payment.reference_id), {
      payment_status: "paid",
      status: "confirmed",
      updated_at: nowISO(),
    });
  } else {
    await update("shipments", Number(payment.reference_id), {
      payment_status: "paid",
      updated_at: nowISO(),
    });
  }
  await log("payment_verified", `Pembayaran ${payment.reference_code} diverifikasi`);
  back(path, `Pembayaran ${payment.reference_code} berhasil diverifikasi.`);
}

export async function paymentRejectAction(fd: FormData): Promise<void> {
  const session = await requireAdmin();
  const id = Number(fd.get("id") || 0);
  const note = str(fd, "admin_note");
  const path = `/admin/pembayaran/${id}`;
  const payment = await one<any>("SELECT * FROM payments WHERE id = $1", [id]);
  if (!payment) back("/admin/pembayaran", "Pembayaran tidak ditemukan.", "err");

  await update("payments", id, {
    status: "rejected",
    verified_by: session.id,
    verified_at: nowISO(),
    admin_note: note || "Bukti pembayaran tidak valid.",
  });
  if (payment.reference_type === "booking") {
    await update("bookings", Number(payment.reference_id), {
      payment_status: "unpaid",
      updated_at: nowISO(),
    });
  } else {
    await update("shipments", Number(payment.reference_id), {
      payment_status: "unpaid",
      updated_at: nowISO(),
    });
  }
  await log("payment_rejected", `Pembayaran ${payment.reference_code} ditolak`);
  back(path, "Pembayaran ditolak. Pelanggan dapat mengunggah bukti baru.");
}

/* ------------------------------------------------------------------ shipments */
const SHIPMENT_STATUSES = [
  "received",
  "in_transit",
  "arrived",
  "out_for_delivery",
  "delivered",
  "cancelled",
];

export async function shipmentEventAction(fd: FormData): Promise<void> {
  const session = await requireAdmin();
  const id = Number(fd.get("id") || 0);
  const path = `/admin/pengiriman/${id}`;
  const shipment = await one<any>("SELECT * FROM shipments WHERE id = $1", [id]);
  if (!shipment) back("/admin/pengiriman", "Pengiriman tidak ditemukan.", "err");

  const status = str(fd, "status");
  const description = str(fd, "description");
  const location = str(fd, "location");
  let occurred = str(fd, "occurred_at");
  if (!SHIPMENT_STATUSES.includes(status)) back(path, "Status tidak valid.", "err");
  if (!description) back(path, "Keterangan wajib diisi.", "err");

  if (!occurred) {
    occurred = nowISO();
  } else {
    occurred = occurred.replace("T", " ");
    if (occurred.length === 16) occurred += ":00";
  }

  await insert("shipment_events", {
    shipment_id: id,
    status,
    location: location || null,
    description,
    occurred_at: occurred,
    created_by: session.id,
    created_at: nowISO(),
  });
  await update("shipments", id, { status, updated_at: nowISO() });
  await log("shipment_event", `Update status ${shipment.tracking_code} → ${status}`);
  back(path, "Status pengiriman berhasil diperbarui.");
}

export async function shipmentUpdateAction(fd: FormData): Promise<void> {
  await requireAdmin();
  const id = Number(fd.get("id") || 0);
  const path = `/admin/pengiriman/${id}`;
  const shipment = await one<any>("SELECT * FROM shipments WHERE id = $1", [id]);
  if (!shipment) back("/admin/pengiriman", "Pengiriman tidak ditemukan.", "err");

  const receiverName = str(fd, "receiver_name");
  const receiverPhone = str(fd, "receiver_phone");
  const receiverAddress = str(fd, "receiver_address");
  const item = str(fd, "item_description");
  const weight = Number(fd.get("weight_kg") || 0);
  const cost = Number(fd.get("cost") || 0);
  if (!receiverName || !receiverPhone || !receiverAddress || !item) {
    back(path, "Lengkapi data penerima dan barang.", "err");
  }
  if (!weight || weight < 0.1 || weight > 100) back(path, "Berat harus antara 0,1–100 kg.", "err");

  await update("shipments", id, {
    receiver_name: receiverName,
    receiver_phone: receiverPhone,
    receiver_address: receiverAddress,
    item_description: item,
    weight_kg: weight,
    cost,
    notes: str(fd, "notes") || null,
    updated_at: nowISO(),
  });
  await log("shipment_updated", `Memperbarui pengiriman ${shipment.tracking_code}`);
  back(path, "Data pengiriman berhasil diperbarui.");
}

/* ------------------------------------------------------------------ messages */
export async function messageReplyAction(fd: FormData): Promise<void> {
  await requireAdmin();
  const id = Number(fd.get("id") || 0);
  await update("messages", id, { status: "replied" });
  back(`/admin/pesan/${id}`, "Pesan ditandai sudah dibalas.");
}

export async function messageDeleteAction(fd: FormData): Promise<void> {
  await requireAdmin();
  const id = Number(fd.get("id") || 0);
  await q("DELETE FROM messages WHERE id = $1", [id]);
  await log("message_deleted", `Menghapus pesan #${id}`);
  back("/admin/pesan", "Pesan berhasil dihapus.");
}

/* ------------------------------------------------------------------ profile */
export async function profileAction(fd: FormData): Promise<void> {
  const session = await requireAdmin();
  const name = str(fd, "name");
  const email = str(fd, "email").toLowerCase();
  if (!name || !email) back("/admin/profil", "Nama dan email wajib diisi.", "err");

  const exists = await scalar<number>(
    "SELECT COUNT(*)::int FROM admins WHERE email = $1 AND id <> $2",
    [email, session.id]
  );
  if (Number(exists) > 0) back("/admin/profil", "Email tersebut sudah digunakan akun lain.", "err");

  await update("admins", session.id, { name, email });
  const token = await signSession({ ...session, name, email });
  await setSessionCookie(token);
  await log("profile_updated", "Memperbarui profil admin");
  back("/admin/profil", "Profil berhasil diperbarui.");
}

export async function passwordAction(fd: FormData): Promise<void> {
  const session = await requireAdmin();
  const current = String(fd.get("current_password") ?? "");
  const next = String(fd.get("password") ?? "");
  const confirm = String(fd.get("password_confirmation") ?? "");

  const stored = await one<{ password_hash: string }>(
    "SELECT password_hash FROM admins WHERE id = $1",
    [session.id]
  );
  if (!stored || !(await bcrypt.compare(current, stored.password_hash))) {
    back("/admin/profil", "Kata sandi saat ini tidak sesuai.", "err");
  }
  if (next.length < 8) back("/admin/profil", "Kata sandi baru minimal 8 karakter.", "err");
  if (next !== confirm) back("/admin/profil", "Konfirmasi kata sandi baru tidak cocok.", "err");

  await update("admins", session.id, { password_hash: await bcrypt.hash(next, 10) });
  await log("password_changed", "Mengubah kata sandi admin");
  back("/admin/profil", "Kata sandi berhasil diperbarui.");
}

/* ------------------------------------------------------------------ settings */
export async function settingsAction(fd: FormData): Promise<void> {
  await requireAdmin();
  const values: Record<string, string> = {};

  for (const key of Object.keys(SETTINGS_DEFAULTS)) {
    if (key === "maintenance") {
      values[key] = fd.get("maintenance") ? "1" : "0";
      continue;
    }
    if (fd.has(key)) values[key] = String(fd.get(key) ?? "").trim();
  }

  if (values.email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(values.email)) {
    back("/admin/pengaturan", "Format email tidak valid.", "err");
  }
  if (values.whatsapp) values.whatsapp = values.whatsapp.replace(/\D+/g, "");

  const hero = fd.get("hero_image_file") as File | null;
  if (hero && hero.size > 0) {
    const upload = await saveUpload(hero, "content");
    if (!upload.ok) back("/admin/pengaturan", "Gambar hero gagal diunggah: " + (upload.error || ""), "err");
    values.hero_image = upload.path || "";
  }

  for (const [key, value] of Object.entries(values)) {
    await q(
      'INSERT INTO settings ("key", "value") VALUES ($1,$2) ON CONFLICT ("key") DO UPDATE SET "value" = EXCLUDED."value"',
      [key, value]
    );
  }
  await log("settings_updated", "Memperbarui pengaturan website");
  back("/admin/pengaturan", "Pengaturan website berhasil disimpan.");
}

/* ------------------------------------------------------------------ generic CRUD */
function toDateTime(value: string): string | null {
  if (!value) return null;
  let out = value.replace("T", " ");
  if (out.length === 16) out += ":00";
  if (out.length === 10) out += " 00:00:00";
  return out;
}

export async function crudSaveAction(fd: FormData): Promise<void> {
  const session = await requireAdmin();
  const resource = str(fd, "resource");
  const config = RESOURCES[resource];
  if (!config) back("/admin", "Resource tidak ditemukan.", "err");
  if (config.superadminOnly && session.role !== "superadmin") {
    back("/admin", "Anda tidak memiliki akses ke resource ini.", "err");
  }

  const id = Number(fd.get("id") || 0);
  const existing = id ? await one<any>(`SELECT * FROM "${config.table}" WHERE id = $1`, [id]) : null;
  const data: Record<string, any> = {};

  for (const field of config.fields) {
    const raw = fd.get(field.key);

    if (field.type === "checkbox") {
      data[field.key] = Boolean(raw);
      continue;
    }

    if (field.type === "image") {
      const file = raw as File | null;
      if (file && file.size > 0) {
        const upload = await saveUpload(file, "content");
        if (!upload.ok) back(`/admin/${resource}${id ? `/${id}/edit` : "/baru"}`, upload.error || "Gagal mengunggah gambar.", "err");
        data[field.key] = upload.path;
      } else if (!existing) {
        if (field.requiredOnCreate) back(`/admin/${resource}/baru`, `${field.label} wajib diunggah.`, "err");
        data[field.key] = null;
      }
      continue;
    }

    if (field.type === "password") {
      const value = String(raw ?? "");
      if (!value) {
        if (!existing && field.requiredOnCreate) {
          back(`/admin/${resource}/baru`, "Kata sandi wajib diisi.", "err");
        }
        continue;
      }
      if (value.length < 8) back(`/admin/${resource}${id ? `/${id}/edit` : "/baru"}`, "Kata sandi minimal 8 karakter.", "err");
      data[field.key] = await bcrypt.hash(value, 10);
      continue;
    }

    let value = raw === null ? "" : String(raw).trim();

    if (field.autoFrom && !value && data[field.autoFrom]) {
      value = slugify(String(data[field.autoFrom]));
    }
    if (field.autoFrom && !value && existing) {
      value = String(existing[field.key] || "") || slugify(String(existing[field.autoFrom] || ""));
    }

    if (field.type === "number") {
      data[field.key] = value === "" ? (field.required ? 0 : null) : Number(value);
    } else if (field.type === "datetime") {
      data[field.key] = toDateTime(value);
    } else if (field.type === "time") {
      data[field.key] = value || null;
    } else {
      data[field.key] = value === "" ? (field.required ? "" : null) : value;
    }

    if (field.required && (data[field.key] === "" || data[field.key] === null)) {
      back(`/admin/${resource}${id ? `/${id}/edit` : "/baru"}`, `${field.label} wajib diisi.`, "err");
    }

    if (field.unique && data[field.key]) {
      const count = await scalar<number>(
        `SELECT COUNT(*)::int FROM "${config.table}" WHERE "${field.key}" = $1 AND id <> $2`,
        [data[field.key], id]
      );
      if (Number(count) > 0) {
        back(`/admin/${resource}${id ? `/${id}/edit` : "/baru"}`, `${field.label} sudah digunakan.`, "err");
      }
    }
  }

  if (resource === "rute") {
    if (data.origin) data.origin_slug = slugify(String(data.origin));
    if (data.destination) data.destination_slug = slugify(String(data.destination));
  }
  if (resource === "blog") {
    if (data.status === "published" && !data.published_at) data.published_at = toDateTime(nowISO());
  }

  let message: string;
  try {
    if (existing) {
      if (config.updatedAt) data.updated_at = nowISO();
      await update(config.table, id, data);
      await log(`${resource}_updated`, `Memperbarui ${config.singular} #${id}`);
      message = `${config.singular} berhasil diperbarui.`;
    } else {
      if (config.createdAt) data.created_at = nowISO();
      if (config.updatedAt) data.updated_at = nowISO();
      await insert(config.table, data);
      await log(`${resource}_created`, `Menambah ${config.singular} baru`);
      message = `${config.singular} berhasil ditambahkan.`;
    }
  } catch (error: any) {
    console.error("crud_save_failed", resource, error);
    const detail = String(error?.message || "");
    const friendly = detail.includes("duplicate key")
      ? "Data dengan nilai unik tersebut sudah ada."
      : "Gagal menyimpan data. Periksa kembali isian Anda.";
    back(`/admin/${resource}${id ? `/${id}/edit` : "/baru"}`, friendly, "err");
  }
  back(`/admin/${resource}`, message);
}

export async function crudDeleteAction(fd: FormData): Promise<void> {
  const session = await requireAdmin();
  const resource = str(fd, "resource");
  const config = RESOURCES[resource];
  if (!config) back("/admin", "Resource tidak ditemukan.", "err");
  if (config.superadminOnly && session.role !== "superadmin") {
    back("/admin", "Anda tidak memiliki akses ke resource ini.", "err");
  }

  const id = Number(fd.get("id") || 0);
  if (resource === "akun" && id === session.id) {
    back(`/admin/${resource}`, "Anda tidak dapat menghapus akun yang sedang digunakan.", "err");
  }

  try {
    await q(`DELETE FROM "${config.table}" WHERE id = $1`, [id]);
  } catch {
    back(
      `/admin/${resource}`,
      "Data tidak dapat dihapus karena masih dipakai data lain (mis. jadwal atau reservasi).",
      "err"
    );
  }
  await log(`${resource}_deleted`, `Menghapus ${config.singular} #${id}`);
  back(`/admin/${resource}`, `${config.singular} berhasil dihapus.`);
}
