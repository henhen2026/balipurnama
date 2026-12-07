"use server";

import { redirect } from "next/navigation";
import { insert, one, q, scalar, update } from "@/lib/db";
import { getSettings } from "@/lib/settings";
import { findPaymentReference, findSchedule, getBookedSeats } from "@/lib/data";
import { isEmail, isPhone, normalizePhone, parseSeats, generateCode, todayISO } from "@/lib/utils";
import { saveUpload } from "@/lib/upload";

export type ActionState = {
  ok?: boolean;
  message?: string;
  errors?: Record<string, string>;
  values?: Record<string, string>;
};

function valuesOf(fd: FormData): Record<string, string> {
  const out: Record<string, string> = {};
  fd.forEach((value, key) => {
    if (typeof value === "string" && key !== "proof") out[key] = value;
  });
  return out;
}

/* ------------------------------------------------------------------ contact */
export async function contactAction(_prev: ActionState, fd: FormData): Promise<ActionState> {
  const values = valuesOf(fd);
  if (String(fd.get("website") || "")) {
    return { ok: true, message: "Pesan Anda telah kami terima." };
  }
  const errors: Record<string, string> = {};
  const name = String(fd.get("name") || "").trim();
  const email = String(fd.get("email") || "").trim();
  const phone = String(fd.get("phone") || "").trim();
  const subject = String(fd.get("subject") || "").trim();
  const message = String(fd.get("message") || "").trim();

  if (!name) errors.name = "Nama wajib diisi.";
  if (!email || !isEmail(email)) errors.email = "Email tidak valid.";
  if (!phone || !isPhone(phone)) errors.phone = "Nomor WhatsApp tidak valid.";
  if (!subject) errors.subject = "Subjek wajib diisi.";
  if (!message) errors.message = "Pesan wajib diisi.";
  if (Object.keys(errors).length) return { errors, values };

  await insert("messages", {
    name, email, phone: normalizePhone(phone), subject, message,
    status: "new", created_at: new Date().toISOString(),
  });
  redirect("/kontak?ok=1");
}

/* ------------------------------------------------------------------ booking */
export async function bookingAction(_prev: ActionState, fd: FormData): Promise<ActionState> {
  const values = valuesOf(fd);
  const scheduleId = Number(fd.get("schedule_id") || 0);
  const date = String(fd.get("travel_date") || "");
  const seats = parseSeats(String(fd.get("seats") || ""));
  const schedule = scheduleId ? await findSchedule(scheduleId) : null;

  if (!schedule || !date || date < todayISO() || seats.length === 0) {
    return { errors: { form: "Data pemesanan tidak valid atau sudah kedaluwarsa." }, values };
  }
  if (seats.length > 10) {
    return { errors: { form: "Maksimal 10 kursi dalam satu pemesanan." }, values };
  }
  for (const seat of seats) {
    if (Number(seat) < 1 || Number(seat) > Number(schedule.capacity)) {
      return { errors: { form: "Nomor kursi tidak valid." }, values };
    }
  }

  const name = String(fd.get("passenger_name") || "").trim();
  const phoneRaw = String(fd.get("passenger_phone") || "").trim();
  const email = String(fd.get("passenger_email") || "").trim();
  const pickup = String(fd.get("pickup_address") || "").trim();
  const dropoff = String(fd.get("dropoff_address") || "").trim();
  const notes = String(fd.get("notes") || "").trim();

  const errors: Record<string, string> = {};
  if (!name) errors.passenger_name = "Nama penumpang wajib diisi.";
  if (!phoneRaw || !isPhone(phoneRaw)) errors.passenger_phone = "Nomor WhatsApp tidak valid.";
  if (email && !isEmail(email)) errors.passenger_email = "Email tidak valid.";
  if (!pickup) errors.pickup_address = "Alamat penjemputan wajib diisi.";
  if (!dropoff) errors.dropoff_address = "Alamat pengantaran wajib diisi.";
  if (!fd.get("agree")) errors.agree = "Anda harus menyetujui syarat dan ketentuan.";
  if (Object.keys(errors).length) return { errors, values };

  const taken = await getBookedSeats(scheduleId, date);
  const conflict = seats.filter((s) => taken.includes(s));
  if (conflict.length) {
    return { errors: { form: `Kursi ${conflict.join(", ")} baru saja dipesan orang lain. Silakan pilih kursi lain.` }, values };
  }

  const settings = await getSettings();
  const phone = normalizePhone(phoneRaw);
  const price = Number(schedule.price);
  const total = price * seats.length;

  let customer = await one<any>("SELECT id FROM customers WHERE phone = $1", [phone]);
  let customerId: number;
  if (customer) {
    customerId = Number(customer.id);
    await update("customers", customerId, { name, email: email || null, address: pickup });
  } else {
    customerId = await insert("customers", { name, phone, email, address: pickup, created_at: new Date().toISOString() });
  }

  let code = generateCode(settings.invoice_prefix || "BP");
  for (let i = 0; i < 8; i++) {
    const exists = await scalar<number>("SELECT COUNT(*)::int FROM bookings WHERE code = $1", [code]);
    if (!exists) break;
    code = generateCode(settings.invoice_prefix || "BP");
  }

  let bookingId: number;
  try {
    bookingId = await insert("bookings", {
      code, customer_id: customerId, schedule_id: scheduleId, travel_date: date,
      passenger_name: name, passenger_phone: phone, passenger_email: email || null,
      pickup_address: pickup, dropoff_address: dropoff, seats_count: seats.length,
      seat_numbers: seats.join(","), price_per_seat: price, subtotal: total, total,
      status: "pending", payment_status: "unpaid", notes: notes || null,
      created_at: new Date().toISOString(), updated_at: new Date().toISOString(),
    });
  } catch {
    return { errors: { form: "Kursi yang Anda pilih baru saja dipesan. Silakan pilih kursi lain." }, values };
  }

  try {
    for (const seat of seats) {
      await insert("booking_seats", {
        booking_id: bookingId, schedule_id: scheduleId, travel_date: date, seat_number: seat,
      });
    }
  } catch {
    // Roll back the booking if a seat was taken concurrently.
    await q("DELETE FROM bookings WHERE id = $1", [bookingId]);
    return { errors: { form: "Kursi yang Anda pilih baru saja dipesan. Silakan pilih kursi lain." }, values };
  }

  await q("INSERT INTO activity_logs (action, details, created_at) VALUES ($1,$2,$3)", [
    "booking_created", `Reservasi baru ${code}`, new Date().toISOString(),
  ]);
  redirect(`/reservasi/sukses/${encodeURIComponent(code)}`);
}

