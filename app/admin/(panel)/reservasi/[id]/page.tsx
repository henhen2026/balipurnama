import { notFound } from "next/navigation";
import Icon from "@/components/Icon";
import StatusBadge from "@/components/StatusBadge";
import Flash from "@/components/Flash";
import { q, one } from "@/lib/db";
import { bookingStatusAction } from "@/app/actions/admin";
import { rupiah, tanggal, tanggalWaktu, waLink } from "@/lib/utils";

export const dynamic = "force-dynamic";

export default async function AdminBookingDetailPage({
  params,
  searchParams,
}: {
  params: Promise<{ id: string }>;
  searchParams: Promise<Record<string, string | string[] | undefined>>;
}) {
  const { id } = await params;
  const sp = await searchParams;
  const get = (key: string) => {
    const v = sp[key];
    return String((Array.isArray(v) ? v[0] : v) || "");
  };
  const booking = await one<any>(
    `SELECT b.*, s.departure_time, s.arrival_time, r.origin, r.destination, r.distance_km,
            c.name AS class_name, f.name AS fleet_name, f.plate_number, cu.created_at AS customer_since
     FROM bookings b
     JOIN schedules s ON s.id = b.schedule_id
     JOIN routes r ON r.id = s.route_id
     JOIN classes c ON c.id = s.class_id
     JOIN fleets f ON f.id = s.fleet_id
     LEFT JOIN customers cu ON cu.id = b.customer_id
     WHERE b.id = $1`,
    [Number(id)]
  );
  if (!booking) notFound();

  const payments = await q<any>(
    `SELECT p.*, a.name AS verifier FROM payments p LEFT JOIN admins a ON a.id = p.verified_by
     WHERE p.reference_type = 'booking' AND p.reference_id = $1 ORDER BY p.id DESC`,
    [Number(id)]
  );
  const isClosed = ["cancelled", "expired", "completed"].includes(booking.status);
  const waMessage = `Halo ${booking.passenger_name}, kami dari Bali Purnama 99.\n\nKode reservasi: ${booking.code}\nRute: ${booking.origin} → ${booking.destination}\nTanggal: ${tanggal(booking.travel_date, true)} pukul ${String(booking.departure_time).slice(0, 5)}\nKursi: ${booking.seat_numbers}\nTotal: ${rupiah(booking.total)}\n\nTerima kasih.`;

  return (
    <>
      <Flash message={get("ok")} type="success" />
      <Flash message={get("err")} type="error" />

      <div className="page-head">
        <div>
          <a className="link-arrow" href="/admin/reservasi" style={{ marginBottom: 8 }}>
            <Icon name="chevron-left" /> Semua reservasi
          </a>
          <h1 style={{ fontSize: "1.35rem" }}>{booking.code}</h1>
          <p>
            {booking.passenger_name} · dibuat {tanggalWaktu(booking.created_at)}
          </p>
        </div>
        <div className="page-head__actions">
          <StatusBadge status={booking.status} />
          <StatusBadge status={booking.payment_status} />
          <a
            className="btn btn--outline btn--sm"
            href={waLink(waMessage, booking.passenger_phone)}
            target="_blank"
            rel="noopener"
          >
            <Icon name="whatsapp" /> WhatsApp
          </a>
          <button className="btn btn--outline btn--sm" type="button" data-print>
            <Icon name="print" /> Cetak
          </button>
        </div>
      </div>

      <div className="detail-grid">
        <div>
          <div className="panel">
            <div className="panel__head">
              <h2>Detail perjalanan</h2>
            </div>
            <div className="panel__body">
              <div className="detail-list">
                <div className="detail-row">
                  <span>Rute</span>
                  <strong>
                    {booking.origin} → {booking.destination}
                  </strong>
                </div>
                <div className="detail-row">
                  <span>Tanggal</span>
                  <strong>{tanggal(booking.travel_date, true)}</strong>
                </div>
                <div className="detail-row">
                  <span>Jam berangkat</span>
                  <strong>
                    {String(booking.departure_time).slice(0, 5)}
                    {booking.arrival_time ? ` · tiba ± ${String(booking.arrival_time).slice(0, 5)}` : ""}
                  </strong>
                </div>
                <div className="detail-row">
                  <span>Kelas</span>
                  <strong>{booking.class_name}</strong>
                </div>
                <div className="detail-row">
                  <span>Armada</span>
                  <strong>
                    {booking.fleet_name} ({booking.plate_number})
                  </strong>
                </div>
                <div className="detail-row">
                  <span>Kursi</span>
                  <strong>
                    {booking.seat_numbers} · {booking.seats_count} kursi
                  </strong>
                </div>
                <div className="detail-row">
                  <span>Harga / kursi</span>
                  <strong>{rupiah(booking.price_per_seat)}</strong>
                </div>
                <div className="detail-row">
                  <span>Total</span>
                  <strong>{rupiah(booking.total)}</strong>
                </div>
              </div>
            </div>
          </div>

          <div className="panel">
            <div className="panel__head">
              <h2>Data penumpang</h2>
            </div>
            <div className="panel__body">
              <div className="detail-list">
                <div className="detail-row">
                  <span>Nama</span>
                  <strong>{booking.passenger_name}</strong>
                </div>
                <div className="detail-row">
                  <span>Telepon / WhatsApp</span>
                  <strong>{booking.passenger_phone}</strong>
                </div>
                <div className="detail-row">
                  <span>Email</span>
                  <strong>{booking.passenger_email || "-"}</strong>
                </div>
                <div className="detail-row">
                  <span>Pelanggan sejak</span>
                  <strong>{booking.customer_since ? tanggal(booking.customer_since) : "-"}</strong>
                </div>
                <div className="detail-row">
                  <span>Penjemputan</span>
                  <strong style={{ maxWidth: "60%" }}>{booking.pickup_address || "-"}</strong>
                </div>
                <div className="detail-row">
                  <span>Pengantaran</span>
                  <strong style={{ maxWidth: "60%" }}>{booking.dropoff_address || "-"}</strong>
                </div>
                <div className="detail-row">
                  <span>Catatan</span>
                  <strong style={{ maxWidth: "60%" }}>{booking.notes || "-"}</strong>
                </div>
              </div>
            </div>
          </div>

          <div className="panel">
            <div className="panel__head">
              <div>
                <h2>Riwayat pembayaran</h2>
                <p>{payments.length} entri</p>
              </div>
            </div>
            <div className="panel__body panel__body--flush">
              <div className="table-wrap">
                <table className="data-table">
                  <thead>
                    <tr>
                      <th>Tanggal</th>
                      <th>Pembayar</th>
                      <th>Jumlah</th>
                      <th>Metode</th>
                      <th>Status</th>
                      <th />
                    </tr>
                  </thead>
                  <tbody>
                    {!payments.length ? (
                      <tr>
                        <td colSpan={6}>
                          <div className="empty-state" style={{ padding: 26 }}>
                            <p>Belum ada pembayaran dikirim.</p>
                          </div>
                        </td>
                      </tr>
                    ) : null}
                    {payments.map((payment) => (
                      <tr key={payment.id}>
                        <td>{tanggalWaktu(payment.created_at)}</td>
                        <td>
                          {payment.payer_name}
                          <span className="cell-sub">{payment.payer_phone}</span>
                        </td>
                        <td>
                          <strong>{rupiah(payment.amount)}</strong>
                        </td>
                        <td>{String(payment.method).charAt(0).toUpperCase() + String(payment.method).slice(1)}</td>
                        <td>
                          <StatusBadge status={payment.status} />
                          {payment.verifier ? <span className="cell-sub">oleh {payment.verifier}</span> : null}
                        </td>
                        <td style={{ textAlign: "right" }}>
                          <a className="icon-btn" href={`/admin/pembayaran/${payment.id}`} aria-label="Tinjau">
                            <Icon name="eye" />
                          </a>
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <div>
          <div className="panel">
            <div className="panel__head">
              <h2>Tindakan</h2>
            </div>
            <div className="panel__body">
              <div className="action-stack">
                {booking.status === "pending" ? (
                  <form action={bookingStatusAction}>
                    <input type="hidden" name="id" value={booking.id} />
                    <input type="hidden" name="action" value="confirm" />
                    <button className="btn btn--teal btn--block" type="submit">
                      <Icon name="check" /> Konfirmasi Reservasi
                    </button>
                  </form>
                ) : null}
                {booking.payment_status !== "paid" ? (
                  <form action={bookingStatusAction}>
                    <input type="hidden" name="id" value={booking.id} />
                    <input type="hidden" name="action" value="mark_paid" />
                    <button className="btn btn--outline btn--block" type="submit">
                      <Icon name="wallet" /> Tandai Sudah Dibayar
                    </button>
                  </form>
                ) : null}
                {booking.status === "confirmed" ? (
                  <form action={bookingStatusAction}>
                    <input type="hidden" name="id" value={booking.id} />
                    <input type="hidden" name="action" value="complete" />
                    <button className="btn btn--outline btn--block" type="submit">
                      <Icon name="check" /> Tandai Selesai
                    </button>
                  </form>
                ) : null}
                {!isClosed ? (
                  <>
                    <form
                      action={bookingStatusAction}
                      data-confirm="Batalkan reservasi ini? Kursi akan dilepas kembali."
                    >
                      <input type="hidden" name="id" value={booking.id} />
                      <input type="hidden" name="action" value="cancel" />
                      <button className="btn btn--danger btn--block" type="submit">
                        <Icon name="x" /> Batalkan Reservasi
                      </button>
                    </form>
                    <form
                      action={bookingStatusAction}
                      data-confirm="Tandai reservasi ini kedaluwarsa? Kursi akan dilepas."
                    >
                      <input type="hidden" name="id" value={booking.id} />
                      <input type="hidden" name="action" value="expire" />
                      <button className="btn btn--outline btn--block" type="submit">
                        <Icon name="clock" /> Tandai Kedaluwarsa
                      </button>
                    </form>
                  </>
                ) : null}
                {booking.payment_status === "paid" ? (
                  <form action={bookingStatusAction} data-confirm="Batalkan dan tandai dana dikembalikan?">
                    <input type="hidden" name="id" value={booking.id} />
                    <input type="hidden" name="action" value="refund" />
                    <button className="btn btn--outline btn--block" type="submit">
                      <Icon name="bank" /> Batalkan &amp; Refund
                    </button>
                  </form>
                ) : null}
              </div>
            </div>
          </div>

          <div className="panel">
            <div className="panel__head">
              <h2>Ringkasan</h2>
            </div>
            <div className="panel__body">
              <div className="detail-list">
                <div className="detail-row">
                  <span>Kode</span>
                  <strong className="cell-mono">{booking.code}</strong>
                </div>
                <div className="detail-row">
                  <span>Status</span>
                  <strong>
                    <StatusBadge status={booking.status} />
                  </strong>
                </div>
                <div className="detail-row">
                  <span>Pembayaran</span>
                  <strong>
                    <StatusBadge status={booking.payment_status} />
                  </strong>
                </div>
                <div className="detail-row">
                  <span>Total</span>
                  <strong>{rupiah(booking.total)}</strong>
                </div>
                <div className="detail-row">
                  <span>Dibuat</span>
                  <strong>{tanggalWaktu(booking.created_at)}</strong>
                </div>
                <div className="detail-row">
                  <span>Diperbarui</span>
                  <strong>{tanggalWaktu(booking.updated_at)}</strong>
                </div>
              </div>
              <div className="notice-box" style={{ marginTop: 16, fontSize: ".78rem" }}>
                Menandai reservasi sebagai dibatalkan atau kedaluwarsa akan melepaskan kursi sehingga
                dapat dipesan pelanggan lain.
              </div>
            </div>
          </div>
        </div>
      </div>
    </>
  );
}
