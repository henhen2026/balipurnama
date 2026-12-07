import Icon from "@/components/Icon";
import StatusBadge from "@/components/StatusBadge";
import Pagination from "@/components/admin/Pagination";
import Flash from "@/components/Flash";
import { q, scalar } from "@/lib/db";
import { rupiah, tanggal } from "@/lib/utils";

export const dynamic = "force-dynamic";

const STATUS_OPTIONS: [string, string][] = [
  ["", "Semua status"],
  ["pending", "Menunggu"],
  ["confirmed", "Terkonfirmasi"],
  ["completed", "Selesai"],
  ["cancelled", "Dibatalkan"],
  ["expired", "Kedaluwarsa"],
];
const PAYMENT_OPTIONS: [string, string][] = [
  ["", "Semua pembayaran"],
  ["unpaid", "Belum dibayar"],
  ["waiting", "Menunggu verifikasi"],
  ["paid", "Lunas"],
  ["refunded", "Dikembalikan"],
];

export default async function AdminBookingsPage({
  searchParams,
}: {
  searchParams: Promise<Record<string, string | string[] | undefined>>;
}) {
  const sp = await searchParams;
  const get = (key: string) => {
    const v = sp[key];
    return String((Array.isArray(v) ? v[0] : v) || "").trim();
  };
  const msg = get("ok");
  const err = get("err");
  const search = get("q");
  const status = get("status");
  const payment = get("payment");
  const date = get("date");
  const pageParam = Number(get("page") || 1) || 1;

  const where: string[] = ["1=1"];
  const params: any[] = [];
  if (search) {
    params.push(`%${search}%`, `%${search}%`, `%${search}%`);
    where.push(`(b.code ILIKE $${params.length - 2} OR b.passenger_name ILIKE $${params.length - 1} OR b.passenger_phone ILIKE $${params.length})`);
  }
  if (["pending", "confirmed", "completed", "cancelled", "expired"].includes(status)) {
    params.push(status);
    where.push(`b.status = $${params.length}`);
  }
  if (["unpaid", "waiting", "paid", "refunded"].includes(payment)) {
    params.push(payment);
    where.push(`b.payment_status = $${params.length}`);
  }
  if (/^\d{4}-\d{2}-\d{2}$/.test(date)) {
    params.push(date);
    where.push(`b.travel_date = $${params.length}`);
  }
  const whereSql = where.join(" AND ");

  const total = Number(
    (await scalar<number>(`SELECT COUNT(*)::int FROM bookings b WHERE ${whereSql}`, params)) || 0
  );
  const perPage = 20;
  const pages = Math.max(1, Math.ceil(total / perPage));
  const page = Math.max(1, Math.min(pages, pageParam));

  const bookings = await q<any>(
    `SELECT b.*, r.origin, r.destination, c.name AS class_name, s.departure_time, f.name AS fleet_name
     FROM bookings b
     JOIN schedules s ON s.id = b.schedule_id
     JOIN routes r ON r.id = s.route_id
     JOIN classes c ON c.id = s.class_id
     JOIN fleets f ON f.id = s.fleet_id
     WHERE ${whereSql}
     ORDER BY b.id DESC LIMIT ${perPage} OFFSET ${(page - 1) * perPage}`,
    params
  );

  const keep: Record<string, string> = {};
  if (search) keep.q = search;
  if (status) keep.status = status;
  if (payment) keep.payment = payment;
  if (date) keep.date = date;

  return (
    <>
      <Flash message={msg} type="success" />
      <Flash message={err} type="error" />

      <div className="page-head">
        <div>
          <h1>Reservasi tiket</h1>
          <p>{total.toLocaleString("id-ID")} reservasi ditemukan.</p>
        </div>
      </div>

      <div className="panel">
        <div className="panel__body">
          <form className="filter-bar" action="/admin/reservasi" method="get">
            <div className="field field--grow">
              <label htmlFor="f-q">Cari</label>
              <input
                className="input"
                type="text"
                id="f-q"
                name="q"
                defaultValue={search}
                placeholder="Kode, nama, atau nomor telepon"
              />
            </div>
            <div className="field">
              <label htmlFor="f-status">Status</label>
              <select className="select" id="f-status" name="status" defaultValue={status}>
                {STATUS_OPTIONS.map(([value, label]) => (
                  <option key={value} value={value}>
                    {label}
                  </option>
                ))}
              </select>
            </div>
            <div className="field">
              <label htmlFor="f-payment">Pembayaran</label>
              <select className="select" id="f-payment" name="payment" defaultValue={payment}>
                {PAYMENT_OPTIONS.map(([value, label]) => (
                  <option key={value} value={value}>
                    {label}
                  </option>
                ))}
              </select>
            </div>
            <div className="field">
              <label htmlFor="f-date">Tanggal</label>
              <input className="input" type="date" id="f-date" name="date" defaultValue={date} />
            </div>
            <button className="btn btn--primary" type="submit">
              <Icon name="filter" /> Filter
            </button>
            {search || status || payment || date ? (
              <a className="btn btn--outline" href="/admin/reservasi">
                Reset
              </a>
            ) : null}
          </form>
        </div>
      </div>

      <div className="panel" style={{ marginTop: 20 }}>
        <div className="panel__body panel__body--flush">
          <div className="table-wrap">
            <table className="data-table">
              <thead>
                <tr>
                  <th>Kode / Pelanggan</th>
                  <th>Rute &amp; jadwal</th>
                  <th>Kursi</th>
                  <th>Total</th>
                  <th>Status</th>
                  <th>Dibuat</th>
                  <th />
                </tr>
              </thead>
              <tbody>
                {!bookings.length ? (
                  <tr>
                    <td colSpan={7}>
                      <div className="empty-state">
                        <p>Tidak ada reservasi yang sesuai filter.</p>
                      </div>
                    </td>
                  </tr>
                ) : null}
                {bookings.map((booking) => (
                  <tr key={booking.id}>
                    <td>
                      <strong className="cell-mono">{booking.code}</strong>
                      <span className="cell-sub">
                        {booking.passenger_name} · {booking.passenger_phone}
                      </span>
                    </td>
                    <td>
                      {booking.origin} → {booking.destination}
                      <span className="cell-sub">
                        {tanggal(booking.travel_date, true)} ·{" "}
                        {String(booking.departure_time).slice(0, 5)} · {booking.class_name}
                      </span>
                    </td>
                    <td>
                      {booking.seats_count}
                      <span className="cell-sub">{booking.seat_numbers}</span>
                    </td>
                    <td>
                      <strong>{rupiah(booking.total)}</strong>
                    </td>
                    <td>
                      <StatusBadge status={booking.status} />
                      <span className="cell-sub">
                        <StatusBadge status={booking.payment_status} />
                      </span>
                    </td>
                    <td>{tanggal(booking.created_at)}</td>
                    <td style={{ textAlign: "right" }}>
                      <a className="icon-btn" href={`/admin/reservasi/${booking.id}`} aria-label="Detail reservasi">
                        <Icon name="eye" />
                      </a>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
          <Pagination page={page} pages={pages} path="/admin/reservasi" params={keep} />
        </div>
      </div>
    </>
  );
}