/* ------------------------------------------------------------------ shipment */
export async function shipmentAction(_prev: ActionState, fd: FormData): Promise<ActionState> {
  const values = valuesOf(fd);
  const routeId = Number(fd.get("route_id") || 0);
  const senderName = String(fd.get("sender_name") || "").trim();
  const senderPhone = String(fd.get("sender_phone") || "").trim();
  const senderAddress = String(fd.get("sender_address") || "").trim();
  const receiverName = String(fd.get("receiver_name") || "").trim();
  const receiverPhone = String(fd.get("receiver_phone") || "").trim();
  const receiverAddress = String(fd.get("receiver_address") || "").trim();
  const item = String(fd.get("item_description") || "").trim();
  const weight = Number(fd.get("weight_kg") || 0);
  const service = String(fd.get("service") || "reguler");
  const declared = Number(fd.get("declared_value") || 0);
  const notes = String(fd.get("notes") || "").trim();

  const errors: Record<string, string> = {};
  if (!routeId) errors.route_id = "Rute pengiriman wajib dipilih.";
  if (!senderName) errors.sender_name = "Nama pengirim wajib diisi.";
  if (!senderPhone || !isPhone(senderPhone)) errors.sender_phone = "Telepon pengirim tidak valid.";
  if (!senderAddress) errors.sender_address = "Alamat pengirim wajib diisi.";
  if (!receiverName) errors.receiver_name = "Nama penerima wajib diisi.";
  if (!receiverPhone || !isPhone(receiverPhone)) errors.receiver_phone = "Telepon penerima tidak valid.";
  if (!receiverAddress) errors.receiver_address = "Alamat penerima wajib diisi.";
  if (!item) errors.item_description = "Deskripsi barang wajib diisi.";
  if (!weight || weight < 0.1 || weight > 100) errors.weight_kg = "Berat paket antara 0,1–100 kg.";
  if (!["reguler", "express"].includes(service)) errors.service = "Layanan tidak valid.";
  if (Object.keys(errors).length) return { errors, values };

  const route = await one<any>(
    `SELECT r.*, p.base_price, p.price_per_kg, p.min_weight, p.estimated_days
     FROM routes r JOIN package_rates p ON p.route_id = r.id AND p.is_active = true
     WHERE r.id = $1 AND r.is_active = true`,
    [routeId]
  );
  if (!route) return { errors: { form: "Rute pengiriman tidak tersedia." }, values };

  const settings = await getSettings();
  const finalWeight = Math.max(weight, Number(route.min_weight || 1));
  const multiplier = service === "express" ? 1.5 : 1;
  const raw = (Number(route.base_price) + Number(route.price_per_kg) * finalWeight) * multiplier;
  const cost = Math.max(5000, Math.ceil(raw / 500) * 500);

  let code = generateCode(settings.tracking_prefix || "BPE");
  for (let i = 0; i < 8; i++) {
    const exists = await scalar<number>("SELECT COUNT(*)::int FROM shipments WHERE tracking_code = $1", [code]);
    if (!exists) break;
    code = generateCode(settings.tracking_prefix || "BPE");
  }

  const now = new Date().toISOString();
  const shipmentId = await insert("shipments", {
    tracking_code: code, route_id: routeId,
    sender_name: senderName, sender_phone: normalizePhone(senderPhone), sender_address: senderAddress,
    receiver_name: receiverName, receiver_phone: normalizePhone(receiverPhone), receiver_address: receiverAddress,
    item_description: item, weight_kg: finalWeight, service,
    declared_value: declared || 0, cost, status: "received", payment_status: "unpaid",
    notes: notes || null, created_at: now, updated_at: now,
  });
  await insert("shipment_events", {
    shipment_id: shipmentId, status: "received", location: route.origin,
    description: `Paket diterima di kantor ${route.origin}. Paket akan segera diproses.`,
    occurred_at: now, created_by: null, created_at: now,
  });
  await q("INSERT INTO activity_logs (action, details, created_at) VALUES ($1,$2,$3)", [
    "shipment_created", `Pengiriman baru ${code}`, now,
  ]);
  redirect(`/kirim-paket/sukses/${encodeURIComponent(code)}`);
}

