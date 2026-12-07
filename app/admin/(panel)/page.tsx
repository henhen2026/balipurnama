import Icon from "@/components/Icon";
import StatusBadge from "@/components/StatusBadge";
import Flash from "@/components/Flash";
import { q, scalar } from "@/lib/db";
import { rupiah, tanggal } from "@/lib/utils";

export const dynamic = "force-dynamic";

const MONTH_LABEL = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];

export default async function AdminDashboardPage({
  searchParams,
}: {
  searchParams: Promise<Record<string, string | string[] | undefined>>;
}) {
  const params = await searchParams;
  const msg = Array.isArray(params.ok) ? params.ok[0] : params.ok;
  const err = Array.isArray(params.err) ? params.err[0] : params.err;

  const today = new Date().toISOString().slice(0, 10);
  const monthStart = today.slice(0, 7) + "-01 00:00:00";

  const [todayBookings, pendingPayments, activeShipments, revenueMonth, totalBookings, totalShipments, newMessages] =
    await Promise.all([
      scalar<number>("SELECT COUNT(*)::int FROM bookings WHERE travel_date = $1", [today]),
      scalar<number>("SELECT COUNT(*)::int FROM payments WHERE status = 'waiting'"),
      scalar<number>("SELECT COUNT(*)::int FROM shipments WHERE status NOT IN ('delivered','cancelled')"),
      scalar<number>("SELECT COALESCE(SUM(total),0)::int FROM bookings WHERE payment_status = 'paid' AND created_at >= $1", [monthStart]),
      scalar<number>("SELECT COUNT(*)::int FROM bookings"),
      scalar<number>("SELECT COUNT(*)::int FROM shipments"),
      scalar<number>("SELECT COUNT(*)::int FROM messages WHERE status = 'new'"),
    ]);

  const recentBookings = await q<any>(
    `SELECT b.*, r.origin, r.destination, c.name AS class_name, s.departure_time
     FROM bookings b
     JOIN schedules s ON s.id = b.schedule_id
     JOIN routes r ON r.id = s.route_id
     JOIN classes c ON c.id = s.class_id
     ORDER BY b.id DESC LIMIT 8`
  );
  const pending = await q<any>("SELECT * FROM payments WHERE status = 'waiting' ORDER BY id DESC LIMIT 6");
  const shipments = await q<any>(
    `SELECT sh.*, r.origin, r.destination FROM shipments sh
     LEFT JOIN routes r ON r.id = sh.route_id
     WHERE sh.status NOT IN ('delivered','cancelled')
     ORDER BY sh.id DESC LIMIT 6`
  );

  const now = new Date();
  const chart: { key: string; label: string; value: number }[] = [];
  for (let i = 5; i >= 0; i--) {
    const d = new Date(now.getFullYear(), now.getMonth() - i, 1);
    const key = `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, "0")}`;
    chart.push({ key, label: `${MONTH_LABEL[d.getMonth()]} ${d.getFullYear()}`, value: 0 });
  }
  const revenueRows = await q<{ ym: string; total: number }>(
    `SELECT substr(created_at, 1, 7) AS ym, COALESCE(SUM(total),0)::int AS total
     FROM bookings WHERE payment_status = 'paid' GROUP BY substr(created_at, 1, 7)`
  );
  for (const row of revenueRows) {
    const item = chart.find((c) => c.key === row.ym);
    if (item) item.value = Number(row.total);
  }
  const maxRevenue = Math.max(1, ...chart.map((c) => c.value));

  const stat = [
    {
      label: "Reservasi Hari Ini",
      value: Number(todayBookings || 0).toLocaleString("id-ID"),
      meta: `Total ${Number(totalBookings || 0).toLocaleString("id-ID")} reservasi tercatat`,
      icon: "ticket",
      tone: "",
    },
    {
      label: "Menunggu Verifikasi",
      value: Number(pendingPayments || 0).toLocaleString("id-ID"),
      meta: "Bukti pembayaran perlu ditinjau",
      icon: "wallet",
      tone: "stat-card--gold",
    },
    {
      label: "Pengiriman Aktif",
      value: Number(activeShipments || 0).toLocaleString("id-ID"),
      meta: `Total ${Number(totalShipments || 0).toLocaleString("id-ID")} paket`,
      icon: "truck",
      tone: "stat-card--info",
    },
    {
      label: "Pendapatan Bulan Ini",
      value: rupiah(revenueMonth || 0),
      meta: "Dari reservasi berstatus lunas",
      icon: "bank",
      tone: "",
      small: true,
    },
  ];

  return (
    <>
      <Flash message={msg} type="success" />
      <Flash message={err} type="error" />

      <div className="page-head">
        <div>
          <h1>Ringkasan hari ini</h1>
          <p>{tanggal(today, true)} · Selamat datang kembali di dashboard Bali Purnama 99.</p>
        </div>
        <div className="page-head__actions">
          <a className="btn btn--outline btn--sm" href="/admin/reservasi">
            <Icon name="ticket" /> Reservasi
          </a>
          <a className="btn btn--primary btn--sm" href="/admin/pembayaran">
            <Icon name="wallet" /> Verifikasi Pembayaran
          </a>
        </div>
      </div>

      <div className="stat-grid">
        {stat.map((item) => (
          <div className={`stat-card ${item.tone}`} key={item.label}>
            <div className="stat-card__top">
              <span className="stat-card__label">{item.label}</span>
              <span className="stat-card__icon">
                <Icon name={item.icon} />
              </span>
            </div>
            <div className="stat-card__value" style={item.small ? { fontSize: "1.35rem" } : undefined}>
              {item.value}
            </div>
            <div className="stat-card__meta">{item.meta}</div>
          </div>
        ))}
      </div>

      <div className="panel-grid">
        <div className="panel">
          <div className="panel__head">
            <div>
              <h2>Reservasi terbaru</h2>
              <p>8 pemesanan terakhir yang masuk</p>
            </div>
            <a className="link-arrow" href="/admin/reservasi">
              Lihat semua <Icon name="arrow-right" />
            </a>
          </div>
          <div className="panel__body panel__body--flush">
            <div className="table-wrap">
              <table className="data-table">
                <thead>
                  <tr>
                    <th>Kode / Pelanggan</th>
                    <th>Rute</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th />
                  </tr>
                </thead>
                <tbody>
                  {!recentBookings.length ? (
                    <tr>
                      <td colSpan={6}>
                        <div className="empty-state" style={{ padding: 30 }}>
                          <p>Belum ada reservasi.</p>
                        </div>
                      </td>
                    </tr>
                  ) : null}
                  {recentBookings.map((booking) => (
                    <tr key={booking.id}>
                      <td>
                        <strong className="cell-mono">{booking.code}</strong>
                        <span className="cell-sub">{booking.passenger_name}</span>
                      </td>
                      <td>
                        {booking.origin} → {booking.destination}
                        <span className="cell-sub">
                          {booking.class_name} · {String(booking.departure_time).slice(0, 5)}
                        </span>
                      </td>
                      <td>{tanggal(booking.travel_date)}</td>
                      <td>
                        <strong>{rupiah(booking.total)}</strong>
                      </td>
                      <td>
                        <StatusBadge status={booking.status} />
                        <span className="cell-sub">
                          <StatusBadge status={booking.payment_status} />
                        </span>
                      </td>
                      <td style={{ textAlign: "right" }}>
                        <a className="icon-btn" href={`/admin/reservasi/${booking.id}`} aria-label="Detail">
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

        <div>
          <div className="panel">
            <div className="panel__head">
              <div>
                <h2>Pendapatan 6 bulan</h2>
                <p>Reservasi lunas</p>
              </div>
            </div>
            <div className="panel__body">
              <div className="chart-bars">
                {chart.map((item) => {
                  const height = Math.round((item.value / maxRevenue) * 100);
                  return (
                    <div className="chart-bar" title={`${item.label}: ${rupiah(item.value)}`} key={item.key}>
                      <span className="chart-bar__value">
                        {item.value > 0 ? Math.round(item.value / 1000).toLocaleString("id-ID") + "rb" : "—"}
                      </span>
                      <div className="chart-bar__fill" style={{ height: `${Math.max(4, height)}%` }} />
                      <span className="chart-bar__label">{item.label}</span>
                    </div>
                  );
                })}
              </div>
            </div>
          </div>

          <div className="panel">
            <div className="panel__head">
              <h2>Akses cepat</h2>
            </div>
            <div className="panel__body">
              <div className="quick-links">
                <a className="quick-link" href="/admin/jadwal">
                  <Icon name="clock" /> Jadwal
                </a>
                <a className="quick-link" href="/admin/tarif">
                  <Icon name="tag" /> Tarif
                </a>
                <a className="quick-link" href="/admin/armada">
                  <Icon name="truck" /> Armada
                </a>
                <a className="quick-link" href="/admin/blog">
                  <Icon name="edit" /> Artikel
                </a>
                <a className="quick-link" href="/admin/pesan">
                  <Icon name="message" /> Pesan ({Number(newMessages || 0)})
                </a>
                <a className="quick-link" href="/admin/pengaturan">
                  <Icon name="settings" /> Pengaturan
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div className="panel-grid">
        <div className="panel">
          <div className="panel__head">
            <div>
              <h2>Pembayaran menunggu</h2>
              <p>Perlu segera diverifikasi</p>
            </div>
            <a className="link-arrow" href="/admin/pembayaran?status=waiting">
              Semua <Icon name="arrow-right" />
            </a>
          </div>
          <div className="panel__body panel__body--flush">
            <div className="table-wrap">
              <table className="data-table">
                <thead>
                  <tr>
                    <th>Kode</th>
                    <th>Pembayar</th>
                    <th>Jumlah</th>
                    <th>Metode</th>
                    <th>Tanggal</th>
                    <th />
                  </tr>
                </thead>
                <tbody>
                  {!pending.length ? (
                    <tr>
                      <td colSpan={6}>
                        <div className="empty-state" style={{ padding: 30 }}>
                          <p>Tidak ada pembayaran menunggu.</p>
                        </div>
                      </td>
                    </tr>
                  ) : null}
                  {pending.map((payment) => (
                    <tr key={payment.id}>
                      <td>
                        <strong className="cell-mono">{payment.reference_code}</strong>
                        <span className="cell-sub">
                          {payment.reference_type === "booking" ? "Reservasi" : "Pengiriman"}
                        </span>
                      </td>
                      <td>
                        {payment.payer_name}
                        <span className="cell-sub">{payment.payer_phone}</span>
                      </td>
                      <td>
                        <strong>{rupiah(payment.amount)}</strong>
                      </td>
                      <td>{String(payment.method).charAt(0).toUpperCase() + String(payment.method).slice(1)}</td>
                      <td>{tanggal(payment.created_at)}</td>
                      <td style={{ textAlign: "right" }}>
                        <a className="btn btn--outline btn--sm" href={`/admin/pembayaran/${payment.id}`}>
                          Tinjau
                        </a>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div className="panel">
          <div className="panel__head">
            <div>
              <h2>Pengiriman aktif</h2>
              <p>Paket dalam proses</p>
            </div>
            <a className="link-arrow" href="/admin/pengiriman">
              Semua <Icon name="arrow-right" />
            </a>
          </div>
          <div className="panel__body panel__body--flush">
            <div className="table-wrap">
              <table className="data-table">
                <thead>
                  <tr>
                    <th>Resi</th>
                    <th>Tujuan</th>
                    <th>Status</th>
                    <th />
                  </tr>
                </thead>
                <tbody>
                  {!shipments.length ? (
                    <tr>
                      <td colSpan={4}>
                        <div className="empty-state" style={{ padding: 30 }}>
                          <p>Tidak ada pengiriman aktif.</p>
                        </div>
                      </td>
                    </tr>
                  ) : null}
                  {shipments.map((shipment) => (
                    <tr key={shipment.id}>
                      <td>
                        <strong className="cell-mono">{shipment.tracking_code}</strong>
                        <span className="cell-sub">{shipment.receiver_name}</span>
                      </td>
                      <td>
                        {shipment.origin || "-"} → {shipment.destination || "-"}
                      </td>
                      <td>
                        <StatusBadge status={shipment.status} />
                      </td>
                      <td style={{ textAlign: "right" }}>
                        <a className="icon-btn" href={`/admin/pengiriman/${shipment.id}`} aria-label="Detail">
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
    </>
  );
}