/* ------------------------------------------------------------------ payment */
export async function paymentAction(_prev: ActionState, fd: FormData): Promise<ActionState> {
  const values = valuesOf(fd);
  const code = String(fd.get("code") || "").trim().toUpperCase();
  const payerName = String(fd.get("payer_name") || "").trim();
  const payerPhone = String(fd.get("payer_phone") || "").trim();
  const amount = Number(fd.get("amount") || 0);
  const method = String(fd.get("method") || "transfer");
  const note = String(fd.get("note") || "").trim();

  const errors: Record<string, string> = {};
  if (!code) errors.code = "Kode reservasi / resi wajib diisi.";
  if (!payerName) errors.payer_name = "Nama pemilik rekening wajib diisi.";
  if (!payerPhone || !isPhone(payerPhone)) errors.payer_phone = "Nomor WhatsApp tidak valid.";
  if (!amount || amount < 1) errors.amount = "Jumlah transfer tidak valid.";
  if (!["transfer", "ewallet", "cash"].includes(method)) errors.method = "Metode tidak valid.";
  if (Object.keys(errors).length) return { errors, values };

  const reference = await findPaymentReference(code);
  if (!reference) {
    return { errors: { code: "Kode reservasi atau resi tidak ditemukan. Periksa kembali kode Anda." }, values };
  }

  const pending = await scalar<number>(
    "SELECT COUNT(*)::int FROM payments WHERE reference_type = $1 AND reference_id = $2 AND status = 'waiting'",
    [reference.type, reference.id]
  );
  if (pending) redirect(`/konfirmasi-pembayaran/sukses?code=${encodeURIComponent(code)}`);

  const proof = fd.get("proof") as File | null;
  let proofPath: string | null = null;
  if (method !== "cash" || (proof && proof.size > 0)) {
    const upload = await saveUpload(proof, "proofs");
    if (!upload.ok) {
      return { errors: { proof: upload.error || "Bukti pembayaran wajib diunggah." }, values };
    }
    proofPath = upload.path || null;
  }

  const now = new Date().toISOString();
  await insert("payments", {
    reference_type: reference.type, reference_id: reference.id, reference_code: reference.code,
    payer_name: payerName, payer_phone: normalizePhone(payerPhone), amount,
    method, proof_file: proofPath, status: "waiting", admin_note: note || null, created_at: now,
  });
  if (reference.type === "booking") {
    await update("bookings", reference.id, { payment_status: "waiting", updated_at: now });
  } else {
    await update("shipments", reference.id, { payment_status: "waiting", updated_at: now });
  }
  await q("INSERT INTO activity_logs (action, details, created_at) VALUES ($1,$2,$3)", [
    "payment_submitted", `Konfirmasi pembayaran untuk ${reference.code}`, now,
  ]);
  redirect(`/konfirmasi-pembayaran/sukses?code=${encodeURIComponent(reference.code)}`);
}
